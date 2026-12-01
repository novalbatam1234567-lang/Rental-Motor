<?php
require_once '../config.php';

$conn = getConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single booking with details
            $id = validateInput($_GET['id']);
            $sql = "SELECT b.*, c.nama_lengkap, c.no_hp, c.email, c.alamat, 
                    m.nama_motor, m.merk, m.plat_nomor, m.harga_per_hari
                    FROM bookings b
                    JOIN customers c ON b.customer_id = c.id
                    JOIN motors m ON b.motor_id = m.id
                    WHERE b.id = ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                sendResponse(true, 'Booking found', $result->fetch_assoc());
            } else {
                sendResponse(false, 'Booking tidak ditemukan');
            }
        } else {
            // Get all bookings with filters
            $where = ["1=1"];
            $params = [];
            $types = "";
            
            if (isset($_GET['status']) && !empty($_GET['status'])) {
                $where[] = "b.status = ?";
                $params[] = validateInput($_GET['status']);
                $types .= "s";
            }
            
            if (isset($_GET['motor_id']) && !empty($_GET['motor_id'])) {
                $where[] = "b.motor_id = ?";
                $params[] = validateInput($_GET['motor_id']);
                $types .= "i";
            }
            
            $sql = "SELECT b.*, c.nama_lengkap, c.no_hp, c.email, c.alamat, c.no_ktp,
                    m.nama_motor, m.merk, m.plat_nomor
                    FROM bookings b
                    JOIN customers c ON b.customer_id = c.id
                    JOIN motors m ON b.motor_id = m.id
                    WHERE " . implode(" AND ", $where) . "
                    ORDER BY b.created_at DESC";
            
            // Add limit for recent bookings
            if (isset($_GET['recent']) && is_numeric($_GET['recent'])) {
                $sql .= " LIMIT " . intval($_GET['recent']);
            }
            
            if (!empty($params)) {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $result = $conn->query($sql);
            }
            
            $bookings = [];
            while ($row = $result->fetch_assoc()) {
                $bookings[] = $row;
            }
            
            sendResponse(true, 'Success', $bookings);
        }
        break;
        
    case 'POST':
        // Create new booking
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate customer data
        $customerRequired = ['nama_lengkap', 'no_ktp', 'no_hp', 'alamat'];
        foreach ($customerRequired as $field) {
            if (!isset($data['customer'][$field]) || empty($data['customer'][$field])) {
                sendResponse(false, "Field customer.$field wajib diisi");
            }
        }
        
        // Validate booking data
        $bookingRequired = ['motor_id', 'tanggal_mulai', 'tanggal_selesai'];
        foreach ($bookingRequired as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                sendResponse(false, "Field $field wajib diisi");
            }
        }
        
        $conn->begin_transaction();
        
        try {
            // Check if customer exists
            $checkCustomer = $conn->prepare("SELECT id FROM customers WHERE no_ktp = ?");
            $checkCustomer->bind_param("s", $data['customer']['no_ktp']);
            $checkCustomer->execute();
            $customerResult = $checkCustomer->get_result();
            
            if ($customerResult->num_rows > 0) {
                $customer_id = $customerResult->fetch_assoc()['id'];
                
                // Update customer info
                $updateCustomer = $conn->prepare("UPDATE customers SET nama_lengkap = ?, no_hp = ?, email = ?, alamat = ? WHERE id = ?");
                $email = isset($data['customer']['email']) ? $data['customer']['email'] : null;
                $updateCustomer->bind_param("ssssi", 
                    $data['customer']['nama_lengkap'],
                    $data['customer']['no_hp'],
                    $email,
                    $data['customer']['alamat'],
                    $customer_id
                );
                $updateCustomer->execute();
            } else {
                // Insert new customer
                $insertCustomer = $conn->prepare("INSERT INTO customers (nama_lengkap, no_ktp, no_hp, email, alamat) VALUES (?, ?, ?, ?, ?)");
                $email = isset($data['customer']['email']) ? $data['customer']['email'] : null;
                $insertCustomer->bind_param("sssss",
                    $data['customer']['nama_lengkap'],
                    $data['customer']['no_ktp'],
                    $data['customer']['no_hp'],
                    $email,
                    $data['customer']['alamat']
                );
                $insertCustomer->execute();
                $customer_id = $conn->insert_id;
            }
            
            // Check motor availability
            $checkMotor = $conn->prepare("SELECT status, harga_per_hari FROM motors WHERE id = ?");
            $checkMotor->bind_param("i", $data['motor_id']);
            $checkMotor->execute();
            $motorResult = $checkMotor->get_result();
            
            if ($motorResult->num_rows === 0) {
                throw new Exception('Motor tidak ditemukan');
            }
            
            $motor = $motorResult->fetch_assoc();
            if ($motor['status'] !== 'Tersedia') {
                throw new Exception('Motor sedang tidak tersedia');
            }
            
            // Calculate days and total
            $date1 = new DateTime($data['tanggal_mulai']);
            $date2 = new DateTime($data['tanggal_selesai']);
            $jumlah_hari = $date2->diff($date1)->days;
            
            if ($jumlah_hari < 1) {
                throw new Exception('Minimal sewa 1 hari');
            }
            
            $total_harga = $jumlah_hari * $motor['harga_per_hari'];
            $deposit = isset($data['deposit']) ? $data['deposit'] : 0;
            $catatan = isset($data['catatan']) ? $data['catatan'] : null;
            
            // Insert booking
            $insertBooking = $conn->prepare("INSERT INTO bookings (customer_id, motor_id, tanggal_mulai, tanggal_selesai, jumlah_hari, total_harga, deposit, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $insertBooking->bind_param("iissidds",
                $customer_id,
                $data['motor_id'],
                $data['tanggal_mulai'],
                $data['tanggal_selesai'],
                $jumlah_hari,
                $total_harga,
                $deposit,
                $catatan
            );
            $insertBooking->execute();
            $booking_id = $conn->insert_id;
            
            $conn->commit();
            sendResponse(true, 'Booking berhasil dibuat', [
                'id' => $booking_id,
                'jumlah_hari' => $jumlah_hari,
                'total_harga' => $total_harga
            ]);
            
        } catch (Exception $e) {
            $conn->rollback();
            sendResponse(false, 'Gagal membuat booking: ' . $e->getMessage());
        }
        break;
        
    case 'PUT':
        // Update booking status
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['id'])) {
            sendResponse(false, 'ID booking wajib diisi');
        }
        
        $conn->begin_transaction();
        
        try {
            $updates = [];
            $params = [];
            $types = "";
            
            if (isset($data['status'])) {
                $updates[] = "status = ?";
                $params[] = $data['status'];
                $types .= "s";
                
                // Update motor status based on booking status
                if (in_array($data['status'], ['Approved', 'Ongoing'])) {
                    $updateMotor = $conn->prepare("UPDATE motors SET status = 'Disewa' WHERE id = (SELECT motor_id FROM bookings WHERE id = ?)");
                    $updateMotor->bind_param("i", $data['id']);
                    $updateMotor->execute();
                } elseif (in_array($data['status'], ['Completed', 'Cancelled'])) {
                    $updateMotor = $conn->prepare("UPDATE motors SET status = 'Tersedia' WHERE id = (SELECT motor_id FROM bookings WHERE id = ?)");
                    $updateMotor->bind_param("i", $data['id']);
                    $updateMotor->execute();
                }
            }
            
            if (isset($data['bukti_bayar'])) {
                $updates[] = "bukti_bayar = ?";
                $params[] = $data['bukti_bayar'];
                $types .= "s";
            }
            
            if (isset($data['catatan'])) {
                $updates[] = "catatan = ?";
                $params[] = $data['catatan'];
                $types .= "s";
            }
            
            if (empty($updates)) {
                throw new Exception('Tidak ada data yang diupdate');
            }
            
            $params[] = $data['id'];
            $types .= "i";
            
            $sql = "UPDATE bookings SET " . implode(", ", $updates) . " WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            
            $conn->commit();
            sendResponse(true, 'Booking berhasil diupdate');
            
        } catch (Exception $e) {
            $conn->rollback();
            sendResponse(false, 'Gagal mengupdate booking: ' . $e->getMessage());
        }
        break;
        
    case 'DELETE':
        // Delete booking (only if pending)
        if (!isset($_GET['id'])) {
            sendResponse(false, 'ID booking wajib diisi');
        }
        
        $id = validateInput($_GET['id']);
        
        $check = $conn->prepare("SELECT status FROM bookings WHERE id = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Booking tidak ditemukan');
        }
        
        $booking = $result->fetch_assoc();
        if ($booking['status'] !== 'Pending') {
            sendResponse(false, 'Hanya booking dengan status Pending yang bisa dihapus');
        }
        
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            sendResponse(true, 'Booking berhasil dihapus');
        } else {
            sendResponse(false, 'Gagal menghapus booking');
        }
        break;
        
    default:
        sendResponse(false, 'Method tidak didukung');
}

$conn->close();
?>

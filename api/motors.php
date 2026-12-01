<?php
require_once '../config.php';

$conn = getConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single motor
            $id = validateInput($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM motors WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                sendResponse(true, 'Motor found', $result->fetch_assoc());
            } else {
                sendResponse(false, 'Motor tidak ditemukan');
            }
        } else {
            // Get all motors with filters
            $where = ["1=1"];
            $params = [];
            $types = "";
            
            if (isset($_GET['jenis']) && !empty($_GET['jenis'])) {
                $where[] = "jenis = ?";
                $params[] = validateInput($_GET['jenis']);
                $types .= "s";
            }
            
            if (isset($_GET['status']) && !empty($_GET['status'])) {
                $where[] = "status = ?";
                $params[] = validateInput($_GET['status']);
                $types .= "s";
            }
            
            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $where[] = "(nama_motor LIKE ? OR merk LIKE ?)";
                $search = "%" . validateInput($_GET['search']) . "%";
                $params[] = $search;
                $params[] = $search;
                $types .= "ss";
            }
            
            $sql = "SELECT * FROM motors WHERE " . implode(" AND ", $where) . " ORDER BY created_at DESC";
            
            if (!empty($params)) {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $result = $conn->query($sql);
            }
            
            $motors = [];
            while ($row = $result->fetch_assoc()) {
                $motors[] = $row;
            }
            
            sendResponse(true, 'Success', $motors);
        }
        break;
        
    case 'POST':
        // Create new motor
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['nama_motor', 'merk', 'jenis', 'cc', 'tahun', 'warna', 'plat_nomor', 'harga_per_hari'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                sendResponse(false, "Field $field wajib diisi");
            }
        }
        
        $stmt = $conn->prepare("INSERT INTO motors (nama_motor, merk, jenis, cc, tahun, warna, plat_nomor, harga_per_hari, deskripsi, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $foto = isset($data['foto']) ? $data['foto'] : 'default-motor.jpg';
        $deskripsi = isset($data['deskripsi']) ? $data['deskripsi'] : '';
        
        $stmt->bind_param("sssiisspss", 
            $data['nama_motor'],
            $data['merk'],
            $data['jenis'],
            $data['cc'],
            $data['tahun'],
            $data['warna'],
            $data['plat_nomor'],
            $data['harga_per_hari'],
            $deskripsi,
            $foto
        );
        
        if ($stmt->execute()) {
            sendResponse(true, 'Motor berhasil ditambahkan', ['id' => $conn->insert_id]);
        } else {
            sendResponse(false, 'Gagal menambahkan motor: ' . $stmt->error);
        }
        break;
        
    case 'PUT':
        // Update motor
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['id'])) {
            sendResponse(false, 'ID motor wajib diisi');
        }
        
        $updates = [];
        $params = [];
        $types = "";
        
        $allowed = ['nama_motor', 'merk', 'jenis', 'cc', 'tahun', 'warna', 'plat_nomor', 'harga_per_hari', 'status', 'deskripsi', 'foto'];
        
        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $params[] = $data[$field];
                
                if (in_array($field, ['cc', 'tahun'])) {
                    $types .= "i";
                } elseif ($field === 'harga_per_hari') {
                    $types .= "d";
                } else {
                    $types .= "s";
                }
            }
        }
        
        if (empty($updates)) {
            sendResponse(false, 'Tidak ada data yang diupdate');
        }
        
        $params[] = $data['id'];
        $types .= "i";
        
        $sql = "UPDATE motors SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            sendResponse(true, 'Motor berhasil diupdate');
        } else {
            sendResponse(false, 'Gagal mengupdate motor: ' . $stmt->error);
        }
        break;
        
    case 'DELETE':
        // Delete motor
        if (!isset($_GET['id'])) {
            sendResponse(false, 'ID motor wajib diisi');
        }
        
        $id = validateInput($_GET['id']);
        
        // Check if motor is being rented
        $check = $conn->prepare("SELECT COUNT(*) as count FROM bookings WHERE motor_id = ? AND status IN ('Approved', 'Ongoing')");
        $check->bind_param("i", $id);
        $check->execute();
        $result = $check->get_result()->fetch_assoc();
        
        if ($result['count'] > 0) {
            sendResponse(false, 'Motor tidak bisa dihapus karena sedang disewa');
        }
        
        $stmt = $conn->prepare("DELETE FROM motors WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            sendResponse(true, 'Motor berhasil dihapus');
        } else {
            sendResponse(false, 'Gagal menghapus motor: ' . $stmt->error);
        }
        break;
        
    default:
        sendResponse(false, 'Method tidak didukung');
}

$conn->close();
?>

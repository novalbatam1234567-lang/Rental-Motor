<?php
header('Content-Type: application/json');
require_once '../config.php';

// Get statistics
try {
    // Total motors
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM motors");
    $total_motors = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Available motors
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM motors WHERE status = 'Tersedia'");
    $available_motors = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Rented motors
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM motors WHERE status = 'Disewa'");
    $rented_motors = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total bookings
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings");
    $total_bookings = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Pending bookings
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'Pending'");
    $pending_bookings = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total revenue (sum of all completed bookings)
    $stmt = $pdo->query("SELECT SUM(total_harga) as total FROM bookings WHERE status IN ('Dikonfirmasi', 'Selesai')");
    $total_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Monthly revenue (current month)
    $stmt = $pdo->query("SELECT SUM(total_harga) as total FROM bookings WHERE MONTH(tanggal_sewa) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_sewa) = YEAR(CURRENT_DATE()) AND status IN ('Dikonfirmasi', 'Selesai')");
    $monthly_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_motors' => (int)$total_motors,
            'available_motors' => (int)$available_motors,
            'rented_motors' => (int)$rented_motors,
            'total_bookings' => (int)$total_bookings,
            'pending_bookings' => (int)$pending_bookings,
            'total_revenue' => (float)$total_revenue,
            'monthly_revenue' => (float)$monthly_revenue
        ]
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>

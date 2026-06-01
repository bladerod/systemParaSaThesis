<?php
include 'db.php';
date_default_timezone_set('Asia/Manila');

try {
    // Get current date
    $currentDate = date('Y-m-d');
    
    // Query to get total orders, average order value, and customer count for current day
    $query = "SELECT 
                COUNT(*) as order_count,
                COUNT(DISTINCT transactionID) as customer_count
              FROM transactiontb 
              WHERE DATE(date) = :date
              AND status = 0"; // Only completed orders
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':date', $currentDate);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Return as JSON
    header('Content-Type: application/json');
    echo json_encode([
        'order_count' => $result['order_count'] ?? 0,
        'customer_count' => $result['customer_count'] ?? 0
    ]);

} catch (PDOException $e) {
    // Return empty data if there's an error
    header('Content-Type: application/json');
    echo json_encode([
        'order_count' => 0,
        'customer_count' => 0
    ]);
}
?>
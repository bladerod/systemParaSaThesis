<?php
require_once "db.php";

header('Content-Type: application/json');

try {
    // Query to get held orders with time calculation
    $query = "SELECT t.transact_id, t.transactionID, t.`order`, t.total, t.customerName, t.time, t.date, 
                     t.created_at, TIMESTAMPDIFF(SECOND, t.created_at, NOW()) as seconds_elapsed,
                     concat(e.fname,' ',e.lname) as employee_name, e.employee_id
              FROM transactiontb t
              LEFT JOIN employee e ON t.employee_id = e.employee_id
              WHERE t.status = 1 
              ORDER BY t.created_at DESC";
    
    $result = $conn->prepare($query);
    $result->execute();
    
    $orders = $result->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate remaining time for each order
    foreach ($orders as &$order) {
        $secondsElapsed = $order['seconds_elapsed'];
        $secondsRemaining = 3600 - $secondsElapsed; // 1 hour = 3600 seconds
        
        if ($secondsRemaining <= 0) {
            $order['time_remaining'] = 'Expired';
            $order['expired'] = true;
        } else {
            $minutes = floor($secondsRemaining / 60);
            $seconds = $secondsRemaining % 60;
            $order['time_remaining'] = sprintf('%02d:%02d', $minutes, $seconds);
            $order['expired'] = false;
        }
        
        // Remove the seconds_elapsed field as it's not needed in frontend
        unset($order['seconds_elapsed']);
    }
    
    echo json_encode($orders);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>

<?php
require_once 'db.php';
date_default_timezone_set('Asia/Manila');

// Get current date in Philippine timezone
$currentDate = date('Y-m-d');

try {
    // Query to get total sales for current day
    $query = "SELECT SUM(total) as daily_sales 
              FROM transactiontb 
              WHERE DATE(date) = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$currentDate]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Ensure we return a valid number (0 if null)
    $dailySales = $result['daily_sales'] ?? 0;
    
    header('Content-Type: application/json');
    echo json_encode([
        'daily_sales' => (float)$dailySales
    ]);
    
} catch (PDOException $e) {
    // Return 0 if there's an error
    header('Content-Type: application/json');
    echo json_encode([
        'daily_sales' => 0
    ]);
}
?>

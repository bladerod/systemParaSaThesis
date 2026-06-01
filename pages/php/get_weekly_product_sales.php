<?php
header('Content-Type: application/json');
include 'db.php';

try {
    // Get the count parameter (default to 5)
    $count = isset($_GET['count']) ? intval($_GET['count']) : 5;
    $count = max(1, min(20, $count)); // Limit between 1 and 20
    
    // Get the start and end of the current week
    $currentDate = new DateTime();
    $weekStart = clone $currentDate;
    $weekStart->modify('this week');
    $weekEnd = clone $weekStart;
    $weekEnd->modify('+6 days');
    
    // Format dates for SQL query
    $weekStartStr = $weekStart->format('Y-m-d 00:00:00');
    $weekEndStr = $weekEnd->format('Y-m-d 23:59:59');

    // Query to get transactions from the current week with completed status
    $query = "SELECT `order`, date FROM transactiontb 
              WHERE status = 0 
              AND date BETWEEN :weekStart AND :weekEnd";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':weekStart', $weekStartStr);
    $stmt->bindParam(':weekEnd', $weekEndStr);
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Aggregate product sales
    $productSales = [];
    
    foreach ($transactions as $transaction) {
        $order = json_decode($transaction['order'], true);
        
        if (is_array($order)) {
            foreach ($order as $item) {
                $productName = $item['product_name'] ?? 'Unknown';
                $quantity = $item['quantity'] ?? 0;
                
                // Remove discount percentage from product name if present
                $productName = preg_replace('/\s*\(\d+%\)\s*/', '', $productName);
                
                if (!isset($productSales[$productName])) {
                    $productSales[$productName] = 0;
                }
                $productSales[$productName] += $quantity;
            }
        }
    }
    
    // Sort by quantity (descending) and get top N products
    arsort($productSales);
    $topProducts = array_slice($productSales, 0, $count, true);
    
    // Prepare data for chart
    $productNames = array_keys($topProducts);
    $quantities = array_values($topProducts);
    
    
        $result = [
        'period' => 'Weekly', 
        'labels' => $productNames,
        'quantities' => $quantities
    ];
    
    echo json_encode($result);

} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
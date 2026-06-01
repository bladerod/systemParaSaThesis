<?php
header('Content-Type: application/json');
include 'db.php';

try {
    // Get the count parameter (default to 5)
    $count = isset($_GET['count']) ? intval($_GET['count']) : 5;
    $count = max(1, min(20, $count)); // Limit between 1 and 20
    
    // Set timezone to Philippines
    date_default_timezone_set('Asia/Manila');
    
    // Generate labels for the last 7 days including today (same as get_sales_data.php)
    $labels = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $formattedDate = date('M j', strtotime($date)); // Format like "Oct 1", "Oct 2"
        $labels[] = $formattedDate;
    }

    // Get the date range for the last 7 days
    $startDate = date('Y-m-d', strtotime('-6 days')) . ' 00:00:00';
    $endDate = date('Y-m-d') . ' 23:59:59';

    // Query to get transactions from the last 7 days with completed status
    $query = "SELECT `order`, DATE(CONVERT_TZ(date, '+00:00', '+08:00')) as sale_date 
              FROM transactiontb 
              WHERE status = 0 
              AND date BETWEEN :startDate AND :endDate
              ORDER BY sale_date";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':startDate', $startDate);
    $stmt->bindParam(':endDate', $endDate);
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Aggregate product sales by day
    $productSalesByDay = [];
    
    foreach ($transactions as $transaction) {
        $order = json_decode($transaction['order'], true);
        $saleDate = $transaction['sale_date'];
        
        if (is_array($order)) {
            foreach ($order as $item) {
                $productName = $item['product_name'] ?? 'Unknown';
                $quantity = $item['quantity'] ?? 0;
                
                // Remove discount percentage from product name if present
                $productName = preg_replace('/\s*\(\d+%\)\s*/', '', $productName);
                
                // Initialize product data if not exists
                if (!isset($productSalesByDay[$productName])) {
                    $productSalesByDay[$productName] = array_fill(0, 7, 0); // Initialize with 7 days of zeros
                }
                
                // Find the day index for this sale
                $saleDateFormatted = date('M j', strtotime($saleDate));
                $index = array_search($saleDateFormatted, $labels);
                
                // Add quantity to the correct day if found
                if ($index !== false) {
                    $productSalesByDay[$productName][$index] += $quantity;
                }
            }
        }
    }
    
    // Calculate total sales for each product to determine top products
    $productTotals = [];
    foreach ($productSalesByDay as $productName => $dailySales) {
        $productTotals[$productName] = array_sum($dailySales);
    }
    
    // Sort by total quantity (descending) and get top N products
    arsort($productTotals);
    $topProductNames = array_slice(array_keys($productTotals), 0, $count, true);
    
    // Prepare the final data structure
    $productsData = [];
    foreach ($topProductNames as $productName) {
        $productsData[] = [
            'name' => $productName,
            'dailySales' => $productSalesByDay[$productName]
        ];
    }
    
    $result = [
        'period' => 'Weekly',
        'labels' => $labels,
        'products' => $productsData
    ];
    
    echo json_encode($result);

} catch (PDOException $e) {
    echo json_encode([
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
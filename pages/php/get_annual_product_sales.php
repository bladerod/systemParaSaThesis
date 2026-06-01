<?php
header('Content-Type: application/json');
include 'db.php';

try {
    // Get the count parameter (default to 5)
    $count = isset($_GET['count']) ? intval($_GET['count']) : 5;
    $count = max(1, min(20, $count)); // Limit between 1 and 20
    
    // Query to get yearly sales data for products (last 5 years)
    $query = "SELECT 
                YEAR(date) AS year,
                `order`
              FROM transactiontb
              WHERE `status` = 0
              ORDER BY year DESC
              LIMIT 1000"; // Get sufficient records for analysis
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get unique years (last 5 years)
    $years = [];
    foreach ($transactions as $transaction) {
        $year = $transaction['year'];
        if (!in_array($year, $years)) {
            $years[] = $year;
        }
    }
    
    // Sort and get last 5 years
    rsort($years);
    $years = array_slice($years, 0, 5);
    sort($years); // Show oldest first
    
    $labels = $years;
    
    // Aggregate product sales by year
    $productSalesByYear = [];
    
    foreach ($transactions as $transaction) {
        $year = $transaction['year'];
        $order = json_decode($transaction['order'], true);
        
        // Only process if year is in our selected years
        if (in_array($year, $years)) {
            if (is_array($order)) {
                foreach ($order as $item) {
                    $productName = $item['product_name'] ?? 'Unknown';
                    $quantity = $item['quantity'] ?? 0;
                    
                    // Remove discount percentage from product name if present
                    $productName = preg_replace('/\s*\(\d+%\)\s*/', '', $productName);
                    
                    // Initialize product data if not exists
                    if (!isset($productSalesByYear[$productName])) {
                        $productSalesByYear[$productName] = array_fill(0, count($years), 0);
                    }
                    
                    // Find the year index for this sale
                    $index = array_search($year, $years);
                    
                    // Add quantity to the correct year if found
                    if ($index !== false) {
                        $productSalesByYear[$productName][$index] += $quantity;
                    }
                }
            }
        }
    }
    
    // Calculate total sales for each product to determine top products
    $productTotals = [];
    foreach ($productSalesByYear as $productName => $yearlySales) {
        $productTotals[$productName] = array_sum($yearlySales);
    }
    
    // Sort by total quantity (descending) and get top N products
    arsort($productTotals);
    $topProductNames = array_slice(array_keys($productTotals), 0, $count, true);
    
    // Prepare the final data structure
    $productsData = [];
    foreach ($topProductNames as $productName) {
        $productsData[] = [
            'name' => $productName,
            'yearlySales' => $productSalesByYear[$productName]
        ];
    }
    
    $result = [
        'period' => 'Annual',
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
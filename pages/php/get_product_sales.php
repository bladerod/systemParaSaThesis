<?php
header('Content-Type: application/json');
include 'db.php';

try {
    // Get the count parameter (default to 5)
    $count = isset($_GET['count']) ? intval($_GET['count']) : 5;
    $count = max(1, min(20, $count)); // Limit between 1 and 20
    
    // Query to get monthly sales data for products (last 12 months)
    $query = "SELECT 
                DATE_FORMAT(date, '%Y-%m') AS month,
                `order`
              FROM transactiontb
              WHERE `status` = 0
              ORDER BY month DESC
              LIMIT 1000"; // Get sufficient records for analysis
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get unique months (last 12 months)
    $months = [];
    foreach ($transactions as $transaction) {
        $month = $transaction['month'];
        if (!in_array($month, $months)) {
            $months[] = $month;
        }
    }
    
    // Sort and get last 12 months
    rsort($months);
    $months = array_slice($months, 0, 12);
    sort($months); // Show oldest first
    
    // Format labels like "Jan 2024", "Feb 2024"
    $labels = [];
    foreach ($months as $month) {
        $labels[] = date('M Y', strtotime($month));
    }
    
    // Aggregate product sales by month
    $productSalesByMonth = [];
    
    foreach ($transactions as $transaction) {
        $month = $transaction['month'];
        $order = json_decode($transaction['order'], true);
        
        // Only process if month is in our selected months
        if (in_array($month, $months)) {
            if (is_array($order)) {
                foreach ($order as $item) {
                    $productName = $item['product_name'] ?? 'Unknown';
                    $quantity = $item['quantity'] ?? 0;
                    
                    // Remove discount percentage from product name if present
                    $productName = preg_replace('/\s*\(\d+%\)\s*/', '', $productName);
                    
                    // Initialize product data if not exists
                    if (!isset($productSalesByMonth[$productName])) {
                        $productSalesByMonth[$productName] = array_fill(0, count($months), 0);
                    }
                    
                    // Find the month index for this sale
                    $monthFormatted = date('M Y', strtotime($month));
                    $index = array_search($monthFormatted, $labels);
                    
                    // Add quantity to the correct month if found
                    if ($index !== false) {
                        $productSalesByMonth[$productName][$index] += $quantity;
                    }
                }
            }
        }
    }
    
    // Calculate total sales for each product to determine top products
    $productTotals = [];
    foreach ($productSalesByMonth as $productName => $monthlySales) {
        $productTotals[$productName] = array_sum($monthlySales);
    }
    
    // Sort by total quantity (descending) and get top N products
    arsort($productTotals);
    $topProductNames = array_slice(array_keys($productTotals), 0, $count, true);
    
    // Prepare the final data structure
    $productsData = [];
    foreach ($topProductNames as $productName) {
        $productsData[] = [
            'name' => $productName,
            'monthlySales' => $productSalesByMonth[$productName]
        ];
    }
    
    $result = [
        'period' => 'Monthly',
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
<?php
include 'db.php';

// Set timezone to Philippines (UTC+8)
date_default_timezone_set('Asia/Manila');

try {
    // Query to get daily sales data for the last 7 days in Philippine time
    $query = "SELECT 
                DATE(CONVERT_TZ(date, '+00:00', '+08:00')) as sale_date, 
                SUM(total) as daily_sales 
              FROM transactiontb 
              WHERE date >= DATE_SUB(CONVERT_TZ(CURDATE(), '+00:00', '+08:00'), INTERVAL 6 DAY)
              AND `status` = 0
              GROUP BY DATE(CONVERT_TZ(date, '+00:00', '+08:00'))
              ORDER BY sale_date";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Create default data for the last 7 days in Philippine time
    $labels = [];
    $sales = [];
    
    // Generate dates for the past 7 days including today
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $formattedDate = date('M j', strtotime($date));
        $labels[] = $formattedDate;
        $sales[] = 0; // Initialize with 0 sales
    }

    // Update with actual data in Philippine time
    foreach ($result as $row) {
        $date = $row['sale_date'];
        $formattedDate = date('M j', strtotime($date));
        $index = array_search($formattedDate, $labels);
        if ($index !== false) {
            $sales[$index] = (float)$row['daily_sales'];
        }
    }

    // Return as JSON
    header('Content-Type: application/json');
    echo json_encode([
        'labels' => $labels,
        'sales' => $sales
    ]);

} catch (PDOException $e) {
    // Log error for debugging
    error_log("Database error in get_sales_data.php: " . $e->getMessage());
    
    // Return empty data if there's an error
    header('Content-Type: application/json');
    echo json_encode([
        'labels' => [],
        'sales' => []
    ]);
}
?>
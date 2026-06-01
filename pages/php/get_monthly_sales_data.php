<?php
include 'db.php';

try {
    // Query to get monthly sales data
    $query = "SELECT 
                DATE_FORMAT(date, '%Y-%m') AS month,
                SUM(total) AS monthly_sales
              FROM transactiontb
              WHERE `status` = 0
              GROUP BY DATE_FORMAT(date, '%Y-%m')
              ORDER BY month DESC
              LIMIT 12"; // Last 12 months
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $data = [
        'labels' => [],
        'sales' => []
    ];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['labels'][] = date('M Y', strtotime($row['month']));
        $data['sales'][] = (float)$row['monthly_sales'];
    }
    
    // Reverse to show oldest first
    $data['labels'] = array_reverse($data['labels']);
    $data['sales'] = array_reverse($data['sales']);
    
    // Return as JSON
    header('Content-Type: application/json');
    echo json_encode($data);

} catch (PDOException $e) {
    // Return empty data if there's an error
    header('Content-Type: application/json');
    echo json_encode([
        'labels' => [],
        'sales' => []
    ]);
}
?>
<?php
include 'db.php';

try {
    // Query to get yearly sales data
    $query = "SELECT 
                YEAR(date) AS year,
                SUM(total) AS yearly_sales
              FROM transactiontb
              WHERE `status` = 0
              GROUP BY YEAR(date)
              ORDER BY year DESC
              LIMIT 5"; // Last 5 years
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $data = [
        'labels' => [],
        'sales' => []
    ];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['labels'][] = $row['year'];
        $data['sales'][] = (float)$row['yearly_sales'];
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
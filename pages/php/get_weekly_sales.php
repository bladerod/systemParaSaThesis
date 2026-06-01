<?php
header('Content-Type: application/json');
require_once 'db.php';

try {
    // Get current week's Monday and Sunday dates
    $monday = date('Y-m-d', strtotime('monday this week'));
    $sunday = date('Y-m-d', strtotime('sunday this week'));

    // Query to get daily sales for the current week
    $query = "
        SELECT 
            DATE(date) AS sale_date,
            DAYNAME(date) AS day_name,
            SUM(total) AS daily_sales
        FROM 
            transactiontb
        WHERE 
            date BETWEEN :monday AND :sunday
            AND status = 0
        GROUP BY 
            DATE(date)
        ORDER BY 
            sale_date
    ";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':monday', $monday);
    $stmt->bindParam(':sunday', $sunday);
    $stmt->execute();
    
    // Initialize array with all days of the week
    $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $data = [
        'labels' => $daysOfWeek,
        'sales' => array_fill(0, 7, 0) // Initialize with 0 for all days
    ];
    
    // Fill in sales data for days that have transactions
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $dayIndex = array_search($row['day_name'], $daysOfWeek);
        if ($dayIndex !== false) {
            $data['sales'][$dayIndex] = (float)$row['daily_sales'];
        }
    }
    
    echo json_encode($data);
    exit;

} catch (PDOException $e) {
    // Return empty data if there's an error
    echo json_encode([
        'labels' => [],
        'sales' => []
    ]);
    exit;
}
?>
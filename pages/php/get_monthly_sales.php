<?php
include 'db.php';

try {
    // Get current month and year
    $currentMonth = date('m');
    $currentYear = date('Y');
    
    // Query to get total sales for current month
    $query = "SELECT SUM(total) as monthly_sales 
              FROM transactiontb 
              WHERE `status` = 0 AND MONTH(date) = :month 
              AND YEAR(date) = :year";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':month', $currentMonth, PDO::PARAM_INT);
    $stmt->bindParam(':year', $currentYear, PDO::PARAM_INT);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Return as JSON
    header('Content-Type: application/json');
    echo json_encode([
        'monthly_sales' => $result['monthly_sales'] ?? 0
    ]);

} catch (PDOException $e) {
    // Return 0 if there's an error
    header('Content-Type: application/json');
    echo json_encode([
        'monthly_sales' => 0
    ]);
}
?>
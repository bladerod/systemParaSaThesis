<?php
require_once 'db.php';
date_default_timezone_set('Asia/Manila');

// Get current and previous month/year
$currentMonth = date('m');
$currentYear = date('Y');
$lastMonth = date('m', strtotime('first day of previous month'));
$lastMonthYear = date('Y', strtotime('first day of previous month'));

// Query to get total sales for current month
$query = "SELECT SUM(total) as monthly_sales 
          FROM transactiontb 
          WHERE MONTH(date) = ? AND YEAR(date) = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$currentMonth, $currentYear]);
$currentResult = $stmt->fetch(PDO::FETCH_ASSOC);

// Query to get total sales for previous month
$stmt->execute([$lastMonth, $lastMonthYear]);
$lastMonthResult = $stmt->fetch(PDO::FETCH_ASSOC);

// Calculate values
$currentSales = $currentResult['monthly_sales'] ?? 0;
$lastMonthSales = $lastMonthResult['monthly_sales'] ?? 0;
$percentageChange = 0;

if ($lastMonthSales > 0) {
    $percentageChange = (($currentSales - $lastMonthSales) / $lastMonthSales) * 100;
}

header('Content-Type: application/json');
echo json_encode([
    'current_sales' => $currentSales,
    'last_month_sales' => $lastMonthSales,
    'change_percent' => $percentageChange
]);
?>
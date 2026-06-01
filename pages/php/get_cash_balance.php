<?php
session_start();
require_once "db.php";

// Set Philippine timezone
date_default_timezone_set('Asia/Manila');

header('Content-Type: application/json');

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

try {
    $employee_id = $_SESSION['employee_id'];
    $today = date('Y-m-d');
    
    // Check if there's an open shift for today
    $stmt = $conn->prepare("
        SELECT * FROM cash_balance 
        WHERE employee_id = ? AND date = ? AND status = 'open'
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->execute([$employee_id, $today]);
    $currentShift = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $cashSales = 0;
    
    // Only calculate cash sales if there's an active shift
    if ($currentShift) {
        // Get total cash sales using vwtransaction view
        // First, let's check the structure of vwtransaction
        $salesStmt = $conn->prepare("
            SELECT COALESCE(SUM(total), 0) as total_cash_sales 
            FROM vwtransaction 
            WHERE employee LIKE CONCAT('%', (
                SELECT CONCAT(fname, ' ', lname) 
                FROM employee 
                WHERE employee_id = ?
            ), '%')
            AND status = 0
            AND paymentMethod LIKE '%cash%'
            AND date = ?
        ");
        $salesStmt->execute([$employee_id, $today]);
        $cashSalesResult = $salesStmt->fetch(PDO::FETCH_ASSOC);
        $cashSales = $cashSalesResult['total_cash_sales'];
    }
    
    echo json_encode([
        'success' => true,
        'currentShift' => $currentShift,
        'cashSales' => $cashSales
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
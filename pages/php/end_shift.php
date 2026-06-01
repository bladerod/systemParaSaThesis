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

$data = json_decode(file_get_contents('php://input'), true);
$closing_balance = $data['closing_balance'] ?? 0;

if ($closing_balance < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid closing balance']);
    exit;
}

try {
    $employee_id = $_SESSION['employee_id'];
    $today = date('Y-m-d');
    $now = date('Y-m-d H:i:s');
    
    // Get current open shift
    $stmt = $conn->prepare("
        SELECT * FROM cash_balance 
        WHERE employee_id = ? AND date = ? AND status = 'open'
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->execute([$employee_id, $today]);
    $currentShift = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$currentShift) {
        echo json_encode(['success' => false, 'message' => 'No open shift found']);
        exit;
    }
    
    // Update shift with closing balance
    $updateStmt = $conn->prepare("
        UPDATE cash_balance 
        SET closing_balance = ?, shift_end = ?, status = 'closed'
        WHERE id = ?
    ");
    $updateStmt->execute([$closing_balance, $now, $currentShift['id']]);
    
    echo json_encode(['success' => true, 'message' => 'Shift ended successfully']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
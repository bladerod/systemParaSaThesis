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
$opening_balance = $data['opening_balance'] ?? 0;

if ($opening_balance < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid opening balance']);
    exit;
}

try {
    $employee_id = $_SESSION['employee_id'];
    $today = date('Y-m-d');
    $now = date('Y-m-d H:i:s');
    
    // Check if there's already an open shift
    $checkStmt = $conn->prepare("
        SELECT id FROM cash_balance 
        WHERE employee_id = ? AND date = ? AND status = 'open'
    ");
    $checkStmt->execute([$employee_id, $today]);
    
    if ($checkStmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You already have an open shift']);
        exit;
    }
    
    // Start new shift
    $stmt = $conn->prepare("
        INSERT INTO cash_balance (employee_id, opening_balance, date, shift_start, status)
        VALUES (?, ?, ?, ?, 'open')
    ");
    $stmt->execute([$employee_id, $opening_balance, $today, $now]);
    
    echo json_encode(['success' => true, 'message' => 'Shift started successfully']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
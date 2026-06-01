<?php
session_start();
require_once "db.php";

$data = json_decode(file_get_contents('php://input'), true);
$transaction_id = $data['transaction_id'];
$reason = $data['reason'];
$employee_id = $data['employee_id'];
$approver_id = $data['approver_id']; 

try {
    // Start transaction
    $conn->beginTransaction();

    // Update the transaction status to voided
    $query = "UPDATE transactiontb SET status = 2, reason = ? WHERE transactionID = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$reason, $transaction_id]);

    // Log the void action with approver information
    $logQuery = "INSERT INTO void_logs (transaction_id, employee_id, approver, reason, void_date) 
                 VALUES (?, ?, ?, ?, NOW())";
    $logStmt = $conn->prepare($logQuery);
    $logStmt->execute([$transaction_id, $employee_id, $approver_id, $reason]);

    // Commit transaction
    $conn->commit();

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
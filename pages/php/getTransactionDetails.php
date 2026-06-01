<?php
require_once "db.php";
require_once "function.php";

try {
    if (!isset($_GET['id'])) {
        throw new Exception("Transaction ID is required");
    }
    
    $transactionId = $_GET['id'];
    
    // Get transaction details
    $query = "SELECT * FROM transactiontb WHERE transact_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$transactionId]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$transaction) {
        throw new Exception("Transaction not found");
    }
    
    // Get payment details
    $paymentQuery = "SELECT * FROM payment_details WHERE transaction_id = ?";
    $paymentStmt = $conn->prepare($paymentQuery);
    $paymentStmt->execute([$transactionId]);
    $paymentDetails = $paymentStmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'transaction' => $transaction,
        'paymentDetails' => $paymentDetails
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
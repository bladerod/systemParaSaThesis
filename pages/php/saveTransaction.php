<?php
// saveTransaction.php

// Disable error display to prevent HTML output
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Log errors to a file instead of displaying them
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/your/error.log'); // Update with your actual log path

session_start();
require_once "function.php";
require_once "db.php";

header('Content-Type: application/json');

// Buffer output to prevent accidental output
ob_start();

try {
    // Verify database connection
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    // Verify employee_id from session
    if (!isset($_SESSION['employee_id'])) {
        throw new Exception("Employee session not set - please log in again");
    }

    // Get all POST data
    $postData = $_POST;

    // Parse payment details (can be array or JSON string)
    $paymentDetails = isset($postData['paymentDetails']) ? 
        (is_array($postData['paymentDetails']) ? $postData['paymentDetails'] : json_decode($postData['paymentDetails'], true)) : 
        [];

    // Validate payment details
    if (empty($paymentDetails)) {
        throw new Exception("Payment details are required");
    }

    // Calculate total payment amount
    $totalPaid = array_reduce($paymentDetails, function($sum, $payment) {
        return $sum + ($payment['amount'] ?? 0);
    }, 0);

    // Prepare the transaction data
    $transactionData = [
        'transactionID' => $postData['transactionID'] ?? null,
        'order' => $postData['order'] ?? [],
        'total' => floatval($postData['total'] ?? 0),
        'paymentDetails' => $paymentDetails,
        'orderType' => $postData['orderType'] ?? 'dinein',
        'customerName' => $postData['customerName'] ?? 'Walk-in',
        'isHeldOrder' => $postData['isHeldOrder'] ?? '0',
        'discountType' => $postData['discountType'] ?? null,
        'discountAmount' => floatval($postData['discountAmount'] ?? 0),
        'members_id' => $postData['members_id'] ?? null,
        'transact_id' => $postData['transact_id'] ?? null,
        'new_member' => $postData['new_member'] ?? false,
        'load_amount' => floatval($postData['load_amount'] ?? 0)
    ];

    // Validate required fields
    if (empty($transactionData['transactionID'])) {
        throw new Exception("Transaction ID is required");
    }

    // Validate order data
    if (empty($transactionData['order']) || !is_string($transactionData['order']) || !json_decode($transactionData['order'])) {
        throw new Exception("Invalid or empty order data");
    }

    // Log the received data for debugging
    error_log("Received transaction data: " . print_r($transactionData, true));
   

    // Save the transaction using the function from function.php
    $result = saveTransaction($transactionData);

    // If we created a new member and transaction was successful, we can optionally link them
    if ($result['success'] && $newMemberId) {
        error_log("Transaction completed for new member ID: " . $newMemberId);
        
        // You can optionally update the transaction with the new member ID here
        // if you want to link the transaction to the new member
    }

    // Clear output buffer
    ob_end_clean();

    if ($result['success']) {
        error_log("Transaction saved successfully: " . $result['transactionID']);
        echo json_encode($result);
    } else {
        throw new Exception($result['message']);
    }

} catch (Exception $e) {
    // Clear output buffer on error
    ob_end_clean();
    error_log("Transaction error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
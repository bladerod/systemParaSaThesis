<?php
require_once "db.php";

header('Content-Type: application/json');

// Debug logging
error_log("GET parameters: " . print_r($_GET, true));

// Check for both parameter names to be safe
if (isset($_GET['transact_id'])) {
    $transactId = $_GET['transact_id'];
} elseif (isset($_GET['id'])) {
    $transactId = $_GET['id'];
} else {
    echo json_encode(['success' => false, 'message' => 'Transaction ID is required. Parameters received: ' . print_r($_GET, true)]);
    exit;
}

// Validate transaction ID
$transactId = intval($transactId);
if ($transactId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid transaction ID: ' . $transactId]);
    exit;
}

try {
    // Get transaction details from vwtransaction for complete info
    $stmt = $conn->prepare("SELECT * FROM vwtransaction WHERE transact_id = ?");
    $stmt->execute([$transactId]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$transaction) {
        echo json_encode(['success' => false, 'message' => 'Transaction not found with ID: ' . $transactId]);
        exit;
    }
    
    // Get payment details
    $paymentDetails = [];
    $paymentStmt = $conn->prepare("SELECT * FROM payment_details WHERE transaction_id = ?");
    $paymentStmt->execute([$transactId]);
    $paymentDetails = $paymentStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get order items from transactiontb
    $orderItems = [];
    $totalVatFromItems = 0;
    $orderStmt = $conn->prepare("SELECT `order` FROM transactiontb WHERE transact_id = ?");
    $orderStmt->execute([$transactId]);
    $orderData = $orderStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($orderData && !empty($orderData['order'])) {
        $orderJson = $orderData['order'];
        
        // Fix common JSON issues
        $orderJson = stripslashes($orderJson);
        
        // Remove any extra backslashes that might cause JSON parsing issues
        $orderJson = preg_replace('/\\\\([^u"])/', '$1', $orderJson);
        
        $items = json_decode($orderJson, true);
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($items)) {
            foreach ($items as $item) {
                // Extract VAT value if it exists in the item data
                $itemVat = $item['vat'] ?? $item['tax'] ?? 0; // Check for both 'vat' and 'tax' keys
                $vatAmount = floatval($itemVat);
                $totalVatFromItems += $vatAmount;
                
                // Handle different item formats safely
                $orderItems[] = [
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $item['product_name'] ?? $item['name'] ?? 'Unknown Item',
                    'size_id' => $item['size_id'] ?? null,
                    'size' => isset($item['size']) ? trim(preg_replace('/\\n\s+/', '', $item['size'])) : 'N/A',
                    'quantity' => intval($item['quantity'] ?? 1),
                    'price' => floatval($item['price'] ?? 0),
                    'total' => floatval($item['total'] ?? 0),
                    'discounted' => boolval($item['discounted'] ?? false),
                    'discount_amount' => floatval($item['discount_amount'] ?? 0),
                    'vat_exempt' => boolval($item['vat_exempt'] ?? false),
                    'vat' => $vatAmount, // Include the VAT value from JSON
                    'is_membership_load' => boolval($item['is_membership_load'] ?? false)
                ];
            }
            
            error_log("Total VAT calculated from items: " . $totalVatFromItems . " for transaction: " . $transactId);
        } else {
            error_log("JSON decode error for transaction $transactId: " . json_last_error_msg());
            error_log("Problematic JSON: " . $orderJson);
        }
    }
    
    // Prepare response data
    $response = [
        'success' => true,
        'transaction' => $transaction,
        'orderItems' => $orderItems,
        'paymentDetails' => $paymentDetails,
        'totalVatFromItems' => $totalVatFromItems
    ];
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
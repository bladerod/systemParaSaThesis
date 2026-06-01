<?php
session_start();
require_once "db.php";

// Disable any HTML error output
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['transaction_id'])) {
    echo json_encode(['success' => false, 'message' => 'Transaction ID required']);
    exit;
}

$transactionId = $_GET['transaction_id'];

try {
    // Get transaction details
    $stmt = $conn->prepare("
        SELECT * FROM vwtransaction 
        WHERE transactionID = ? 
        ORDER BY transact_id DESC 
        LIMIT 1
    ");
    $stmt->execute([$transactionId]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$transaction) {
        echo json_encode(['success' => false, 'message' => 'Transaction not found']);
        exit;
    }
    
    // Get payment details
    $stmt = $conn->prepare("
        SELECT payment_method, amount, reference_number as reference, change_amount as 'change' 
        FROM payment_details 
        WHERE transaction_id = ?
    ");
    $stmt->execute([$transaction['transact_id']]);
    $paymentDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Parse order items from JSON and calculate VAT for each item
    $orderItems = [];
    $vatRate = 0.12; // 12% VAT
    
    if (!empty($transaction['order'])) {
        $orderData = json_decode($transaction['order'], true);
        if (is_array($orderData)) {
            foreach ($orderData as $item) {
                // Calculate VAT for each item
                $itemPrice = floatval($item['price']);
                $itemQuantity = intval($item['quantity']);
                $itemTotal = $itemPrice * $itemQuantity;
                $itemDiscount = floatval($item['discount_amount'] ?? 0);
                $netAmount = $itemTotal - $itemDiscount;
                
                // Calculate VAT if item is not VAT exempt
                $isVatExempt = $item['vat_exempt'] ?? false;
                $itemVat = 0;
                
                if (!$isVatExempt) {
                    $itemVat = $netAmount * $vatRate;
                }
                
                // Add VAT to the item data
                $item['vat'] = $itemVat;
                $orderItems[] = $item;
            }
        }
    }
    
    // Calculate total VAT and other amounts
    $subtotal = 0;
    $discountAmount = !empty($transaction['discountAmount']) ? floatval($transaction['discountAmount']) : 0;
    $discountType = $transaction['discountType'] ?? '';
    
    $totalVat = 0;
    
    // Calculate subtotal and total VAT
    foreach ($orderItems as $item) {
        $itemPrice = floatval($item['price']);
        $itemQuantity = intval($item['quantity']);
        $itemTotal = $itemPrice * $itemQuantity;
        
        $subtotal += $itemTotal;
        $totalVat += floatval($item['vat'] ?? 0);
    }
    
    // Get employee name for receipt
    $employeeName = "Unknown";
    if (!empty($transaction['employee'])) {
        $employeeName = $transaction['employee'];
    } else {
        // Fallback: get employee name from session
        $stmt = $conn->prepare("SELECT CONCAT(fname, ' ', lname) as name FROM employee WHERE employee_id = ?");
        $stmt->execute([$_SESSION['employee_id']]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($employee) {
            $employeeName = $employee['name'];
        }
    }
    
    // Prepare print data with VAT information
    $printData = [
        'dbData' => [
            'transact_id' => $transaction['transact_id'],
            'transactionID' => $transaction['transactionID'],
            'order' => $orderItems, // Now includes VAT for each item
            'total' => floatval($transaction['total']),
            'paymentDetails' => $paymentDetails,
            'orderType' => $transaction['orderType'],
            'customerName' => $transaction['customerName'],
            'discountType' => $discountType,
            'discountAmount' => $discountAmount,
            'subtotal' => $subtotal
        ],
        'transactionID' => $transaction['transactionID'],
        'items' => $orderItems,
        'subtotal' => $subtotal,
        'total' => floatval($transaction['total']),
        'discountAmount' => $discountAmount,
        'vat' => $totalVat,
        'paymentDetails' => $paymentDetails,
        'orderType' => $transaction['orderType'],
        'customerName' => $transaction['customerName'],
        'discountType' => $discountType,
        'crewName' => $employeeName,
        'dateTime' => date('Y-m-d H:i:s')
    ];
    
    // Add membership data if applicable
    if (!empty($transaction['members_id'])) {
        $stmt = $conn->prepare("
            SELECT CONCAT(fname, ' ', lname) as name, balance 
            FROM membership 
            WHERE members_id = ?
        ");
        $stmt->execute([$transaction['members_id']]);
        $membership = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($membership) {
            $printData['dbData']['membership'] = $membership;
            $printData['membership'] = $membership;
        }
    }
    
    echo json_encode([
        'success' => true,
        'printData' => $printData
    ]);
    exit;
    
} catch (Exception $e) {
    // Log the actual error for debugging but return generic message
    error_log("Print data error: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    exit;
}
?>
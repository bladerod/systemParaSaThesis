<?php
header('Content-Type: application/json');

// Turn off any HTML output
ini_set('display_errors', 0);
ini_set('log_errors', 1);

include 'db.php';

// Function to send consistent JSON error response
function sendError($message) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $message
    ]);
    exit;
}

// Function to calculate quantity from item
function calculateQuantity($item) {
    if (!is_array($item)) {
        return 1;
    }
    
    if (isset($item['quantity'])) {
        return (int)$item['quantity'];
    } elseif (isset($item['qty'])) {
        return (int)$item['qty'];
    } elseif (isset($item['amount'])) {
        return (int)$item['amount'];
    }
    
    return 1;
}

try {
    // Validate and get date parameters
    $dateFrom = $_GET['dateFrom'] ?? date('Y-m-d', strtotime('-7 days'));
    $dateTo = $_GET['dateTo'] ?? date('Y-m-d');
    
    // Validate date format
    if (!strtotime($dateFrom) || !strtotime($dateTo)) {
        sendError('Invalid date format');
    }

    // Build conditions
    $conditions = [];
    $params = [];

    if (!empty($dateFrom)) {
        $conditions[] = "DATE(date) >= ?";
        $params[] = $dateFrom;
    }

    if (!empty($dateTo)) {
        $conditions[] = "DATE(date) <= ?";
        $params[] = $dateTo;
    }

    // Get summary data
    $summaryQuery = "SELECT 
                    COUNT(*) as total_transactions,
                    SUM(total) as total_revenue,
                    SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as total_voids,
                    SUM(CASE WHEN status = 2 THEN total ELSE 0 END) as void_amount
                    FROM vwtransaction 
                    WHERE status IN (0, 2)";

    if (!empty($conditions)) {
        $summaryQuery .= " AND " . implode(" AND ", $conditions);
    }

    $summaryStmt = $conn->prepare($summaryQuery);
    if (!$summaryStmt->execute($params)) {
        sendError('Failed to execute summary query');
    }
    
    $summaryData = $summaryStmt->fetch(PDO::FETCH_ASSOC);
    
    // Handle case where no data is found
    if (!$summaryData) {
        $summaryData = [
            'total_transactions' => 0,
            'total_revenue' => 0,
            'total_voids' => 0,
            'void_amount' => 0
        ];
    }

    // Get payment method breakdown
    $paymentQuery = "SELECT 
                    pd.payment_method,
                    SUM(pd.amount) as total_amount,
                    COUNT(DISTINCT pd.transaction_id) as transaction_count
                    FROM payment_details pd
                    JOIN transactiontb t ON pd.transaction_id = t.transact_id
                    WHERE t.status = 0";

    $paymentConditions = [];
    $paymentParams = [];

    if (!empty($dateFrom)) {
        $paymentConditions[] = "DATE(t.date) >= ?";
        $paymentParams[] = $dateFrom;
    }

    if (!empty($dateTo)) {
        $paymentConditions[] = "DATE(t.date) <= ?";
        $paymentParams[] = $dateTo;
    }

    if (!empty($paymentConditions)) {
        $paymentQuery .= " AND " . implode(" AND ", $paymentConditions);
    }

    $paymentQuery .= " GROUP BY pd.payment_method";

    try {
        $paymentStmt = $conn->prepare($paymentQuery);
        $paymentStmt->execute($paymentParams);
        $paymentData = $paymentStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $paymentData = [];
    }

    // Get item sales data
    $itemSalesQuery = "SELECT 
                      t.`order` as order_data,
                      t.status
                      FROM transactiontb t
                      WHERE t.status IN (0, 2)";

    if (!empty($conditions)) {
        $itemSalesQuery .= " AND " . implode(" AND ", $conditions);
    }

    $itemSalesStmt = $conn->prepare($itemSalesQuery);
    if (!$itemSalesStmt->execute($params)) {
        sendError('Failed to execute item sales query');
    }
    
    $transactions = $itemSalesStmt->fetchAll(PDO::FETCH_ASSOC);

    $itemSalesData = [];
    $totalItemsSold = 0; // Initialize counter for total items sold
    
    foreach ($transactions as $transaction) {
        if (empty($transaction['order_data'])) {
            continue;
        }
        
        $orderData = json_decode($transaction['order_data'], true);
        
        // If JSON decode failed, try to fix common issues
        if ($orderData === null) {
            // Try to clean the JSON string
            $cleanedJson = trim($transaction['order_data']);
            $cleanedJson = stripslashes($cleanedJson);
            $orderData = json_decode($cleanedJson, true);
        }
        
        if (!is_array($orderData)) {
            continue;
        }
        
        foreach ($orderData as $item) {
            if (!is_array($item)) {
                continue;
            }
            
            $productName = $item['name'] ?? ($item['product_name'] ?? 'Unknown Product');
            $price = floatval($item['price'] ?? 0);
            $quantity = calculateQuantity($item);
            $isVoided = ($transaction['status'] == 2);
            
            if (!isset($itemSalesData[$productName])) {
                $itemSalesData[$productName] = [
                    'sales_count' => 0,
                    'total_sales' => 0,
                    'refunded_count' => 0,
                    'balance' => 0
                ];
            }
            
            $itemTotal = $price * $quantity;
            
            if ($isVoided) {
                $itemSalesData[$productName]['refunded_count'] += $quantity;
                // For voided items, don't add to sales count or totals
            } else {
                $itemSalesData[$productName]['sales_count'] += $quantity;
                $itemSalesData[$productName]['total_sales'] += $itemTotal;
                $itemSalesData[$productName]['balance'] += $itemTotal;
                
                // Add to total items sold counter (only for non-voided transactions)
                $totalItemsSold += $quantity;
            }
        }
    }

    // Convert to array for JSON response
    $itemSalesArray = [];
    foreach ($itemSalesData as $productName => $data) {
        $itemSalesArray[] = [
            'product_name' => $productName,
            'sales_count' => $data['sales_count'],
            'total_sales' => $data['total_sales'],
            'refunded_count' => $data['refunded_count'],
            'balance' => $data['balance']
        ];
    }

    // Calculate revenue
    $revenue = ($summaryData['total_revenue'] ?? 0) - ($summaryData['void_amount'] ?? 0);

    $result = [
        'success' => true,
        'dateFrom' => $dateFrom,
        'dateTo' => $dateTo,
        'summary' => [
            'total_transactions' => (int)($summaryData['total_transactions'] ?? 0), // Number of transactions
            'total_sales' => $totalItemsSold, // Total items sold (sum of all item quantities)
            'total_revenue' => (float)($summaryData['total_revenue'] ?? 0),
            'total_voids' => (int)($summaryData['total_voids'] ?? 0),
            'void_amount' => (float)($summaryData['void_amount'] ?? 0),
            'revenue' => (float)$revenue
        ],
        'payment_methods' => $paymentData, // Add payment methods data
        'item_sales' => $itemSalesArray
    ];

    echo json_encode($result);

} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage());
} catch (Exception $e) {
    sendError('General error: ' . $e->getMessage());
}
?>
<?php
require_once "db.php";

// Set headers first to ensure proper content type
header('Content-Type: application/json');

try {
    // Get the raw POST data
    $json = file_get_contents('php://input');
    
    // Check if we actually received data
    if (empty($json)) {
        throw new Exception("No data received");
    }

    // Decode the JSON
    $data = json_decode($json, true);
    
    // Validate the JSON data
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON data: " . json_last_error_msg());
    }

    // Validate required fields
    if (!isset($data['order']) || !isset($data['total']) || !isset($data['customerName']) || !isset($data['transactionID']) || !isset($data['employee_id'])) {
        throw new Exception("Missing required fields");
    }

    // Set timezone to Asia/Manila
    date_default_timezone_set('Asia/Manila');
    
    // Process and enhance order data with vatable status and category
    $enhancedOrder = [];
    foreach ($data['order'] as $item) {
        $enhancedItem = [
            'product_id' => $item['product_id'] ?? '',
            'size_id' => $item['size_id'] ?? 'na',
            'product_name' => $item['product_name'] ?? 'Unknown Product',
            'size' => $item['size'] ?? 'N/A',
            'quantity' => $item['quantity'] ?? 1,
            'price' => $item['price'] ?? 0,
            'vatable' => $item['vatable'] ?? 'vat', // Add vatable status, default to 'vat'
            'category' => $item['category'] ?? 'Unknown' // Add category, default to 'Unknown'
        ];
        $enhancedOrder[] = $enhancedItem;
    }

    // Prepare the SQL statement - ADDED created_at field
    $query = "INSERT INTO transactiontb 
              (transactionID, `order`, total, paymentMethod, amountReceived, `change`, `time`, `date`, status, customerName, employee_id, discountType, discountAmount, created_at) 
              VALUES (:transactionID, :order, :total, 'hold', 0, 0, :time, :date, 1, :customerName, :employee_id, :discountType, :discountAmount, NOW())";
    
    $stmt = $conn->prepare($query);
    
    // Ensure order is properly JSON encoded
    $orderJson = json_encode($enhancedOrder);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Failed to encode order data: " . json_last_error_msg());
    }
    
    // Bind parameters
    $stmt->bindParam(':transactionID', $data['transactionID']);
    $stmt->bindParam(':order', $orderJson);
    $stmt->bindParam(':total', $data['total']);
    $stmt->bindParam(':employee_id', $data['employee_id']);
    
    // Add discount information if available
    $discountType = $data['discountType'] ?? 'none';
    $discountAmount = $data['discountAmount'] ?? 0;
    $stmt->bindParam(':discountType', $discountType);
    $stmt->bindParam(':discountAmount', $discountAmount);
    
    // Add current time and date
    $currentTime = date('H:i:s');
    $currentDate = date('Y-m-d');
    $stmt->bindParam(':time', $currentTime);
    $stmt->bindParam(':date', $currentDate);
    $stmt->bindParam(':customerName', $data['customerName']);
    
    // Execute the statement
    if ($stmt->execute()) {
        $response = [
            'success' => true,
            'message' => 'Order held successfully',
            'transactionID' => $data['transactionID'],
            'order_id' => $conn->lastInsertId()
        ];
        echo json_encode($response);
    } else {
        $errorInfo = $stmt->errorInfo();
        throw new Exception("Database error: " . $errorInfo[2]);
    }
} catch (Exception $e) {
    // Log the error for debugging
    error_log("Hold Order Error: " . $e->getMessage());
    
    // Return a proper JSON error response
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    exit;
}
?>
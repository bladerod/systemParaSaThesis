<?php
// Add these at the very top to prevent any output before JSON
ob_start();
error_reporting(0); // Turn off error reporting to prevent HTML in JSON
ini_set('display_errors', 0);

require_once 'function.php';

// Set JSON header first
header('Content-Type: application/json');

try {
    if (isset($_POST['order_id'])) {
        $order_id = $_POST['order_id'];
        
        // Get order details
        $order = getPurchaseOrderDetails($order_id);
        
        if (!$order) {
            throw new Exception('Order not found');
        }
        
        // Get order items
        $items = getPurchaseOrderItems($order_id);
        
        $order_items = [];
        $items_total = 0;
        
        while ($item = $items->fetch()) {
            $remaining = $item['quantity'] - $item['received_quantity'];
            $items_total += $item['total_price'];
            
            $order_items[] = [
                'id' => $item['id'],
                'ingredient_name' => htmlspecialchars($item['ingredient_name']),
                'quantity' => (float)$item['quantity'],
                'volume_per_unit' => (float)($item['volume_per_unit']),
                'unit' => $item['unit'],
                'unit_price' => (float)$item['unit_price'],
                'total_price' => (float)$item['total_price'],
                'received_quantity' => (float)$item['received_quantity']
            ];
        }
        
        $response = [
            'success' => true,
            'order' => [
                'order_number' => 'PO-' . str_pad($order_id, 4, '0', STR_PAD_LEFT),
                'supplier_name' => htmlspecialchars($order['supplier_name']),
                'order_date' => date('M j, Y', strtotime($order['order_date'])),
                'expected_delivery' => $order['expected_delivery'] ? date('M j, Y', strtotime($order['expected_delivery'])) : 'N/A',
                'status' => ucfirst($order['status']),
                'status_raw' => $order['status'],
                'total_amount' => number_format($order['total_amount'], 2),
                'created_by' => htmlspecialchars($order['fname'] . ' ' . $order['lname']),
                'notes' => $order['notes']
            ],
            'items' => $order_items,
            'items_total' => number_format($items_total, 2)
        ];
        
        echo json_encode($response);
        exit();
    } else {
        throw new Exception('Order ID not provided');
    }
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
    
    echo json_encode($response);
    exit();
}

?>
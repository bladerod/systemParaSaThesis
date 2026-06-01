<?php
require_once 'function.php';

if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    
    // Get order details first to verify it exists
    $order = getPurchaseOrderDetails($order_id);
    
    if (!$order) {
        $response = [
            'success' => false,
            'message' => 'Order not found'
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    
    // Get order items with current stock information
    $items = getPurchaseOrderItemsWithStock($order_id);
    
    $order_items = [];
    
    while ($item = $items->fetch()) {
        $remaining = $item['quantity'] - $item['received_quantity'];
        
        // Calculate total volume for this item (quantity * volume_per_unit)
        $total_volume = $item['quantity'] * $item['volume_per_unit'];
        
        $order_items[] = [
            'id' => $item['id'],
            'ingredient_id' => $item['ingredient_id'],
            'ingredient_name' => htmlspecialchars($item['ingredient_name']),
            'quantity' => (float)$item['quantity'],
            'unit' => $item['unit_name'],
            'volume_per_unit' => (float)$item['volume_per_unit'],
            'total_volume' => (float)$total_volume,
            'received_quantity' => (float)$item['received_quantity'],
            'remaining' => $remaining,
            'current_stock' => (float)$item['current_stock']
        ];
    }
    
    $response = [
        'success' => true,
        'order' => [
            'order_number' => 'PO-' . str_pad($order_id, 4, '0', STR_PAD_LEFT),
            'supplier_name' => htmlspecialchars($order['supplier_name'])
        ],
        'items' => $order_items
    ];
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
} else {
    $response = [
        'success' => false,
        'message' => 'Order ID not provided'
    ];
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Updated function to get purchase order items with current stock
function getPurchaseOrderItemsWithStock($order_id) {
    global $conn;
    $query = "SELECT poi.*, i.name as ingredient_name, i.current_stock, iu.unit_name, 
                     poi.volume_per_unit, poi.is_bundle_item, poi.bundle_size,
                     (poi.quantity * poi.volume_per_unit) as calculated_total_volume
              FROM purchase_order_items poi 
              JOIN ingredients i ON poi.ingredient_id = i.id 
              JOIN ingredient_units iu ON i.unit = iu.id
              WHERE poi.purchase_order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$order_id]);
    return $stmt;
}
?>
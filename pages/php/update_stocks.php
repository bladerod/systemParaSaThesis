<?php
session_start();
require_once "db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $quantity = $_POST['quantity'] ?? null;
    
    if (!$product_id || !$action || !$quantity || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
        exit;
    }
    
    // Get current stock
    $query = "SELECT stock FROM product WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$product_id]);
    $current_stock = $stmt->fetchColumn();
    
    // Calculate new stock
    if ($action === 'add') {
        $new_stock = $current_stock + $quantity;
    } elseif ($action === 'subtract') {
        $new_stock = $current_stock - $quantity;
        if ($new_stock < 0) $new_stock = 0;
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit;
    }
    
    // Update stock
    $query = "UPDATE product SET stock = ? WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $result = $stmt->execute([$new_stock, $product_id]);
    
    // Log the inventory change
    if ($result) {
        $employee_id = $_SESSION['employee_id'];
        $action_type = $action === 'add' ? 'add' : 'deduct';
        
        $query = "INSERT INTO inventory_logs (product_id, employee_id, action_type, quantity_change, previous_quantity, new_quantity, log_date) 
                  VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->execute([$product_id, $employee_id, $action_type, $quantity, $current_stock, $new_stock]);
    }
    
    echo json_encode(['success' => $result, 'message' => $result ? 'Stock updated' : 'Update failed']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
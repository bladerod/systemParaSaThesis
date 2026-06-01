<?php
session_start();
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $product_id = (int)$_POST['product_id'];
        $cost = (float)$_POST['cost'];
        
        $query = "UPDATE product SET calculated_cost = ? WHERE product_id = ?";
        $stmt = $conn->prepare($query);
        $result = $stmt->execute([$cost, $product_id]);
        
        if ($result) {
            // Update product stock based on ingredient availability
            updateProductStockFromIngredients($product_id);
            
            echo json_encode([
                'success' => true,
                'message' => 'Product cost updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update product cost');
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>
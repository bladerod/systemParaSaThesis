<?php
require_once "db.php";

if(isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    
    $query = "SELECT stock FROM product WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$product_id]);
    $stock = $stmt->fetchColumn();
    
    if($stock !== false) {
        echo json_encode(['success' => true, 'stock' => $stock]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Product ID not provided']);
}
?>
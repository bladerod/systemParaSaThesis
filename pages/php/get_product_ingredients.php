<?php
require_once "db.php";
require_once "function.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $ingredients = getProductIngredients($product_id);
    
    echo json_encode([
        'success' => true,
        'ingredients' => $ingredients
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
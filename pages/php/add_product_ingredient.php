<?php
require_once 'db.php';
require_once 'function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_POST['product_id'], $_POST['ingredient_id'], $_POST['quantity'])) {
    
    $product_id = $_POST['product_id'];
    $ingredient_id = $_POST['ingredient_id'];
    $quantity = $_POST['quantity'];
    
    $result = addProductIngredient($product_id, $ingredient_id, $quantity);
    
    echo json_encode($result);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
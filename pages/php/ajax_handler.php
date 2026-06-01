<?php
session_start();
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'get_product_ingredients':
            if (!isset($_GET['product_id'])) {
                throw new Exception('Product ID is required');
            }
            
            $product_id = (int)$_GET['product_id'];
            $ingredients = getProductIngredients($product_id);
            
            echo json_encode([
                'success' => true,
                'ingredients' => $ingredients
            ]);
            break;
            
        case 'get_all_ingredients':
            $result = getAllIngredients();
            $ingredients = [];
            while ($ingredient = $result->fetch(PDO::FETCH_ASSOC)) {
                $ingredients[] = $ingredient;
            }
            
            echo json_encode([
                'success' => true,
                'ingredients' => $ingredients
            ]);
            break;
        case 'add_product_ingredient_detailed':
            if (!isset($_POST['product_id']) || !isset($_POST['ingredient_id']) || !isset($_POST['quantity'])) {
                throw new Exception('All required fields are missing');
            }
            
            $product_id = (int)$_POST['product_id'];
            $ingredient_id = (int)$_POST['ingredient_id'];
            $quantity = (float)$_POST['quantity'];
            $preparation_instructions = $_POST['preparation_instructions'] ?? '';
            $step_description = $_POST['step_description'] ?? '';
            
            $result = addProductIngredient($product_id, $ingredient_id, $quantity);
            echo json_encode($result);
            break;   
        case 'remove_product_ingredient':
            if (!isset($_POST['id'])) {
                throw new Exception('Ingredient ID is required');
            }
            
            $id = (int)$_POST['id'];
            $result = removeProductIngredient($id);
            echo json_encode($result);
            break;
        case 'add_product_ingredient':
            if (!isset($_POST['product_id']) || !isset($_POST['ingredient_id']) || !isset($_POST['quantity'])) {
                throw new Exception('All required fields are missing');
            }
            
            $product_id = (int)$_POST['product_id'];
            $ingredient_id = (int)$_POST['ingredient_id'];
            $quantity = (float)$_POST['quantity'];
            
            $result = addProductIngredient($product_id, $ingredient_id, $quantity);
            
            if ($result['success']) {
                // Update product cost and stock after adding ingredient
                updateProductStockAndCost($product_id);
            }
            
            echo json_encode($result);
            break;
        case 'get_ingredient_stock':
            if (!isset($_GET['ingredient_id'])) {
                throw new Exception('Ingredient ID is required');
            }
            
            $ingredient_id = (int)$_GET['ingredient_id'];
            
            // Get available stock (total_volume from ingredients table)
            $query = "SELECT total_volume as available_stock FROM ingredients WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$ingredient_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'available_stock' => (float)($result['available_stock'] ?? 0)
            ]);
            break;
        case 'check_can_make':
            if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
                throw new Exception('Product ID and quantity are required');
            }
            
            $product_id = (int)$_POST['product_id'];
            $quantity = (int)$_POST['quantity'];
            $check = canMakeProduct($product_id, $quantity);
            
            if ($check['can_make']) {
                echo json_encode(['success' => true, 'can_make' => true]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => "Insufficient ingredients. Available: {$check['available']}, Required: {$check['required']}"
                ]);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
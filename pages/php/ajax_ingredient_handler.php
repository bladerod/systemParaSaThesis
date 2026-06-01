<?php
session_start();
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'quick_adjust_ingredient':
            if (!isset($_POST['ingredient_id']) || !isset($_POST['quantity']) || !isset($_POST['action'])) {
                throw new Exception('Missing required fields');
            }
            
            $ingredient_id = (int)$_POST['ingredient_id'];
            $quantity = (float)$_POST['quantity'];
            $adjustment_action = $_POST['action'];
            $reason = $_POST['reason'] ?? 'Quick adjustment';
            
            if ($quantity <= 0) {
                throw new Exception('Quantity must be greater than 0');
            }
            
            $result = updateIngredientStock($ingredient_id, $quantity, $adjustment_action, $reason);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Ingredient stock updated successfully'
                ]);
            } else {
                throw new Exception('Failed to update ingredient stock');
            }
            break;
            
        case 'get_ingredient_details':
            if (!isset($_POST['ingredient_id'])) {
                throw new Exception('Ingredient ID is required');
            }
            
            $ingredient_id = (int)$_POST['ingredient_id'];
            $query = "SELECT * FROM vwingredient WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$ingredient_id]);
            $ingredient = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($ingredient) {
                echo json_encode([
                    'success' => true,
                    'ingredient' => $ingredient
                ]);
            } else {
                throw new Exception('Ingredient not found');
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
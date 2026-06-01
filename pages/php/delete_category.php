<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_id'])) {
    $categoryId = $_POST['category_id'];
    
    try {
        // Check if category is being used by any products
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM product WHERE category_id = ?");
        $checkStmt->execute([$categoryId]);
        $productCount = $checkStmt->fetchColumn();
        
        if ($productCount > 0) {
            echo json_encode(['success' => false, 'message' => 'Cannot delete category. It is being used by products.']);
            exit;
        }
        
        // Check if category is being used by any subcategories
        $checkSubStmt = $conn->prepare("SELECT COUNT(*) FROM subcat_tb WHERE cat_id = ?");
        $checkSubStmt->execute([$categoryId]);
        $subcategoryCount = $checkSubStmt->fetchColumn();
        
        if ($subcategoryCount > 0) {
            echo json_encode(['success' => false, 'message' => 'Cannot delete category. It has subcategories.']);
            exit;
        }
        
        // Delete the category
        $stmt = $conn->prepare("DELETE FROM category WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        
        echo json_encode(['success' => true, 'message' => 'Category deleted successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error deleting category: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_id'], $_POST['category_name'])) {
    $categoryId = $_POST['category_id'];
    $categoryName = trim($_POST['category_name']);
    
    try {
        $stmt = $conn->prepare("UPDATE category SET category = ? WHERE category_id = ?");
        $stmt->execute([$categoryName, $categoryId]);
        
        echo json_encode(['success' => true, 'message' => 'Category updated successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error updating category: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
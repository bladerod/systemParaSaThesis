<?php
session_start();
require_once "db.php";

if(isset($_GET['delete']) && $_GET['delete'] == 'true' && isset($_GET['product_id'])) {
    try {
        // Find the actual product ID from the MD5 hash
        $allProducts = $conn->query("SELECT product_id FROM product")->fetchAll(PDO::FETCH_ASSOC);
        $actualId = null;
        
        foreach($allProducts as $product) {
            if(md5($product['product_id']) === $_GET['product_id']) {
                $actualId = $product['product_id'];
                break;
            }
        }
        
        if($actualId) {
            // Soft delete the product (set isDeleted = 1)
            $query = "UPDATE product SET isDeleted = 1 WHERE product_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$actualId]);
            
            $_SESSION['success_message'] = "Product deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Product not found!";
        }
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }
    
    header("Location: ../product.php");
    exit();
}
?>
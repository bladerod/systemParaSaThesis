<?php 
include "db.php";

try {
    if(isset($_GET['product_id']) && isset($_GET['delete'])) {
        // Get all products to find the one with matching MD5 hash
        $allProducts = $conn->query("SELECT * FROM product")->fetchAll(PDO::FETCH_ASSOC);
        
        $actualId = null;
        foreach($allProducts as $product) {
            if(md5($product['product_id']) === $_GET['product_id']) {
                $actualId = $product['product_id'];
                break;
            }
        }
        
        if($actualId) {
            $query = "DELETE FROM `product` WHERE product_id = ?";
            $result = $conn->prepare($query);
            $result->execute([$actualId]);
            
            header("location:../product.php?delete_success=1");
            exit();
        } else {
            header("location:../product.php?error=product_not_found");
            exit();
        }
    } else {
        header("location:../product.php?error=invalid_request");
        exit();
    }
} catch (PDOException $th) {
    error_log("Delete Error: " . $th->getMessage());
    header("location:../product.php?error=database_error");
    exit();
}
?>
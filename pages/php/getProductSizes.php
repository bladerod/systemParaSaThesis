<?php
require_once "db.php";
require_once "function.php";

$prodName = isset($_GET['prodName']) ? trim($_GET['prodName']) : '';
$subcatId = isset($_GET['subcat_id']) ? intval($_GET['subcat_id']) : 0;

if (!empty($prodName) && $subcatId > 0) {
    try {
        $query = "SELECT 
                    p.product_id,
                    p.prodName,
                    s.size_id, 
                    s.sizes, 
                    p.price
                FROM product p
                JOIN sizes s ON p.size_id = s.size_id
                WHERE p.prodName = ? AND p.subcat_id = ?
                ORDER BY s.size_id";
        
        $stmt = $conn->prepare($query);
        $stmt->execute([$prodName, $subcatId]);
        $sizes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode($sizes);
    } catch (PDOException $th) {
        error_log("Error getting product sizes: " . $th->getMessage());
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
?>
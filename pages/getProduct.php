<?php
include 'php/db.php';
require_once 'php/function.php';

function getProductSizes1($productName, $subcatId) {
    global $conn;
    $query = "SELECT p.product_id, p.size_id, s.sizes, p.price 
              FROM product p 
              JOIN sizes s ON p.size_id = s.size_id 
              WHERE p.prodName = ? AND p.subcat_id = ? AND p.isActive = 1 
              ORDER BY p.size_id";
    $stmt = $conn->prepare($query);
    $stmt->execute([$productName, $subcatId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductCategory($productId) {
    global $conn;
    $query = "SELECT c.category 
              FROM product p
              JOIN subcat_tb sc ON p.subcat_id = sc.subcat_id
              JOIN category c ON sc.cat_id = c.category_id
              WHERE p.product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$productId]);
    return $stmt->fetchColumn();
}

function getProductImagePath($imagePath) {
    $defaultImage = '../assets/img/No_Image_Available.jpg';
    
    if (empty($imagePath)) {
        return $defaultImage;
    }
    
    // Check if the image exists in the uploads directory
    $fullPath = '../pages/uploads/products/' . $imagePath;
    if (file_exists($fullPath)) {
        return $fullPath;
    }
    
    return $defaultImage;
}

$subcat_id = $_GET['subcat_id'] ?? null;
$distinct = isset($_GET['distinct']);

if ($subcat_id) {
    // Get distinct products with their first image path, product_id, and vatable status
    $query = "SELECT DISTINCT p.product_id, p.prodName, p.image_path, p.status, v.vatable 
              FROM product p
              JOIN vwproduct v ON p.product_id = v.product_id
              WHERE p.subcat_id = ? AND p.isActive = 1 AND p.status = 1
              GROUP BY p.prodName
              ORDER BY p.product_id ASC";
    
    $result = $conn->prepare($query);
    $result->execute([$subcat_id]);
    $products = $result->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $product) {
        $sizes = getProductSizes1($product['prodName'], $subcat_id);
        $imagePath = getProductImagePath($product['image_path']);
        $category = getProductCategory($product['product_id']);
        // Calculate dynamic stock
        $dynamicStock = getProductStockFromIngredients($product['product_id']);
        
        $validSizes = $sizes;
        $productId = $product['product_id'];
        
        echo '<div class="product-card" 
                 data-product-id="'.htmlspecialchars($productId).'" 
                 data-category="'.htmlspecialchars($category).'" 
                 data-vatable="'.htmlspecialchars($product['vatable']).'" 
                 data-stock="'.htmlspecialchars($dynamicStock).'">'; // Added data-vatable and data-stock
        
        echo '<div class="product-content-wrapper" style="margin-bottom: 0;">
                <div class="product-image" style="margin-left: 40px;">
                    <img src="'.$imagePath.'" alt="'.htmlspecialchars($product['prodName']).'" style="width: 100px; height: 13vh; border-radius: 8px; object-fit: cover;">
                </div>
                
                <div class="product-content" style="margin-bottom: 0;">';
                    
        if (!empty($validSizes)) {
            $first = true;
            foreach ($validSizes as $size) {
                $activeClass = $first ? 'active' : '';
                if ($first) {
                    $activePrice = $size['price'];
                    $first = false;
                }
                
                echo '<div class="size-option '.$activeClass.'" 
                        data-size-id="'.htmlspecialchars($size['size_id']).'"
                        data-price="'.htmlspecialchars($size['price']).'" 
                        style="padding: 0px; font-size: 15px; visibility: collapse;" >
                        '.htmlspecialchars($size['sizes']).'
                    </div>';
            }
        }
        
        echo '</div>
            </div>
            
            <div class="row mt-3">
                <div class="row col-lg-10">
                    <h2 class="product-name" style="display: none;">'.htmlspecialchars($product['prodName']).'</h2>
                    <h4 class="trimmed-name" style="font-size: 1.2rem; font-weight: 600;">'.(strlen($product['prodName']) > 8 ? substr(htmlspecialchars($product['prodName']), 0, 10).'...' : htmlspecialchars($product['prodName'])).'</h4>
                    <div class="price-display">
                        <span class="current-price">₱'.number_format($activePrice ?? $validSizes[0]['price'], 2).'</span>
                    </div>
                </div>
                <div class="row col-lg-2" style="width: 35%;">
                    <button class="add-to-cart"><i class="fa fa-plus" aria-hidden="true" style="font-size: 20px; transform: translateY(10%);"></i></button>   
                </div>
            </div>
        </div>';
    }
} else {
    echo '<p>No subcategory selected</p>';
}
?>
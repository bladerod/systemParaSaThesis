
<?php

include 'php/db.php';

$term = isset($_GET['term']) ? trim($_GET['term']) : '';

function getProductSizes($productName, $subcatId) {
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

function getProductSubcategory($productId) {
    global $conn;
    $query = "SELECT sc.subName 
              FROM product p
              JOIN subcat_tb sc ON p.subcat_id = sc.subcat_id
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
try {
    $query = "SELECT DISTINCT p.product_id, p.prodName, p.image_path, p.subcat_id,
              sc.subName
              FROM product p
              JOIN subcat_tb sc ON p.subcat_id = sc.subcat_id
              WHERE p.isActive = 1
              AND (p.prodName LIKE :term OR sc.subName LIKE :term) AND p.status=1
              ORDER BY sc.subName, p.prodName";
    
    $result = $conn->prepare($query);
    $result->execute([':term' => "%$term%"]);
    $products = $result->fetchAll(PDO::FETCH_ASSOC);

    if (empty($products)) {
        echo '<div class="col-12 text-center py-5">
                <h4 style=" transform: translate(150%, 150%);">No products found matching your search.</h4>
              </div>';
        exit;
    }

    // Group products by subcategory
    $groupedProducts = [];
    foreach ($products as $product) {
        $subcategory = $product['subName'];
        
        $content=substr(nl2br($product['prodName']),0,11);
        if (!isset($groupedProducts[$subcategory])) {
            $groupedProducts[$subcategory] = [];
        }
        
        // Avoid duplicates by product name
        if (!isset($groupedProducts[$subcategory][$product['prodName']])) {
            $groupedProducts[$subcategory][$product['prodName']] = $product;
        }
    }

    foreach ($groupedProducts as $subcategory => $subcategoryProducts) {
        echo '<div class="subcategory-section mb-4">
                <h4 class="subcategory-title mb-3">'.htmlspecialchars($subcategory).'</h4>
                <div class="row">';
        
        foreach ($subcategoryProducts as $productName => $product) {
            $sizes = getProductSizes($product['prodName'], $product['subcat_id']);
            $imagePath = getProductImagePath($product['image_path']);
            $subcategory = getProductSubcategory($product['product_id']);
            
            $validSizes = $sizes;
            $productId = $validSizes[0]['product_id'] ?? $product['product_id'];
            
            echo '<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4" style="width: 250px;">
                    <div class="product-card" 
                         data-product-id="'.htmlspecialchars($productId).'" 
                         data-subcategory="'.htmlspecialchars($subcategory).'">';
                
                echo '<div class="product-content-wrapper" style="margin-bottom: 0; ">
                        <div class="product-image" style="margin-left: 40px;">
                            <img src="'.$imagePath.'"
                                 alt="'.htmlspecialchars($product['prodName']).'" 
                                 style="width: 100px; height: 13vh; border-radius: 8px; object-fit: cover;">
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
                            style="padding: 0px; font-size: 15px; visibility: collapse;">
                            '.htmlspecialchars($size['sizes']).'
                        </div>';
                    }
                }
                
                echo '</div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="row col-lg-10">
                            <h2 class="product-name" style="display: none;">'.htmlspecialchars($product['prodName']).'</h2>
                            <h4 class="trimmed-name" style="font-size: 1.2rem; font-weight: 600;">'.(strlen($product['prodName']) > 8 ? substr($product['prodName'], 0, 10).'...' : $product['prodName']).'</h4>
                            <div class="price-display">
                                <span class="current-price">₱'.number_format($activePrice ?? $validSizes[0]['price'], 2).'</span>
                            </div>
                        </div>
                        <div class="row col-lg-2" style="width: 35%;">
                            <button class="add-to-cart"><i class="fa fa-plus" aria-hidden="true" style="font-size: 20px; transform: translateY(10%);"></i></button>   
                        </div>
                    </div>
                </div>
            </div>';
        }
        
        echo '</div></div>';
    }
} catch (PDOException $e) {
    echo '<div class="col-12 text-center py-5">
            <p class="text-danger">Error searching products: ' . $e->getMessage() . '</p>
          </div>';
}
?>
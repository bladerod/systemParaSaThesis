<?php
include 'db.php';

function updateProduct() {
    global $conn;
    try {
        if(isset($_POST['update_product'])) {
            if (!isset($_POST['product_id'])) {
                throw new Exception("Product ID is missing.");
            }

            // Get all products to find the one with matching MD5 hash
            $allProducts = $conn->query("SELECT * FROM product")->fetchAll(PDO::FETCH_ASSOC);
            
            $actualId = null;
            foreach($allProducts as $product) {
                if(md5($product['product_id']) === $_POST['product_id']) {
                    $actualId = $product['product_id'];
                    break;
                }
            }
            
            if(!$actualId) {
                throw new Exception("Product not found.");
            }

            $categoryId = $_POST['category_id'];
            $subcatId = $_POST['subcat_id'];
            $prodName = isset($_POST['prodName']) ? ucfirst(removeSpecialChars(trim($_POST['prodName']))) : '';
            $sizeId = $_POST['size_id'];
            $price = $_POST['price'];
            $vatable = $_POST['vatable'];
            $status = $_POST['status'];
            $imagePath = null;

            // Handle file upload
            if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                $allowedTypes = ['image/jpeg', 'image/png'];
                $fileType = $_FILES['product_image']['type'];
                
                $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/systemParaSaThesis/pages/uploads/products/';
                
                if(in_array($fileType, $allowedTypes)) {
                    if(!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    $extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
                    $filename = uniqid() . '.' . $extension;
                    $destination = $uploadDir . $filename;
                    
                    if(move_uploaded_file($_FILES['product_image']['tmp_name'], $destination)) {
                        $imagePath = $filename;
                        
                        // Delete old image if it exists
                        $query = "SELECT image_path FROM product WHERE product_id = ?";
                        $stmt = $conn->prepare($query);
                        $stmt->execute([$actualId]);
                        $oldImage = $stmt->fetchColumn();
                        
                        if($oldImage && file_exists($uploadDir . $oldImage)) {
                            unlink($uploadDir . $oldImage);
                        }
                    }
                }
            }

            $query = "UPDATE product SET 
                        category_id = ?, 
                        subcat_id = ?, 
                        prodName = ?, 
                        size_id = ?, 
                        price = ?,
                        vatable = ?,
                        status = ?, 
                        image_path = COALESCE(?, image_path)
                        WHERE product_id = ?";
            
            $data = [$categoryId, $subcatId, $prodName, $sizeId, $price, $vatable, $status, $imagePath, $actualId];
            
            $result = $conn->prepare($query);
            $success = $result->execute($data);
            
            if($success) {
                $_SESSION['update_success'] = true;
                header("Location: product.php");
                exit();
            } else {
                $errorInfo = $result->errorInfo();
                throw new Exception("Update failed: " . $errorInfo[2]);
            }
        }
    } catch (PDOException $th) {
        error_log("Database error in update: " . $th->getMessage());
        $_SESSION['update_error'] = "Database error: " . $th->getMessage();
        header("Location: product.php?error=database_error");
        exit();
    } catch (Exception $e) {
        error_log("Error in update: " . $e->getMessage());
        $_SESSION['update_error'] = "Error: " . $e->getMessage();
        header("Location: product.php?error=update_failed");
        exit();
    }
}
?>
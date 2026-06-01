<?php
session_start(); // Add this at the top
include "db.php";

function removeSpecialChars($string) {
    return preg_replace('/[^a-zA-Z0-9\s\-\.]/', '', $string);
}

if(isset($_POST['prodName'])){
    $category_id = $_POST['category_id'];
    $subcat_id = $_POST['subcat_id'];
    $prodName = isset($_POST['prodName']) ? ucfirst(removeSpecialChars(trim($_POST['prodName']))) : '';
    $price = $_POST['price'];
    $size_id = $_POST['size_id'];
    $vatable = $_POST['vatable']; // Add this line
    $status = $_POST['status']; // Add this line
    $imagePath = null;

    // Handle image upload
    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png'];
        $fileType = $_FILES['product_image']['type'];
        
        // Use absolute path
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/systemParaSaThesis/pages/uploads/products/';
        
        error_log("Upload directory: " . $uploadDir);
        
        if(in_array($fileType, $allowedTypes)) {
            if(!is_dir($uploadDir)) {
                if(!mkdir($uploadDir, 0755, true)) {
                    error_log("Failed to create directory: " . print_r(error_get_last(), true));
                    $_SESSION['error_message'] = "Failed to create upload directory. Please contact administrator.";
                    header("Location: ../product.php");
                    exit();
                }
            }
            
            $extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('prod_') . '.' . $extension;
            $destination = $uploadDir . $filename;
            
            if(move_uploaded_file($_FILES['product_image']['tmp_name'], $destination)) {
                // Store relative path for web access
                $imagePath = $filename;
            } else {
                error_log("File move failed: " . print_r(error_get_last(), true));
                $_SESSION['error_message'] = "Failed to upload image. Please try again.";
                header("Location: ../product.php");
                exit();
            }
        }
    }

    try {
        // Update query to include vatable and status
        $query = "INSERT INTO product (category_id, subcat_id, prodName, price, size_id, vatable, status, image_path) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $data = array($category_id, $subcat_id, $prodName, $price, $size_id, $vatable, $status, $imagePath);
        $result = $conn->prepare($query);
        $result->execute($data);
        
        $_SESSION['success_message'] = "Product added successfully!";
        header("Location: ../product.php");
        exit();
    } catch (PDOException $th) {
        $_SESSION['error_message'] = "Error: " . $th->getMessage();
        header("Location: ../product.php");
        exit();
    }
}
?>
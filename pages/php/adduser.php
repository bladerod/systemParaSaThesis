<?php
include "db.php";

function removeSpecialChars($string) {
    return preg_replace('/[^a-zA-Z0-9\s\-\.]/', '', $string);
}

if(isset($_POST['fname'])){
    // Remove password confirmation validation since we're auto-generating
    // if ($_POST['pword'] !== $_POST['confirm_pword']) {
    //     header('Location: ../user?error=password_mismatch');
    //     exit();
    // }
    
    $firstname = isset($_POST['fname']) ? ucfirst(removeSpecialChars(trim($_POST['fname']))) : '';
    $lastname = isset($_POST['lname']) ? ucfirst(removeSpecialChars(trim($_POST['lname']))) : '';
    $birthdate = isset($_POST['date']) ? trim($_POST['date']) : ''; 
    $phone_number = isset($_POST['phoneNumber']) ? trim($_POST['phoneNumber']) : '';
    $username = isset($_POST['txtUsername']) ? trim($_POST['txtUsername']) : '';
    $password = sha1($firstname . $birthdate); 
    $role = isset($_POST['role']) ? $_POST['role'] : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 1; 
    $imagePath = null;

    // Rest of the validation code remains the same...
    try {
        // Check if username already exists
        $checkUsername = $conn->prepare("SELECT COUNT(*) as count FROM employee WHERE user_name = ? AND isActive = 1");
        $checkUsername->execute([$username]);
        $usernameExists = $checkUsername->fetch(PDO::FETCH_ASSOC)['count'] > 0;
        
        if ($usernameExists) {
            header('Location: ../user?error=username_taken');
            exit();
        }

        // Check if phone number already exists
        if (!empty($phone_number)) {
            $checkPhone = $conn->prepare("SELECT COUNT(*) as count FROM employee WHERE phone_number = ? AND isActive = 1");
            $checkPhone->execute([$phone_number]);
            $phoneExists = $checkPhone->fetch(PDO::FETCH_ASSOC)['count'] > 0;
            
            if ($phoneExists) {
                header('Location: ../user?error=phone_taken');
                exit();
            }
        }

        // Check if employee with same first name and last name exists (optional)
        $checkName = $conn->prepare("SELECT COUNT(*) as count FROM employee WHERE fname = ? AND lname = ? AND isActive = 1");
        $checkName->execute([$firstname, $lastname]);
        $nameExists = $checkName->fetch(PDO::FETCH_ASSOC)['count'] > 0;
        
        if ($nameExists) {
            header('Location: ../user?error=name_exists');
            exit();
        }

    } catch (PDOException $e) {
        error_log("Validation error: " . $e->getMessage());
        header('Location: ../user?error=validation_error');
        exit();
    }

    // Handle image upload (existing code remains the same)...
    if(isset($_FILES['employee_image']) && $_FILES['employee_image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $fileType = $_FILES['employee_image']['type'];
        
        // Use absolute path
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/systemParaSaThesis/pages/uploads/employees/';
        
        // Debug output (remove after testing)
        error_log("Upload directory: " . $uploadDir);
        
        if(in_array($fileType, $allowedTypes)) {
            if(!is_dir($uploadDir)) {
                if(!mkdir($uploadDir, 0755, true)) {
                    error_log("Failed to create directory: " . print_r(error_get_last(), true));
                    die("Failed to create upload directory. Please contact administrator.");
                }
            }
            
            // Validate file size (max 2MB)
            if ($_FILES['employee_image']['size'] > 2097152) {
                header('Location: ../user?error=file_too_large');
                exit();
            }
            
            $extension = pathinfo($_FILES['employee_image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $destination = $uploadDir . $filename;
            
            if(move_uploaded_file($_FILES['employee_image']['tmp_name'], $destination)) {
                // Store relative path for web access
                $imagePath = $filename;
            } else {
                error_log("File move failed: " . print_r(error_get_last(), true));
                // Continue without image - don't fail the entire process
            }
        } else {
            // Invalid file type, but continue without image
            error_log("Invalid file type: " . $fileType);
        }
    }

    try {
        $query = "INSERT INTO employee (fname, lname, birthdate, phone_number, user_name, pass_word, roleID, image_path, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $data = array($firstname, $lastname, $birthdate, $phone_number, $username, $password, $role, $imagePath, $status);
        $result = $conn->prepare($query);
        $result->execute($data);
        
        // Success - redirect with success message
        header('Location: ../user?success=1');
        exit();
        
    } catch (PDOException $th) {
        error_log("Database error: " . $th->getMessage());
        
        // Handle specific database errors
        if ($th->getCode() == 23000) { // Integrity constraint violation
            header('Location: ../user?error=duplicate_entry');
        } else {
            header('Location: ../user?error=database_error');
        }
        exit();
    }
} else {
    // No form data submitted
    header('Location: ../user?error=no_data');
    exit();
}
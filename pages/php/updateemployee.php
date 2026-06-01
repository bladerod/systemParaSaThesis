<?php
include 'db.php';

function showEmployeeData($employee_id = null){
    global $conn;
    try {
        // Use the provided employee_id or get from URL
        $id = $employee_id ? $employee_id : (isset($_GET['employee_id']) ? $_GET['employee_id'] : null);
        
        if (!$id) {
            return [];
        }
        
        $query = "SELECT * FROM `employee` WHERE `employee_id` = ?";
        $result = $conn->prepare($query);
        $array = array($id);
        $result->execute($array);
        $info = $result->fetchAll(PDO::FETCH_ASSOC);
        return $info;

    } catch (PDOException $th) {
        echo "Error : " . $th->getMessage();
        return [];
    }
}

function updateEmployee(){
    global $conn;
    try {
        if (isset($_POST['update_employee'])) {
            // Get the MD5 hashed ID from the form
            $hashed_id = $_POST['employee_id'];
            
            // Find actual employee ID by comparing MD5 hashes
            $allEmployees = $conn->query("SELECT employee_id FROM employee")->fetchAll(PDO::FETCH_ASSOC);
            $actualId = null;
            
            foreach($allEmployees as $employee) {
                if(md5($employee['employee_id']) === $hashed_id) {
                    $actualId = $employee['employee_id'];
                    break;
                }
            }
            
            if (!$actualId) {
                $_SESSION['error_message'] = "Employee not found.";
                header('Location: user');
                exit;
            }

            $fname = $_POST['fname'];
            $lname = $_POST['lname'];
            $birthdate = $_POST['date'];
            $phone_number = $_POST['phoneNumber'] ?? null;
            $username = $_POST['txtUsername'];
            $status = $_POST['status'];
            $role = $_POST['role'];
            
            // Handle password update
            $password = $_POST['pword'] ?? '';
            $confirm_password = $_POST['confirm_pword'] ?? '';
            
            // Build the query and data array dynamically
            $query = "UPDATE employee SET fname = ?, lname = ?, birthdate = ?, phone_number = ?, user_name = ?, `status` = ?, roleID = ?";
            $data = [$fname, $lname, $birthdate, $phone_number, $username, $status, $role];
            
            // Check if password should be updated
            if (!empty($password)) {
                // Validate password confirmation
                if ($password !== $confirm_password) {
                    $_SESSION['error_message'] = 'Password and confirm password do not match.';
                    header('Location: user');
                    exit;
                }
                
                // Validate password strength - UPDATED TO 12 CHARACTERS
                if (strlen($password) < 12) {
                    $_SESSION['error_message'] = 'Password must be at least 12 characters long.';
                    header('Location: user');
                    exit;
                }
                
                // Check for strong password requirements
                if (!preg_match('/[A-Z]/', $password)) {
                    $_SESSION['error_message'] = 'Password must contain at least one uppercase letter.';
                    header('Location: user');
                    exit;
                }
                
                if (!preg_match('/[a-z]/', $password)) {
                    $_SESSION['error_message'] = 'Password must contain at least one lowercase letter.';
                    header('Location: user');
                    exit;
                }
                
                if (!preg_match('/[0-9]/', $password)) {
                    $_SESSION['error_message'] = 'Password must contain at least one number.';
                    header('Location: user');
                    exit;
                }
                
                if (!preg_match('/[!@#$%^&*()\-_=+{};:,<.>]/', $password)) {
                    $_SESSION['error_message'] = 'Password must contain at least one special character.';
                    header('Location: user');
                    exit;
                }
                
                // Hash the new password and add to query
                $hashed_password = sha1($password);
                $query .= ", pass_word = ?";
                $data[] = $hashed_password;
            }
            
            // Handle image upload if a new image was provided
            if(isset($_FILES['employee_image']) && $_FILES['employee_image']['error'] === UPLOAD_ERR_OK) {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                $fileType = $_FILES['employee_image']['type'];
                
                if(in_array($fileType, $allowedTypes)) {
                    $uploadDir = 'uploads/employees/';
                    if(!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    $extension = pathinfo($_FILES['employee_image']['name'], PATHINFO_EXTENSION);
                    $filename = uniqid() . '.' . $extension;
                    $destination = $uploadDir . $filename;
                    
                    if(move_uploaded_file($_FILES['employee_image']['tmp_name'], $destination)) {
                        $imagePath = $filename;
                        
                        // Delete old image if it exists
                        $oldQuery = "SELECT image_path FROM employee WHERE employee_id = ?";
                        $stmt = $conn->prepare($oldQuery);
                        $stmt->execute([$actualId]);
                        $oldImage = $stmt->fetchColumn();
                        
                        if($oldImage && file_exists($uploadDir . $oldImage)) {
                            unlink($uploadDir . $oldImage);
                        }
                        
                        // Add image to query
                        $query .= ", image_path = ?";
                        $data[] = $imagePath;
                    }
                }
            }

            // Add the employee ID to the data array
            $query .= " WHERE employee_id = ?";
            $data[] = $actualId;

            $result = $conn->prepare($query);
            $result->execute($data);

            $_SESSION['update_success'] = true;
            header('Location: user');
            exit;
        }
    } catch (PDOException $th) {
        error_log("Error updating employee: " . $th->getMessage());
        $_SESSION['error_message'] = "Database error: " . $th->getMessage();
        header('Location: user');
        exit;
    } catch (Exception $e) {
        error_log("Error updating employee: " . $e->getMessage());
        $_SESSION['error_message'] = $e->getMessage();
        header('Location: user');
        exit;
    }
}

// New function to reset password to firstname + birthdate format
function resetEmployeePassword($employee_id, $fname, $birthdate) {
    global $conn;
    try {
        $password = sha1($fname . $birthdate);
        
        $query = "UPDATE employee SET pass_word = ? WHERE employee_id = ?";
        $result = $conn->prepare($query);
        $result->execute([$password, $employee_id]);
        
        return true;
    } catch (PDOException $th) {
        error_log("Error resetting password: " . $th->getMessage());
        return false;
    }
}
?>
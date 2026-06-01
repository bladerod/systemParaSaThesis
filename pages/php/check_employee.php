<?php
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fname = $_POST['fname'] ?? '';
        $lname = $_POST['lname'] ?? '';
        $birthdate = $_POST['birthdate'] ?? '';
        $phoneNumber = $_POST['phoneNumber'] ?? '';
        $username = $_POST['username'] ?? '';
        $checkType = $_POST['checkType'] ?? 'all'; // New parameter to specify what to check
        
        $errors = [];
        $fieldAvailable = true;
        
        // Check individual fields based on checkType
        switch ($checkType) {
            case 'username':
                // Check if username already exists
                if (!empty($username)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE user_name = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$username]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $fieldAvailable = $result['count'] == 0;
                }
                break;
                
            case 'phone':
                // Check if phone number already exists
                if (!empty($phoneNumber)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE phone_number = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$phoneNumber]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $fieldAvailable = $result['count'] == 0;
                }
                break;
                
            case 'fname':
                // Check if first name is common (you can customize this logic)
                if (!empty($fname)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE fname = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$fname]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Consider it "taken" if more than 2 employees have this first name
                    $fieldAvailable = $result['count'] <= 2;
                }
                break;
                
            case 'lname':
                // Check if last name is common
                if (!empty($lname)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE lname = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$lname]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Consider it "taken" if more than 2 employees have this last name
                    $fieldAvailable = $result['count'] <= 2;
                }
                break;
                
            case 'fullname':
                // Check if first name and last name combination exists
                if (!empty($fname) && !empty($lname)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE fname = ? AND lname = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$fname, $lname]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $fieldAvailable = $result['count'] == 0;
                }
                break;
                
            case 'all':
            default:
                // Check all fields (for form submission)
                if (!empty($fname) && !empty($lname)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE fname = ? AND lname = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$fname, $lname]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($result['count'] > 0) {
                        $errors[] = 'An employee with the same first name and last name already exists.';
                    }
                }
                
                // Check if phone number already exists
                if (!empty($phoneNumber)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE phone_number = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$phoneNumber]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($result['count'] > 0) {
                        $errors[] = 'Phone number already exists.';
                    }
                }
                
                // Check if username already exists
                if (!empty($username)) {
                    $query = "SELECT COUNT(*) as count FROM employee 
                             WHERE user_name = ? AND isActive = 1";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([$username]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($result['count'] > 0) {
                        $errors[] = 'Username already taken.';
                    }
                }
                break;
        }
        
        echo json_encode([
            'exists' => !empty($errors),
            'available' => $fieldAvailable,
            'count' => $result['count'] ?? 0,
            'errors' => $errors,
            'message' => !empty($errors) ? implode(' ', $errors) : 'All fields are available'
        ]);
        exit;
    }
    
    echo json_encode([
        'exists' => false,
        'available' => true,
        'count' => 0,
        'errors' => [],
        'message' => 'Invalid request method'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'error' => true,
        'exists' => false,
        'available' => false,
        'count' => 0,
        'errors' => ['Database error: ' . $e->getMessage()],
        'message' => 'Database error occurred'
    ]);
}
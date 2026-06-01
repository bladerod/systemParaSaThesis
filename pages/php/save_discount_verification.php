<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];
    
    try {
        // Log all received data for debugging
        error_log("Received POST data: " . print_r($_POST, true));
        
        $transaction_id = $_POST['transaction_id'] ?? '';
        $discount_type = $_POST['discount_type'] ?? '';
        $customer_name = $_POST['customer_name'] ?? '';
        $id_number = $_POST['id_number'] ?? '';
        $osca_number = $_POST['osca_number'] ?? null;
        $booklet_number = $_POST['booklet_number'] ?? null;
        $verified_by = $_SESSION['employee_id'] ?? 0;
        
        // Log the values
        error_log("OSCA Number: " . ($osca_number ?: 'NULL'));
        error_log("Booklet Number: " . ($booklet_number ?: 'NULL'));
        
        // Validate required fields
        if (empty($transaction_id) || empty($discount_type) || empty($customer_name) || empty($id_number)) {
            throw new Exception('All required fields must be filled. Received: ' . json_encode($_POST));
        }
        
        // Prepare and execute insert statement
        $stmt = $conn->prepare("
            INSERT INTO discount_verifications 
            (transaction_id, discount_type, customer_name, id_number, osca_number, booklet_number, verified_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $result = $stmt->execute([
            $transaction_id,
            $discount_type,
            $customer_name,
            $id_number,
            $osca_number,
            $booklet_number,
            $verified_by
        ]);
        
        if ($result) {
            $response['success'] = true;
            $response['message'] = 'Discount verification saved successfully';
            $response['inserted_id'] = $conn->lastInsertId();
            
            // Log successful insertion
            error_log("Successfully inserted verification record with ID: " . $conn->lastInsertId());
        } else {
            throw new Exception('Failed to execute database insert');
        }
        
    } catch (Exception $e) {
        error_log("Error in save_discount_verification: " . $e->getMessage());
        $response['message'] = $e->getMessage();
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}
?>
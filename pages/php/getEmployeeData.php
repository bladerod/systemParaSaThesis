<?php
// getEmployeeData.php
require_once "db.php";

if(isset($_GET['employee_id'])) {
    $employee_id = $_GET['employee_id'];
    
    try {
        $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = :employee_id");
        $stmt->bindParam(':employee_id', $employee_id);
        $stmt->execute();
        
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($employee) {
            echo json_encode(['success' => true] + $employee);
        } else {
            echo json_encode(['success' => false, 'message' => 'Employee not found']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No employee ID provided']);
}
?>
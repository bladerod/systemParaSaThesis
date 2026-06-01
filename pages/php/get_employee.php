<?php
require_once "db.php";
header('Content-Type: application/json');

try {
    if (isset($_GET['employee_id'])) {
        $employeeId = $_GET['employee_id'];
        $query = "SELECT * FROM employeetb WHERE employee_id = ?";
        $result = $conn->prepare($query);
        $result->execute([$employeeId]);
        $employee = $result->fetch(PDO::FETCH_ASSOC);
        
        if ($employee) {
            echo json_encode([
                'success' => true,
                'employee_id' => $employee['employee_id'],
                'fname' => $employee['fname'],
                'lname' => $employee['lname'],
                'birthdate' => $employee['birthdate'],
                'gender' => $employee['gender']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Employee not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No employee ID provided']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
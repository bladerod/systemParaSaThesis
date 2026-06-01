<?php
session_start();
require_once "db.php";

$password = sha1($_POST['password']);

// Query to check if the password matches any admin password and get the admin details
$query = "SELECT * FROM vwemployee WHERE pass_word = ? AND (role = 'Admin' OR role = 'Owner')";
$stmt = $conn->prepare($query);
$stmt->execute([$password]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    echo json_encode([
        'success' => true,
        'admin_id' => $admin['employee_id'],
        'admin_name' => $admin['name']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Incorrect admin password']);
}
?>
<?php
// check_member.php
require_once "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$fname = isset($_POST['fname']) ? trim($_POST['fname']) : '';
$lname = isset($_POST['lname']) ? trim($_POST['lname']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$birthdate = isset($_POST['birthdate']) ? trim($_POST['birthdate']) : '';

try {
    // Check if member with same first name, last name and birthdate exists
    $stmt = $conn->prepare("SELECT COUNT(*) FROM membership WHERE isActive = 1 AND ((fname = ? AND lname = ? AND birthdate = ?) OR email = ?)");
    $stmt->execute([$fname, $lname, $birthdate, $email]);
    $count = $stmt->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'exists' => $count > 0
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
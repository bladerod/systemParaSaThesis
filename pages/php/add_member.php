<?php
require_once "db.php";

function removeSpecialChars($string) {
    return preg_replace('/[^a-zA-Z0-9\s\-\.]/', '', $string);
}

// Get and sanitize input data
$data = [
    'fname' => ucfirst(removeSpecialChars(trim($_POST['fname']))),
    'lname' => ucfirst(removeSpecialChars(trim($_POST['lname']))),
    'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
    'birthdate' => filter_input(INPUT_POST, 'birthdate', FILTER_SANITIZE_STRING),
    'rfid_code' => filter_input(INPUT_POST, 'rfid_code', FILTER_SANITIZE_STRING),
    'gender_id' => filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_NUMBER_INT)
];

// Validate required fields
$required = ['fname', 'lname', 'email', 'birthdate', 'rfid_code', 'gender_id'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Please fill in all required fields']);
        exit;
    }
}

// Validate email format
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid email format']);
    exit;
}

// Set validity dates
$validityFrom = date('Y-m-d'); // Current date
$validityTo = date('Y-m-d', strtotime('+1 year')); // 1 year from now

try {
    // Begin transaction
    $conn->beginTransaction();

    // Check if email already exists
    $checkEmail = $conn->prepare("SELECT COUNT(*) FROM membership WHERE email = ? AND isDeleted = 0");
    $checkEmail->execute([$data['email']]);
    if ($checkEmail->fetchColumn() > 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Email already exists']);
        exit;
    }

    // Check if RFID code already exists
    $checkRfid = $conn->prepare("SELECT COUNT(*) FROM membership WHERE rfid_code = ? AND isDeleted = 0");
    $checkRfid->execute([$data['rfid_code']]);
    if ($checkRfid->fetchColumn() > 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'RFID code already exists']);
        exit;
    }

    // Insert new member
    $stmt = $conn->prepare("
        INSERT INTO membership 
        (fname, lname, email, gender_id, birthdate, rfid_code, createdIn, validityFrom, validityPeriod, balance) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
    ");

    $stmt->execute([
        $data['fname'],
        $data['lname'],
        $data['email'],
        $data['gender_id'],
        $data['birthdate'],
        $data['rfid_code'],
        $validityFrom, // createdIn - current date
        $validityFrom, // validityFrom - current date
        $validityTo    // validityPeriod - 1 year from now
    ]);

    // Get the newly created member ID
    $memberId = $conn->lastInsertId();

    // Commit transaction
    $conn->commit();

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true, 
        'message' => 'Member added successfully',
        'member_id' => $memberId
    ]);
    exit;

} catch (PDOException $e) {
    $conn->rollBack();
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    exit;
}
?>
<?php
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$rfid_code = isset($_POST['rfid_code']) ? trim($_POST['rfid_code']) : '';

try {
    // Check if member exists with this RFID code
    $query = "SELECT 
                members_id, 
                name, 
                birthdate,
                gender, 
                createdIn, 
                validityPeriod, 
                balance 
              FROM vwmembership 
              WHERE rfid_code = ? AND isActive = 1";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$rfid_code]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($member) {
        echo json_encode([
            'success' => true,
            'member' => $member
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No active member found with this RFID code'
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
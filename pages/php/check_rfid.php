<?php
session_start();
require_once "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rfid_number = isset($_POST['rfid_number']) ? trim($_POST['rfid_number']) : '';
    $checkType = isset($_POST['checkType']) ? $_POST['checkType'] : '';
    
    if ($checkType === 'rfid' && !empty($rfid_number)) {
        try {
            // Check if RFID exists in the membership table (correct table name)
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM membership WHERE rfid_code = ?");
            $stmt->execute([$rfid_number]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['count'] > 0) {
                echo json_encode([
                    'available' => false,
                    'message' => 'RFID already registered'
                ]);
            } else {
                echo json_encode([
                    'available' => true,
                    'message' => 'RFID available'
                ]);
            }
        } catch (PDOException $e) {
            error_log("Database error in check_rfid.php: " . $e->getMessage());
            echo json_encode([
                'available' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'available' => false,
            'message' => 'Invalid request'
        ]);
    }
} else {
    echo json_encode([
        'available' => false,
        'message' => 'Invalid request method'
    ]);
}
?>
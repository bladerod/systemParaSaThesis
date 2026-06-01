<?php
session_start();
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

try {
    $member_id = $_POST['member_id'] ?? null;
    
    if (!$member_id) {
        throw new Exception('Member ID is required');
    }
    
    // Get renewal fee from your settings
    $renewal_fee_query = "SELECT price FROM mem_renew WHERE id = 1";
    $renewal_stmt = $conn->prepare($renewal_fee_query);
    $renewal_stmt->execute();
    $renewal_fee_data = $renewal_stmt->fetch(PDO::FETCH_ASSOC);
    $renewal_fee = $renewal_fee_data['price'] ?? 300.00;
    
    $employee_id = $_SESSION['employee_id'];
    
    // Process the renewal
    $result = renewMembership($member_id, $renewal_fee, $employee_id);
    
    echo json_encode($result);
    
} catch (Exception $e) {
    error_log("Renewal endpoint error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
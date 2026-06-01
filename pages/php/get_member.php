<?php
// get_member.php
require_once "db.php";

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Member ID is required']);
    exit;
}

$hashed_id = $_GET['id'];

try {
    $stmt = $conn->prepare("SELECT members_id FROM membership WHERE isActive=1");
    $stmt->execute();
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $actual_id = null;
    foreach ($members as $member) {
        if (md5($member['members_id']) === $hashed_id) {
            $actual_id = $member['members_id'];
            break;
        }
    }
    
    if (!$actual_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid member ID']);
        exit;
    }

    // Get member data
    $query = "SELECT * FROM membership WHERE members_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$actual_id]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$member) {
        echo json_encode(['success' => false, 'message' => 'Member not found']);
        exit;
    }

    echo json_encode(['success' => true, 'data' => $member]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
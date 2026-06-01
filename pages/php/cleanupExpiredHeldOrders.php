<?php
require_once "db.php";

try {
    // Delete held orders that are older than 1 hour
    $stmt = $conn->prepare("DELETE FROM transactiontb WHERE status = 1 AND created_at < NOW() - INTERVAL 1 HOUR");
    $stmt->execute();
    
    echo json_encode(['success' => true, 'deleted_count' => $stmt->rowCount()]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
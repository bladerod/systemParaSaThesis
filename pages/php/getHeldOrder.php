<?php
require_once "db.php";

header('Content-Type: application/json');

try {
    $orderId = $_GET['id'] ?? null;
    if (!$orderId) {
        throw new Exception('Order ID is required');
    }

    $stmt = $conn->prepare("SELECT * FROM transactiontb WHERE transact_id = ? AND `status` = 1");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        throw new Exception('Order not found or already completed');
    }

    echo json_encode($order);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
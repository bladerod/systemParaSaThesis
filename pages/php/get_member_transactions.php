<?php
// get_member_transactions.php
require_once "db.php";

header('Content-Type: application/json');

if (!isset($_GET['member_id'])) {
    echo json_encode(['success' => false, 'message' => 'Member ID is required']);
    exit;
}

$member_id = $_GET['member_id'];

try {
    // Get all transactions for the member
    $query = "SELECT `order` FROM transactiontb WHERE members_id = ? AND status = 0";
    $stmt = $conn->prepare($query);
    $stmt->execute([$member_id]);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $productQuantities = [];

    // Process each transaction manually
    foreach ($transactions as $transaction) {
        $orderData = json_decode($transaction['order'], true);
        
        if (is_array($orderData)) {
            foreach ($orderData as $item) {
                if (isset($item['product_name']) && isset($item['quantity'])) {
                    $productName = $item['product_name'];
                    $quantity = (int)$item['quantity'];
                    
                    if (!isset($productQuantities[$productName])) {
                        $productQuantities[$productName] = 0;
                    }
                    $productQuantities[$productName] += $quantity;
                }
            }
        }
    }

    // Convert to the desired format
    $products = [];
    foreach ($productQuantities as $productName => $quantity) {
        $products[] = [
            'product' => $productName,
            'quantity' => $quantity
        ];
    }

    // Sort by quantity descending
    usort($products, function($a, $b) {
        return $b['quantity'] - $a['quantity'];
    });

    echo json_encode(['success' => true, 'products' => $products]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
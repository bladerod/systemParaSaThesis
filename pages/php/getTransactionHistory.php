<?php
require_once "db.php";
require_once "function.php";

try {
    $query = "SELECT * FROM transactiontb WHERE status = 0 ORDER BY transact_id DESC";
    $result = $conn->prepare($query);
    $result->execute();
    $transactions = $result->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'transactions' => $transactions
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
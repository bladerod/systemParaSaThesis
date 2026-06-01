<?php
session_start();
require_once "db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['employee_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $searchTerm = $_GET['search'] ?? '';
    
    // Build query based on search term
    if (!empty($searchTerm)) {
        $query = "SELECT transactionID, customerName, total, date, time 
                  FROM transactiontb 
                  WHERE (transactionID LIKE ? OR customerName LIKE ? OR date LIKE ?)
                  AND status = 'completed'
                  ORDER BY date DESC, time DESC 
                  LIMIT 50";
        $stmt = $conn->prepare($query);
        $searchPattern = "%$searchTerm%";
        $stmt->execute([$searchPattern, $searchPattern, $searchPattern]);
    } else {
        $query = "SELECT transactionID, customerName, total, date, time 
                  FROM transactiontb
                  WHERE status = 'completed'
                  ORDER BY date DESC, time DESC 
                  LIMIT 50";
        $stmt = $conn->prepare($query);
        $stmt->execute();
    }
    
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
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
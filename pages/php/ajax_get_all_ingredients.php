<?php
session_start();
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

try {
    // Get all ingredients
    $query = "SELECT i.id, i.name, iu.unit_name, i.current_stock, 
                 CASE 
                     WHEN i.name LIKE '%Cup%' THEN 1 
                     WHEN i.name LIKE '%Straw%' THEN 1
                     WHEN i.name LIKE '%Lid%' THEN 1
                     WHEN i.name LIKE '%Napkin%' THEN 1
                     ELSE 0 
                 END as is_bundle
          FROM ingredients i
          JOIN ingredient_units iu ON i.unit = iu.id
          ORDER BY i.name";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'ingredients' => $ingredients
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
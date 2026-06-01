<?php
session_start();
require_once "db.php";
require_once "function.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if supplier_id is provided and valid
    if (!isset($_POST['supplier_id']) || empty($_POST['supplier_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Supplier ID is required'
        ]);
        exit;
    }
    
    $supplier_id = $_POST['supplier_id'];
    
    // Validate supplier_id is numeric
    if (!is_numeric($supplier_id)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid supplier ID format'
        ]);
        exit;
    }
    
    try {
        // Debug: Log the received supplier_id
        error_log("Fetching ingredients for supplier ID: " . $supplier_id);
        
        // Get ingredients available from the selected supplier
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
          JOIN supplier_ingredients si ON i.id = si.ingredient_id
          WHERE si.supplier_id = ?
          ORDER BY i.name";
        
        error_log("SQL Query: " . $query);
        error_log("Parameter count in query: 1");
        error_log("Parameter value: " . $supplier_id);
        
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            throw new PDOException("Failed to prepare statement: " . implode(", ", $conn->errorInfo()));
        }
        
        $result = $stmt->execute([$supplier_id]);
        
        if (!$result) {
            throw new PDOException("Failed to execute statement: " . implode(", ", $stmt->errorInfo()));
        }
        
        $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log("Found " . count($ingredients) . " ingredients for supplier " . $supplier_id);
        
        echo json_encode([
            'success' => true,
            'ingredients' => $ingredients,
            'debug' => [
                'supplier_id' => $supplier_id,
                'ingredient_count' => count($ingredients)
            ]
        ]);
        
    } catch (PDOException $e) {
        error_log("Database error in ajax_get_supplier_ingredients: " . $e->getMessage());
        
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage(),
            'debug' => [
                'supplier_id' => $supplier_id
            ]
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>
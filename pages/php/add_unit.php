<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unit_name'])) {
    $unit_name = trim($_POST['unit_name']);
    
    // Validate input
    if (empty($unit_name)) {
        $_SESSION['unit_error'] = "Unit name cannot be empty.";
        header("Location: ../inventory.php");
        exit();
    }
    
    // Check if unit already exists
    try {
        $check_stmt = $conn->prepare("SELECT unit_name FROM ingredient_units WHERE unit_name = ?");
        $check_stmt->execute([$unit_name]);
        
        if ($check_stmt->rowCount() > 0) {
            $_SESSION['unit_error'] = "Unit already exists.";
            header("Location: ../inventory.php");
            exit();
        }
        
        // Insert new unit
        $insert_stmt = $conn->prepare("INSERT INTO ingredient_units (unit_name) VALUES (?)");
        $insert_stmt->execute([$unit_name]);
        
        $_SESSION['unit_success'] = "Unit added successfully!";
        
    } catch (PDOException $e) {
        $_SESSION['unit_error'] = "Database error: " . $e->getMessage();
    }
    
    header("Location: ../inventory.php");
    exit();
}
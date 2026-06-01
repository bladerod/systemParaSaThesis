<?php
session_start();
require_once "php/db.php";
require_once "php/function.php";

try {
    // Get session ID and employee ID before destroying session
    $session_id = session_id();
    $employee_id = $_SESSION['employee_id'] ?? null;

    // Delete held transactions for this user
    if ($employee_id) {
        $stmt = $conn->prepare("DELETE FROM transactiontb WHERE employee_id = ? AND status = 1");
        $stmt->execute([$employee_id]);
    }

    // Remove user session from database
    if ($session_id && $employee_id) {
        // Remove current session
        $query = "DELETE FROM user_sessions WHERE session_id = ? OR employee_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$session_id, $employee_id]);
        
        // Log the logout activity
        error_log("User {$employee_id} logged out. Session {$session_id} removed.");
    }

} catch (PDOException $e) {
    // Log the error but still proceed with logout
    error_log("Error during logout cleanup: " . $e->getMessage());
}

// Completely destroy the session
session_unset();
session_destroy();

// Clear session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirect to login page
header("location: login");
exit();
?>
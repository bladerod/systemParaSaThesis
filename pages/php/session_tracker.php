<?php
// session_tracker.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "php/db.php";
require_once "php/function.php";

// Clean expired sessions occasionally (about 10% of page loads)
if (rand(1, 10) === 1) {
    cleanExpiredSessions();
}

// Update user activity for authenticated users
if (isset($_SESSION['employee_id'])) {
    updateUserActivity($_SESSION['employee_id']);
}
?>
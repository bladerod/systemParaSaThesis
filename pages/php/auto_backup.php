<?php
// auto_backup.php - Standalone script for cron jobs
require_once "db.php";
require_once "backup_functions.php";

// Set session for user context (use system user)
$_SESSION['employee_id'] = 1; // Default system user

// Execute auto backup
$result = createAutoBackup();

// Log result
if ($result['success']) {
    error_log("Auto backup completed successfully: " . $result['file_path']);
    echo "Auto backup successful: " . $result['file_path'] . "\n";
} else {
    error_log("Auto backup failed: " . $result['message']);
    echo "Auto backup failed: " . $result['message'] . "\n";
}
?>
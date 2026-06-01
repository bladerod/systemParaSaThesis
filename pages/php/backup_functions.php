<?php
// Add session start at the beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "function.php"; // Your existing functions file

// Database configuration
define('BACKUP_DIR', '../backups/');
define('BACKUP_HISTORY_TABLE', 'backup_history');

// Create backup history table if not exists
function createBackupHistoryTable() {
    global $conn;
    try {
        $sql = "CREATE TABLE IF NOT EXISTS " . BACKUP_HISTORY_TABLE . " (
            id INT AUTO_INCREMENT PRIMARY KEY,
            backup_name VARCHAR(255) NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_size VARCHAR(50) NOT NULL,
            backup_type ENUM('manual', 'auto', 'export') NOT NULL,
            status ENUM('success', 'failed', 'warning') NOT NULL,
            created_by INT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES employee(employee_id)
        )";
        $result = $conn->prepare($sql);
        $result->execute();
        return $result !== false;
    } catch (PDOException $e) {
        error_log("Error creating backup history table: " . $e->getMessage());
        return false;
    }
}

function downloadBackupWithPassword($filePath, $employeeId) {
    require_once "function.php"; // Make sure this path is correct
    
    // Get employee details
    $employee = getEmployeeById($employeeId);
    if (!$employee) {
        return ['success' => false, 'message' => 'Employee not found'];
    }
    
    // Extract first name and last 4 digits of phone number
    $firstName = $employee['fname'];
    $phone = $employee['phone_number'];
    $lastFourDigits = substr($phone, -4);
    
    // Create password: firstname + last 4 digits of phone
    $password = $firstName . $lastFourDigits;
    
    // Check if file exists
    if (!file_exists($filePath)) {
        return ['success' => false, 'message' => 'Backup file not found'];
    }
    
    // Create a temporary zip file
    $tempZipPath = tempnam(sys_get_temp_dir(), 'backup_') . '.zip';
    $backupFileName = basename($filePath);
    
    // Create zip archive with password protection
    $zip = new ZipArchive();
    if ($zip->open($tempZipPath, ZipArchive::CREATE) === TRUE) {
        // Set password for the zip file
        if (!$zip->setPassword($password)) {
            return ['success' => false, 'message' => 'Failed to set zip password'];
        }
        
        // Add file to zip
        $zip->addFile($filePath, $backupFileName);
        
        // Encrypt the file
        if (!$zip->setEncryptionName($backupFileName, ZipArchive::EM_AES_256)) {
            return ['success' => false, 'message' => 'Failed to encrypt file'];
        }
        
        $zip->close();
        
        // Set headers for download
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $backupFileName . '.zip"');
        header('Content-Length: ' . filesize($tempZipPath));
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Output the file
        readfile($tempZipPath);
        
        // Clean up temporary file
        unlink($tempZipPath);
        
        return ['success' => true];
    } else {
        return ['success' => false, 'message' => 'Failed to create zip file'];
    }
}

// Get current user ID safely
function getCurrentUserId() {
    if (isset($_SESSION['employee_id']) && !empty($_SESSION['employee_id'])) {
        return $_SESSION['employee_id'];
    } else {
        // Return a default user ID or handle appropriately
        error_log("No employee_id found in session, using default");
        return 1; // Or return null and handle in calling functions
    }
}

// Get backup history
function getBackupHistory() {
    global $conn;
    try {
        $sql = "SELECT bh.*, CONCAT(e.fname, ' ', e.lname) as created_by_name 
                FROM " . BACKUP_HISTORY_TABLE . " bh 
                LEFT JOIN employee e ON bh.created_by = e.employee_id 
                ORDER BY bh.id DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting backup history: " . $e->getMessage());
        return [];
    }
}

// Create database backup
function createDatabaseBackup() {
    global $conn;
    
    // Create backups directory if it doesn't exist
    if (!file_exists(BACKUP_DIR)) {
        if (!mkdir(BACKUP_DIR, 0755, true)) {
            error_log("Failed to create backup directory: " . BACKUP_DIR);
            return [
                'success' => false,
                'message' => 'Failed to create backup directory'
            ];
        }
    }
    
    // Check if directory is writable
    if (!is_writable(BACKUP_DIR)) {
        error_log("Backup directory is not writable: " . BACKUP_DIR);
        return [
            'success' => false,
            'message' => 'Backup directory is not writable'
        ];
    }
    
    $backupName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $backupPath = BACKUP_DIR . $backupName;
    
    try {
        error_log("Starting backup process: " . $backupPath);
        
        // Get all tables
        $tables = array();
        $result = $conn->query("SHOW TABLES");
        
        if (!$result) {
            throw new Exception("Failed to get tables: " . implode(", ", $conn->errorInfo()));
        }
        
        while($row = $result->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
        
        error_log("Found " . count($tables) . " tables to backup");
        
        $output = "-- Database Backup\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $output .= "-- System: Spot777Cafe v1.0\n";
        $output .= "-- Checksum: " . md5($output) . "\n";
        $output .= "-- Database: dbspot777coffee\n";
        
        $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach($tables as $table) {
            error_log("Backing up table: " . $table);
            
            // Add table structure
            $output .= "--\n-- Table structure for table `$table`\n--\n";
            $output .= "DROP TABLE IF EXISTS `$table`;\n";
            
            $createTable = $conn->query("SHOW CREATE TABLE `$table`");
            if (!$createTable) {
                throw new Exception("Failed to get structure for table: $table");
            }
            
            $row = $createTable->fetch(PDO::FETCH_NUM);
            $output .= $row[1] . ";\n\n";
            
            // Add table data
            $data = $conn->query("SELECT * FROM `$table`");
            if (!$data) {
                throw new Exception("Failed to get data for table: $table");
            }
            
            $rowCount = $data->rowCount();
            
            if ($rowCount > 0) {
                $output .= "--\n-- Dumping data for table `$table`\n--\n";
                $output .= "INSERT INTO `$table` VALUES\n";
                
                $rows = array();
                while($row = $data->fetch(PDO::FETCH_ASSOC)) {
                    $values = array();
                    foreach($row as $value) {
                        if ($value === null) {
                            $values[] = "NULL";
                        } else {
                            $values[] = "'" . addslashes($value) . "'";
                        }
                    }
                    $rows[] = "(" . implode(',', $values) . ")";
                }
                $output .= implode(",\n", $rows) . ";\n\n";
            }
        }
        
        $output .= "SET FOREIGN_KEY_CHECKS=1;\n";
        
        // Write backup file
        error_log("Writing backup file: " . $backupPath);
        if(file_put_contents($backupPath, $output)) {
            $fileSize = formatFileSize(filesize($backupPath));
            error_log("Backup file created successfully: " . $fileSize);
            
            // Log to backup history
            $userId = getCurrentUserId();
            $sql = "INSERT INTO " . BACKUP_HISTORY_TABLE . " 
                    (backup_name, file_path, file_size, backup_type, status, created_by) 
                    VALUES (?, ?, ?, 'manual', 'success', ?)";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt->execute([$backupName, $backupPath, $fileSize, $userId])) {
                throw new Exception("Failed to log backup history");
            }
            
            return [
                'success' => true,
                'file_path' => $backupPath,
                'file_size' => $fileSize,
                'timestamp' => date('Y-m-d H:i:s'),
                'message' => 'Backup created successfully'
            ];
        } else {
            throw new Exception("Failed to write backup file. Check directory permissions.");
        }
        
    } catch (Exception $e) {
        error_log("Backup Error: " . $e->getMessage());
        error_log("Backup Path: " . $backupPath);
        error_log("File exists: " . (file_exists($backupPath) ? 'yes' : 'no'));
        error_log("File writable: " . (is_writable(BACKUP_DIR) ? 'yes' : 'no'));
        
        // Log failed backup
        try {
            $userId = getCurrentUserId();
            $sql = "INSERT INTO " . BACKUP_HISTORY_TABLE . " 
                    (backup_name, file_path, file_size, backup_type, status, created_by) 
                    VALUES (?, ?, ?, 'manual', 'failed', ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$backupName, $backupPath, '0B', $userId]);
        } catch (Exception $logError) {
            error_log("Failed to log backup error: " . $logError->getMessage());
        }
        
        return [
            'success' => false,
            'message' => 'Backup failed: ' . $e->getMessage()
        ];
    }
}

// Export data in different formats
function exportData($format) {
    global $conn;
    
    // Define tables to export (all tables from your database)
    $tables = [
        'category', 'discount', 'employee', 'gender', 'ingredient_logs', 
        'ingredient_units', 'ingredients', 'inventory_logs', 'mem_renew', 
        'memberdiscount', 'memberprice', 'membership', 'membership_loads', 
        'membershiptb', 'payment_details', 'product', 'product_ingredients', 
        'purchase_order_items', 'purchase_orders', 'role', 'sizes', 'status', 
        'subcat_tb', 'suppliers', 'transactiontb', 'vat', 'vat_exempt', 'vatable'
    ];
    
    $exportData = [];
    
    foreach($tables as $table) {
        try {
            $result = $conn->query("SELECT * FROM $table");
            $exportData[$table] = $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $exportData[$table] = ['error' => $e->getMessage()];
        }
    }
    
    $filename = 'spot777cafe_export_' . date('Y-m-d_H-i-s') . '.' . $format;
    
    switch($format) {
        case 'json':
            header('Content-Type: application/json');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo json_encode($exportData, JSON_PRETTY_PRINT);
            break;
            
        case 'csv':
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            
            foreach($exportData as $table => $data) {
                fputcsv($output, ["=== TABLE: $table ==="]);
                if(!empty($data) && !isset($data['error'])) {
                    // Headers
                    fputcsv($output, array_keys($data[0]));
                    // Data
                    foreach($data as $row) {
                        fputcsv($output, $row);
                    }
                } else {
                    fputcsv($output, ['No data or error occurred']);
                }
                fputcsv($output, []); // Empty line
            }
            fclose($output);
            break;
            
        case 'sql':
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            $output = "-- Spot777Cafe Data Export\n";
            $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
            $output .= "-- Total Tables: " . count($tables) . "\n\n";
            
            foreach($exportData as $table => $data) {
                if(!empty($data) && !isset($data['error'])) {
                    $output .= "-- Table: $table (" . count($data) . " records)\n";
                    foreach($data as $row) {
                        $columns = implode('`, `', array_keys($row));
                        $values = implode("', '", array_map(function($value) {
                            return addslashes($value ?? '');
                        }, $row));
                        $output .= "INSERT INTO `$table` (`$columns`) VALUES ('$values');\n";
                    }
                    $output .= "\n";
                }
            }
            echo $output;
            break;
    }
    
    // Log export activity
    try {
        $userId = getCurrentUserId();
        $sql = "INSERT INTO " . BACKUP_HISTORY_TABLE . " 
                (backup_name, file_path, file_size, backup_type, status, created_by) 
                VALUES (?, ?, ?, 'export', 'success', ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$filename, 'exported_' . $format, 'N/A', $userId]);
    } catch (Exception $e) {
        error_log("Failed to log export: " . $e->getMessage());
    }
    
    exit;
}

// Format file size
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' B';
    }
}

// Delete backup file and record
function deleteBackup($backupId) {
    global $conn;
    
    try {
        $conn->beginTransaction();
        
        // Get backup file path
        $sql = "SELECT file_path FROM " . BACKUP_HISTORY_TABLE . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$backupId]);
        $backup = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$backup) {
            throw new Exception("Backup record not found");
        }
        
        // Delete physical file if it exists
        if (file_exists($backup['file_path'])) {
            if (!unlink($backup['file_path'])) {
                throw new Exception("Failed to delete backup file");
            }
        }
        
        // Delete database record
        $sql = "DELETE FROM " . BACKUP_HISTORY_TABLE . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$backupId]);
        
        $conn->commit();
        
        return [
            'success' => true,
            'message' => 'Backup deleted successfully'
        ];
        
    } catch (Exception $e) {
        $conn->rollBack();
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

// Clean up old backups (auto maintenance)
function cleanupOldBackups($retentionDays = 30) {
    global $conn;
    
    try {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-$retentionDays days"));
        
        // Get old backups
        $sql = "SELECT id, file_path FROM " . BACKUP_HISTORY_TABLE . " 
                WHERE created_at < ? AND backup_type != 'export'";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cutoffDate]);
        $oldBackups = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $deletedCount = 0;
        $errorCount = 0;
        
        foreach ($oldBackups as $backup) {
            try {
                // Delete physical file
                if (file_exists($backup['file_path'])) {
                    unlink($backup['file_path']);
                }
                
                // Delete record
                $deleteStmt = $conn->prepare("DELETE FROM " . BACKUP_HISTORY_TABLE . " WHERE id = ?");
                $deleteStmt->execute([$backup['id']]);
                
                $deletedCount++;
            } catch (Exception $e) {
                $errorCount++;
                error_log("Error deleting backup {$backup['id']}: " . $e->getMessage());
            }
        }
        
        return [
            'success' => true,
            'deleted' => $deletedCount,
            'errors' => $errorCount,
            'message' => "Cleaned up $deletedCount old backups"
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

// Get backup statistics
function getBackupStats() {
    global $conn;
    
    try {
        $sql = "SELECT 
                COUNT(*) as total_backups,
                SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) as successful_backups,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_backups,
                backup_type,
                COUNT(*) as type_count
            FROM " . BACKUP_HISTORY_TABLE . " 
            GROUP BY backup_type";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate total file size
        $sizeSql = "SELECT file_path FROM " . BACKUP_HISTORY_TABLE . " WHERE file_path LIKE '%.sql'";
        $sizeStmt = $conn->prepare($sizeSql);
        $sizeStmt->execute();
        $backups = $sizeStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $totalSize = 0;
        foreach ($backups as $backup) {
            if (file_exists($backup['file_path'])) {
                $totalSize += filesize($backup['file_path']);
            }
        }
        
        return [
            'success' => true,
            'stats' => $stats,
            'total_size' => formatFileSize($totalSize),
            'total_files' => count($backups)
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

// Handle requests
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    switch($_GET['action']) {
        case 'create_backup':
            $result = createDatabaseBackup();
            echo json_encode($result);
            break;
            
        case 'export_data':
            if(isset($_GET['format'])) {
                exportData($_GET['format']);
            }
            break;

        case 'auto_backup':
            $result = createAutoBackup();
            echo json_encode($result);
            break;
        
        case 'check_auto_backup':
            echo json_encode(['should_run' => shouldRunAutoBackup()]);
            break;
        
        case 'download':
            if (isset($_GET['file'])) {
                $filePath = $_GET['file'];
                $employeeId = $_SESSION['employee_id']; // Make sure employee_id is stored in session
                
                $result = downloadBackupWithPassword($filePath, $employeeId);
                
                if (!$result['success']) {
                    // If download fails, return JSON error
                    header('Content-Type: application/json');
                    echo json_encode($result);
                }
                // If successful, the file will be downloaded directly
            } else {
                echo json_encode(['success' => false, 'message' => 'No file specified']);
            }
            break;
            
        case 'get_stats':
            $result = getBackupStats();
            echo json_encode($result);
            break;
            
        case 'cleanup':
            $days = isset($_GET['days']) ? (int)$_GET['days'] : 30;
            $result = cleanupOldBackups($days);
            echo json_encode($result);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    switch($_GET['action']) {
        case 'delete_backup':
            if(isset($_POST['backup_id'])) {
                $result = deleteBackup($_POST['backup_id']);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => 'Backup ID required']);
            }
            break;
            
        case 'save_auto_backup':
            // Save auto backup configuration
            echo json_encode([
                'success' => true, 
                'message' => 'Auto backup configuration saved (feature coming soon)'
            ]);
            break;
            
        case 'cleanup_backups':
            $days = isset($_POST['days']) ? (int)$_POST['days'] : 30;
            $result = cleanupOldBackups($days);
            echo json_encode($result);
            break;

        case 'upload_restore':
            if(isset($_FILES['backup_file'])) {
                $result = handleBackupUpload($_FILES['backup_file']);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => 'No file uploaded']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

function handleBackupUpload($uploadedFile) {
    global $conn;
    
    // Check for upload errors
    if ($uploadedFile['error'] !== UPLOAD_ERR_OK) {
        return [
            'success' => false,
            'message' => 'File upload error: ' . $uploadedFile['error']
        ];
    }
    
    // Check file size (100MB limit)
    if ($uploadedFile['size'] > 100 * 1024 * 1024) {
        return [
            'success' => false,
            'message' => 'File too large. Maximum size is 100MB.'
        ];
    }
    
    // Validate file type - only SQL files allowed
    $fileExtension = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
    
    if ($fileExtension !== 'sql') {
        return [
            'success' => false,
            'message' => 'Invalid file type. Only SQL files are allowed.'
        ];
    }
    
    // NEW SECURITY FEATURE: Validate backup file signature
    $fileContent = file_get_contents($uploadedFile['tmp_name']);
    if (!$fileContent) {
        return [
            'success' => false,
            'message' => 'Cannot read uploaded file.'
        ];
    }
    
    // Check if this is a valid backup file created by our system
    if (!isValidBackupFile($fileContent)) {
        return [
            'success' => false,
            'message' => 'Invalid backup file. Only files created by this system are allowed.'
        ];
    }
    
    // Create uploads directory if it doesn't exist
    $uploadDir = '../backups/uploads/';
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            return [
                'success' => false,
                'message' => 'Cannot create upload directory.'
            ];
        }
    }
    
    // Generate unique filename
    $filename = 'restore_' . date('Y-m-d_H-i-s') . '_' . uniqid() . '.sql';
    $filePath = $uploadDir . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($uploadedFile['tmp_name'], $filePath)) {
        return [
            'success' => false,
            'message' => 'Failed to save uploaded file.'
        ];
    }
    
    // Rest of your existing restore logic...
    try {
        // Read SQL file
        $sqlContent = file_get_contents($filePath);
        if ($sqlContent === false) {
            throw new Exception('Cannot read SQL file.');
        }
        
        // Disable foreign key checks
        $conn->exec("SET FOREIGN_KEY_CHECKS = 0");
        
        // Split SQL file into individual queries
        $queries = explode(';', $sqlContent);
        $successfulQueries = 0;
        $totalQueries = count($queries);
        
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                try {
                    $conn->exec($query);
                    $successfulQueries++;
                } catch (PDOException $e) {
                    error_log("Query failed: " . $e->getMessage());
                    // Continue with next query
                }
            }
        }
        
        // Re-enable foreign key checks
        $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
        
        // Log restore activity
        $userId = getCurrentUserId();
        $sql = "INSERT INTO " . BACKUP_HISTORY_TABLE . " 
                (backup_name, file_path, file_size, backup_type, status, created_by) 
                VALUES (?, ?, ?, 'restore', 'success', ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'Restore: ' . $uploadedFile['name'],
            $filePath,
            formatFileSize($uploadedFile['size']),
            $userId
        ]);
        
        return [
            'success' => true,
            'message' => "Database restored successfully. $successfulQueries/$totalQueries queries executed."
        ];
        
    } catch (Exception $e) {
        // Re-enable foreign key checks in case of error
        $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
        
        // Clean up uploaded file
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        return [
            'success' => false,
            'message' => 'Restore failed: ' . $e->getMessage()
        ];
    }
}

function isValidBackupFile($fileContent) {
    $lines = explode("\n", $fileContent);
    
    // Check for our specific headers in first few lines
    if (count($lines) >= 3) {
        $hasValidHeader = strpos($lines[0], "-- Database Backup") === 0 ||
                         strpos($lines[0], "-- Database Auto Backup") === 0 ||
                         strpos($lines[0], "-- Spot777Cafe Data Export") === 0;
        $hasSystemInfo = strpos($lines[2], "-- System: Spot777Cafe") === 0 ||
                        strpos($lines[3] ?? '', "-- System: Spot777Cafe") === 0;
        
        if ($hasValidHeader && $hasSystemInfo) {
            return true;
        }
        
        // Additional check for auto backup format
        if (strpos($lines[0], "-- Database Auto Backup") === 0) {
            return true;
        }
    }
    
    // More flexible check - look for any line containing our system identifier
    foreach ($lines as $line) {
        if (strpos($line, "-- System: Spot777Cafe") !== false) {
            return true;
        }
        if (strpos($line, "Spot777Cafe") !== false) {
            return true;
        }
    }
    
    return false;
}

function createAutoBackup() {
    global $conn;
    
    // Check if auto-backup is enabled and it's time for weekly backup
    if (!shouldRunAutoBackup()) {
        return [
            'success' => false,
            'message' => 'Auto backup not scheduled to run at this time'
        ];
    }
    
    // Create backups directory if it doesn't exist
    if (!file_exists(BACKUP_DIR)) {
        if (!mkdir(BACKUP_DIR, 0755, true)) {
            error_log("Failed to create backup directory: " . BACKUP_DIR);
            return [
                'success' => false,
                'message' => 'Failed to create backup directory'
            ];
        }
    }
    
    // Check if directory is writable
    if (!is_writable(BACKUP_DIR)) {
        error_log("Backup directory is not writable: " . BACKUP_DIR);
        return [
            'success' => false,
            'message' => 'Backup directory is not writable'
        ];
    }
    
    $backupName = 'auto_backup_' . date('Y-m-d_H-i-s') . '.sql';
    $backupPath = BACKUP_DIR . $backupName;
    
    try {
        error_log("Starting auto backup process: " . $backupPath);
        
        // Get all tables
        $tables = array();
        $result = $conn->query("SHOW TABLES");
        
        if (!$result) {
            throw new Exception("Failed to get tables: " . implode(", ", $conn->errorInfo()));
        }
        
        while($row = $result->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
        
        error_log("Found " . count($tables) . " tables to backup");
        
        $output = "-- Database Auto Backup\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $output .= "-- System: Spot777Cafe v1.0\n";
        $output .= "-- Type: Weekly Auto Backup\n";
        $output .= "-- Database: dbspot777coffee\n";
        
        $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach($tables as $table) {
            error_log("Backing up table: " . $table);
            
            // Add table structure
            $output .= "--\n-- Table structure for table `$table`\n--\n";
            $output .= "DROP TABLE IF EXISTS `$table`;\n";
            
            $createTable = $conn->query("SHOW CREATE TABLE `$table`");
            if (!$createTable) {
                throw new Exception("Failed to get structure for table: $table");
            }
            
            $row = $createTable->fetch(PDO::FETCH_NUM);
            $output .= $row[1] . ";\n\n";
            
            // Add table data
            $data = $conn->query("SELECT * FROM `$table`");
            if (!$data) {
                throw new Exception("Failed to get data for table: $table");
            }
            
            $rowCount = $data->rowCount();
            
            if ($rowCount > 0) {
                $output .= "--\n-- Dumping data for table `$table`\n--\n";
                $output .= "INSERT INTO `$table` VALUES\n";
                
                $rows = array();
                while($row = $data->fetch(PDO::FETCH_ASSOC)) {
                    $values = array();
                    foreach($row as $value) {
                        if ($value === null) {
                            $values[] = "NULL";
                        } else {
                            $values[] = "'" . addslashes($value) . "'";
                        }
                    }
                    $rows[] = "(" . implode(',', $values) . ")";
                }
                $output .= implode(",\n", $rows) . ";\n\n";
            }
        }
        
        $output .= "SET FOREIGN_KEY_CHECKS=1;\n";
        
        // Write backup file
        error_log("Writing auto backup file: " . $backupPath);
        if(file_put_contents($backupPath, $output)) {
            $fileSize = formatFileSize(filesize($backupPath));
            error_log("Auto backup file created successfully: " . $fileSize);
            
            // Log to backup history
            $userId = getCurrentUserId();
            $sql = "INSERT INTO " . BACKUP_HISTORY_TABLE . " 
                    (backup_name, file_path, file_size, backup_type, status, created_by) 
                    VALUES (?, ?, ?, 'auto', 'success', ?)";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt->execute([$backupName, $backupPath, $fileSize, $userId])) {
                throw new Exception("Failed to log auto backup history");
            }
            
            // Update last auto backup timestamp
            updateLastAutoBackupTime();
            
            return [
                'success' => true,
                'file_path' => $backupPath,
                'file_size' => $fileSize,
                'message' => 'Auto backup created successfully'
            ];
        } else {
            throw new Exception("Failed to write auto backup file. Check directory permissions.");
        }
        
    } catch (Exception $e) {
        error_log("Auto Backup Error: " . $e->getMessage());
        
        // Log failed auto backup
        try {
            $userId = getCurrentUserId();
            $sql = "INSERT INTO " . BACKUP_HISTORY_TABLE . " 
                    (backup_name, file_path, file_size, backup_type, status, created_by) 
                    VALUES (?, ?, ?, 'auto', 'failed', ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$backupName, $backupPath, '0B', $userId]);
        } catch (Exception $logError) {
            error_log("Failed to log auto backup error: " . $logError->getMessage());
        }
        
        return [
            'success' => false,
            'message' => 'Auto backup failed: ' . $e->getMessage()
        ];
    }
}

// Check if auto backup should run
function shouldRunAutoBackup() {
    // Get last auto backup time from database or file
    $lastBackupTime = getLastAutoBackupTime();
    
    if (!$lastBackupTime) {
        // Never run before, run now
        return true;
    }
    
    // Check if a week has passed since last auto backup
    $oneWeekAgo = strtotime('-1 week');
    $lastBackupTimestamp = strtotime($lastBackupTime);
    
    return ($lastBackupTimestamp <= $oneWeekAgo);
}

// Get last auto backup time
function getLastAutoBackupTime() {
    $configFile = BACKUP_DIR . 'auto_backup_config.json';
    
    if (file_exists($configFile)) {
        $config = json_decode(file_get_contents($configFile), true);
        return $config['last_auto_backup'] ?? null;
    }
    
    return null;
}

// Update last auto backup time
function updateLastAutoBackupTime() {
    $configFile = BACKUP_DIR . 'auto_backup_config.json';
    $config = [
        'last_auto_backup' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT));
}

// Get auto backup settings
function getAutoBackupSettings() {
    $configFile = BACKUP_DIR . 'auto_backup_config.json';
    
    if (file_exists($configFile)) {
        return json_decode(file_get_contents($configFile), true);
    }
    
    // Default settings
    return [
        'enabled' => true,
        'frequency' => 'weekly',
        'last_auto_backup' => null,
        'max_auto_backups' => 4,
        'created_at' => date('Y-m-d H:i:s')
    ];
}


// Initialize backup history table on first run
createBackupHistoryTable();
?>
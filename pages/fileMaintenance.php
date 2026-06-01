<?php 
session_start();
if(!(isset($_SESSION['role']))){
    header("location:login.php");
}
$role = $_SESSION['role'];
if($role === 'Cashier'){
    header("location: errorPage.php");
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

require_once "php/function.php";
require_once "php/backup_functions.php"; 

include "includes/sidebar.php"; 
?>

<style>
    body{
        overflow-x: hidden;
    }
    button, .mobiletoggle{
            display: none;
    } 
    aside, #mobileSidenav{
        display: none;
    }

    @media only screen and (max-width: 1199px){
        .destoptoggle{
            visibility: hidden;
        }
        button, .mobiletoggle{
            display: block;
        } 
        #mobileSidenav {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
            z-index: 9999;
            width: 280px !important;
        }
        #mobileSidenav.sidenav-shown {
            display: block;
            transform: translateX(0);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }
        .sidenav-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9998;
        }
        .mobiletoggle {
            display: block !important;
        }
        
    }

    /* Enhanced Minimalist Styles */
    .action-card {
        background: #ffffff;
        border: 1px solid #e8ecef;
        border-radius: 16px;
        padding: 2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    
    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .action-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        gap: 1rem;
    }
    
    .action-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
        position: relative;
    }
    
    .action-icon.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .action-icon.info {
        background: linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%);
        color: white;
    }
    
    .action-content h5 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }
    
    .action-content p {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0;
        line-height: 1.5;
    }
    
    .action-button {
        width: 100%;
        padding: 0.875rem 1.5rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9375rem;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .action-button.btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    

    
    .action-button i {
        margin-right: 0.5rem;
    }
    

    
    .upload-section h6 {
        font-size: 0.875rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .custom-file-upload {
        position: relative;
        display: flex;
        gap: 0.75rem;
    }
    
    .custom-file-upload input[type="file"] {
        padding: 0.75rem 1rem;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    
    .custom-file-upload input[type="file"]:hover {
        border-color: #94a3b8;
        background: #ffffff;
    }
    
    .custom-file-upload input[type="file"]:focus {
        outline: none;
        border-color: #667eea;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .custom-file-upload button {
        padding: 0.75rem 1.75rem;
        background: linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .file-info {
        display: block;
        margin-top: 0.75rem;
        font-size: 0.8125rem;
        color: #64748b;
    }
    
    .file-info strong {
        color: #475569;
    }
    
    /* History Card Styling */
    .backup-history-item {
        border-left: 4px solid #007bff;
        padding-left: 1rem;
        margin-bottom: 1rem;
    }
    
    .backup-success {
        border-left-color: #28a745;
    }
    
    .backup-warning {
        border-left-color: #ffc107;
    }
    
    .backup-danger {
        border-left-color: #dc3545;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .action-card {
            padding: 1.5rem;
        }
        
        .action-icon {
            width: 48px;
            height: 48px;
            font-size: 1.25rem;
        }
        
        .custom-file-upload {
            flex-direction: column;
        }
        
        .custom-file-upload button {
            width: 100%;
        }
    }
</style>

<?php
    include "./includes/side_Bar.php";
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
   <!-- Navbar -->
<?php include "includes/nav_bar.php";?>
<!--end Navbar -->
    <div class="container-fluid">
        <h4 class="text-dark fw-semibold mb-3 mt-3">File Maintenance</h4>
         <div class="row">
            <div class="col col-lg-6">
                <!-- auto backup -->
                <div class="action-card">
                    <div class="action-header">
                        <div class="action-icon" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white;">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div class="action-content">
                            <h5>Automatic Backup</h5>
                            <p>Configure automatic weekly backups</p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="autoBackupToggle" checked>
                                <label class="form-check-label" for="autoBackupToggle">
                                    Enable Weekly Auto Backup
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-outline-primary" onclick="runAutoBackupNow()">
                                <i class="fas fa-play me-1"></i>Run Auto Backup Now
                            </button>
                        </div>
                    </div>
                    
                    <!-- <div class="mt-3">
                        <small class="text-muted">
                            <strong>Last Auto Backup:</strong> <span id="lastBackupText"><?php 
                                $autoBackupSettings = getAutoBackupSettings();
                                echo $autoBackupSettings['last_auto_backup'] ?? 'Never'; 
                            ?></span> | 
                            <strong>Next Auto Backup:</strong> <span id="nextBackupText"><?php 
                                $lastBackup = $autoBackupSettings['last_auto_backup'] ?? 'Never';
                                echo $lastBackup === 'Never' ? 'Soon' : date('Y-m-d H:i:s', strtotime($lastBackup . ' +1 week'));
                            ?></span>
                        </small>
                    </div> -->
                </div>
            </div>
            <div class="col col-lg-6">
                <!-- Database Backup Card -->
                <div class="action-card" style="height: 100%;">
                    <div class="action-header">
                        <div class="action-icon primary">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="action-content">
                            <h5>Database Backup</h5>
                            <p>Create a complete snapshot of your database</p>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100" onclick="createBackup()">
                        <i class="fas fa-download me-2"></i>Create Backup
                    </button>
                </div>
            </div>
         </div>
            <div class="action-card mb-4 mt-4">
                <div class="action-header">
                    <div class="action-icon info">
                        <i class="fas fa-upload"></i>
                    </div>
                    <div class="action-content">
                        <h5>Restore Database</h5>
                        <p>Upload and restore from a previous backup</p>
                    </div>
                </div>
                <div class="upload-section">
                    <h6>Select Backup File</h6>
                    <form id="uploadForm" enctype="multipart/form-data" onsubmit="uploadBackupFile(event)">
                        <div class="custom-file-upload">
                            <input type="file" class="form-control h-50" name="backup_file" accept=".sql,.backup" required>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-1"></i>Upload & Restore
                            </button>
                        </div>
                        <small class="file-info">
                            <strong>Supported:</strong> SQL files created by this system only • <strong>Max size:</strong> 100MB
                        </small>
                    </form>
                </div>
            </div>
        <!-- Backup History -->
        <div class="card">
            <div class="card-header bg-white p-3 m-0">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Backup History
                </h5>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="datatablesSimple">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th>Backup Name</th>
                                <th>Date Created</th>
                                <th>File Size</th>
                                <th>type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $backupHistory = getBackupHistory();
                            if(empty($backupHistory)) {
                                echo '<tr><td colspan="6" class="text-center text-muted py-4">No backup history found</td></tr>';
                            } else {
                                foreach($backupHistory as $backup) {
                                    $statusClass = '';
                                    if($backup['status'] === 'success') $statusClass = 'text-success';
                                    if($backup['status'] === 'warning') $statusClass = 'text-warning';
                                    if($backup['status'] === 'failed') $statusClass = 'text-danger';
                                    
                                    echo "
                                    <tr>
                                        <td>{$backup['backup_name']}</td>
                                        <td>{$backup['created_at']}</td>
                                        <td>{$backup['file_size']}</td>
                                        <td>{$backup['backup_type']}</td>
                                        <td><span class='$statusClass'>{$backup['status']}</span></td>
                                        <td>
                                            <div class='btn-group btn-group-sm'>
                                                <button class='btn btn-outline-success' onclick='downloadBackup(\"{$backup['file_path']}\")'>
                                                    <i class='fas fa-download'></i>
                                                </button>
                                               
                                            </div>
                                        </td>
                                    </tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>    
        </div>
    </div>
</main>

<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="../assets/js/plugins/chartjs.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

<script>
// SweetAlert configuration
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

function showAlert(icon, title, text = '') {
    if (icon === 'success' && !text) {
        // Use toast for simple success messages
        Toast.fire({
            icon: icon,
            title: title
        });
    } else {
        // Use modal for errors and important messages
        Swal.fire({
            icon: icon,
            title: title,
            text: text,
            confirmButtonColor: '#3085d6'
        });
    }
}

function showLoading(title = 'Processing...') {
    Swal.fire({
        title: title,
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });
}

function hideLoading() {
    Swal.close();
}


function runAutoBackupNow() {
    showLoading('Running automatic backup...');
    
    fetch('php/backup_functions.php?action=auto_backup')
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if(data.success) {
            showAlert('success', 'Auto Backup Completed!', `File: ${data.file_path}\nSize: ${data.file_size}`);
            
            // Update the backup info text dynamically
            const now = new Date();
            document.getElementById('lastBackupText').textContent = data.timestamp || new Date().toLocaleString();
            
            // Calculate next backup (1 week from now)
            const nextBackupDate = new Date();
            nextBackupDate.setDate(nextBackupDate.getDate() + 7);
            document.getElementById('nextBackupText').textContent = nextBackupDate.toLocaleString();
            
        } else {
            showAlert('error', 'Auto Backup Failed', data.message || 'Failed to create auto backup.');
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('error', 'Network Error', 'Unable to run auto backup. Please check your connection.');
        console.error('Error:', error);
    });
}

// Check and run auto backup on page load if needed
function checkAutoBackup() {
    fetch('php/backup_functions.php?action=check_auto_backup')
    .then(response => response.json())
    .then(data => {
        if(data.should_run) {
            // Optionally show a notification that auto backup will run
            console.log('Auto backup is due to run');
        }
    })
    .catch(error => {
        console.error('Error checking auto backup:', error);
    });
}

// Call on page load
document.addEventListener('DOMContentLoaded', function() {
    checkAutoBackup();
});


function createBackup() {
    showLoading('Creating database backup...');
    
    fetch('php/backup_functions.php?action=create_backup')
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if(data.success) {
            showAlert('success', 'Backup Created Successfully!', `File: ${data.file_path}\nSize: ${data.file_size}`);
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showAlert('error', 'Backup Failed', data.message || 'Failed to create backup. Please try again.');
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('error', 'Network Error', 'Unable to connect to server. Please check your connection and try again.');
        console.error('Error:', error);
    });
}

function exportData(format) {
    const formatNames = {
        'sql': 'SQL',
        'csv': 'CSV', 
        'json': 'JSON'
    };
    
    Swal.fire({
        title: `Export as ${formatNames[format]}?`,
        text: `This will download all database tables in ${formatNames[format]} format.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, export now!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading(`Exporting data as ${formatNames[format]}...`);
            
            // Open in new tab to trigger download
            const exportWindow = window.open(`php/backup_functions.php?action=export_data&format=${format}`, '_blank');
            
            // Check if download started (this is a basic implementation)
            setTimeout(() => {
                hideLoading();
                if (exportWindow && !exportWindow.closed) {
                    exportWindow.close();
                }
                showAlert('success', 'Export Started', 'Your data export has started. Check your downloads folder.');
            }, 2000);
        }
    });
}

function downloadBackup(filePath) {
    showLoading('Creating password-protected backup...');
    
    // Open in new tab to trigger download
    const downloadWindow = window.open(`php/backup_functions.php?action=download&file=${encodeURIComponent(filePath)}`, '_blank');
    
    // Check if download was successful
    const checkDownload = setTimeout(() => {
        // Try to check if the window is still open (basic check)
        if (downloadWindow && !downloadWindow.closed) {
            downloadWindow.close();
            hideLoading();
            
            // Show password information to user
            Swal.fire({
                title: 'Download Complete',
                html: `
                    <div class="text-start">
                        <p>Your backup file has been downloaded as a password-protected ZIP file.</p>
                        <div class="alert alert-info mt-3">
                            <strong>Password Format:</strong><br>
                            YourFirstName + Last 4 digits of your phone number<br>
                            <small class="text-muted">Example: Nathaniel1234</small>
                        </div>
                        <p class="mt-2"><small>Please keep this password secure to access the backup file.</small></p>
                    </div>
                `,
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });
        }
    }, 3000);
    
    // Fallback in case the download takes longer
    setTimeout(() => {
        hideLoading();
        if (downloadWindow && !downloadWindow.closed) {
            downloadWindow.close();
        }
    }, 10000);
}

function deleteBackup(backupId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this! The backup file will be permanently deleted.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading('Deleting backup...');
            
            fetch('php/backup_functions.php?action=delete_backup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `backup_id=${backupId}`
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if(data.success) {
                    showAlert('success', 'Backup Deleted!', 'The backup has been permanently deleted.');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert('error', 'Deletion Failed', data.message || 'Failed to delete backup. Please try again.');
                }
            })
            .catch(error => {
                hideLoading();
                showAlert('error', 'Network Error', 'An error occurred while deleting the backup.');
                console.error('Error:', error);
            });
        }
    });
}

function saveAutoBackupConfig() {
    const formData = new FormData(document.getElementById('autoBackupForm'));
    
    showLoading('Saving configuration...');
    
    fetch('php/backup_functions.php?action=save_auto_backup', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if(data.success) {
            showAlert('success', 'Configuration Saved!', 'Auto backup settings have been updated successfully.');
            $('#autoBackupModal').modal('hide');
        } else {
            showAlert('error', 'Save Failed', data.message || 'Failed to save configuration. Please try again.');
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('error', 'Network Error', 'Unable to save configuration. Please check your connection.');
        console.error('Error:', error);
    });
}

// Cleanup old backups function (if you want to add this feature)
function cleanupOldBackups() {
    Swal.fire({
        title: 'Cleanup Old Backups?',
        text: 'This will permanently delete backup files older than the specified retention period.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, cleanup now!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading('Cleaning up old backups...');
            
            fetch('php/backup_functions.php?action=cleanup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'days=30'
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if(data.success) {
                    showAlert('success', 'Cleanup Completed!', `${data.deleted} old backups were deleted.`);
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    showAlert('error', 'Cleanup Failed', data.message || 'Failed to cleanup old backups.');
                }
            })
            .catch(error => {
                hideLoading();
                showAlert('error', 'Network Error', 'Unable to perform cleanup. Please try again.');
                console.error('Error:', error);
            });
        }
    });
}

//handle the restore button
function uploadBackupFile(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const fileInput = event.target.querySelector('input[type="file"]');
    
    if (fileInput.files.length === 0) {
        showAlert('error', 'No file selected', 'Please select a backup file to upload.');
        return;
    }
    
    // Show confirmation dialog for restore operation
    Swal.fire({
        title: 'Restore Database?',
        text: 'This will replace your current database with the backup data. This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, restore database!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading('Uploading and restoring backup...');
            
            fetch('php/backup_functions.php?action=upload_restore', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if(data.success) {
                    showAlert('success', 'Restore Successful!', 'Database has been restored from backup. The page will reload.');
                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                } else {
                    showAlert('error', 'Restore Failed', data.message || 'Failed to restore database from backup.');
                }
            })
            .catch(error => {
                hideLoading();
                showAlert('error', 'Upload Error', 'Unable to upload file. Please try again.');
                console.error('Error:', error);
            });
        }
    });
}

// Mobile sidebar setup
document.addEventListener('DOMContentLoaded', function() {
    setupMobileSidebar();
    
    function setupMobileSidebar() {
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
        const mobileSidenav = document.getElementById('mobileSidenav');
        const sidenavBackdrop = document.getElementById('sidenavBackdrop');
        
        if (mobileSidebarToggle && mobileSidenav) {
            mobileSidebarToggle.addEventListener('click', function() {
                mobileSidenav.classList.add('sidenav-shown');
                sidenavBackdrop.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });
            
            if (sidenavBackdrop) {
                sidenavBackdrop.addEventListener('click', function() {
                    mobileSidenav.classList.remove('sidenav-shown');
                    sidenavBackdrop.style.display = 'none';
                    document.body.style.overflow = '';
                });
            }
            
            const mobileMenuLinks = mobileSidenav.querySelectorAll('.nav-link');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (!this.getAttribute('data-bs-toggle') || this.getAttribute('data-bs-toggle') !== 'collapse') {
                        mobileSidenav.classList.remove('sidenav-shown');
                        sidenavBackdrop.style.display = 'none';
                        document.body.style.overflow = '';
                    }
                });
            });
        }
    }
});
</script>
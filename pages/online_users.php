<?php
session_start();
if(!(isset($_SESSION['employee_id']))){
    header("location:login.php");
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

require_once "php/db.php";
require_once "php/function.php";

// Function to get online users
function getOnlineUsers() {
    global $conn;
    try {
        // First, clean up expired sessions
        cleanExpiredSessions();
        
        // Consider users active if they've had activity in the last 15 minutes
        $timeout = 15 * 60; // 15 minutes in seconds
        $lastActiveTime = date('Y-m-d H:i:s', time() - $timeout);
        
        $query = "SELECT e.employee_id, e.fname, e.lname, e.image_path, r.role, 
                         s.session_id, s.last_activity, s.ip_address
                  FROM user_sessions s
                  JOIN employee e ON s.employee_id = e.employee_id
                  JOIN role r ON e.roleID = r.roleID
                  WHERE s.last_activity > ? 
                  AND e.isActive = 1 
                  AND e.isDeleted = 0
                  ORDER BY s.last_activity DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute([$lastActiveTime]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $th) {
        error_log("Error getting online users: " . $th->getMessage());
        return [];
    }
}


// Helper function to format idle duration
function formatDuration($seconds) {
    if ($seconds < 60) {
        return 'Just now';
    } elseif ($seconds < 120) {
        return '1 min ago';
    } elseif ($seconds < 3600) {
        $minutes = floor($seconds / 60);
        return $minutes . ' mins ago';
    } elseif ($seconds < 7200) {
        return '1 hour ago';
    } elseif ($seconds < 86400) {
        $hours = floor($seconds / 3600);
        return $hours . ' hours ago';
    } elseif ($seconds < 172800) {
        return '1 day ago';
    } else {
        $days = floor($seconds / 86400);
        return $days . ' days ago';
    }
}

$onlineUsers = getOnlineUsers();
$onlineCount = count($onlineUsers);
?>

<!-- sidebar -->
<?php include "includes/sidebar.php"; ?>

<style>
body {
    overflow-x: hidden;
}

.card {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border-radius: 0.5rem;
}

.card-header {
    color: white;
    border-radius: 0.5rem 0.5rem 0 0 !important;
    padding: 1.25rem 1.5rem;
}

.table th {
    background-color: #f8f9fa;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
}

.online-status {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
}

.status-online {
    background-color: #28a745;
}

.status-offline {
    background-color: #6c757d;
}

.last-active {
    font-size: 0.875rem;
    color: #6c757d;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.badge-online {
    background-color: #28a745;
}

.badge-offline {
    background-color: #6c757d;
}

.summary-card {
    background: linear-gradient(135deg, #4B2C20, #CBB092);
    color: white;
    border-radius: 0.5rem;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.summary-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.summary-label {
    font-size: 0.875rem;
    opacity: 0.9;
}


</style>

<?php include "./includes/side_Bar.php"; ?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <!-- Navbar -->
    <?php include "includes/nav_bar.php"; ?>
    <!--end navbar -->
    
    <div class="container-fluid py-4">
        <!-- Summary Card -->
        <div class="row">
            <div class="col-12">
                <div class="summary-card">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="summary-number"><?= $onlineCount ?></div>
                            <div class="summary-label">Users Currently Online</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0 text-dark fw-semibold">Online Users</h5>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary me-2">Last updated: <?= date('H:i:s') ?></span>
                    <button type="button" class="btn btn-sm btn-outline-primary m-0" onclick="location.reload()">
                        <i class="fas fa-sync-alt me-1"></i>
                        Refresh
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($onlineUsers)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No users currently online</h5>
                        <p class="text-muted">Users will appear here when they log in and are active.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="small text-uppercase text-muted bg-light">
                                <tr>
                                    <th class="ps-4">User</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Last Activity</th>
                                    <th class="text-end pe-4">Idle Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($onlineUsers as $user): 
                                    $lastActivity = strtotime($user['last_activity']);
                                    $currentTime = time();
                                    $timeDiff = $currentTime - $lastActivity;
                                    $duration = formatDuration($timeDiff);
                                ?>
                                <tr class="border-top">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($user['image_path'])): ?>
                                                <img src="uploads/employees/<?= htmlspecialchars($user['image_path']) ?>" 
                                                    alt="Profile" class="user-avatar me-3">
                                            <?php else: ?>
                                                <div class="user-avatar bg-light d-flex align-items-center justify-content-center me-3">
                                                    <i class="fas fa-user text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-semibold"><?= htmlspecialchars($user['fname'] . ' ' . $user['lname']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($user['role']) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge status-badge badge-online">
                                            Online
                                        </span>
                                    </td>
                                    <td>
                                        <div class="last-active">
                                            <?= date('M j, Y g:i A', strtotime($user['last_activity'])) ?>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <small class="text-muted idle-time" 
                                                data-last-activity="<?= htmlspecialchars($user['last_activity']) ?>">
                                            <?= $duration ?>
                                        </small>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
// Auto-refresh every 30 seconds
// setTimeout(function() {
//     location.reload();
// }, 30000);

function formatDuration(seconds) {
    if (seconds < 60) {
        return 'Just now';
    } else if (seconds < 3600) {
        const minutes = Math.floor(seconds / 60);
        return minutes + ' min' + (minutes > 1 ? 's' : '') + ' ago';
    } else if (seconds < 86400) {
        const hours = Math.floor(seconds / 3600);
        return hours + ' hour' + (hours > 1 ? 's' : '') + ' ago';
    } else {
        const days = Math.floor(seconds / 86400);
        return days + ' day' + (days > 1 ? 's' : '') + ' ago';
    }
}

</script>

<script>
// Real-time duration updates
function updateDurations() {
    document.querySelectorAll('tbody tr').forEach(row => {
        const lastActiveCell = row.querySelector('.last-active');
        const durationCell = row.querySelector('.text-end small');
        
        if (lastActiveCell && durationCell) {
            const lastActiveText = lastActiveCell.textContent.trim();
            const lastActiveDate = new Date(lastActiveText);
            const now = new Date();
            const diffSeconds = Math.floor((now - lastActiveDate) / 1000);
            
            durationCell.textContent = formatDuration(diffSeconds);
            durationCell.title = 'Idle for ' + formatDuration(diffSeconds);
        }
    });
}

// Update durations every minute
setInterval(updateDurations, 60000);

// Initial update
document.addEventListener('DOMContentLoaded', updateDurations);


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

document.addEventListener('DOMContentLoaded', function() {
    setupMobileSidebar();
    
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidenav = document.querySelector('.sidenav');
    const mainContent = document.querySelector('.main-content');
    
    if (sidebarToggle && sidenav && mainContent) {
        sidebarToggle.addEventListener('click', function() {
            // Only toggle on screens 900px and wider
            if (window.innerWidth >= 900) {
                sidenav.classList.toggle('sidenav-hidden');
                mainContent.classList.toggle('main-content-expanded');
            }
        });
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth < 900) {
            // Ensure sidebar is visible on smaller screens
            if (sidenav) sidenav.classList.remove('sidenav-hidden');
            if (mainContent) mainContent.classList.remove('main-content-expanded');
        }
    });
});
</script>

<!-- footer -->
<?php
 include "includes/footer.php";
  ?>
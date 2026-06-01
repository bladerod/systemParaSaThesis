
<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))) {
        header("location:login.php");
    }
    require_once "php/db.php";
    require_once "php/function.php";
    
    $filter = [];
    if (isset($_GET['filter_product'])) $filter['product_id'] = $_GET['filter_product'];
    if (isset($_GET['date_from'])) $filter['date_from'] = $_GET['date_from'];
    if (isset($_GET['date_to'])) $filter['date_to'] = $_GET['date_to'];
    if (isset($_GET['action_type'])) $filter['action'] = $_GET['action_type'];
    
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

    // Get data for display
    $inventoryLogs = getInventoryLogs($filter);
?>
  
<!-- sidebar -->
<?php include "includes/sidebar.php"; ?>

<link rel="stylesheet" href="style/inventoryModule.css">
<?php
    include "./includes/side_Bar.php";
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <!-- Navbar -->
   <?php include "includes/nav_bar.php";?>
    <!--end navbar -->
    

    <div class="container-fluid py-4">
            <!-- History Tab -->
            <h5 class="mb-3">Audit Trail</h5>
            
            <div class="filter-section">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="page" value="inventory">
                    <div class="col-md-3">
                        <label class="form-label">Ingredient</label>
                        <select class="form-select" name="filter_ingredient">
                            <option value="">All Ingredients</option>
                            <?php
                            $ingredients = getAllIngredients();
                            while($ingredient = $ingredients->fetch()): 
                                $selected = (isset($_GET['filter_ingredient']) && $_GET['filter_ingredient'] == $ingredient['id']) ? 'selected' : '';
                            ?>
                                <option value="<?= $ingredient['id'] ?>" <?= $selected ?>>
                                    <?= htmlspecialchars($ingredient['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Action Type</label>
                        <select class="form-select" name="action_type">
                            <option value="">All Actions</option>
                            <option value="add" <?= (isset($_GET['action_type']) && $_GET['action_type'] == 'add') ? 'selected' : '' ?>>Add</option>
                            <option value="subtract" <?= (isset($_GET['action_type']) && $_GET['action_type'] == 'subtract') ? 'selected' : '' ?>>Subtract</option>
                            <option value="set" <?= (isset($_GET['action_type']) && $_GET['action_type'] == 'set') ? 'selected' : '' ?>>Set</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date From</label>
                        <input type="date" class="form-control" name="date_from" value="<?= $_GET['date_from'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date To</label>
                        <input type="date" class="form-control" name="date_to" value="<?= $_GET['date_to'] ?? '' ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2 mb-0" style="padding: 11px 20px;">Apply</button>
                        <a href="auditTrail.php" class="btn btn-outline-secondary mb-0">Clear</a>
                    </div>
                </form>
            </div>
            
            <div class="card inventory-card">
                <div class="card-header bg-white p-3">
                    <h5 class="mb-0 text-dark fw-semibold">Recent Changes</h5>
                </div>
                <div class="card-body m-3 p-0">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                            <thead class="small text-uppercase text-muted bg-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>Ingredient</th>
                                    <th>Action</th>
                                    <th>Quantity</th>
                                    <th>Old Volume</th>
                                    <th>New Volume</th>
                                    <th>Employee</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Get filter parameters for ingredient logs
                                $ingredient_filter = [];
                                if (isset($_GET['filter_ingredient'])) $ingredient_filter['ingredient_id'] = $_GET['filter_ingredient'];
                                if (isset($_GET['date_from'])) $ingredient_filter['date_from'] = $_GET['date_from'];
                                if (isset($_GET['date_to'])) $ingredient_filter['date_to'] = $_GET['date_to'];
                                if (isset($_GET['action_type'])) $ingredient_filter['action'] = $_GET['action_type'];
                                
                                $ingredientLogs = getIngredientLogs($ingredient_filter);
                                while($log = $ingredientLogs->fetch()): 
                                    $log_class = '';
                                    if ($log['action'] == 'add') $log_class = 'log-add';
                                    if ($log['action'] == 'subtract') $log_class = 'log-subtract';
                                    if ($log['action'] == 'set') $log_class = 'log-set';
                                ?>
                                    <tr class="border-top">
                                        <td class="ps-4"><?= date('M j, Y h:i A', strtotime($log['log_date'])) ?></td>
                                        <td><?= htmlspecialchars($log['ingredient_name']) ?></td>
                                        <td>
                                            <span class="badge <?= 
                                                $log['action'] == 'add' ? 'bg-success' : 
                                                ($log['action'] == 'subtract' ? 'bg-danger' : 'bg-info')
                                            ?>">
                                                <?= ucfirst($log['action']) ?>
                                            </span>
                                        </td>
                                        <td><?= $log['quantity'] ?></td>
                                        <td><?= $log['old_stock'] ?></td>
                                        <td><?= $log['new_stock'] ?></td>
                                        <td><?= htmlspecialchars($log['employee_name']) ?></td>
                                        <td><?= !empty($log['reason']) ? htmlspecialchars($log['reason']) : '<span class="text-muted">N/A</span>' ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php if ($ingredientLogs->rowCount() == 0): ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-3">No ingredient changes found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<script>
    // Sidebar toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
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
    function setupMobileSidebar() {
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
        const mobileSidenav = document.getElementById('mobileSidenav');
        const sidenavBackdrop = document.getElementById('sidenavBackdrop');
        
        if (mobileSidebarToggle && mobileSidenav) {
            // Toggle sidebar when burger icon is clicked
            mobileSidebarToggle.addEventListener('click', function() {
                mobileSidenav.classList.add('sidenav-shown');
                sidenavBackdrop.style.display = 'block';
                document.body.style.overflow = 'hidden'; // Prevent scrolling when sidebar is open
            });
            
            // Close sidebar when backdrop is clicked
            if (sidenavBackdrop) {
                sidenavBackdrop.addEventListener('click', function() {
                    mobileSidenav.classList.remove('sidenav-shown');
                    sidenavBackdrop.style.display = 'none';
                    document.body.style.overflow = ''; // Re-enable scrolling
                });
            }
            
            // Close sidebar when a menu item is clicked (on mobile)
            const mobileMenuLinks = mobileSidenav.querySelectorAll('.nav-link');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    // Only close if it's not a dropdown toggle
                    if (!this.getAttribute('data-bs-toggle') || this.getAttribute('data-bs-toggle') !== 'collapse') {
                        mobileSidenav.classList.remove('sidenav-shown');
                        sidenavBackdrop.style.display = 'none';
                        document.body.style.overflow = ''; // Re-enable scrolling
                    }
                });
            });
        }
    }
    setupMobileSidebar();
</script>
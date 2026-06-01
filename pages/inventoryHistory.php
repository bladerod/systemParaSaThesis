
<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))) {
        header("location:login.php");
    }
    require_once "php/db.php";
    require_once "php/function.php";
    
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

    $filter = [];
    if (isset($_GET['filter_product'])) $filter['product_id'] = $_GET['filter_product'];
    if (isset($_GET['date_from'])) $filter['date_from'] = $_GET['date_from'];
    if (isset($_GET['date_to'])) $filter['date_to'] = $_GET['date_to'];
    if (isset($_GET['action_type'])) $filter['action'] = $_GET['action_type'];
    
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
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl bg-white mt-3" id="navbarBlur" data-scroll="true">
        <div class="container-fluid py-1 px-3">
            <!-- button for desktop sidebar -->
            <button class="navbar me-2 mobiletoggle" type="button" id="mobileSidebarToggle" style="padding: 8px 10px; border: solid rgb(255, 255, 255); border-radius: 8px; background-color: #fff;">
                <span class="navbar-icon"><i class="fa fa-bars" aria-hidden="true"></i></span>
            </button>
            <!-- button for mobile sidebar -->
            <button class="navbar me-2 destoptoggle" type="button" id="sidebarToggle" >
                <span class="navbar-icon"><i class="fa fa-bars" aria-hidden="true"></i></span>
            </button>
            <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                <div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>
                <ul class="navbar-nav d-flex align-items-center justify-content-end">
                    <div class="dropdown me-2 ms-3">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-2">
                                    <img src="../pages/uploads/employees/<?= $_SESSION['image_path']?>" class="avatar avatar-sm rounded-circle" style="border: 1px solid #000;">
                                </div>
                                <span class="d-none d-md-block font-weight-bold"><?=$_SESSION['name']?></span>
                                <span class="" style="padding: 0 10px;">/</span>
                                <small class="text-muted"><?=$_SESSION['role']?></small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="profileDropdown">
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
                </ul>
            </div>
        </div>
    </nav>
    <!--end navbar -->
    

    <div class="container-fluid py-4">
            <!-- History Tab -->
            <h5 class="mb-3">Ingredient Inventory History</h5>
            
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
                        <button type="submit" class="btn btn-primary me-2">Apply Filters</button>
                        <a href="inventoryHistory.php" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </form>
            </div>
            
            <div class="card inventory-card">
                <div class="card-header bg-white p-3">
                    <h5 class="mb-0 text-dark fw-semibold">Recent Ingredient Changes</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                    <table id="historyTable" class="table table-hover align-middle mb-0">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Ingredient</th>
                                <th>Action</th>
                                <th>Quantity</th>
                                <th>Old Stock</th>
                                <th>New Stock</th>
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
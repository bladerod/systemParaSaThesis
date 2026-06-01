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

require_once "php/db.php";
require_once "php/function.php";
$showDiscount = showDiscount();
$showStatus = showStatus();

error_log("=== DISCOUNT DEBUG ===");
error_log("REQUEST METHOD: " . $_SERVER['REQUEST_METHOD']);
error_log("POST DATA: " . print_r($_POST, true));
error_log("SESSION ROLE: " . ($_SESSION['role'] ?? 'Not set'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("POST request detected");
    if (isset($_POST['btnAdd'])) {
        error_log("btnAdd found in POST data");
    } else {
        error_log("btnAdd NOT found in POST data. Available keys: " . implode(', ', array_keys($_POST)));
    }
}

$discountData = [];
if(isset($_GET['discount_id'])) {
    try {
        $allDiscounts = $conn->query("SELECT * FROM discount")->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($allDiscounts as $discount) {
            if(md5($discount['discount_id']) === $_GET['discount_id']) {
                $discountData = $discount;
                break;
            }
        }
        
        if(empty($discountData)) {
            $_SESSION['error_message'] = "Discount not found";
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }
}

// Handle discount deletion
if (isset($_GET['delete_discount'])) {
    $hashed_discount_id = $_GET['delete_discount'];
    
    try {
        // Find the actual discount ID from the MD5 hash
        $allDiscounts = $conn->query("SELECT discount_id, disc_name FROM discount")->fetchAll(PDO::FETCH_ASSOC);
        $actualId = null;
        $discountName = null;
        
        foreach($allDiscounts as $discount) {
            if(md5($discount['discount_id']) === $hashed_discount_id) {
                $actualId = $discount['discount_id'];
                $discountName = $discount['disc_name'];
                break;
            }
        }
        
        if ($actualId) {
            // Prevent deletion of protected discounts
            if (in_array($discountName, ['PWD Discount', 'Senior Citizen Discount'])) {
                $_SESSION['error_message'] = "Cannot delete $discountName. This is a protected discount.";
                header("Location: discount.php");
                exit;
            }
            
            $deleteQuery = "UPDATE discount SET isActive = 0, isDeleted = 1 WHERE discount_id = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->execute([$actualId]);
            
            if ($deleteStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Discount deleted successfully!";
            } else {
                $_SESSION['error_message'] = "Discount not found or already deleted.";
            }
        } else {
            $_SESSION['error_message'] = "Discount not found.";
        }
        
        header("Location: discount.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: discount.php");
        exit;
    }
}

if (isset($_POST['update_discount'])) {
    $allDiscounts = $conn->query("SELECT * FROM discount")->fetchAll(PDO::FETCH_ASSOC);
    
    $actualId = null;
    $currentDiscountData = null;
    
    foreach($allDiscounts as $discount) {
        if(md5($discount['discount_id']) === $_POST['discount_id']) {
            $actualId = $discount['discount_id'];
            $currentDiscountData = $discount;
            break;
        }
    }
    
    if($actualId) {
        $disc_name = trim($_POST['disc_name']);
        $discount = (int)$_POST['discount'];
        $status_id = (int)$_POST['status_id'];
        
        try {
            // Check if it's a protected discount and prevent name changes
            $isProtectedDiscount = in_array($currentDiscountData['disc_name'], ['PWD Discount', 'Senior Citizen Discount']);
            
            if ($isProtectedDiscount && $disc_name !== $currentDiscountData['disc_name']) {
                throw new Exception("Cannot change the name of PWD or Senior Citizen discounts");
            }
            
            if (empty($disc_name)) {
                throw new Exception("Discount name is required");
            }
            
            if ($discount < 0 || $discount > 100) {
                throw new Exception("Discount rate must be between 0 and 100");
            }
            
            // FIXED: Use discount_rate column name
            $updateQuery = "UPDATE discount SET disc_name = ?, discount_rate = ?, status = ? WHERE discount_id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->execute([$disc_name, $discount, $status_id, $actualId]);
            
            if ($updateStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Discount updated successfully!";
            } else {
                $_SESSION['error_message'] = "No changes made or discount not found.";
            }
            
            header("Location: discount.php");
            exit;
            
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Database error: " . $e->getMessage();
            header("Location: discount.php");
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
            header("Location: discount.php");
            exit;
        }
    } else {
        $_SESSION['error_message'] = "Discount not found";
        header("Location: discount.php");
        exit;
    }
}

function addDiscount() {
    global $conn;
    
    error_log("=== addDiscount() FUNCTION CALLED ===");
    
    // Get form data with better validation
    $disc_name = isset($_POST['disc_name']) ? ucfirst(trim($_POST['disc_name'])) : '';
    $discount = isset($_POST['discount']) ? (int)$_POST['discount'] : 0;
    $status_id = isset($_POST['status_id']) ? (int)$_POST['status_id'] : 0;
    
    error_log("Form Data - Name: '$disc_name', Discount: $discount, Status: $status_id");
    
    try {
        // Validate inputs
        if (empty($disc_name)) {
            throw new Exception("Discount name is required");
        }
        
        if ($discount < 1 || $discount > 100) {
            throw new Exception("Discount rate must be between 1 and 100");
        }
        
        if ($status_id === 0) {
            throw new Exception("Status is required");
        }
        
        // Check if discount already exists
        $checkQuery = "SELECT COUNT(*) FROM discount WHERE disc_name = ? AND isDeleted = 0";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$disc_name]);
        $exists = $checkStmt->fetchColumn();
        
        if ($exists > 0) {
            throw new Exception("Discount with name '$disc_name' already exists");
        }
        
        // Insert the discount - FIXED COLUMN NAMES
        $sqlDiscountAdd = "INSERT INTO discount (disc_name, discount_rate, status) VALUES (?, ?, ?)";
        error_log("SQL Query: $sqlDiscountAdd");
        error_log("Parameters: $disc_name, $discount, $status_id");
        
        $result = $conn->prepare($sqlDiscountAdd);
        $executed = $result->execute([$disc_name, $discount, $status_id]);
        
        error_log("Execute result: " . ($executed ? 'true' : 'false'));
        
        $rowCount = $result->rowCount();
        error_log("Rows affected: $rowCount");
        
        if ($rowCount > 0) {
            $lastInsertId = $conn->lastInsertId();
            error_log("Last insert ID: $lastInsertId");
            
            $_SESSION['success_message'] = "Discount '$disc_name' added successfully!";
            error_log("SUCCESS: Discount added");
        } else {
            throw new Exception("Failed to add discount - database returned 0 rows affected");
        }
        
        header("Location: discount.php");
        exit;
        
    } catch (PDOException $th) {
        $errorMsg = "Database error: " . $th->getMessage();
        error_log("PDOException: " . $th->getMessage());
        error_log("Error Code: " . $th->getCode());
        $_SESSION['error_message'] = $errorMsg;
        header("Location: discount.php");
        exit;
    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
        error_log("Exception: " . $e->getMessage());
        $_SESSION['error_message'] = $errorMsg;
        header("Location: discount.php");
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Processing POST request...");
    
    if (isset($_POST['btnAdd'])) {
        error_log("Calling addDiscount() from btnAdd");
        addDiscount();
    } elseif (isset($_POST['update_discount'])) {
        error_log("Processing update_discount");
        // Your existing update discount code here
    }
}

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
    /* Enhanced Table Styles */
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
    
    .btn-primary {
        background-color: #3db1b0;
        border-color: #3db1b0;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .btn-danger {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .breadcrumb {
        background-color: transparent;
        padding: 0.75rem 0;
        margin-bottom: 1rem;
    }
    
    /* Modal Enhancements */
    .modal-header {
        border-radius: 0.5rem 0.5rem 0 0;
    }
    
    .form-control {
        border-radius: 0.375rem;
        padding: 0.5rem 0.75rem;
    }
    
    /* Action buttons */
    .action-buttons .btn {
        margin-right: 0.25rem;
        min-width: 70px;
    }
    
    /* Status badges */
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    #datatablesSimple td:nth-child(2){
        text-align: right !important;
    }
    #datatablesSimple th:nth-child(1),
    #datatablesSimple th:nth-child(2),
    #datatablesSimple th:nth-child(3),
    #datatablesSimple th:nth-child(4){
         text-align: center !important;
    }
</style>

<?php
    include "./includes/side_Bar.php";
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
   <!-- Navbar -->
<?php include "includes/nav_bar.php";?>
<!--end Navbar -->
    <div class="container-fluid py-4">
        <div class="card mb-4 p-3">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0 text-dark fw-semibold">Discount Table</h5>
                <div>
                    <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addDiscountModal">
                        <i class="fas fa-plus me-1"></i>
                        Add Discount
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th>Discount Name</th>
                                <th>Discount Rate</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($showDiscount && $showDiscount->rowCount() > 0): ?>
                                <?php while($row = $showDiscount->fetch()): ?>
                                <tr class="border-top">
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($row['disc_name']) ?></span>
                                    </td>
                                    <td >
                                        <span class="fw-semibold"><?= htmlspecialchars($row['discount']) ?>%</span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $row['status'] == 'Active' ? 'bg-success' : 'bg-danger' ?>">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group" role="group">
                                            <a href="discount?discount_id=<?= md5($row['discount_id']) ?>" class="btn btn-sm" style="border: solid 1px #43A047;">
                                                <i class="fas fa-edit" style="color: #43A047;"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger delete-discount-btn" 
                                                data-discount-id="<?= md5($row['discount_id']) ?>"
                                                data-discount-name="<?= htmlspecialchars($row['disc_name']) ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4">No discounts found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Discount Modal -->
<div class="modal fade" id="addDiscountModal" tabindex="-1" aria-labelledby="addDiscountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="addDiscountModalLabel">
                    <i class="fa fa-tags text-white"></i>
                    Add Discount
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="addDiscountForm" action="">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="disc_name" class="form-label">Discount Name *</label>
                        <input type="text" class="form-control" id="disc_name" name="disc_name" value="" placeholder="Enter discount name..." required maxlength="128">
                        <small class="text-muted">Example: Senior Citizen, PWD, Employee Discount, etc.</small>
                    </div>
                    <div class="form-group mb-3">
                        <label for="discount" class="form-label">Discount Rate (%) *</label>
                        <input type="number" class="form-control" id="discount" name="discount" value="" placeholder="Ex. 10" min="1" max="100" style="text-align: right;" required>
                        <small class="text-muted">Must be between 1% and 100%</small>
                    </div>
                    <div class="form-group mb-3">
                        <label for="status_id" class="form-label">Status *</label>
                        <select class="form-control" id="status_id" name="status_id" required>
                            <option value="">Select Status</option>
                            <?php 
                            // Get fresh status data
                            $statusOptions = showStatus();
                            if ($statusOptions && $statusOptions->rowCount() > 0): 
                                while ($row = $statusOptions->fetch(PDO::FETCH_ASSOC)): ?>
                                    <option value="<?= htmlspecialchars($row['status_id']) ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <option value="">No Status Available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="btnAdd" value="add" style="padding: 12px 23px;">
                        <i class="fas fa-plus me-1"></i> Add Discount
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Add Discount Modal -->


<!-- Edit Discount Modal -->
<div class="modal fade" id="editDiscountModal" tabindex="-1" aria-labelledby="editDiscountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="editDiscountModalLabel">
                    <i class="fa fa-edit text-white"></i>
                    Edit Discount
                </h5>
            </div>
            <?php if(!empty($discountData)): 
                // Check if discount name is PWD or Senior Citizen
                $isProtectedDiscount = in_array($discountData['disc_name'], ['PWD Discount', 'Senior Citizen Discount']);
            ?>
            <form id="editDiscountForm" method="POST" action="">
                <input type="hidden" name="update_discount" value="1">
                <input type="hidden" name="discount_id" value="<?= isset($_GET['discount_id']) ? htmlspecialchars($_GET['discount_id']) : '' ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_disc_name">Discount Name</label>
                        <?php if($isProtectedDiscount): ?>
                            <input type="text" class="form-control" id="edit_disc_name" value="<?= htmlspecialchars($discountData['disc_name'] ?? '') ?>" readonly style="background-color: #f8f9fa;">
                            <small class="text-muted">This discount name cannot be edited.</small>
                            <input type="hidden" name="disc_name" value="<?= htmlspecialchars($discountData['disc_name'] ?? '') ?>">
                        <?php else: ?>
                            <input type="text" class="form-control" id="edit_disc_name" name="disc_name" value="<?= htmlspecialchars($discountData['disc_name'] ?? '') ?>" required>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="edit_discount">Discount Rate (%)</label>
                        <input type="number" class="form-control" id="edit_discount" name="discount" value="<?= htmlspecialchars($discountData['discount_rate'] ?? '') ?>" min="0" max="100" style="text-align: right;" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_status_id">Status</label>
                        <select class="form-control" id="edit_status_id" name="status_id" required>
                            <option value="">Select Status</option>
                            <?php 
                            // Get fresh status data for the dropdown
                            $statusOptions = showStatus();
                            if ($statusOptions && $statusOptions->rowCount() > 0): 
                                while($status = $statusOptions->fetch(PDO::FETCH_ASSOC)): 
                                    // Fix: Compare with status_id from discount data
                                    $selected = ($status['status_id'] == ($discountData['status'] ?? '')) ? 'selected' : '';
                            ?>
                                <option value="<?= htmlspecialchars($status['status_id']) ?>" <?= $selected ?>>
                                    <?= htmlspecialchars($status['status']) ?>
                                </option>
                            <?php 
                                endwhile; 
                            else: 
                            ?>
                                <option value="">No Status Available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">Update Discount</button>
                </div>
            </form>
            <?php else: ?>
                <div class="modal-body">
                    <div class="alert alert-warning">No discount data found.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- End Edit Discount Modal -->

<!-- Success/Error Messages -->
<?php if (isset($_SESSION['success_message'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?php echo $_SESSION['success_message']; ?>'
            });
            <?php unset($_SESSION['success_message']); ?>
        });
    </script>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '<?php echo $_SESSION['error_message']; ?>'
            });
            <?php unset($_SESSION['error_message']); ?>
        });
    </script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Discount page loaded');
    
    // Simple form submission - let the form submit naturally
    const addDiscountForm = document.getElementById('addDiscountModal');
    if (addDiscountForm) {
        addDiscountForm.addEventListener('show.bs.modal', function() {
            console.log('Add discount modal opened');
        });
    }

    // Check if URL has discount_id parameter and trigger edit modal
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('discount_id')) {
        console.log('Opening edit modal for discount_id');
        const editModal = new bootstrap.Modal(document.getElementById('editDiscountModal'));
        editModal.show();
    }

    // Handle delete buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-discount-btn')) {
            const button = e.target.closest('.delete-discount-btn');
            const discountId = button.getAttribute('data-discount-id');
            const discountName = button.getAttribute('data-discount-name');
            
            Swal.fire({
                title: 'Are you sure?',
                text: 'You are about to delete the discount: ' + discountName + '. This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = 'discount.php?delete_discount=' + discountId;
                }
            });
        }
    });
});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js" crossorigin="anonymous"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    setupMobileSidebar();
    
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
});
</script>
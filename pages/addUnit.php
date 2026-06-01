<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))){
        header("location:login");
    }
require_once "php/db.php";
require_once "php/function.php";
$getUnit = getAllUnits();

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

// Handle unit deletion
if (isset($_GET['delete_unit'])) {
    $unit_id = (int)$_GET['delete_unit'];
    
    try {
        // Check if unit is being used by any ingredients
        $checkQuery = "SELECT COUNT(*) as ingredient_count FROM ingredients WHERE unit = (SELECT unit_name FROM ingredient_units WHERE id = ?)";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$unit_id]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['ingredient_count'] > 0) {
            $_SESSION['error_message'] = "Cannot delete unit. It is being used by ingredients.";
        } else {
            // Delete the unit
            $deleteQuery = "DELETE FROM ingredient_units WHERE id = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->execute([$unit_id]);
            
            if ($deleteStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Unit deleted successfully!";
            } else {
                $_SESSION['error_message'] = "Unit not found or already deleted.";
            }
        }
        
        header("Location: addUnit.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: addUnit.php");
        exit;
    }
}

// Handle unit update
if (isset($_POST['update_unit'])) {
    $unit_id = (int)$_POST['unit_id'];
    $unit_name = ucfirst(trim($_POST['unit_name']));
    
    try {
        if (empty($unit_name)) {
            throw new Exception("Unit name is required");
        }
        
        $updateQuery = "UPDATE ingredient_units SET unit_name = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->execute([$unit_name, $unit_id]);
        
        if ($updateStmt->rowCount() > 0) {
            $_SESSION['success_message'] = "Unit updated successfully!";
        } else {
            $_SESSION['error_message'] = "No changes made or unit not found.";
        }
        
        header("Location: addUnit.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: addUnit.php");
        exit;
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: addUnit.php");
        exit;
    }
}

// Handle unit addition
if (isset($_POST['btnAdd'])) {
    $unit_name = ucfirst( trim($_POST['unit_name']));
    
    try {
        if (empty($unit_name)) {
            throw new Exception("Unit name is required");
        }
        
        // Check if unit already exists
        $checkQuery = "SELECT COUNT(*) as unit_count FROM ingredient_units WHERE unit_name = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$unit_name]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['unit_count'] > 0) {
            $_SESSION['error_message'] = "Unit already exists.";
        } else {
            // Insert new unit
            $insertQuery = "INSERT INTO ingredient_units (unit_name) VALUES (?)";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->execute([$unit_name]);
            
            if ($insertStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Unit added successfully!";
            } else {
                $_SESSION['error_message'] = "Failed to add unit.";
            }
        }
        
        header("Location: addUnit.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: addUnit.php");
        exit;
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: addUnit.php");
        exit;
    }
}
?>
  
<!-- sidebar -->
<?php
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
    
    /* Image styling */
    .product-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #e9ecef;
    }
</style>

<?php
    include "./includes/side_Bar.php";
?>

  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
<?php include "includes/nav_bar.php";?>
  <!--end navbar -->
    <div class="container-fluid py-4">
        <div class="card mb-4 p-3">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0 text-dark fw-semibold">Unit Table</h5>
                <div>
                    <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addUnitModal">
                        <i class="fas fa-plus me-1"></i>
                        Add Unit
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th>Unit Name</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php if (!empty($getUnit)): ?>
                                <?php foreach ($getUnit as $unit): ?>
                                <tr class="border-top">
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($unit['unit_name']) ?></span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm edit-unit-btn" 
                                                data-unit-id="<?= $unit['id'] ?>"
                                                data-unit-name="<?= htmlspecialchars($unit['unit_name']) ?>" style="border: solid 1px #43A047;">
                                                <i class="fas fa-edit" style="color: #43A047;"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger delete-unit-btn" 
                                                data-unit-id="<?= $unit['id'] ?>"
                                                data-unit-name="<?= htmlspecialchars($unit['unit_name']) ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4">No units found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Edit Unit Modal -->
<div class="modal fade" id="editUnitModal" tabindex="-1" aria-labelledby="editUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="editUnitModalLabel">
                    <i class="fa fa-edit text-white"></i>
                    Edit Unit
                </h5>
            </div>
            <form id="editUnitForm" method="POST" action="">
                <input type="hidden" name="update_unit" value="1">
                <input type="hidden" id="edit_unit_id" name="unit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Unit Name</label>
                        <input type="text" class="form-control" id="edit_unit_name" name="unit_name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">Update Unit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Edit Unit Modal -->

<!-- Add Unit Modal -->
<div class="modal fade" id="addUnitModal" tabindex="-1" aria-labelledby="addUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;" >
                <h5 class="modal-title text-white" id="addUnitModalLabel">
                    <i class="fa fa-tags text-white"></i>
                    Add Unit
                </h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Unit Name</label>
                        <input type="text" class="form-control" name="unit_name" value="" placeholder="Enter unit name..." required>
                        <small class="text-muted">Example: pcs, g, ml, kg, etc.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-primary" name="btnAdd" value="Add Unit" style="padding: 12px 23px;">
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Add Unit Modal -->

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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Use event delegation for edit buttons
    document.addEventListener('click', function(e) {
        // Check if edit button was clicked
        if (e.target.closest('.edit-unit-btn')) {
            const button = e.target.closest('.edit-unit-btn');
            const unitId = button.getAttribute('data-unit-id');
            const unitName = button.getAttribute('data-unit-name');
            
            document.getElementById('edit_unit_id').value = unitId;
            document.getElementById('edit_unit_name').value = unitName;
            
            const editModal = new bootstrap.Modal(document.getElementById('editUnitModal'));
            editModal.show();
        }
        
        // Check if delete button was clicked
        if (e.target.closest('.delete-unit-btn')) {
            const button = e.target.closest('.delete-unit-btn');
            const unitId = button.getAttribute('data-unit-id');
            const unitName = button.getAttribute('data-unit-name');
            
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete the unit: ${unitName}. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to delete the unit
                    window.location.href = `addUnit.php?delete_unit=${unitId}`;
                }
            });
        }
    });
});
</script>

<!-- Rest of your existing JavaScript code remains the same -->
         <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

<!-- Rest of your existing JavaScript code -->
       <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle add unit modal closing after successful submission
            const addUnitForm = document.querySelector('#addUnitModal form');
            if(addUnitForm) {
                addUnitForm.addEventListener('submit', function(e) {
                    // This will be handled by the PHP code, no need for preventDefault()
                });
            }
        });
       </script>
       
<!-- mobile hamburger button -->
        <script>
          document.addEventListener('DOMContentLoaded', function() {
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
          });
        </script>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js" crossorigin="anonymous"></script>
<script>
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
</script>
    <!-- footer -->
    <?php
    //   include "includes/footer.php";
    ?>
  <!-- end footer -->
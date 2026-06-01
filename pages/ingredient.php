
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

    // Handle ingredient deletion
    if (isset($_GET['delete_ingredient'])) {
        $ingredient_id = (int)$_GET['delete_ingredient'];
        
        try {
            // Check if ingredient is being used by any products
            $checkQuery = "SELECT COUNT(*) as product_count FROM product_ingredients WHERE ingredient_id = ?";
            $checkStmt = $conn->prepare($checkQuery);
            $checkStmt->execute([$ingredient_id]);
            $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['product_count'] > 0) {
                $_SESSION['error_message'] = "Cannot delete ingredient. It is being used by products.";
            } else {
                // Delete the ingredient
                $deleteQuery = "DELETE FROM ingredients WHERE id = ?";
                $deleteStmt = $conn->prepare($deleteQuery);
                $deleteStmt->execute([$ingredient_id]);
                
                if ($deleteStmt->rowCount() > 0) {
                    $_SESSION['success_message'] = "Ingredient deleted successfully!";
                } else {
                    $_SESSION['error_message'] = "Ingredient not found or already deleted.";
                }
            }
            
            header("Location: ingredient.php");
            exit;
            
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Database error: " . $e->getMessage();
            header("Location: ingredient.php");
            exit;
        }
    }

    // Handle ingredient update
    if (isset($_POST['update_ingredient'])) {
        $ingredient_id = (int)$_POST['ingredient_id'];
        $name = trim($_POST['name']);
        $unit = trim($_POST['unit']);
        $description = trim($_POST['description']);
        
        try {
            if (empty($name)) {
                throw new Exception("Ingredient name is required");
            }
            
            if (empty($unit)) {
                throw new Exception("Unit is required");
            }
            
            $updateQuery = "UPDATE ingredients SET name = ?, unit = ?, description = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->execute([$name, $unit, $description, $ingredient_id]);
            
            if ($updateStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Ingredient updated successfully!";
            } else {
                $_SESSION['error_message'] = "No changes made or ingredient not found.";
            }
            
            header("Location: ingredient.php");
            exit;
            
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Database error: " . $e->getMessage();
            header("Location: ingredient.php");
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
            header("Location: ingredient.php");
            exit;
        }
    }

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['update_ingredient_stock'])) {
            $ingredient_id = $_POST['ingredient_id'];
            $quantity = $_POST['quantity'];
            $action = $_POST['action'];
            $reason = $_POST['reason'] ?? '';
            
            if (updateIngredientStock($ingredient_id, $quantity, $action, $reason)) {
                $_SESSION['inventory_message'] = "Ingredient stock updated successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error updating ingredient stock.";
            }
            header("Location: ingredient.php");
            exit();
        }
        
        // Add new handler for adding ingredients (adapted from productRecipe.php)
        if (isset($_POST['add_ingredient'])) {
            $name = trim($_POST['name']);
            $unit = trim($_POST['unit']);
            $description = trim($_POST['description']);
            
            try {
                if (empty($name)) {
                    throw new Exception("Ingredient name is required");
                }
                
                if (empty($unit)) {
                    throw new Exception("Unit is required");
                }
                
                $query = "INSERT INTO ingredients (name, unit, description) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($query);
                if ($stmt->execute([$name, $unit, $description])) {
                    $_SESSION['inventory_message'] = "Ingredient added successfully!";
                } else {
                    $_SESSION['inventory_message'] = "Error adding ingredient.";
                }
            } catch (Exception $e) {
                $_SESSION['inventory_message'] = $e->getMessage();
            }
            header("Location: ingredient.php");
            exit();
        }
    }

    $ingredients = getAllIngredients(); 
    $lowStockIngredients = getLowStockIngredients(); 
?>
  
<!-- sidebar -->
<?php include "includes/sidebar.php"; ?>

<link rel="stylesheet" href="style/inventoryModule.css">

<style>
    #datatablesSimple td:nth-child(3){
        text-align: right !important;
    }
        #datatablesSimple td:nth-child(4){
        text-align: center !important;
    }
</style>

<?php
    include "./includes/side_Bar.php";
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <!-- Navbar -->
   <?php include "includes/nav_bar.php";?>
    <!--end navbar -->
    

    <div class="container-fluid py-4">
        <div class="card inventory-card p-3">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark fw-semibold">Ingredients List</h5>
                <div>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#quickIngredientModal">
                    <i class="fas fa-bolt me-1"></i> Stock Adjustment
                </button>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addIngredientModal">
                    <i class="fas fa-plus me-1"></i> Add Ingredient
                </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                    <thead class="small text-uppercase text-muted bg-light">
                        <tr>
                            <th class="ps-4">Ingredient</th>
                            <th>Unit</th>
                            <th class="text-center">Stock Weight</th>
                            <th class="text-center">Description</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $ingredients = getAllIngredientsWithVolume();
                        $ingredient_total_value = 0;
                        $total_volume_all = 0;
                        
                        foreach($ingredients as $ingredient): 
                            $stock_class = '';
                            $badge_class = '';
                            $ingredient_value = $ingredient['cost'] * $ingredient['current_stock'];
                            $ingredient_total_value += $ingredient_value;
                            
                            // Get total volume from purchase orders
                            $total_volume = getIngredientTotalVolume($ingredient['id']);
                            $total_volume_all += $total_volume;
                        ?>
                            <tr class="border-top">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <span class="stock-indicator <?= $stock_class ?> me-2"></span>
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($ingredient['name']) ?></span>
                                    </div>
                                </td>
                                <td><p class="text-dark"><?= htmlspecialchars($ingredient['unit_name']) ?></p></td>
                                <td class="text-center">
                                    <p class="text-dark"><?= number_format($total_volume, 2) ?> </p>
                                </td>
                                <td class="text-center">
                                    <p class="text-dark"><?= htmlspecialchars($ingredient['description']) ?></p>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm edit-ingredient-btn" 
                                            data-ingredient-id="<?= $ingredient['id'] ?>"
                                            data-ingredient-name="<?= htmlspecialchars($ingredient['name']) ?>"
                                            data-ingredient-unit="<?= htmlspecialchars($ingredient['unit']) ?>"
                                            data-ingredient-cost="<?= htmlspecialchars($ingredient['cost']) ?>"
                                            data-ingredient-stock="<?= htmlspecialchars($ingredient['current_stock']) ?>"
                                            data-ingredient-description="<?= htmlspecialchars($ingredient['description']) ?>" style="border: solid 1px #43A047;">
                                            <i class="fas fa-edit" style="color: #43A047;"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-ingredient-btn" 
                                            data-ingredient-id="<?= $ingredient['id'] ?>"
                                            data-ingredient-name="<?= htmlspecialchars($ingredient['name']) ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modals -->

<!-- Edit Ingredient Modal -->
<div class="modal fade" id="editIngredientModal" tabindex="-1" aria-labelledby="editIngredientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="editIngredientModalLabel">
                    <i class="fa fa-edit text-white"></i>
                    Edit Ingredient
                </h5>
            </div>
            <form id="editIngredientForm" method="POST" action="">
                <input type="hidden" name="update_ingredient" value="1">
                <input type="hidden" id="edit_ingredient_id" name="ingredient_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Ingredient Name</label>
                                <input type="text" class="form-control" id="edit_ingredient_name" name="name" required>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Unit</label>
                                <div class="input-group">
                                <select class="form-select" name="unit" id="edit_ingredient_unit" required>
                                    <option disabled selected><sub>Select Unit</sub></option>
                                    <?php
                                    $units = getAllUnits();
                                    if (!empty($units)):
                                        foreach ($units as $unit): 
                                    ?>
                                        <option value="<?= htmlspecialchars($unit['id']) ?>">
                                            <?= htmlspecialchars($unit['unit_name']) ?>
                                        </option>
                                    <?php 
                                        endforeach;
                                    endif; 
                                    ?>
                                </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <textarea class="form-control" id="edit_ingredient_description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">Update Ingredient</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Quick Ingredient Adjustment Modal -->
<div class="modal fade" id="quickIngredientModal" tabindex="-1" aria-labelledby="quickIngredientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="quickIngredientModalLabel">Ingredient Adjustment</h5>
            </div>
            <div class="modal-body">
                <form id="quickIngredientForm" class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Ingredient</label>
                        <select class="form-select" id="modalIngredientSelect" required>
                            <option value="">Select Ingredient</option>
                            <?php 
                            $ingredients = getAllIngredients();
                            while($ingredient = $ingredients->fetch()): 
                            ?>
                                <option value="<?= $ingredient['id'] ?>" data-name="<?= htmlspecialchars($ingredient['name']) ?>">
                                    <?= htmlspecialchars($ingredient['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Action</label>
                        <select class="form-select" id="quickIngredientAction" required>
                            <option value="add">Add Stock</option>
                            <option value="subtract">Subtract Stock</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quickIngredientQuantity" min="0.01" step="0.01" value="1" style="text-align: right;" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Reason (Optional)</label>
                        <textarea class="form-control" id="quickIngredientReason" rows="3" placeholder="Reason for adjustment"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="quickIngredientBtn" class="btn btn-primary" style="padding: 12px 23px;">
                 Apply Adjustment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add Ingredient Modal -->
<div class="modal fade" id="addIngredientModal" tabindex="-1" aria-labelledby="addIngredientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="addIngredientModalLabel">Add New Ingredient</h5>
            </div>
            <form method="POST" id="addIngredientForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col col-lg-6">
                            <input type="hidden" name="add_ingredient">
                            <div class="mb-3">
                                <label class="form-label">Ingredient Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Unit</label>
                                <div class="input-group">
                                <select class="form-select" name="unit" id="unitSelect" required>
                                    <option value="">Select Unit</option>
                                    <?php
                                    $units = getAllUnits();
                                    foreach ($units as $unit): 
                                    ?>
                                        <option value="<?= htmlspecialchars($unit['id']) ?>">
                                            <?= htmlspecialchars($unit['unit_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"  style="padding: 12px 24px;">Add Ingredient</button>
                </div>
            </form>
        </div>
    </div>
</div>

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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<script>
document.getElementById('quickIngredientBtn').addEventListener('click', function() {
    const ingredientId = document.getElementById('modalIngredientSelect').value;
    const action = document.getElementById('quickIngredientAction').value;
    const quantity = parseFloat(document.getElementById('quickIngredientQuantity').value);
    const reason = document.getElementById('quickIngredientReason').value || 'Quick adjustment';
    
    if (!ingredientId || !quantity || quantity <= 0) {
        Swal.fire({
            title: 'Validation Error!',
            text: 'Please select an ingredient and enter a valid quantity',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Use the correct AJAX handler
    fetch('php/ajax_ingredient_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            'action': 'quick_adjust_ingredient',
            'ingredient_id': ingredientId,
            'quantity': quantity,
            'action': action,
            'reason': reason
        })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            Swal.fire({
                title: 'Success!',
                text: result.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                // Close modal and refresh page
                const modal = bootstrap.Modal.getInstance(document.getElementById('quickIngredientModal'));
                modal.hide();
                location.reload();
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: result.message,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Connection Error!',
            text: 'Unable to connect to the server',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Use event delegation for edit buttons
    document.addEventListener('click', function(e) {
        // Check if edit ingredient button was clicked
        if (e.target.closest('.edit-ingredient-btn')) {
            const button = e.target.closest('.edit-ingredient-btn');
            const ingredientId = button.getAttribute('data-ingredient-id');
            const ingredientName = button.getAttribute('data-ingredient-name');
            const ingredientUnit = button.getAttribute('data-ingredient-unit');
            const ingredientCost = button.getAttribute('data-ingredient-cost');
            const ingredientStock = button.getAttribute('data-ingredient-stock');
            const ingredientDescription = button.getAttribute('data-ingredient-description');
            
            // Set form values
            document.getElementById('edit_ingredient_id').value = ingredientId;
            document.getElementById('edit_ingredient_name').value = ingredientName;
            document.getElementById('edit_ingredient_description').value = ingredientDescription;
            
            // Set the unit dropdown - FIXED VERSION (like user.php)
            const unitSelect = document.getElementById('edit_ingredient_unit');
            if (unitSelect) {
                // First, clear any existing selection
                Array.from(unitSelect.options).forEach(option => {
                    option.selected = false;
                    option.removeAttribute('selected');
                });
                
                // Then find and select the correct unit
                Array.from(unitSelect.options).forEach(option => {
                    if (option.value === ingredientUnit) {
                        option.selected = true;
                        option.setAttribute('selected', 'selected');
                    }
                });
                
                // If no unit was found, keep the default "Select Unit" option
                if (!unitSelect.value) {
                    unitSelect.options[0].selected = true;
                }
            }
            
            const editModal = new bootstrap.Modal(document.getElementById('editIngredientModal'));
            editModal.show();
        }
        
        // Check if delete ingredient button was clicked
        if (e.target.closest('.delete-ingredient-btn')) {
            const button = e.target.closest('.delete-ingredient-btn');
            const ingredientId = button.getAttribute('data-ingredient-id');
            const ingredientName = button.getAttribute('data-ingredient-name');
            
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete the ingredient: ${ingredientName}. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to delete the ingredient
                    window.location.href = `ingredient.php?delete_ingredient=${ingredientId}`;
                }
            });
        }
    });
});
</script>

<script>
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

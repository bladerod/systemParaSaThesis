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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {   
    // Add ingredient to supplier
    if (isset($_POST['add_supplier_ingredient'])) {
        $supplier_id = $_POST['supplier_id'];
        $ingredient_id = $_POST['ingredient_id'];
        
        // Check if ingredient already exists for this supplier
        $checkQuery = "SELECT id FROM supplier_ingredients WHERE supplier_id = ? AND ingredient_id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$supplier_id, $ingredient_id]);
        
        if ($checkStmt->rowCount() > 0) {
            $_SESSION['inventory_message'] = "This ingredient is already associated with the selected supplier.";
        } else {
            $query = "INSERT INTO supplier_ingredients (supplier_id, ingredient_id) VALUES (?, ?)";
            $stmt = $conn->prepare($query);
            if ($stmt->execute([$supplier_id, $ingredient_id])) {
                $_SESSION['inventory_message'] = "Ingredient added to supplier successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error adding ingredient to supplier.";
            }
        }
        header("Location: supplier_ingredients.php");
        exit();
    }

    // Update supplier ingredient
    if (isset($_POST['update_supplier_ingredient'])) {
        $id = $_POST['supplier_ingredient_id'];
        $supplier_id = $_POST['supplier_id'];
        $ingredient_id = $_POST['ingredient_id'];
        
        // Check if the new combination already exists (excluding current record)
        $checkQuery = "SELECT id FROM supplier_ingredients WHERE supplier_id = ? AND ingredient_id = ? AND id != ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$supplier_id, $ingredient_id, $id]);
        
        if ($checkStmt->rowCount() > 0) {
            $_SESSION['inventory_message'] = "This ingredient is already associated with the selected supplier.";
        } else {
            $query = "UPDATE supplier_ingredients SET supplier_id = ?, ingredient_id = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            if ($stmt->execute([$supplier_id, $ingredient_id, $id])) {
                $_SESSION['inventory_message'] = "Supplier ingredient updated successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error updating supplier ingredient.";
            }
        }
        header("Location: supplier_ingredients.php");
        exit();
    }
}

// Handle delete via GET
if (isset($_GET['delete_supplier_ingredient'])) {
    $id = $_GET['delete_supplier_ingredient'];
    
    $query = "DELETE FROM supplier_ingredients WHERE id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt->execute([$id])) {
        $_SESSION['inventory_message'] = "Supplier ingredient removed successfully!";
    } else {
        $_SESSION['inventory_message'] = "Error removing supplier ingredient.";
    }
    header("Location: supplier_ingredients.php");
    exit();
}

// Get data for display
$suppliers = getAllSuppliers();
$ingredients = getAllIngredients();

// Get supplier ingredients data
$supplierIngredients = [];
$query = "SELECT si.id, si.supplier_id, si.ingredient_id, s.name as supplier_name, i.name as ingredient_name, iu.unit_name 
          FROM supplier_ingredients si
          JOIN suppliers s ON si.supplier_id = s.id
          JOIN ingredients i ON si.ingredient_id = i.id
          JOIN ingredient_units iu ON i.unit = iu.id
          ORDER BY s.name, i.name";
$stmt = $conn->prepare($query);
$stmt->execute();
$supplierIngredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <div class="row">
            <div class="col-12">
                <div class="card inventory-card p-3">
                    <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark fw-semibold">Supplier Ingredients</h5>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierIngredientModal">
                            <i class="fas fa-plus me-1"></i> Add Supplier Ingredient
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="supplierIngredientsTable" class="table table-hover align-middle mb-0">
                                <thead class="small text-uppercase text-muted bg-light">
                                    <tr>
                                        <th class="ps-4">Supplier</th>
                                        <th>Ingredient</th>
                                        <th>Unit</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($supplierIngredients)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">No supplier ingredients found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($supplierIngredients as $si): ?>
                                            <tr class="border-top">
                                                <td class="ps-4">
                                                    <span class="fw-semibold"><?= htmlspecialchars($si['supplier_name']) ?></span>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold"><?= htmlspecialchars($si['ingredient_name']) ?></span>
                                                </td>
                                                <td><?= htmlspecialchars($si['unit_name']) ?></td>
                                                <td class="text-end pe-4">
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-outline-success edit-supplier-ingredient-btn" 
                                                            data-id="<?= $si['id'] ?>"
                                                            data-supplier-id="<?= $si['supplier_id'] ?>"
                                                            data-ingredient-id="<?= $si['ingredient_id'] ?>"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editSupplierIngredientModal"
                                                            data-bs-toggle="tooltip" title="Edit Price">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger delete-supplier-ingredient-btn" 
                                                            data-id="<?= $si['id'] ?>"
                                                            data-supplier-name="<?= htmlspecialchars($si['supplier_name']) ?>"
                                                            data-ingredient-name="<?= htmlspecialchars($si['ingredient_name']) ?>"
                                                            data-bs-toggle="tooltip" title="Remove">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modals -->

<!-- Add Supplier Ingredient Modal -->
<div class="modal fade" id="addSupplierIngredientModal" tabindex="-1" aria-labelledby="addSupplierIngredientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="addSupplierIngredientModalLabel">Add Ingredient to Supplier</h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="add_supplier_ingredient">
                    
                    <div class="mb-3">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select class="form-select" name="supplier_id" required>
                            <option value="">Select Supplier</option>
                            <?php
                            $suppliers = getAllSuppliers();
                            while($supplier = $suppliers->fetch()): 
                            ?>
                                <option value="<?= $supplier['id'] ?>">
                                    <?= htmlspecialchars($supplier['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Ingredient <span class="text-danger">*</span></label>
                        <select class="form-select" name="ingredient_id" required>
                            <option value="">Select Ingredient</option>
                            <?php
                            $ingredients = getAllIngredients();
                            while($ingredient = $ingredients->fetch()): 
                            ?>
                                <option value="<?= $ingredient['id'] ?>">
                                    <?= htmlspecialchars($ingredient['name']) ?> (<?= htmlspecialchars($ingredient['unit_name']) ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 11px 20px;">Add to Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Supplier Ingredient Modal -->
<div class="modal fade" id="editSupplierIngredientModal" tabindex="-1" aria-labelledby="editSupplierIngredientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="editSupplierIngredientModalLabel">Edit Supplier Ingredient</h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="update_supplier_ingredient">
                    <input type="hidden" name="supplier_ingredient_id" id="editSupplierIngredientId">
                    
                    <div class="mb-3">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select class="form-select" name="supplier_id" id="editSupplierId" required>
                            <option value="">Select Supplier</option>
                            <?php
                            $suppliers = getAllSuppliers();
                            while($supplier = $suppliers->fetch()): 
                            ?>
                                <option value="<?= $supplier['id'] ?>">
                                    <?= htmlspecialchars($supplier['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Ingredient <span class="text-danger">*</span></label>
                        <select class="form-select" name="ingredient_id" id="editIngredientId" required>
                            <option value="">Select Ingredient</option>
                            <?php
                            $ingredients = getAllIngredients();
                            while($ingredient = $ingredients->fetch()): 
                            ?>
                                <option value="<?= $ingredient['id'] ?>">
                                    <?= htmlspecialchars($ingredient['name']) ?> (<?= htmlspecialchars($ingredient['unit_name']) ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 11px 20px;">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable for Supplier Ingredients
    const supplierIngredientsTable = new simpleDatatables.DataTable("#supplierIngredientsTable", {
        searchable: true,
        fixedHeight: false,
        perPage: 10,
        perPageSelect: [10, 25, 50, 100],
        labels: {
            placeholder: "Search supplier ingredients...",
            searchTitle: "Search within table",
            pageTitle: "Page {page}",
            perPage: "entries per page",
            noRows: "No supplier ingredients found",
            info: "Showing {start} to {end} of {rows} entries",
            noResults: "No results match your search query",
        }
    });
    
    <?php if(isset($_SESSION['inventory_message'])): ?>
        <?php if(strpos($_SESSION['inventory_message'], 'successfully') !== false): ?>
            Swal.fire({
                title: 'Success!',
                text: '<?= $_SESSION['inventory_message'] ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php else: ?>
            Swal.fire({
                title: 'Error!',
                text: '<?= $_SESSION['inventory_message'] ?>',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        <?php endif; ?>
        <?php unset($_SESSION['inventory_message']); ?>
    <?php endif; ?>
    
    // Edit supplier ingredient
    document.querySelectorAll('.edit-supplier-ingredient-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const supplierId = this.getAttribute('data-supplier-id');
            const ingredientId = this.getAttribute('data-ingredient-id');
            
            // Set the values in the edit form
            document.getElementById('editSupplierIngredientId').value = id;
            document.getElementById('editSupplierId').value = supplierId;
            document.getElementById('editIngredientId').value = ingredientId;
        });
    });
    
    // Delete supplier ingredient
    document.querySelectorAll('.delete-supplier-ingredient-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const supplierName = this.getAttribute('data-supplier-name');
            const ingredientName = this.getAttribute('data-ingredient-name');
            
            Swal.fire({
                title: 'Remove Supplier Ingredient?',
                text: `Are you sure you want to remove "${ingredientName}" from "${supplierName}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `supplier_ingredients.php?delete_supplier_ingredient=${id}`;
                }
            });
        });
    });
});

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
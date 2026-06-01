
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
        if (isset($_POST['update_stock'])) {
            $product_id = $_POST['product_id'];
            $quantity = $_POST['quantity'];
            $action = $_POST['action'];
            $reason = $_POST['reason'] ?? '';
            
            if (updateStock($product_id, $quantity, $action, $reason)) {
                $_SESSION['inventory_message'] = "Stock updated successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error updating stock.";
            }
            header("Location: productRecipe.php");
            exit();
        }
        
        if (isset($_POST['set_stock'])) {
            $product_id = $_POST['product_id'];
            $new_quantity = $_POST['new_quantity'];
            $reason = $_POST['reason'] ?? '';
            
            if (updateStock($product_id, $new_quantity, 'set', $reason)) {
                $_SESSION['inventory_message'] = "Stock quantity set successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error setting stock quantity.";
            }
            header("Location: productRecipe.php");
            exit();
        }
        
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
            header("Location: productRecipe.php");
            exit();
        }
        
        if (isset($_POST['add_ingredient'])) {
            $name = $_POST['name'];
            $unit = $_POST['unit'];
            $cost = $_POST['cost'];
            $current_stock = $_POST['current_stock'];
            $description = $_POST['description'];
            
            $query = "INSERT INTO ingredients (name, unit, cost, current_stock, description) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            if ($stmt->execute([$name, $unit, $cost, $current_stock, $description])) {
                $_SESSION['inventory_message'] = "Ingredient added successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error adding ingredient.";
            }
            header("Location: productRecipe.php");
            exit();
        }
        
        if (isset($_POST['add_product_ingredient'])) {
            $product_id = $_POST['product_id'];
            $ingredient_id = $_POST['ingredient_id'];
            $quantity = $_POST['quantity'];
            
            $query = "INSERT INTO product_ingredients (product_id, ingredient_id, quantity) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            if ($stmt->execute([$product_id, $ingredient_id, $quantity])) {
                $_SESSION['inventory_message'] = "Ingredient added to product successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error adding ingredient to product.";
            }
            header("Location: productRecipe.php");
            exit();
        }
        
        if (isset($_POST['remove_product_ingredient'])) {
            $id = $_POST['id'];
            
            $query = "DELETE FROM product_ingredients WHERE id = ?";
            $stmt = $conn->prepare($query);
            if ($stmt->execute([$id])) {
                $_SESSION['inventory_message'] = "Ingredient removed from product successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error removing ingredient from product.";
            }
            header("Location: productRecipe.php");
            exit();
        }
        
    }
    
    // Get data for display
    $inventoryItems = getInventoryItems();
    $lowStockItems = getLowStockItems();
    $showCategory = showCategory();
    $showSubCat = showSubCat();
    $showProduct = displayProduct();
    $showSizes = showSizes();
    $ingredients = getAllIngredients();
?>
  
<!-- sidebar -->
<?php include "includes/sidebar.php"; ?>

<link rel="stylesheet" href="style/inventoryModule.css">
<style>
.is-invalid {
    border-color: #dc3545 !important;
}

.text-danger {
    color: #dc3545 !important;
}

.text-success {
    color: #28a745 !important;
}
#datatablesSimple td:nth-child(5),
#datatablesSimple td:nth-child(6){
    text-align: right !important;
}
</style>
<!-- sidebar -->
<?php
    include "includes/side_Bar.php";
?>
<!-- end sidebar -->

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
<!-- Navbar -->
<?php include "includes/nav_bar.php";?>
<!--end navbar -->
    

    <div class="container-fluid py-4">
        <?php 
        if (isset($_SESSION['inventory_message'])): 
            $message = $_SESSION['inventory_message'];
            $type = strpos($message, 'Error') !== false ? 'error' : 'success';
            ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: '<?= ucfirst($type) ?>!',
                        text: '<?= addslashes($message) ?>',
                        icon: '<?= $type ?>',
                        confirmButtonText: 'OK'
                    });
                });
            </script>
            <?php 
            unset($_SESSION['inventory_message']); 
        endif; 
        ?>
        
        <div class="card inventory-card">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
                <h5>Product Inventory</h5>

            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                    <thead class="small text-uppercase text-muted bg-light">
                    <tr>
                        <th class="ps-4">Product</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Size</th>
                        <th>₱ Price</th>
                        <th class="text-center">In Stock</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $inventoryItems = getInventoryItems();
                        while($item = $inventoryItems->fetch()): 
                            $stock_class = '';
                            $badge_class = '';
                            
                            // Calculate profit margin
                            $profit_margin = $item['cost'] > 0 ? (($item['price'] - $item['cost']) / $item['price']) * 100 : 0;
                            $margin_class = $profit_margin >= 50 ? 'text-success' : ($profit_margin >= 30 ? 'text-warning' : 'text-danger');
                            
                            if ($item['stock'] <= 5) {
                                $stock_class = 'stock-low';
                                $badge_class = 'badge bg-danger';
                            } elseif ($item['stock'] <= 15) {
                                $stock_class = 'stock-medium';
                                $badge_class = 'badge bg-warning';
                            } else {
                                $stock_class = 'stock-high';
                                $badge_class = 'badge bg-success';
                            }
                        ?>
                            <tr class="border-top">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <span class="stock-indicator <?= $stock_class ?> me-2"></span>
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($item['prodName']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($item['category']) ?></span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($item['subName']) ?></span>
                                </td>
                                <td>
                                    <p class="text-dark"><?= htmlspecialchars($item['sizes']) ?></p></td>
                                <td><p class="text-dark">₱<?= number_format($item['price'], 2) ?></p></td>
                                <td class="text-center">
                                    <?php
                                    // Calculate available stock based on ingredient volumes
                                    $available_stock = 0;
                                    $product_ingredients = getProductIngredients($item['product_id']);
                                    
                                    if (!empty($product_ingredients)) {
                                        $max_stock = PHP_INT_MAX;
                                        foreach ($product_ingredients as $ingredient) {
                                            // Get total_volume directly from ingredients table
                                            $stockQuery = "SELECT total_volume FROM ingredients WHERE id = ?";
                                            $stockStmt = $conn->prepare($stockQuery);
                                            $stockStmt->execute([$ingredient['ingredient_id']]);
                                            $ingredient_data = $stockStmt->fetch(PDO::FETCH_ASSOC);
                                            
                                            $ingredient_volume = $ingredient_data['total_volume'] ?? 0;
                                            $ingredient_needed = $ingredient['quantity'];
                                            
                                            if ($ingredient_needed > 0) {
                                                $possible_quantity = floor($ingredient_volume / $ingredient_needed);
                                                $max_stock = min($max_stock, $possible_quantity);
                                            }
                                        }
                                        $available_stock = ($max_stock == PHP_INT_MAX) ? 0 : $max_stock;
                                    } else {
                                        $available_stock = $item['stock'];
                                    }
                                    ?>
                                    <span class="stock-count <?= $available_stock <= 5 ? 'text-danger fw-bold' : ($available_stock <= 15 ? 'text-warning' : 'text-success') ?>">
                                        <?= $available_stock ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info view-recipe-btn" 
                                            data-product-id="<?= $item['product_id'] ?>"
                                            data-product-name="<?= htmlspecialchars($item['prodName']) ?>"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewRecipeModal">
                                        <i class="fas fa-list"></i> Recipe
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modals -->


<!-- View Recipe Modal -->
<div class="modal fade" id="viewRecipeModal" tabindex="-1" aria-labelledby="viewRecipeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="viewRecipeModalLabel">Product Recipe: <span id="recipeProductName"></span></h5>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Ingredients</h6>
                    <button class="btn btn-sm btn-primary" id="addIngredientBtn">
                        <i class="fas fa-plus me-1"></i> Add Ingredient
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-sm" id="datatablesSimple">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th>Ingredient</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Available Stock</th>
                                <!-- <th>Unit Cost</th> -->
                                <!-- <th>Total Cost</th> -->
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recipeIngredientsList">
                            <!-- Ingredients will be loaded via AJAX -->
                        </tbody>
                        <!-- <tfoot>
                            <tr class="table-primary">
                                <td colspan="4" class="text-end fw-bold">Total Recipe Cost:</td>
                                <td id="totalRecipeCost" class="fw-bold">₱0.00</td>
                                <td></td>
                            </tr>
                        </tfoot> -->
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Ingredient Modal -->
<div class="modal fade" id="addIngredientModal" tabindex="-1" aria-labelledby="addIngredientModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="addIngredientModalLabel">Add Ingredient to Recipe - <span id="recipeProductNameModal"></span></h5>
            </div>
            <form id="addIngredientForm">
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="addIngredientProductId">
                    
                    <!-- Ingredient Selection -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="ingredient_id" class="form-label">Ingredient <small style="color: red;">*</small></label>
                            <select name="ingredient_id" id="ingredient_id" class="form-select" required>
                                <option value="">Select Ingredient</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="quantity" class="form-label">Quantity <small style="color: red;">*</small></label>
                            <input type="number"  name="quantity" id="quantity" class="form-control text-end" step="0.01" min="0.01" required onchange="validateQuantity(this)">
                            <small class="text-muted" id="availableStockText">Available: 0.00</small>
                            <small class="text-danger" id="quantityError" style="display: none;">Exceeds available stock</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Unit</label>
                            <input type="text" id="ingredient_unit" class="form-control" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">
                        <i class="fas fa-plus me-1"></i> Add to Recipe
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Backdrop for Add Ingredient Modal -->
<div class="modal-backdrop fade" id="addIngredientBackdrop" style="display: none;"></div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>


<script>
// Global variable to store current product ID and name
let currentProductId = null;
let currentProductName = null;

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

// Product Recipe functionality
document.addEventListener('DOMContentLoaded', function() {
    setupMobileSidebar();
    
    // View Recipe Modal functionality
    const viewRecipeModal = document.getElementById('viewRecipeModal');
    if (viewRecipeModal) {
        viewRecipeModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            currentProductId = button.getAttribute('data-product-id');
            currentProductName = button.getAttribute('data-product-name');
            
            document.getElementById('recipeProductName').textContent = currentProductName;
            document.getElementById('addIngredientBtn').setAttribute('data-product-id', currentProductId);
            loadProductIngredients(currentProductId);
        });
    }

    // Add Ingredient Button functionality
    const addIngredientBtn = document.getElementById('addIngredientBtn');
    if (addIngredientBtn) {
        addIngredientBtn.addEventListener('click', function() {
            if (currentProductId) {
                showAddIngredientModal(currentProductId, currentProductName);
            } else {
                Swal.fire('Error!', 'No product selected', 'error');
            }
        });
    }

    // Add Ingredient Form submission
    const addIngredientForm = document.getElementById('addIngredientForm');
    if (addIngredientForm) {
        addIngredientForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addProductIngredient();
        });
    }

    // Load ingredients when add ingredient modal is shown
    const addIngredientModal = document.getElementById('addIngredientModal');
    if (addIngredientModal) {
        addIngredientModal.addEventListener('show.bs.modal', function() {
            loadIngredientsForDropdown();
        });
    }

    // Real-time calculations
    const quantityInput = document.getElementById('quantity');
    const ingredientSelect = document.getElementById('ingredient_id');
    
    // if (quantityInput) {
    //     quantityInput.addEventListener('input', calculateTotalCost);
    // }
    
    if (ingredientSelect) {
        ingredientSelect.addEventListener('change', function() {
            updateIngredientDetails(this.value);
            // calculateTotalCost();
        });
    }
    
    // Event delegation for remove ingredient buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-ingredient-btn')) {
            const button = e.target.closest('.remove-ingredient-btn');
            const ingredientId = button.getAttribute('data-id');
            removeProductIngredient(ingredientId, currentProductId);
        }
    });
});

function loadProductIngredients(productId) {
    showLoading('Loading ingredients...');
    
    fetch(`php/ajax_handler.php?action=get_product_ingredients&product_id=${productId}`)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            const ingredientsList = document.getElementById('recipeIngredientsList');
            
            if (data.success && data.ingredients.length > 0) {
                ingredientsList.innerHTML = '';
                
                data.ingredients.forEach(ingredient => {
                    // Fetch available stock for each ingredient using total_volume
                    fetch(`php/ajax_handler.php?action=get_ingredient_stock&ingredient_id=${ingredient.ingredient_id}`)
                        .then(response => response.json())
                        .then(stockData => {
                            const availableStock = stockData.success ? parseFloat(stockData.available_stock).toFixed(2) : '0.00';
                            const stockClass = parseFloat(ingredient.quantity) > parseFloat(stockData.available_stock) ? 'text-danger' : 'text-success';
                            
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${ingredient.name}</td>
                                <td class="text-end">${parseFloat(ingredient.quantity).toFixed(2)}</td>
                                <td>${ingredient.unit_name || ingredient.unit}</td>
                                <td class="${stockClass} text-end">${availableStock}</td>
                                <td>
                                    <button class="btn btn-sm btn-danger remove-ingredient-btn" 
                                            data-id="${ingredient.id}"
                                            title="Remove ingredient">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            `;
                            ingredientsList.appendChild(row);
                        })
                        .catch(error => {
                            console.error('Error loading stock for ingredient:', error);
                        });
                });
                
            } else {
                ingredientsList.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">No ingredients found. Click "Add Ingredient" to get started.</td></tr>';
            }
        })
        .catch(error => {
            Swal.close();
            console.error('Error loading ingredients:', error);
            document.getElementById('recipeIngredientsList').innerHTML = '<tr><td colspan="5" class="text-center text-danger py-3">Error loading ingredients</td></tr>';
        });
}

function showAddIngredientModal(productId, productName) {
    document.getElementById('addIngredientProductId').value = productId;
    document.getElementById('recipeProductNameModal').textContent = productName;
    
    // Reset form
    document.getElementById('addIngredientForm').reset();
    document.getElementById('ingredient_unit').value = '';
    // document.getElementById('ingredient_cost').value = '';
    // document.getElementById('total_cost').value = '';
    
    const addIngredientModal = new bootstrap.Modal(document.getElementById('addIngredientModal'));
    addIngredientModal.show();
}

function loadIngredientsForDropdown() {
    const ingredientSelect = document.getElementById('ingredient_id');
    
    // Clear existing options except the first one
    while (ingredientSelect.options.length > 1) {
        ingredientSelect.remove(1);
    }
    
    fetch('php/ajax_handler.php?action=get_all_ingredients')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.ingredients.forEach(ingredient => {
                    const option = document.createElement('option');
                    option.value = ingredient.id;
                    option.textContent = ingredient.name;
                    // Make sure unit_name is used instead of unit
                    option.setAttribute('data-unit', ingredient.unit_name || '');
                    ingredientSelect.appendChild(option);
                });
            } else {
                console.error('Failed to load ingredients:', data.message);
                Swal.fire('Error!', 'Failed to load ingredients', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading ingredients:', error);
            Swal.fire('Error!', 'Failed to load ingredients', 'error');
        });
}

function updateIngredientDetails(ingredientId) {
    const ingredientSelect = document.getElementById('ingredient_id');
    const selectedOption = ingredientSelect.options[ingredientSelect.selectedIndex];
    
    if (selectedOption && selectedOption.value) {
        const unit = selectedOption.getAttribute('data-unit');
        
        // Update unit display
        if (unit) {
            document.getElementById('ingredient_unit').value = unit;
        } else {
            document.getElementById('ingredient_unit').value = '';
        }
        
        // Load available stock for this ingredient
        loadIngredientStock(ingredientId);
    }
}

function loadIngredientStock(ingredientId) {
    if (!ingredientId) return;
    
    fetch(`php/ajax_handler.php?action=get_ingredient_stock&ingredient_id=${ingredientId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const availableStock = parseFloat(data.available_stock);
                const availableStockText = document.getElementById('availableStockText');
                const quantityInput = document.getElementById('quantity');
                
                availableStockText.textContent = `Available: ${availableStock.toFixed(2)}`;
                
                // Set max attribute on quantity input
                quantityInput.setAttribute('max', availableStock);
                quantityInput.setAttribute('data-max-stock', availableStock);
                
                // Clear any previous errors
                const quantityError = document.getElementById('quantityError');
                quantityError.style.display = 'none';
                quantityInput.classList.remove('is-invalid');
                
            } else {
                console.error('Failed to load ingredient stock:', data.message);
            }
        })
        .catch(error => {
            console.error('Error loading ingredient stock:', error);
        });
}

function validateQuantity(input) {
    const maxStock = parseFloat(input.getAttribute('data-max-stock')) || 0;
    const enteredQuantity = parseFloat(input.value) || 0;
    const quantityError = document.getElementById('quantityError');
    
    if (enteredQuantity > maxStock) {
        quantityError.style.display = 'block';
        input.classList.add('is-invalid');
        return false;
    } else {
        quantityError.style.display = 'none';
        input.classList.remove('is-invalid');
        return true;
    }
}


function addProductIngredient() {
    const form = document.getElementById('addIngredientForm');
    const formData = new FormData(form);
    
    // Validate quantity before submitting
    const quantityInput = document.getElementById('quantity');
    if (!validateQuantity(quantityInput)) {
        Swal.fire({
            title: 'Validation Error!',
            text: 'Quantity exceeds available ingredient stock',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    showLoading('Adding ingredient to recipe...');
    
    // Convert FormData to URLSearchParams
    const data = new URLSearchParams();
    for (const [key, value] of formData) {
        data.append(key, value);
    }
    data.append('action', 'add_product_ingredient');
    
    fetch('php/ajax_handler.php', {
        method: 'POST',
        body: data
    })
    .then(response => response.json())
    .then(result => {
        Swal.close();
        
        if (result.success) {
            // Close the add ingredient modal
            const addIngredientModal = bootstrap.Modal.getInstance(document.getElementById('addIngredientModal'));
            addIngredientModal.hide();
            
            // Reset form
            form.reset();
            
            // Show success message
            Swal.fire({
                title: 'Success!',
                text: result.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                // Reload ingredients list
                loadProductIngredients(currentProductId);
            });
        } else {
            Swal.fire('Error!', result.message, 'error');
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire('Error!', 'Failed to add ingredient to recipe', 'error');
    });
}

function removeProductIngredient(ingredientId, productId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This will remove the ingredient from the product recipe",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, remove it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading('Removing ingredient...');
            
            const data = new URLSearchParams();
            data.append('action', 'remove_product_ingredient');
            data.append('id', ingredientId);
            
            fetch('php/ajax_handler.php', {
                method: 'POST',
                body: data
            })
            .then(response => response.json())
            .then(result => {
                Swal.close();
                
                if (result.success) {
                    Swal.fire({
                        title: 'Removed!',
                        text: result.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Reload ingredients list
                        loadProductIngredients(productId);
                    });
                } else {
                    Swal.fire('Error!', result.message, 'error');
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error:', error);
                Swal.fire('Error!', 'Failed to remove ingredient', 'error');
            });
        }
    });
}

function showLoading(title = 'Loading...') {
    Swal.fire({
        title: title,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
}
</script>
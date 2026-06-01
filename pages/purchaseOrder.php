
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
    if (isset($_SESSION['purchase_order_success'])) {
        echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Success!",
                text: "' . $_SESSION['purchase_order_success'] . '",
                icon: "success",
                confirmButtonText: "OK"
            });
        });</script>';
        unset($_SESSION['purchase_order_success']);
    }
    
    if (isset($_SESSION['purchase_order_error'])) {
        echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Error!",
                text: "' . $_SESSION['purchase_order_error'] . '",
                icon: "error",
                confirmButtonText: "OK"
            });
        });</script>';
        unset($_SESSION['purchase_order_error']);
    }


    if (isset($_POST['create_purchase_order'])) {
        $supplier_id = $_POST['supplier_id'];
        $notes = $_POST['notes'] ?? '';
        $ingredients = $_POST['ingredients'];
        $quantities = $_POST['quantities'];
        $volumes = $_POST['volumes'] ?? []; 
        $prices = $_POST['prices'];
        $bundle_size = $_POST['bundle_size'] ?? 1; 
        
        // Create purchase order
        $query = "INSERT INTO purchase_orders (supplier_id, notes, created_by) 
                VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        
        if ($stmt->execute([$supplier_id, $notes, $_SESSION['employee_id']])) {
            $purchase_order_id = $conn->lastInsertId();
            $total_amount = 0;
            
            // Add order items
            foreach ($ingredients as $index => $ingredient_id) {
                if (!empty($quantities[$index]) && !empty($prices[$index])) {
                    $quantity = $quantities[$index];
                    $volume_per_unit = isset($volumes[$index]) ? floatval($volumes[$index]) : 1.00; 
                    $unit_price = $prices[$index];
                    $item_total = $quantity * $unit_price;
                    
                    // For bundle items (cups), adjust volume per unit based on bundle size
                    $ingredient_query = "SELECT name FROM ingredients WHERE id = ?";
                    $ingredient_stmt = $conn->prepare($ingredient_query);
                    $ingredient_stmt->execute([$ingredient_id]);
                    $ingredient = $ingredient_stmt->fetch();
                    
                    $is_bundle_item = false;
                    if ($ingredient && ($ingredient['name'] == 'Cup' || $ingredient['name'] == 'Cup (large)')) {
                        $volume_per_unit = $bundle_size;
                        $is_bundle_item = true;
                    }
                    
                    $total_volume = $quantity * $volume_per_unit;
                    $total_amount += $item_total;
                    
                    $query = "INSERT INTO purchase_order_items 
                            (purchase_order_id, ingredient_id, quantity, volume_per_unit, unit_price, total_price, total_volume, is_bundle_item, bundle_size) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($query);
                    $stmt->execute([
                        $purchase_order_id, 
                        $ingredient_id, 
                        $quantity, 
                        $volume_per_unit, 
                        $unit_price, 
                        $item_total, 
                        $total_volume,
                        $is_bundle_item ? 1 : 0,
                        $is_bundle_item ? $bundle_size : 1
                    ]);
                    
                    error_log("Saved item: Ingredient=$ingredient_id, Qty=$quantity, VolPerUnit=$volume_per_unit, TotalVol=$total_volume");
                }
            }
            
            // Update total amount
            $query = "UPDATE purchase_orders SET total_amount = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$total_amount, $purchase_order_id]);
            
            $_SESSION['purchase_order_success'] = "Purchase order created successfully!";
        } else {
            $_SESSION['purchase_order_success'] = "Error creating purchase order.";
        }
        header("Location: purchaseOrder.php");
        exit();
    }
    
    if (isset($_POST['receive_order'])) {
        $order_id = $_POST['order_id'];
        $received_quantities = $_POST['received_quantities'];
        
        // Use the new function to handle receiving items
        $result = receivePurchaseOrderItems($order_id, $received_quantities);
        
        if ($result['success']) {
            $_SESSION['purchase_order_success'] = $result['message'];
        } else {
            $_SESSION['purchase_order_error'] = $result['message'];
        }
        
        header("Location: purchaseOrder.php");
        exit();
    }
    
    // Add this to your data retrieval section
    $purchaseOrders = getPurchaseOrders();
    
    // Get data for display
    $inventoryItems = getInventoryItems();
    $lowStockItems = getLowStockItems();
    $showCategory = showCategory();
    $showSubCat = showSubCat();
    $showProduct = displayProduct();
    $showSizes = showSizes();
    $ingredients = getAllIngredients();
    $lowStockIngredients = getLowStockIngredients();
    $suppliers = getAllSuppliers();
?>
  
<!-- sidebar -->
<?php include "includes/sidebar.php"; ?>

<link rel="stylesheet" href="style/inventoryModule.css">

<style>
    #purchaseOrdersTable td:nth-child(7){
        text-align: right !important;
    }
    .pdf-btn {
        background-color: #8B0000;
        border-color: #8B0000;
        font-size: 0.875rem;
        margin-left: 3px;
        margin-bottom: 13px !important;
        margin-top: 0;
    }

    .pdf-btn:hover {
        background-color: #4c0000ff;
        border-color: #4c0000ff;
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
                    <h5 class="mb-0 text-dark fw-semibold">Purchase Order History</h5>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createPurchaseOrderModal">
                        <i class="fas fa-plus me-1"></i> Create Purchase Order
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                    <table id="purchaseOrdersTable" class="table table-hover align-middle mb-0">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th class="ps-4">Order #</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th>Created At</th>
                                <th>Total Amount</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $purchaseOrders = getPurchaseOrders();
                                while($order = $purchaseOrders->fetch()): 
                                    // Calculate received progress for this order
                                    $items = getPurchaseOrderItems($order['id']);
                                    $totalItems = 0;
                                    $receivedItems = 0;
                                    $totalQuantity = 0;
                                    $receivedQuantity = 0;
                                    
                                    while ($item = $items->fetch()) {
                                        $totalItems++;
                                        $totalQuantity += $item['quantity'];
                                        $receivedQuantity += $item['received_quantity'];
                                        
                                        if ($item['received_quantity'] >= $item['quantity']) {
                                            $receivedItems++;
                                        }
                                    }
                                
                                // Calculate percentage based on quantity (more accurate)
                                $receivedProgress = $totalQuantity > 0 ? ($receivedQuantity / $totalQuantity) * 100 : 0;
                                
                                // Determine status and button visibility
                                $canReceive = ($order['status'] == 'ordered' || $order['status'] == 'pending') && $receivedProgress < 100;
                            ?>
                                <tr class="border-top">
                                    <td class="ps-4">
                                        <span class="fw-semibold">PO-<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></span>
                                    </td>
                                    <td><?= date('M j, Y', strtotime($order['order_date'])) ?></td>
                                    <td><?= htmlspecialchars($order['supplier_name']) ?></td>
                                    <td class="text-center">
                                        <span>
                                            <?= ucfirst($order['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar 
                                                    <?= $receivedProgress == 100 ? 'bg-success' : 
                                                    ($receivedProgress > 0 ? 'bg-warning' : 'bg-secondary') ?>" 
                                                    role="progressbar" 
                                                    style="width: <?= $receivedProgress ?>%"
                                                    aria-valuenow="<?= $receivedProgress ?>" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="small text-muted mt-1">
                                            <?= $receivedQuantity ?>/<?= $totalQuantity ?> items
                                        </div>
                                    </td>
                                    <td><?= date('M j, Y', strtotime($order['order_date'])) ?></td>
                                    <td class="text-center">₱<?= number_format($order['total_amount'], 2) ?></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary view-order-btn" 
                                                data-order-id="<?= $order['id'] ?>" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#viewOrderModal"
                                                data-bs-toggle="tooltip" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (($order['status'] == 'ordered' || $order['status'] == 'pending') && $receivedProgress < 100): ?>
                                                <button class="btn btn-sm btn-outline-success receive-order-btn" 
                                                    data-order-id="<?= $order['id'] ?>" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#receiveOrderModal"
                                                    data-bs-toggle="tooltip" title="Receive Order">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($purchaseOrders->rowCount() == 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">No purchase orders found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modals -->

<!-- Purchase Order Modal -->
<div class="modal fade" id="createPurchaseOrderModal" tabindex="-1" aria-labelledby="createPurchaseOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="createPurchaseOrderModalLabel">Create Purchase Order</h5>
            </div>
            <form method="POST" id="purchaseOrderForm">
                <div class="modal-body">
                    <input type="hidden" name="create_purchase_order">
                    <label class="form-label">Supplier <span class="text-danger">*</span></label>
                    <select class="form-select" name="supplier_id" id="poSupplier" required>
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
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="2" placeholder="Additional notes for this order"></textarea>
                    </div>
                    
                    <h6 class="mt-4">Order Items</h6>
                    <div id="orderItems">
                        <!-- Initial row -->
                        <div class="order-item row align-items-center mb-2">
                            <div class="col-md-2">
                                <label for="">Ingredient</label>
                                <select class="form-select ingredient-select" name="ingredients[]" required onchange="handleIngredientChange(this)">
                                    <option value="">Select Ingredient</option>
                                    <?php
                                    $ingredients = getAllIngredients();
                                    while($ingredient = $ingredients->fetch()): 
                                    ?>
                                        <option value="<?= $ingredient['id'] ?>" 
                                                data-unit="<?= htmlspecialchars($ingredient['unit_name']) ?>"
                                                data-current-stock="<?= $ingredient['current_stock'] ?>"
                                                data-is-bundle="<?= ($ingredient['name'] == 'Cup' || $ingredient['name'] == 'Cup (large)') ? '1' : '0' ?>">
                                            <?= htmlspecialchars($ingredient['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="">Quantity</label>
                                <input type="number" class="form-control quantity-input" name="quantities[]" 
                                    placeholder="" min="0.01" step="0.01" required>
                            </div>
                            <div class="col-md-1">
                                <label for="">Unit</label>
                                <input type="text" class="form-control unit-input" name="unit[]" placeholder="" readonly>
                            </div>
                            <div class="col-md-2">
                                <label for="">Volume</label>
                                <input type="number" class="form-control volume-input" name="volumes[]" 
                                    >
                            </div>
                            <div class="col-md-2">
                                <label for="">Unit Price</label>
                                <input type="number" class="form-control price-input" name="prices[]" 
                                    placeholder="" min="0.01" step="0.01" required>
                            </div>
                            <div class="col-md-2 mt-4">
                                <div class="form-check form-switch">
                                    <label>Bundle</label>
                                    <input class="form-check-input bundle-toggle" type="checkbox" name="bundle_toggle[]" 
                                        data-ingredient-id="">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger remove-item-btn mt-5" disabled>
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="bundleInfoSection" class="mt-3 p-3 border rounded" style="display: none; background-color: #f8f9fa;">
                        <h6 class="mb-3">Bundle Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Bundle Size (Pieces per Bundle)</label>
                                <input type="number" class="form-control" id="bundleSize" name="bundle_size" 
                                    min="1" placeholder="e.g., 50">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Total Pieces Expected</label>
                                <input type="number" class="form-control" id="totalPieces" name="total_pieces" 
                                    readonly style="background-color: #e9ecef;">
                            </div>
                        </div>
                        <small class="text-muted">For cup items, specify how many pieces are in each bundle.</small>
                    </div>
                    
                    <button type="button" id="addOrderItemBtn" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="fas fa-plus me-1"></i> Add Item
                    </button>

                    <!-- Order Summary -->
                    <div class="mt-4 p-3 rounded">
                        <h6>Order Summary</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Total Items:</strong> <span id="totalItems">1</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Total Amount:</strong> ₱<span id="totalAmount">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">Create Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Order Modal -->
<div class="modal fade" id="viewOrderModal" tabindex="-1" aria-labelledby="viewOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="viewOrderModalLabel">Purchase Order Details</h5>
            </div>
            <div class="modal-body p-0" id="orderDetails">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn btn-primary" id="printOrderBtn" style="padding: 12px 24px;">
                    <i class="fas fa-print me-1"></i> Print Order
                </button> -->
                <button type="button" class="btn btn-info pdf-btn mb-0" id="savePdfBtn" style="padding: 12px 24px; ">
                    <i class="fas fa-download me-1"></i> Save as PDF
                </button>
                <button type="button" class="btn btn-success" id="receiveOrderFromDetailsBtn" style="padding: 12px 24px; display: none;">
                    <i class="fas fa-check me-1"></i> Receive Order
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Receive Order Modal -->
<div class="modal fade" id="receiveOrderModal" tabindex="-1" aria-labelledby="receiveOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="receiveOrderModalLabel">Receive Order Items</h5>
            </div>
            <form method="POST" id="receiveOrderForm">
                <input type="hidden" name="receive_order">
                <input type="hidden" name="order_id" id="receiveOrderId">
                <div class="modal-body" id="receiveOrderDetails">
                    <!-- Content will be loaded via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">Receive Items</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    // Filter ingredients based on selected supplier
document.getElementById('poSupplier').addEventListener('change', function() {
    const supplierId = this.value;
    const ingredientSelects = document.querySelectorAll('.ingredient-select');
    
    if (supplierId) {
        // Fetch ingredients for the selected supplier
        fetchSupplierIngredients(supplierId, ingredientSelects);
    } else {
        // If no supplier selected, load all ingredients
        ingredientSelects.forEach(select => {
            loadAllIngredients(select);
        });
    }
});

// Function to fetch ingredients for a specific supplier
function fetchSupplierIngredients(supplierId, ingredientSelects) {
    const formData = new FormData();
    formData.append('supplier_id', supplierId);
    
    fetch('php/ajax_get_supplier_ingredients.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Update all ingredient dropdowns with the filtered ingredients
            ingredientSelects.forEach(select => {
                updateIngredientDropdown(select, data.ingredients);
            });
        } else {
            console.error('Error fetching supplier ingredients:', data.message);
            // Fallback: load all ingredients if supplier filtering fails
            ingredientSelects.forEach(select => {
                loadAllIngredients(select);
            });
            showToast('Warning: Could not filter ingredients by supplier. Showing all ingredients.', 'warning');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Fallback: load all ingredients if there's an error
        ingredientSelects.forEach(select => {
            loadAllIngredients(select);
        });
        showToast('Warning: Could not filter ingredients by supplier. Showing all ingredients.', 'warning');
    });
}

function showToast(message, type = 'info') {
    // You can use SweetAlert or create a simple toast notification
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
    
    Toast.fire({
        icon: type,
        title: message
    });
}

function updateIngredientDropdown(selectElement, ingredients) {
    const currentValue = selectElement.value;
    
    // Clear existing options except the first one
    while (selectElement.options.length > 1) {
        selectElement.remove(1);
    }
    
    // Add new ingredient options
    if (ingredients && ingredients.length > 0) {
        ingredients.forEach(ingredient => {
            const option = document.createElement('option');
            option.value = ingredient.id;
            option.textContent = ingredient.name;
            option.setAttribute('data-unit', ingredient.unit_name);
            option.setAttribute('data-current-stock', ingredient.current_stock);
            option.setAttribute('data-is-bundle', ingredient.is_bundle || '0');
            selectElement.appendChild(option);
        });
        
        // Restore previous selection if it still exists
        if (currentValue && selectElement.querySelector(`option[value="${currentValue}"]`)) {
            selectElement.value = currentValue;
            // Trigger the change event to update unit, bundle toggle, and volume input
            const event = new Event('change');
            selectElement.dispatchEvent(event);
        } else {
            // Reset volume input if no selection or selection changed
            const orderItem = selectElement.closest('.order-item');
            const volumeInput = orderItem.querySelector('.volume-input');
            if (volumeInput) {
                volumeInput.disabled = false;
                volumeInput.style.backgroundColor = '';
                volumeInput.style.cursor = '';
            }
        }
    } else {
        // If no ingredients found, show a message
        const option = document.createElement('option');
        option.value = '';
        option.textContent = 'No ingredients available for this supplier';
        option.disabled = true;
        selectElement.appendChild(option);
        
        // Reset unit field
        const orderItem = selectElement.closest('.order-item');
        const unitInput = orderItem.querySelector('.unit-input');
        if (unitInput) {
            unitInput.value = '';
        }
    }
}

// Function to reset ingredient dropdowns
function resetIngredientDropdowns(ingredientSelects) {
    ingredientSelects.forEach(select => {
        // Clear existing options except the first one
        while (select.options.length > 1) {
            select.remove(1);
        }
        
        // Reset unit field
        const orderItem = select.closest('.order-item');
        const unitInput = orderItem.querySelector('.unit-input');
        if (unitInput) {
            unitInput.value = '';
        }
    });
}
</script>
<script>
// Save to PDF functionality with the design from the image
document.getElementById('savePdfBtn').addEventListener('click', function() {
    const orderDetails = document.getElementById('orderDetails');
    const originalContent = orderDetails.innerHTML;
    
    // Get order information for filename
    const orderNumber = document.querySelector('.card-header h5')?.textContent.replace('Order #', '').trim() || 'Unknown';
    const currentDate = new Date().toISOString().split('T')[0];
    const filename = `Purchase_Order_${orderNumber}_${currentDate}`;
    
    // Show loading message
    Swal.fire({
        title: 'Generating PDF',
        text: 'Please wait while we prepare your document...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Create PDF content matching the image design
    const pdfContent = generatePDFContentMatchingDesign(originalContent);
    
    // Create temporary container
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = pdfContent;
    document.body.appendChild(tempDiv);
    
    // Generate PDF
    html2pdf()
        .set({
            margin: [15, 15, 15, 15],
            filename: filename + '.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { 
                scale: 2,
                useCORS: true,
                logging: false,
                scrollY: 0
            },
            jsPDF: { 
                unit: 'mm', 
                format: 'a4', 
                orientation: 'portrait' 
            }
        })
        .from(tempDiv)
        .save()
        .then(() => {
            // Clean up
            document.body.removeChild(tempDiv);
            Swal.close();
            
            Swal.fire({
                title: 'Success!',
                text: 'PDF downloaded successfully',
                icon: 'success',
                confirmButtonText: 'OK',
                timer: 3000
            });
        })
        .catch((error) => {
            // Clean up
            document.body.removeChild(tempDiv);
            Swal.close();
            
            console.error('PDF error:', error);
            Swal.fire({
                title: 'Error!',
                text: 'Failed to generate PDF',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
});

// Function to generate PDF content matching the design from the image
function generatePDFContentMatchingDesign(htmlContent) {
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = htmlContent;
    
    // Extract all information
    const orderNumber = tempDiv.querySelector('.card-header h5')?.textContent.replace('Order #', '').trim() || 'N/A';
    const supplier = extractDetail(tempDiv, 'Supplier');
    const orderDate = extractDetail(tempDiv, 'Order Date');
    const expectedDelivery = extractDetail(tempDiv, 'Expected Delivery');
    const createdBy = extractDetail(tempDiv, 'Created By');
    const notes = extractDetail(tempDiv, 'Notes') || 'None';
    
    // Extract total amount - FIXED: Look for the total amount in the correct location
    let totalAmount = 'N/A';
    
    // Method 1: Look for the total amount in the summary section at the bottom
    const totalAmountElement = tempDiv.querySelector('.d-flex.justify-content-end h5');
    if (totalAmountElement && totalAmountElement.textContent.includes('₱')) {
        totalAmount = totalAmountElement.textContent.trim();
    }
    
    // Method 2: If not found, look for any h5 element containing ₱
    if (totalAmount === 'N/A') {
        const allH5 = tempDiv.querySelectorAll('h5');
        for (let h5 of allH5) {
            if (h5.textContent.includes('₱')) {
                totalAmount = h5.textContent.trim();
                break;
            }
        }
    }
    
    // Method 3: If still not found, try to find it in the order data from the AJAX response
    if (totalAmount === 'N/A') {
        // This would require accessing the original data object, but we can't do that here
        // So we'll rely on the HTML extraction methods above
    }
    
    // Extract and format items table
    const itemsTable = tempDiv.querySelector('table');
    let itemsHTML = '';
    
    if (itemsTable) {
        const rows = itemsTable.querySelectorAll('tbody tr');
        if (rows.length > 0) {
            itemsHTML = `
                <table style="width: 100%; border-collapse: collapse; font-size: 11px; margin: 20px 0;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #333; padding: 10px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Ingredient</th>
                            <th style="border: 1px solid #333; padding: 10px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Quantity</th>
                            <th style="border: 1px solid #333; padding: 10px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Unit</th>
                            <th style="border: 1px solid #333; padding: 10px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Volume</th>
                            <th style="border: 1px solid #333; padding: 10px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Total Vol</th>
                            <th style="border: 1px solid #333; padding: 10px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Price</th>
                            <th style="border: 1px solid #333; padding: 10px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 8) {
                    itemsHTML += `
                        <tr>
                            <td style="border: 1px solid #999; padding: 8px;">${cells[0].textContent}</td>
                            <td style="border: 1px solid #999; padding: 8px; text-align: center;">${cells[1].textContent}</td>
                            <td style="border: 1px solid #999; padding: 8px; text-align: center;">${cells[2].textContent}</td>
                            <td style="border: 1px solid #999; padding: 8px; text-align: center;">${cells[3].textContent}</td>
                            <td style="border: 1px solid #999; padding: 8px; text-align: center;">${cells[4].textContent}</td>
                            <td style="border: 1px solid #999; padding: 8px; text-align: center;">${cells[5].textContent}</td>
                            <td style="border: 1px solid #999; padding: 8px; text-align: center;">${cells[6].textContent}</td>
                        </tr>
                    `;
                }
            });
            
            itemsHTML += '</tbody></table>';
        }
    }
    
    return `
        <div style="font-family: 'Arial', sans-serif; padding: 25px; background: white; color: black; line-height: 1.6;">
            <!-- Header -->
            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="color: #5e3517; margin: 0 0 10px 0; font-size: 32px; font-weight: bold; letter-spacing: 1px;">PURCHASE ORDER</h1>
                <div style="color: #666; font-size: 16px; margin-bottom: 5px;">Spot777Cafe - Official Purchase Document</div>
            </div>
            
            <!-- Order Information Section - MATCHING SCREENSHOT DESIGN -->
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 18px; margin: 0 0 20px 0; color: #333; font-weight: bold; padding-bottom: 8px; border-bottom: 2px solid #5e3517;">ORDER INFORMATION</h2>
                
                <!-- Two-column layout matching the screenshot -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 14px;">
                    <!-- Left Column -->
                    <div>
                        <div style="margin-bottom: 15px;">
                            <strong style="display: block; color: #555; margin-bottom: 4px; font-size: 13px;">Order Number: ${orderNumber}</strong>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="display: block; color: #555; margin-bottom: 4px; font-size: 13px;">Order Date: ${orderDate}</strong>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="display: block; color: #555; margin-bottom: 4px; font-size: 13px;">Created By: ${createdBy}</strong>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div>
                        <div style="margin-bottom: 15px;">
                            <strong style="display: block; color: #555; margin-bottom: 4px; font-size: 13px;">Supplier: ${supplier}</strong>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="display: block; color: #555; margin-bottom: 4px; font-size: 13px;">Total Amount: ${totalAmount}</strong>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="display: block; color: #555; margin-bottom: 4px; font-size: 13px;">Notes: ${notes}</strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Items Section -->
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 18px; margin: 0 0 20px 0; color: #333; font-weight: bold; padding-bottom: 8px; border-bottom: 2px solid #5e3517;">ORDER ITEMS</h2>
                ${itemsHTML || '<p style="text-align: center; color: #666; font-style: italic;">No items found</p>'}
            </div>
            
            <!-- Signature Section -->
            <div style="margin-top: 50px; padding-top: 30px;">
                <div style="display: flex; justify-content: space-between; gap: 40px;">
                    <div style="text-align: center; flex: 1;">
                        <div style="border-top: 1px solid #000; width: 200px; margin: 0 auto 40px auto;"></div>
                        <div style="font-size: 14px; font-weight: bold;">Prepared By</div>
                    </div>
                    <div style="text-align: center; flex: 1;">
                        <div style="border-top: 1px solid #000; width: 200px; margin: 0 auto 40px auto;"></div>
                        <div style="font-size: 14px; font-weight: bold;">Approved By</div>
                    </div>
                </div>
            </div>
            
        </div>
    `;
}

// Helper function to extract details from the modal content
function extractDetail(container, label) {
    const labels = Array.from(container.querySelectorAll('h6.text-muted'));
    const targetLabel = labels.find(el => el.textContent.includes(label));
    return targetLabel?.nextElementSibling?.textContent.trim() || 'N/A';
}
</script>
<script>
    const purchaseOrdersTable = new simpleDatatables.DataTable("#purchaseOrdersTable", {
    searchable: true,
    fixedHeight: false,
    perPage: 10,
    perPageSelect: [10, 25, 50, 100],
    labels: {
        placeholder: "Search orders...",
        searchTitle: "Search within table",
        pageTitle: "Page {page}",
        perPage: "entries per page",
        noRows: "No orders found",
        info: "Showing {start} to {end} of {rows} entries",
        noResults: "No results match your search query",
    }
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Purchase order form handling
        const purchaseOrderForm = document.getElementById('purchaseOrderForm');
        if (purchaseOrderForm) {
            purchaseOrderForm.addEventListener('submit', function(e) {
                // You can add form validation here if needed
                const supplier = document.getElementById('poSupplier').value;
                if (!supplier) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Error!',
                        text: 'Please select a supplier',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.view-order-btn').forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.getAttribute('data-order-id');
            
            const formData = new FormData();
            formData.append('order_id', orderId);
            
            fetch('php/ajax_get_order_details.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let statusColor = 'primary';
                    switch (data.order.status.toLowerCase()) {
                        case 'pending': statusColor = 'warning'; break;
                        case 'ordered': statusColor = 'info'; break;
                        case 'received': statusColor = 'success'; break;
                        case 'cancelled': statusColor = 'danger'; break;
                    }
                    
                    let html = `
                        <div class="modal-body p-0">
                            <div class="card mb-0">
                                <div class="card-header d-flex justify-content-between align-items-center p-3">
                                    <h5 class="mb-0">Order #${data.order.order_number}</h5>
                                    <span class="badge bg-${statusColor}">${data.order.status}</span>
                                </div>
                                <div class="card-body p-3">
                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <h6 class="text-muted mb-2">Supplier</h6>
                                            <p class="mb-0 fw-medium">${data.order.supplier_name}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-muted mb-2">Order Date</h6>
                                            <p class="mb-0 fw-medium">${data.order.order_date}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-muted mb-2">Created By</h6>
                                            <p class="mb-0 fw-medium">${data.order.created_by}</p>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <h6 class="text-muted mb-2">Notes</h6>
                                        <p class="mb-0">${data.order.notes || 'None'}</p>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="bg-light">
                                                <tr >
                                                    <th style="color: #000;">Ingredient</th>
                                                    <th class="text-end" style="color: #000;">Quantity</th>
                                                    <th class="text-end" style="color: #000;">Unit</th>
                                                    <th class="text-end" style="color: #000;">Volume</th>
                                                    <th class="text-end" style="color: #000;">Total Vol</th>
                                                    <th class="text-end" style="color: #000;">Price</th>
                                                    <th class="text-end" style="color: #000;">Total</th>
                                                    <th class="text-end" style="color: #000;">Received</th>
                                                </tr>
                                            </thead>
                                            <tbody>`;
                    
                    data.items.forEach(item => {
                        const totalVolume = (item.quantity * item.volume_per_unit).toFixed(2);
                        html += `
                            <tr>
                                <td>${item.ingredient_name}</td>
                                <td class="text-end">${item.quantity}</td>
                                <td class="text-end">${item.unit}</td>
                                <td class="text-end">${item.volume_per_unit.toFixed(2)}</td>
                                <td class="text-end">${totalVolume}</td>
                                <td class="text-end">₱${item.unit_price.toFixed(2)}</td>
                                <td class="text-end">₱${item.total_price.toFixed(2)}</td>
                                <td class="text-end">${item.received_quantity} </td>
                            </tr>`;
                    });
                    
                    html += `
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end mt-3 pt-3 border-top">
                                        <div class="text-end">
                                            <h6 class="mb-1">Total Amount:</h6>
                                            <h5 class="mb-0">₱${data.order.total_amount}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                    
                    document.getElementById('orderDetails').innerHTML = html;
                    
                    const viewModal = new bootstrap.Modal(document.getElementById('viewOrderModal'));
                    viewModal.show();
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message,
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
    });
    
    // Handle receive order from details modal
    document.getElementById('receiveOrderFromDetailsBtn').addEventListener('click', function() {
        const orderId = this.getAttribute('data-order-id');
        
        // Close the view modal
        const viewOrderModal = bootstrap.Modal.getInstance(document.getElementById('viewOrderModal'));
        viewOrderModal.hide();
        
        // Trigger the receive order modal
        const receiveBtn = document.querySelector(`.receive-order-btn[data-order-id="${orderId}"]`);
        if (receiveBtn) {
            receiveBtn.click();
        } else {
            // If no receive button found in table, manually trigger the receive modal
            document.getElementById('receiveOrderId').value = orderId;
            loadReceiveOrderDetails(orderId);
        }
    });
    
    // Function to get status badge class
    function getStatusBadgeClass(status) {
        const statusClasses = {
            'pending': 'bg-warning',
            'ordered': 'bg-info',
            'received': 'bg-success',
            'cancelled': 'bg-danger'
        };
        return statusClasses[status] || 'bg-secondary';
    }
    
    // Function to load receive order details
    function loadReceiveOrderDetails(orderId) {
        const formData = new FormData();
        formData.append('order_id', orderId);
        
        fetch('php/ajax_get_receive_order.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let html = '<p class="text-muted">Enter the quantities received for each item:</p>';
                html += '<div class="table-responsive">';
                html += '<table class="table table-sm" id="datatablesSimple">';
                html += '<thead><tr><th>Ingredient</th><th>Ordered</th><th>Already Received</th><th>Receive Now</th></tr></thead>';
                html += '<tbody>';
                
                data.items.forEach(item => {
                    html += `
                        <tr>
                            <td>${item.ingredient_name}</td>
                            <td>${item.quantity}</td>
                            <td>${item.received_quantity}</td>
                            <td>
                                <input type="number" class="form-control form-control-sm" 
                                    name="received_quantities[${item.id}]"
                                    min="0" max="${item.remaining}" step="0.01" 
                                    >
                            </td>
                        </tr>
                    `;
                });
                
                html += '</tbody></table></div>';
                document.getElementById('receiveOrderDetails').innerHTML = html;
                
                // Show the receive modal
                const receiveOrderModal = new bootstrap.Modal(document.getElementById('receiveOrderModal'));
                receiveOrderModal.show();
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: data.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Connection Error!',
                text: 'Unable to connect to the server. Please check your connection and try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
    }
});
</script>

<script>
function handleIngredientChange(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const unit = selectedOption.getAttribute('data-unit');
    const isBundleDefault = selectedOption.getAttribute('data-is-bundle') === '1';
    const ingredientId = selectedOption.value;
    const ingredientName = selectedOption.textContent;
    const orderItem = selectElement.closest('.order-item');
    const unitInput = orderItem.querySelector('.unit-input');
    const bundleToggle = orderItem.querySelector('.bundle-toggle');
    const volumeInput = orderItem.querySelector('.volume-input');
    
    // Update unit field
    if (unitInput && unit) {
        unitInput.value = unit;
    }
    
    // Update bundle toggle
    if (bundleToggle) {
        bundleToggle.setAttribute('data-ingredient-id', ingredientId);
        bundleToggle.setAttribute('data-ingredient-name', ingredientName);
        
        // Auto-toggle bundle for cup items, but allow manual override for others
        if (isBundleDefault) {
            bundleToggle.checked = true;
            bundleToggle.disabled = false; // Keep enabled so user can uncheck if needed
        } else {
            bundleToggle.checked = false;
            bundleToggle.disabled = false; // Enable for manual selection
        }
        
        // Update volume input based on bundle status and ingredient type
        updateVolumeInputState(volumeInput, bundleToggle.checked, ingredientName);
        
        // Update quantity placeholder based on bundle status
        updateQuantityPlaceholder(orderItem, bundleToggle.checked);
    }
    
    // Show/hide bundle information section
    const bundleInfoSection = document.getElementById('bundleInfoSection');
    const hasAnyBundleItem = document.querySelector('.bundle-toggle:checked') !== null;
    
    if (hasAnyBundleItem) {
        bundleInfoSection.style.display = 'block';
        updateTotalPieces();
    } else {
        bundleInfoSection.style.display = 'none';
    }
}

function updateVolumeInputState(volumeInput, isBundle, ingredientName) {
    if (!volumeInput) return;
    
    const isCupItem = ingredientName.toLowerCase().includes('cup');
    
    if (isBundle && isCupItem) {
        // Disable volume input for bundle cup items
        volumeInput.disabled = true;
        volumeInput.title = 'Volume is automatically calculated for bundle cup items';
        volumeInput.style.backgroundColor = '#e9ecef';
        volumeInput.style.cursor = 'not-allowed';
    } else {
        // Enable volume input for non-bundle or non-cup items
        volumeInput.disabled = false;
        volumeInput.title = '';
        volumeInput.style.backgroundColor = '';
        volumeInput.style.cursor = '';
        
        // Set default value if empty
        if (!volumeInput.value || volumeInput.value === '1.00') {
            volumeInput.value = '';
        }
    }
}

function updateQuantityPlaceholder(orderItem, isBundle) {
    const quantityInput = orderItem.querySelector('.quantity-input');
    if (quantityInput) {
        if (isBundle) {
            quantityInput.placeholder = 'Bundles';
        } else {
            quantityInput.placeholder = 'Qty';
        }
    }
}

// Function to update total pieces calculation
function updateTotalPieces() {
    const bundleSize = parseFloat(document.getElementById('bundleSize').value) || 0;
    
    // Find the cup item quantity
    let cupQuantity = 0;
    document.querySelectorAll('.order-item').forEach(item => {
        const ingredientSelect = item.querySelector('.ingredient-select');
        if (ingredientSelect && ingredientSelect.selectedIndex > 0) {
            const selectedOption = ingredientSelect.options[ingredientSelect.selectedIndex];
            const isBundle = selectedOption.getAttribute('data-is-bundle') === '1';
            if (isBundle) {
                const quantityInput = item.querySelector('.quantity-input');
                cupQuantity = parseFloat(quantityInput.value) || 0;
            }
        }
    });
    
    const totalPieces = bundleSize * cupQuantity;
    document.getElementById('totalPieces').value = totalPieces;
}

</script>


<script>
// Handle bundle toggle changes
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('bundle-toggle')) {
        const bundleToggle = e.target;
        const orderItem = bundleToggle.closest('.order-item');
        const isChecked = bundleToggle.checked;
        const ingredientName = bundleToggle.getAttribute('data-ingredient-name');
        const volumeInput = orderItem.querySelector('.volume-input');
        
        // Update volume input state
        updateVolumeInputState(volumeInput, isChecked, ingredientName);
        
        // Update quantity placeholder
        updateQuantityPlaceholder(orderItem, isChecked);
        
        // Show/hide bundle information section
        const bundleInfoSection = document.getElementById('bundleInfoSection');
        const hasAnyBundleItem = document.querySelector('.bundle-toggle:checked') !== null;
        
        if (hasAnyBundleItem) {
            bundleInfoSection.style.display = 'block';
            updateTotalPieces();
        } else {
            bundleInfoSection.style.display = 'none';
        }
    }
    
    // Update total pieces when bundle size or quantity changes
    if (e.target.id === 'bundleSize' || e.target.classList.contains('quantity-input')) {
        updateTotalPieces();
    }
});

// Function to update total pieces calculation
function updateTotalPieces() {
    const bundleSize = parseFloat(document.getElementById('bundleSize').value) || 0;
    let totalPieces = 0;
    
    // Calculate total pieces from all bundle items
    document.querySelectorAll('.order-item').forEach(item => {
        const bundleToggle = item.querySelector('.bundle-toggle');
        const quantityInput = item.querySelector('.quantity-input');
        
        if (bundleToggle && bundleToggle.checked && quantityInput) {
            const quantity = parseFloat(quantityInput.value) || 0;
            totalPieces += quantity * bundleSize;
        }
    });
    
    document.getElementById('totalPieces').value = totalPieces;
}
</script>

<!-- for purchase order -->
<script>

document.addEventListener('DOMContentLoaded', function() {
    function createNewItemTemplate() {
        const template = `
            <div class="order-item row align-items-center mb-2">
                <div class="col-md-2">
                    <select class="form-select ingredient-select" name="ingredients[]" required onchange="handleIngredientChange(this)">
                        <option value="">Select Ingredient</option>
                        <!-- Options will be populated dynamically -->
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control quantity-input" name="quantities[]" 
                        placeholder="" min="0.01" step="0.01" required>
                </div>
                <div class="col-md-1">
                    <input type="text" class="form-control unit-input" name="unit[]" placeholder="" readonly>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control volume-input" name="volumes[]" 
                        min="0.01" step="0.01">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control price-input" name="prices[]" 
                        placeholder="" min="0.01" step="0.01" required>
                </div>
                <div class="col-md-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input bundle-toggle" type="checkbox" name="bundle_toggle[]" 
                            data-ingredient-id="">
                        <label class="form-check-label small">Bundle</label>
                    </div>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger remove-item-btn">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        return template;
    }

// Updated Add Item function using template
document.getElementById('addOrderItemBtn').addEventListener('click', function() {
    const orderItems = document.getElementById('orderItems');
    const template = createNewItemTemplate();
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = template;
    const newItem = tempDiv.firstElementChild;
    
    const currentSupplier = document.getElementById('poSupplier').value;
    const newIngredientSelect = newItem.querySelector('.ingredient-select');
    
    if (currentSupplier) {
        // If supplier is selected, copy filtered ingredients
        const currentIngredientSelect = document.querySelector('.ingredient-select');
        copyIngredientOptions(currentIngredientSelect, newIngredientSelect);
    } else {
        // If no supplier selected, load all ingredients
        loadAllIngredients(newIngredientSelect);
    }
    
    orderItems.appendChild(newItem);
    
    // Enable all remove buttons if there's more than one item
    const removeButtons = document.querySelectorAll('.remove-item-btn');
    if (removeButtons.length > 1) {
        removeButtons.forEach(btn => btn.disabled = false);
    }
    
    updateOrderSummary();
});
    
    // Function to copy ingredient options from one select to another
    function copyIngredientOptions(sourceSelect, targetSelect) {
        // Clear target select except first option
        while (targetSelect.options.length > 1) {
            targetSelect.remove(1);
        }
        
        // Copy options from source to target
        for (let i = 1; i < sourceSelect.options.length; i++) {
            const sourceOption = sourceSelect.options[i];
            const newOption = document.createElement('option');
            newOption.value = sourceOption.value;
            newOption.textContent = sourceOption.textContent;
            newOption.setAttribute('data-unit', sourceOption.getAttribute('data-unit'));
            newOption.setAttribute('data-current-stock', sourceOption.getAttribute('data-current-stock'));
            newOption.setAttribute('data-is-bundle', sourceOption.getAttribute('data-is-bundle'));
            targetSelect.appendChild(newOption);
        }
        
        // Reset fields for the new item
        const orderItem = targetSelect.closest('.order-item');
        const unitInput = orderItem.querySelector('.unit-input');
        const volumeInput = orderItem.querySelector('.volume-input');
        const bundleToggle = orderItem.querySelector('.bundle-toggle');
        
        if (unitInput) unitInput.value = '';
        if (volumeInput) {
            volumeInput.disabled = false;
            volumeInput.style.backgroundColor = '';
            volumeInput.style.cursor = '';
        }
        if (bundleToggle) {
            bundleToggle.checked = false;
            bundleToggle.setAttribute('data-ingredient-id', '');
            bundleToggle.setAttribute('data-ingredient-name', '');
        }
    }

    document.getElementById('createPurchaseOrderModal').addEventListener('show.bs.modal', function() {
        // Load all ingredients into the first dropdown when modal opens
        const firstIngredientSelect = document.querySelector('.ingredient-select');
        if (firstIngredientSelect) {
            loadAllIngredients(firstIngredientSelect);
        }
    });

    document.getElementById('createPurchaseOrderModal').addEventListener('hidden.bs.modal', function() {
        // Reset supplier selection
        document.getElementById('poSupplier').selectedIndex = 0;
        
        // Reset all ingredient dropdowns to show all ingredients
        const ingredientSelects = document.querySelectorAll('.ingredient-select');
        ingredientSelects.forEach(select => {
            loadAllIngredients(select);
        });
        
        // Reset other form fields
        document.querySelector('textarea[name="notes"]').value = '';
        document.getElementById('bundleSize').value = '';
        document.getElementById('totalPieces').value = '';
        document.getElementById('bundleInfoSection').style.display = 'none';
        
        // Remove all but the first order item
        const orderItems = document.getElementById('orderItems');
        while (orderItems.children.length > 1) {
            orderItems.lastChild.remove();
        }
        
        // Reset the first item
        const firstItem = orderItems.querySelector('.order-item');
        if (firstItem) {
            firstItem.querySelector('.ingredient-select').selectedIndex = 0;
            firstItem.querySelector('.quantity-input').value = '';
            firstItem.querySelector('.unit-input').value = '';
            firstItem.querySelector('.volume-input').value = '';
            firstItem.querySelector('.price-input').value = '';
            firstItem.querySelector('.bundle-toggle').checked = false;
            firstItem.querySelector('.remove-item-btn').disabled = true;
        }
        
        updateOrderSummary();
    });

    function loadAllIngredients(selectElement) {
        fetch('php/ajax_get_all_ingredients.php', {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateIngredientDropdown(selectElement, data.ingredients);
            } else {
                console.error('Error fetching all ingredients:', data.message);
                resetIngredientDropdown(selectElement);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            resetIngredientDropdown(selectElement);
        });
    }

    function resetIngredientDropdown(selectElement) {
        const currentValue = selectElement.value;
        
        // Clear existing options except the first one
        while (selectElement.options.length > 1) {
            selectElement.remove(1);
        }
        
        // Reset unit field
        const orderItem = selectElement.closest('.order-item');
        const unitInput = orderItem.querySelector('.unit-input');
        if (unitInput) {
            unitInput.value = '';
        }
    }

    // Remove order item row
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item-btn')) {
            const removeBtn = e.target.closest('.remove-item-btn');
            const orderItem = removeBtn.closest('.order-item');
            const orderItems = document.getElementById('orderItems');
            
            if (orderItems.children.length > 1) {
                orderItem.remove();
                
                // Disable remove button if only one item remains
                const remainingItems = document.querySelectorAll('.order-item');
                if (remainingItems.length === 1) {
                    remainingItems[0].querySelector('.remove-item-btn').disabled = true;
                }
                
                updateOrderSummary();
            }
        }
    });
    
    // Update unit when ingredient is selected
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('ingredient-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const unit = selectedOption.getAttribute('data-unit');
            const orderItem = e.target.closest('.order-item');
            const unitInput = orderItem.querySelector('.unit-input');
            
            if (unitInput && unit) {
                unitInput.value = unit;
            } else if (unitInput) {
                unitInput.value = ''; // Clear if no unit
            }
            
            // Also update quantity placeholder with unit
            const quantityInput = orderItem.querySelector('.quantity-input');
            if (quantityInput && unit) {
                quantityInput.placeholder = `Qty`;
            }
        }
    });
    
    // Update calculations when inputs change
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input') || 
            e.target.classList.contains('volume-input') || 
            e.target.classList.contains('price-input')) {
            updateOrderSummary();
        }
    });
    

    document.addEventListener('input', function(e) {
        if (e.target.id === 'bundleSize' || 
            (e.target.classList.contains('quantity-input') && 
             e.target.closest('.order-item').querySelector('.ingredient-select').selectedIndex > 0 &&
             e.target.closest('.order-item').querySelector('.ingredient-select')
                 .options[e.target.closest('.order-item').querySelector('.ingredient-select').selectedIndex]
                 .getAttribute('data-is-bundle') === '1')) {
            updateTotalPieces();
            updateOrderSummary();
        }
        
        if (e.target.classList.contains('quantity-input') || 
            e.target.classList.contains('volume-input') || 
            e.target.classList.contains('price-input')) {
            updateOrderSummary();
        }
    });

    // Function to update order summary
    function updateOrderSummary() {
        const items = document.querySelectorAll('.order-item');
        let totalAmount = 0;
        let totalVolume = 0;
        let validItems = 0;
        
        items.forEach(item => {
            const ingredientSelect = item.querySelector('.ingredient-select');
            const isBundle = ingredientSelect && ingredientSelect.selectedIndex > 0 ? 
                ingredientSelect.options[ingredientSelect.selectedIndex].getAttribute('data-is-bundle') === '1' : false;
            
            const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
            const volumePerUnit = parseFloat(item.querySelector('.volume-input').value) || 0;
            const price = parseFloat(item.querySelector('.price-input').value) || 0;
            const itemTotal = quantity * price;
            const itemVolume = quantity * volumePerUnit;
            
            if (quantity > 0 && price > 0) {
                totalAmount += itemTotal;
                totalVolume += itemVolume;
                validItems++;
            }
        });
        
        document.getElementById('totalItems').textContent = validItems;
        document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
        document.getElementById('totalVolume').textContent = totalVolume.toFixed(2);
    }
    
    // Enhanced form validation
    document.getElementById('purchaseOrderForm').addEventListener('submit', function(e) {
        const supplier = document.getElementById('poSupplier').value;
        const expectedDelivery = document.querySelector('input[name="expected_delivery"]').value;
        const items = document.querySelectorAll('.order-item');
        let bundleItemsValid = true;
        let bundleError = '';
        let hasValidItems = false;
        const bundleSize = document.getElementById('bundleSize').value;
        const hasBundleItems = document.querySelector('.bundle-toggle:checked') !== null;
        

        document.querySelectorAll('.order-item').forEach((item, index) => {
            const ingredientSelect = item.querySelector('.ingredient-select');
            if (ingredientSelect && ingredientSelect.selectedIndex > 0) {
                const selectedOption = ingredientSelect.options[ingredientSelect.selectedIndex];
                const isBundle = selectedOption.getAttribute('data-is-bundle') === '1';
                
                if (isBundle) {
                    const bundleSize = document.getElementById('bundleSize').value;
                    if (!bundleSize || bundleSize <= 0) {
                        bundleItemsValid = false;
                        bundleError = 'Please specify bundle size for cup items';
                    }
                }
            }
        });
        
        if (hasBundleItems && (!bundleSize || bundleSize <= 0)) {
            e.preventDefault();
            Swal.fire({
                title: 'Bundle Size Required!',
                text: 'Please specify bundle size for bundle items',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!bundleItemsValid) {
            e.preventDefault();
            Swal.fire({
                title: 'Error!',
                text: bundleError,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }


        // Check if at least one item has values
        items.forEach(item => {
            const ingredient = item.querySelector('.ingredient-select').value;
            const quantity = item.querySelector('.quantity-input').value;
            const price = item.querySelector('.price-input').value;
            
            if (ingredient && quantity && price) {
                hasValidItems = true;
            }
        });
        
        // Validation 1: Check if supplier is selected
        if (!supplier) {
            e.preventDefault();
            Swal.fire({
                title: 'Error!',
                text: 'Please select a supplier',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Validation 4: Check if at least one valid item exists
        if (!hasValidItems) {
            e.preventDefault();
            Swal.fire({
                title: 'Validation Error!',
                text: 'Please add at least one order item with ingredient, quantity, and price',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Validation 5: Validate all individual items
        let allItemsValid = true;
        let errorMessage = '';
        
        items.forEach((item, index) => {
            const ingredient = item.querySelector('.ingredient-select').value;
            const quantity = item.querySelector('.quantity-input').value;
            const volume = item.querySelector('.volume-input').value;
            const price = item.querySelector('.price-input').value;
            
            // If any field is filled, all must be filled
            if (ingredient || quantity || price) {
                if (!ingredient || !quantity || !price) {
                    allItemsValid = false;
                    errorMessage = `Please complete all fields for item ${index + 1}`;
                } else if (parseFloat(quantity) <= 0) {
                    allItemsValid = false;
                    errorMessage = `Quantity must be greater than 0 for item ${index + 1}`;
                } else if (parseFloat(volume) <= 0) {
                    allItemsValid = false;
                    errorMessage = `Volume per unit must be greater than 0 for item ${index + 1}`;
                } else if (parseFloat(price) <= 0) {
                    allItemsValid = false;
                    errorMessage = `Price must be greater than 0 for item ${index + 1}`;
                }
            }
        });
        
        if (!allItemsValid) {
            e.preventDefault();
            Swal.fire({
                title: 'Validation Error!',
                text: errorMessage,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        }
    });
    
    // Initialize order summary
    updateOrderSummary();
});
</script>
<script>
    document.querySelectorAll('.receive-order-btn').forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.getAttribute('data-order-id');
            document.getElementById('receiveOrderId').value = orderId;
            
            const formData = new FormData();
            formData.append('order_id', orderId);
            
            fetch('php/ajax_get_receive_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let html = '<p class="text-muted mb-3">Enter the quantities received for each item:</p>';
                    html += '<div class="table-responsive">';
                    html += '<table class="table table-hover mb-0" id="datatablesSimple">';
                    html += '<thead class="bg-light">';
                    html += '<tr>';
                    html += '<th>Ingredient</th>';
                    html += '<th class="text-end">Ordered</th>';
                    html += '<th class="text-end">Unit</th>';
                    html += '<th class="text-end">Stock Weight</th>';
                    html += '<th class="text-end">Total Stock Weight</th>';
                    html += '<th class="text-end">Remaining</th>';
                    html += '<th class="text-end">Receive Now</th>';
                    html += '</tr>';
                    html += '</thead>';
                    html += '<tbody>';
                    
                    data.items.forEach(item => {
                        const maxReceive = Math.min(item.remaining, item.remaining);
                        const defaultReceive = maxReceive;
                        const calculated_total_volume = parseFloat(item.calculated_total_volume) || 0;
                        
                        // Calculate volumes using total_volume from the database
                        const totalVolumeOrdered = item.total_volume.toFixed(2);
                        
                        // Calculate volume to add and new stock using total volume
                        let volumeToAdd = defaultReceive * item.volume_per_unit;
                        let newStockVolume = calculated_total_volume + volumeToAdd;
                        
                        html += `
                            <tr>
                                <td>${item.ingredient_name}</td>
                                <td class="text-end">${item.quantity}</td>
                                <td class="text-end">${item.unit}</td>
                                <td class="text-end">${item.volume_per_unit.toFixed(2)}</td>
                                <td class="text-end">${totalVolumeOrdered}</td>
                                <td class="text-end">${item.remaining}</td>
                                <td class="text-end">
                                    <input type="number" style="text-align: right;" class="form-control form-control-sm receive-quantity" 
                                        name="received_quantities[${item.id}]"
                                        data-item-id="${item.id}"
                                        data-unit="${item.unit}"
                                        data-is-bundle="${item.is_bundle_item}"
                                        data-bundle-size="${item.bundle_size}"
                                        data-volume-per-unit="${item.volume_per_unit}"
                                        min="0" max="${maxReceive}" step="0.01" 
                                        value="0"
                                        style="width: 100px; display: inline-block;"
                                        oninput="updateNewStock(this)" >
                                </td>
                            </tr>
                        `;
                    });
                    
                    html += '</tbody>';
                    html += '</table>';
                    html += '</div>';
                    
                    document.getElementById('receiveOrderDetails').innerHTML = html;
                    
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message,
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
    });

    document.getElementById('receiveOrderForm').addEventListener('submit', function(e) {
        const receiveInputs = document.querySelectorAll('.receive-quantity');
        let hasValidReceipt = false;
        
        receiveInputs.forEach(input => {
            const receivedQty = parseFloat(input.value) || 0;
            if (receivedQty > 0) {
                hasValidReceipt = true;
            }
        });
        
        if (!hasValidReceipt) {
            e.preventDefault();
            Swal.fire({
                title: 'The input is empty!',
                text: 'Please enter at least one item with quantity greater than 0',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        }
    });


    // Update new stock calculation
    function updateNewStock(input) {
        const itemId = input.getAttribute('data-item-id');
        const currentStock = parseFloat(input.getAttribute('data-current-stock')) || 0;
        const receivedQty = parseFloat(input.value) || 0;
        const volumePerUnit = parseFloat(input.getAttribute('data-volume-per-unit')) || 1;
        
        // Calculate volume to add and new stock volume
        const volumeToAdd = receivedQty * volumePerUnit;
        const newStockVolume = currentStock + volumeToAdd;
        
        // Update the volume to add display
        const volumeToAddElement = document.querySelector(`.volume-to-add-${itemId}`);
        if (volumeToAddElement) {
            volumeToAddElement.textContent = volumeToAdd.toFixed(2);
        }
        
        // Update the new stock display
        const newStockElement = document.querySelector(`.new-stock-${itemId}`);
        if (newStockElement) {
            newStockElement.textContent = newStockVolume.toFixed(2);
        }
        
        // Validate the input doesn't exceed remaining quantity
        const max = parseFloat(input.getAttribute('max')) || 0;
        if (receivedQty > max) {
            input.value = max;
            updateNewStock(input); // Recursive call with corrected value
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // View Order Modal functionality
        const viewOrderModal = document.getElementById('viewOrderModal');
        if (viewOrderModal) {
            // Clear modal content when hidden
            viewOrderModal.addEventListener('hidden.bs.modal', function() {
                document.getElementById('orderDetails').innerHTML = '';
                
                // Manually remove any lingering backdrop
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => {
                    backdrop.remove();
                });
                
                // Reset body classes
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            });

            // Clean up when modal starts to hide
            viewOrderModal.addEventListener('hide.bs.modal', function() {
                // Add any cleanup needed before modal hides
            });
        }
});
</script>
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
        // Supplier form submissions
        if (isset($_POST['add_supplier'])) {
            $company_name = $_POST['company_name'];
            $contact_person = $_POST['contact_person'];
            $phone = $_POST['phone'];
            $email = $_POST['email'] ?? '';
            $address = $_POST['address'];
            $city = $_POST['city'];
            $region = $_POST['region'];
            $postal_code = $_POST['postal_code'] ?? '';
            $notes = $_POST['notes'] ?? '';
            
            // Update the query to include new fields
            $query = "INSERT INTO suppliers (name, contact_person, phone, email, address, city, region, postal_code, notes) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            if ($stmt->execute([$company_name, $contact_person, $phone, $email, $address, $city, $region, $postal_code, $notes])) {
                $_SESSION['inventory_message'] = "Supplier added successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error adding supplier.";
            }
            header("Location: suppliers.php");
            exit();
        }

        // Update supplier
        if (isset($_POST['update_supplier'])) {
            // Find the actual supplier ID from the MD5 hash
            $allSuppliers = $conn->query("SELECT id FROM suppliers")->fetchAll(PDO::FETCH_ASSOC);
            $actualId = null;
            
            foreach($allSuppliers as $supplier) {
                if(md5($supplier['id']) === $_POST['supplier_id']) {
                    $actualId = $supplier['id'];
                    break;
                }
            }
            
            if($actualId) {
                $company_name = $_POST['company_name'];
                $contact_person = $_POST['contact_person'];
                $phone = $_POST['phone'];
                $email = $_POST['email'] ?? '';
                $address = $_POST['address'];
                $city = $_POST['city'];
                $region = $_POST['region'];
                $postal_code = $_POST['postal_code'] ?? '';
                $notes = $_POST['notes'] ?? '';
                
                $query = "UPDATE suppliers SET name = ?, contact_person = ?, phone = ?, email = ?, address = ?, city = ?, region = ?, postal_code = ?, notes = ? WHERE id = ?";
                $stmt = $conn->prepare($query);
                if ($stmt->execute([$company_name, $contact_person, $phone, $email, $address, $city, $region, $postal_code, $notes, $actualId])) {
                    $_SESSION['inventory_message'] = "Supplier updated successfully!";
                } else {
                    $_SESSION['inventory_message'] = "Error updating supplier.";
                }
            } else {
                $_SESSION['inventory_message'] = "Supplier not found.";
            }
            header("Location: suppliers.php");
            exit();
        }

    }

    // Handle delete via GET
    if (isset($_GET['delete_supplier'])) {
        // Find the actual supplier ID from the MD5 hash
        $allSuppliers = $conn->query("SELECT id FROM suppliers")->fetchAll(PDO::FETCH_ASSOC);
        $actualId = null;
        
        foreach($allSuppliers as $supplier) {
            if(md5($supplier['id']) === $_GET['delete_supplier']) {
                $actualId = $supplier['id'];
                break;
            }
        }
        
        if($actualId) {
            $query = "DELETE FROM suppliers WHERE id = ?";
            $stmt = $conn->prepare($query);
            if ($stmt->execute([$actualId])) {
                $_SESSION['inventory_message'] = "Supplier deleted successfully!";
            } else {
                $_SESSION['inventory_message'] = "Error deleting supplier.";
            }
        } else {
            $_SESSION['inventory_message'] = "Supplier not found.";
        }
        header("Location: suppliers.php");
        exit();
    }

    // Get supplier data for edit modal
    $supplierData = [];
    if (isset($_GET['supplier_id'])) {
        // Find the actual supplier ID from the MD5 hash
        $allSuppliers = $conn->query("SELECT id FROM suppliers")->fetchAll(PDO::FETCH_ASSOC);
        $actualId = null;
        
        foreach($allSuppliers as $supplier) {
            if(md5($supplier['id']) === $_GET['supplier_id']) {
                $actualId = $supplier['id'];
                break;
            }
        }
        
        if($actualId) {
            $query = "SELECT * FROM suppliers WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$actualId]);
            $supplierData = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    // Get data for display
    $showCategory = showCategory();
    $showSubCat = showSubCat();
    $showProduct = displayProduct();
    $showSizes = showSizes();
    $ingredients = getAllIngredients();
    $suppliers = getAllSuppliers();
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
        <div class="card inventory-card p-3">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark fw-semibold">Supplier List</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal" >
                    <i class="fas fa-plus me-1"></i> Add Supplier
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="suppliersTable" class="table table-hover align-middle mb-0">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th class="ps-4">Company Name</th>
                                <th>Contact Person</th>
                                <th>Phone Number</th>
                                <th>Email</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $suppliers = getAllSuppliers();
                            while($supplier = $suppliers->fetch()): 
                            ?>
                                <tr class="border-top">
                                    <td class="ps-4">
                                        <span class="fw-semibold"><?= htmlspecialchars($supplier['name']) ?></span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($supplier['contact_person']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($supplier['phone']) ?></td>
                                    <td><?= !empty($supplier['email']) ? htmlspecialchars($supplier['email']) : '<span class="text-muted">N/A</span>' ?></td>
                                
                                    <td class="text-end pe-4">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary view-supplier-btn" 
                                                data-supplier-id="<?= $supplier['id'] ?>" 
                                                data-supplier-name="<?= htmlspecialchars($supplier['name']) ?>"
                                                data-supplier-contact="<?= htmlspecialchars($supplier['contact_person']) ?>"
                                                data-supplier-phone="<?= htmlspecialchars($supplier['phone']) ?>"
                                                data-supplier-email="<?= htmlspecialchars($supplier['email']) ?>"
                                                data-supplier-address="<?= htmlspecialchars($supplier['address']) ?>"
                                                data-supplier-city="<?= htmlspecialchars($supplier['city']) ?>"
                                                data-supplier-region="<?= htmlspecialchars($supplier['region']) ?>"
                                                data-supplier-postal="<?= htmlspecialchars($supplier['postal_code']) ?>"
                                                data-supplier-notes="<?= htmlspecialchars($supplier['notes']) ?>"
                                                data-bs-toggle="tooltip" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="suppliers.php?supplier_id=<?= md5($supplier['id']) ?>" 
                                            class="btn btn-sm btn-outline-success edit-supplier-btn" 
                                            data-bs-toggle="tooltip" title="Edit Supplier">
                                                <i class="fas fa-edit" style="color: #43A047;"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger delete-supplier-btn" 
                                                data-supplier-id="<?= md5($supplier['id']) ?>" 
                                                data-supplier-name="<?= htmlspecialchars($supplier['name']) ?>"
                                                data-bs-toggle="tooltip" title="Delete Supplier">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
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

<!-- Add Supplier Modal -->
<div class="modal fade" id="addSupplierModal" tabindex="-1" aria-labelledby="addSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="addSupplierModalLabel">Add New Supplier</h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="add_supplier">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="company_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Contact Person <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="contact_person" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="phone" placeholder="Mobile or landline number" minlength="11" maxlength="20" oninput="this.value = this.value.replace(/[^0-9\s+()-]/g, '')" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control"  placeholder="name@example.com" name="email">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="address" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="city" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Region <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="region" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Postal Code</label>
                                <input type="text" class="form-control" name="postal_code">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Additional information about this supplier"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Add Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Edit Supplier Modal -->
<div class="modal fade" id="editSupplierModal" tabindex="-1" aria-labelledby="editSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="editSupplierModalLabel">Edit Supplier</h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="update_supplier">
                    <input type="hidden" name="supplier_id" value="<?= isset($_GET['supplier_id']) ? htmlspecialchars($_GET['supplier_id']) : ''; ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="company_name" id="editCompanyName" 
                                       value="<?= htmlspecialchars($supplierData['name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Contact Person <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="contact_person" id="editContactPerson" 
                                       value="<?= htmlspecialchars($supplierData['contact_person'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="phone" id="editPhone" 
                                       value="<?= htmlspecialchars($supplierData['phone'] ?? '') ?>"  minlength="11" maxlength="20" oninput="this.value = this.value.replace(/[^0-9\s+()-]/g, '')" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="editEmail" 
                                       value="<?= htmlspecialchars($supplierData['email'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="address" id="editAddress" 
                               value="<?= htmlspecialchars($supplierData['address'] ?? '') ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="city" id="editCity" 
                                       value="<?= htmlspecialchars($supplierData['city'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Region <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="region" id="editRegion" 
                                       value="<?= htmlspecialchars($supplierData['region'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Postal Code</label>
                                <input type="text" class="form-control" name="postal_code" id="editPostalCode" 
                                       value="<?= htmlspecialchars($supplierData['postal_code'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" name="notes" id="editNotes" rows="3" placeholder="Additional information about this supplier"><?= htmlspecialchars($supplierData['notes'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Update Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Supplier Modal -->
<div class="modal fade" id="viewSupplierModal" tabindex="-1" aria-labelledby="viewSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #5e3517;">
                <h5 class="modal-title text-white" id="viewSupplierModalLabel">Supplier Details</h5>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Company Name</label>
                            <p class="form-control-static" id="viewCompanyName">-</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contact Person</label>
                            <p class="form-control-static" id="viewContactPerson">-</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone Number</label>
                            <p class="form-control-static" id="viewPhone">-</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p class="form-control-static" id="viewEmail">-</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Address</label>
                    <p class="form-control-static" id="viewAddress">-</p>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">City</label>
                            <p class="form-control-static" id="viewCity">-</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Region</label>
                            <p class="form-control-static" id="viewRegion">-</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Postal Code</label>
                            <p class="form-control-static" id="viewPostalCode">-</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Notes</label>
                    <p class="form-control-static" id="viewNotes">-</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Supplier Ingredient Modal -->
<div class="modal fade" id="addSupplierIngredientModal" tabindex="-1" aria-labelledby="addSupplierIngredientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSupplierIngredientModalLabel">Add Ingredient to Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="add_supplier_ingredient">
                    <input type="hidden" name="supplier_id" id="modalSupplierId">
                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <p class="form-control-static fw-bold" id="modalSupplierName">-</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ingredient</label>
                        <select class="form-select" name="ingredient_id" required>
                            <option value="">Select Ingredient</option>
                            <?php
                            $ingredients = getAllIngredients();
                            while($ingredient = $ingredients->fetch()): 
                            ?>
                                <option value="<?= $ingredient['id'] ?>">
                                    <?= htmlspecialchars($ingredient['name']) ?> (<?= htmlspecialchars($ingredient['unit']) ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" min="0.01" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add to Supplier</button>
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
    // Initialize DataTable for Suppliers
    const suppliersTable = new simpleDatatables.DataTable("#suppliersTable", {
        searchable: true,
        fixedHeight: false,
        perPage: 10,
        perPageSelect: [10, 25, 50, 100],
        labels: {
            placeholder: "Search suppliers...",
            searchTitle: "Search within table",
            pageTitle: "Page {page}",
            perPage: "entries per page",
            noRows: "No suppliers found",
            info: "Showing {start} to {end} of {rows} entries",
            noResults: "No results match your search query",
        }
    });
    
    <?php if(isset($_SESSION['inventory_message'])): ?>
        <?php if($_SESSION['inventory_message'] == "Supplier added successfully!"): ?>
            Swal.fire({
                title: 'Success!',
                text: '<?= $_SESSION['inventory_message'] ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php elseif($_SESSION['inventory_message'] == "Supplier updated successfully!"): ?>
            Swal.fire({
                title: 'Success!',
                text: '<?= $_SESSION['inventory_message'] ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php elseif($_SESSION['inventory_message'] == "Supplier deleted successfully!"): ?>
            Swal.fire({
                title: 'Success!',
                text: '<?= $_SESSION['inventory_message'] ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php elseif(strpos($_SESSION['inventory_message'], 'Error') !== false): ?>
            Swal.fire({
                title: 'Error!',
                text: '<?= $_SESSION['inventory_message'] ?>',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        <?php endif; ?>
        <?php unset($_SESSION['inventory_message']); ?>
    <?php endif; ?>
    
    // View supplier details
    document.querySelectorAll('.view-supplier-btn').forEach(button => {
        button.addEventListener('click', function() {
            const supplierId = this.getAttribute('data-supplier-id');
            const supplierName = this.getAttribute('data-supplier-name');
            const contactPerson = this.getAttribute('data-supplier-contact');
            const phone = this.getAttribute('data-supplier-phone');
            const email = this.getAttribute('data-supplier-email');
            const address = this.getAttribute('data-supplier-address');
            const city = this.getAttribute('data-supplier-city');
            const region = this.getAttribute('data-supplier-region');
            const postalCode = this.getAttribute('data-supplier-postal');
            const notes = this.getAttribute('data-supplier-notes');
            
            // Populate view modal
            document.getElementById('viewCompanyName').textContent = supplierName || '-';
            document.getElementById('viewContactPerson').textContent = contactPerson || '-';
            document.getElementById('viewPhone').textContent = phone || '-';
            document.getElementById('viewEmail').textContent = email || 'N/A';
            document.getElementById('viewAddress').textContent = address || '-';
            document.getElementById('viewCity').textContent = city || '-';
            document.getElementById('viewRegion').textContent = region || '-';
            document.getElementById('viewPostalCode').textContent = postalCode || 'N/A';
            document.getElementById('viewNotes').textContent = notes || 'No notes available';
            
            // Show the view modal
            const viewModal = new bootstrap.Modal(document.getElementById('viewSupplierModal'));
            viewModal.show();
        });
    });
    
    // Delete supplier
    document.querySelectorAll('.delete-supplier-btn').forEach(button => {
        button.addEventListener('click', function() {
            const supplierId = this.getAttribute('data-supplier-id');
            const supplierName = this.getAttribute('data-supplier-name');
            
            Swal.fire({
                title: 'Delete Supplier?',
                text: `Are you sure you want to delete "${supplierName}"? This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `suppliers.php?delete_supplier=${supplierId}`;
                }
            });
        });
    });

    // Auto-show edit modal if supplier_id is in URL
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('supplier_id')) {
        const editModal = new bootstrap.Modal(document.getElementById('editSupplierModal'));
        editModal.show();
        
        // Add event listener to properly close the modal and remove backdrop
        editModal._element.addEventListener('hidden.bs.modal', function() {
            // Remove the supplier_id parameter without reloading
            const newUrl = window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
            
            // Manually remove any remaining backdrop
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => {
                backdrop.remove();
            });
            
            // Reset body classes
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        });
    }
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

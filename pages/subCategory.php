<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))){
        header("location:login.php");
    }
require_once "php/db.php";
require_once "php/function.php";
require_once "php/update_product.php";
$showSubCat = showSubCat();
$showCategory = showCategory();
$showProduct = displayProduct();
$showSizes = showSizes();
$showStatus = showStatus();
$showStatus1 = showStatus();

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

if(array_key_exists('btnAdd', $_POST)) {
    addProdType();
}
if(array_key_exists('btnAddSub', $_POST)) {
    addSubProdType();
}

// Handle subcategory deletion
if (isset($_GET['delete_subcategory'])) {
    $subcategory_id = (int)$_GET['delete_subcategory'];
    
    try {
        // Check if subcategory is being used by any products
        $checkQuery = "SELECT COUNT(*) as product_count FROM product WHERE subcat_id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$subcategory_id]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['product_count'] > 0) {
            $_SESSION['error_message'] = "Cannot delete subcategory. It is being used by products.";
        } else {
            // Delete the subcategory
            $deleteQuery = "DELETE FROM subcat_tb WHERE subcat_id = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->execute([$subcategory_id]);
            
            if ($deleteStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Subcategory deleted successfully!";
            } else {
                $_SESSION['error_message'] = "Subcategory not found or already deleted.";
            }
        }
        
        header("Location: subCategory.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: subCategory.php");
        exit;
    }
}

// Handle subcategory update
if (isset($_POST['update_subcategory'])) {
    $subcategory_id = (int)$_POST['subcategory_id'];
    $subcategory_name = trim($_POST['subcategory_name']);
    $category_id = (int)$_POST['category_id'];
    
    try {
        if (empty($subcategory_name)) {
            throw new Exception("Subcategory name is required");
        }
        
        if ($category_id === 0) {
            throw new Exception("Category is required");
        }
        
        $updateQuery = "UPDATE subcat_tb SET subName = ?, cat_id = ? WHERE subcat_id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->execute([$subcategory_name, $category_id, $subcategory_id]);
        
        if ($updateStmt->rowCount() > 0) {
            $_SESSION['success_message'] = "Subcategory updated successfully!";
        } else {
            $_SESSION['error_message'] = "No changes made or subcategory not found.";
        }
        
        header("Location: subCategory.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: subCategory.php");
        exit;
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: subCategory.php");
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
<!-- Navbar -->
<?php include "includes/nav_bar.php";?>
  <!--end navbar -->
    <div class="container-fluid py-4">
        <div class="card mb-4 p-3">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0 text-dark fw-semibold">Sub Category Table</h5>
                <div>
                    <!-- <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addProductTypeModal">
                        <i class="fas fa-plus me-1"></i>
                        Add Category
                    </button> -->
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSubCategoryModal">
                        <i class="fas fa-plus me-1"></i>
                        Add Sub Category
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                        <thead class="small text-uppercase text-muted bg-light">
                            <tr>
                                <th>Category</th>
                                <th>Sub Category Name</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($showSubCat)): ?>
                                <?php foreach ($showSubCat as $subcategory): ?>
                                <tr class="border-top">
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($subcategory['category']) ?></span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($subcategory['subName']) ?></span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm edit-subcategory-btn" 
                                                data-subcategory-id="<?= $subcategory['subcat_id'] ?>"
                                                data-subcategory-name="<?= htmlspecialchars($subcategory['subName']) ?>"
                                                data-category-id="<?= $subcategory['category_id'] ?>" style="border: solid 1px #43A047;">
                                                <i class="fas fa-edit" style="color: #43A047;"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger delete-subcategory-btn" 
                                                data-subcategory-id="<?= $subcategory['subcat_id'] ?>"
                                                data-subcategory-name="<?= htmlspecialchars($subcategory['subName']) ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4">No subcategories found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Edit Subcategory Modal -->
<div class="modal fade" id="editSubcategoryModal" tabindex="-1" aria-labelledby="editSubcategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="editSubcategoryModalLabel">
                    <i class="fa fa-edit text-white"></i>
                    Edit Subcategory
                </h5>
            </div>
            <form id="editSubcategoryForm" method="POST" action="">
                <input type="hidden" name="update_subcategory" value="1">
                <input type="hidden" id="edit_subcategory_id" name="subcategory_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" id="edit_category_id" name="category_id" required>
                            <option disabled selected><sub>Please select a Category</sub></option>
                            <?php if (!empty($showCategory)): ?>
                                <?php foreach ($showCategory as $row): ?>
                                    <option value="<?= htmlspecialchars($row['category_id']) ?>">
                                        <?= htmlspecialchars($row['category']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Subcategory Name</label>
                        <input type="text" class="form-control" id="edit_subcategory_name" name="subcategory_name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">Update Subcategory</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Edit Subcategory Modal -->
<!-- Add Product Type Modal -->
<div class="modal fade" id="addProductTypeModal" tabindex="-1" aria-labelledby="addProductTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;" >
                <h5 class="modal-title text-white" id="addProductTypeModalLabel">
                    <i class="fa fa-tags text-white"></i>
                    Add Category
                </h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Category Name</label>
                        <input type="text" class="form-control" name="productType" value="" placeholder="Enter category name..." required>
                        <small class="text-muted">Example: Cold Coffee, Hot Coffee, Desserts, etc.</small>
                    </div>
                    <div class="form-group">
                        <label for="">Status</label>
                        <select class="form-control  " name="status_id" required>
                            <option disabled selected><sub>Active or Inactive</sub></option>
                            <?php if (!empty($showStatus)): ?>
                                <?php foreach ($showStatus as $row): ?>
                                    <?php if (is_array($row)): ?>
                                        <option value="<?= htmlspecialchars($row['status_id']) ?>">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </option>
                                    <?php else: ?>
                                        <option value="">Invalid Data</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No Data Available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-primary" name="btnAdd" value="Add Category" style="padding: 12px 23px;">
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Add Product Type Modal -->

<!-- Add Sub Category Modal -->
<div class="modal fade" id="addSubCategoryModal" tabindex="-1" aria-labelledby="addSubCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="addSubCategoryModalLabel">
                    <i class="fa fa-tags text-white"></i>
                    Add Sub Category
                </h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <!-- Category -->
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="category_id" id="category_id" required>
                            <option disabled selected><sub>Please select a Category</sub></option>
                            <?php if (!empty($showCategory)): ?>
                                <?php foreach ($showCategory as $row): ?>
                                    <option value="<?= htmlspecialchars($row['category_id']) ?>">
                                        <?= htmlspecialchars($row['category']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Sub Category Name</label>
                        <input type="text" class="form-control" name="subCat" value="" placeholder="Enter Sub Category..." required>
                        <small class="text-muted">Example: Frappe, Fruit Tea, Tea, etc.</small>
                    </div>
                    <div class="form-group">
                        <label for="">Status</label>
                        <select class="form-control  " name="status_id" required>
                            <option disabled selected><sub>Active or Inactive</sub></option>
                            <?php if (!empty($showStatus1)): ?>
                                <?php foreach ($showStatus1 as $row): ?>
                                    <?php if (is_array($row)): ?>
                                        <option value="<?= htmlspecialchars($row['status_id']) ?>">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </option>
                                    <?php else: ?>
                                        <option value="">Invalid Data</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No Data Available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-primary" name="btnAddSub" value="Add Sub Category" style="padding: 12px;">
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Add Sub Category Modal -->

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="editCategoryModalLabel">
                    <i class="fa fa-edit text-white"></i>
                    Edit Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" method="POST" action="php/update_category.php">
                <div class="modal-body">
                    <input type="hidden" id="edit_category_id" name="category_id">
                    <div class="form-group">
                        <label for="">Category Name</label>
                        <input type="text" class="form-control" id="edit_category_name" name="category_name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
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
<!-- End Edit Category Modal -->
         <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Use event delegation for edit buttons
    document.addEventListener('click', function(e) {
        // Check if edit button was clicked
        if (e.target.closest('.edit-subcategory-btn')) {
            const button = e.target.closest('.edit-subcategory-btn');
            const subcategoryId = button.getAttribute('data-subcategory-id');
            const subcategoryName = button.getAttribute('data-subcategory-name');
            const categoryId = button.getAttribute('data-category-id');
            
            document.getElementById('edit_subcategory_id').value = subcategoryId;
            document.getElementById('edit_subcategory_name').value = subcategoryName;
            document.getElementById('edit_category_id').value = categoryId;
            
            const editModal = new bootstrap.Modal(document.getElementById('editSubcategoryModal'));
            editModal.show();
        }
        
        // Check if delete button was clicked
        if (e.target.closest('.delete-subcategory-btn')) {
            const button = e.target.closest('.delete-subcategory-btn');
            const subcategoryId = button.getAttribute('data-subcategory-id');
            const subcategoryName = button.getAttribute('data-subcategory-name');
            
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete the subcategory: ${subcategoryName}. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to delete the subcategory
                    window.location.href = `subCategory.php?delete_subcategory=${subcategoryId}`;
                }
            });
        }
    });
});
</script>
       <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle add product modal closing after successful submission
            const addProductForm = document.querySelector('#addNewProduct form');
            if(addProductForm) {
                addProductForm.addEventListener('submit', function(e) {
                    // This will be handled by the PHP code, no need for preventDefault()
                });
            }

            // Show success modal if add was successful
            <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                var addModal = bootstrap.Modal.getInstance(document.getElementById('addNewProduct'));
                if(addModal) {
                    addModal.hide();
                }
                var addSuccessModal = new bootstrap.Modal(document.getElementById('addSuccessModal'));
                addSuccessModal.show();
            <?php endif; ?>
        });
       </script>
        <?php if (isset($_SESSION['update_success']) && $_SESSION['update_success']): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var updateSuccessModal = new bootstrap.Modal(document.getElementById('updateSuccessModal'));
                    updateSuccessModal.show();
                    
                    // Clear the session data after showing
                    <?php unset($_SESSION['update_success']); ?>
                });
            </script>
        <?php endif; ?>
        
        <script>
            function closeAddProductModal() {
                var addProductModal = bootstrap.Modal.getInstance(document.getElementById('addNewProduct'));
                addProductModal.hide();
            }
            function closeSubcategoryModal() {
                var addProductModal = bootstrap.Modal.getInstance(document.getElementById('addNewProduct'));
                addProductModal.hide();
            }
            </script>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                <?php if (isset($_GET['add_success']) && $_GET['add_success'] == 1): ?>
                    var addSuccessModal = new bootstrap.Modal(document.getElementById('addSuccessModal'));
                    addSuccessModal.show();
                <?php endif; ?>
                
                <?php if (isset($_GET['delete_success']) && $_GET['delete_success'] == 1): ?>
                    var deleteSuccessModal = new bootstrap.Modal(document.getElementById('deleteSuccessModal'));
                    deleteSuccessModal.show();
                <?php endif; ?>
            });
            </script>
            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Store the product ID when warning modal is shown
                    var currentProductId = null;
                    
                    // Edit warning modal
                    var editWarningModal = document.getElementById('editWarningModal');
                    editWarningModal.addEventListener('show.bs.modal', function(event) {
                        var button = event.relatedTarget;
                        currentProductId = button.getAttribute('data-product-id');
                    });
                    
                    // Proceed to edit button click handler
                    document.getElementById('proceedToEditBtn').addEventListener('click', function() {
                        // Close the warning modal
                        var warningModal = bootstrap.Modal.getInstance(editWarningModal);
                        warningModal.hide();
                        
                        // Redirect to the same page with MD5 hashed product_id parameter
                        window.location.href = 'product.php?product_id=' + currentProductId;
                    });
                    
                    // Check if URL has MD5 hashed product_id parameter and trigger edit modal
                    const urlParams = new URLSearchParams(window.location.search);
                    if(urlParams.has('product_id')) {
                        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                        editModal.show();
                    }
                    
                    // Clear the product_id from URL when modal is closed
                    document.getElementById('editModal').addEventListener('hidden.bs.modal', function() {
                        if(urlParams.has('product_id')) {
                            // Remove the product_id parameter without reloading
                            history.replaceState({}, document.title, window.location.pathname);
                        }
                    });
                });
            </script>
<!-- mobile hamburger button -->
        <script>
          document.addEventListener('DOMContentLoaded', function() {
              const categorySelect = document.getElementById('category_id');
              const subcategorySelect = document.getElementById('subcat_id');
              const subcategoryOptions = document.querySelectorAll('.subcat-option');

              categorySelect.addEventListener('change', function() {
                  const selectedCategoryId = this.value;
                  
                  // Reset subcategory select
                  subcategorySelect.innerHTML = '<option disabled selected><sub>Please select a Sub Category</sub></option>';
                  
                  if (selectedCategoryId) {
                      // Show only subcategories for the selected category
                      subcategoryOptions.forEach(option => {
                          if (option.getAttribute('data-category') === selectedCategoryId) {
                              option.style.display = '';
                              subcategorySelect.appendChild(option.cloneNode(true));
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
          });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var deleteModal = document.getElementById('deleteModal');
                var deleteButton = document.getElementById('deleteButton');

                deleteModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var hashedProductId = button.getAttribute('data-product-id');
                    
                    // Set the href of the delete button in the modal
                    deleteButton.href = "php/delete.php?product_id=" + hashedProductId + "&delete=true";
                });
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
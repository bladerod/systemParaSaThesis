
<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))){
        header("location:login.php");
    }

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

require_once "php/db.php";
require_once "php/function.php";
require_once "php/update_product.php";
$showSubCat = showSubCat();
$showCategory = showCategory();
$showProduct = displayProduct();
$showSizes = showSizes();
$showVatable = vatable();
$showVatable1 = vatable();
$showStatus = showStatus();
$showStatus1 = showStatus();

  if(array_key_exists('btnAdd', $_POST)) {
    addProdType();
  }
  if(array_key_exists('btnAddSub', $_POST)) {
    addSubProdType();
  }

  // Get product data for editing if product_id is set
    $productData = [];
    if(isset($_GET['product_id'])) {
        // Get all products to find the one with matching MD5 hash
        $allProducts = $conn->query("SELECT * FROM product")->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($allProducts as $product) {
            if(md5($product['product_id']) === $_GET['product_id']) {
                $productData = $product;
                break;
            }
        }
        
        if(empty($productData)) {
            // Handle case where product isn't found
            echo "<script>alert('Product not found');</script>";
        }
    }
    if(isset($_POST['update_product'])) {
    // Get all products to find the one with matching MD5 hash
    $allProducts = $conn->query("SELECT * FROM product")->fetchAll(PDO::FETCH_ASSOC);
    
    $actualId = null;
    foreach($allProducts as $product) {
        if(md5($product['product_id']) === $_POST['product_id']) {
            $actualId = $product['product_id'];
            break;
        }
    }
    
    if($actualId) {
        // Include the update functionality
        require_once "php/update_product.php";
        updateProduct();
        
        // Set success message in session
        $_SESSION['update_success'] = true;
        // Redirect to avoid form resubmission
        header("Location: product.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Product not found';
        header("Location: product.php");
        exit();
    }
}

if (isset($_GET['delete_product'])) {
    $hashed_product_id = $_GET['delete_product'];
    
    try {
        // Find the actual product ID from the MD5 hash
        $allProducts = $conn->query("SELECT product_id FROM product")->fetchAll(PDO::FETCH_ASSOC);
        $actualId = null;
        
        foreach($allProducts as $product) {
            if(md5($product['product_id']) === $hashed_product_id) {
                $actualId = $product['product_id'];
                break;
            }
        }
        
        if ($actualId) {
            // Check if product is being used in any transactions
            $checkQuery = "SELECT COUNT(*) as transaction_count FROM transactiontb WHERE `order` LIKE ?";
            $checkStmt = $conn->prepare($checkQuery);
            $checkStmt->execute(['%"product_id":"' . $actualId . '"%']);
            $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['transaction_count'] > 0) {
                $_SESSION['error_message'] = "Cannot delete product. It is being used in transactions.";
            } else {
                // Soft delete the product (set isDeleted = 1)
                $deleteQuery = "UPDATE product SET isActive = 0,isDeleted = 1 WHERE product_id = ?";
                $deleteStmt = $conn->prepare($deleteQuery);
                $deleteStmt->execute([$actualId]);
                
                if ($deleteStmt->rowCount() > 0) {
                    $_SESSION['success_message'] = "Product deleted successfully!";
                } else {
                    $_SESSION['error_message'] = "Product not found or already deleted.";
                }
            }
        } else {
            $_SESSION['error_message'] = "Product not found.";
        }
        
        header("Location: product.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: product.php");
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
    #datatablesSimple td:nth-child(6){
        text-align: right !important;
    }

  </style>

<?php
    include "./includes/side_Bar.php";
?>

  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
<?php  include "includes/nav_bar.php";?>
  <!--end navbar -->
                    <div class="container-fluid py-4">
                        <div class="card mb-4 p-3">
                            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-bottom">
                                <h5 class="mb-0 text-dark fw-semibold">Product Table</h5>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addNewProduct">
                                    <i class="fas fa-plus me-1"></i>
                                    New Product
                                </button>
                                
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                                        <thead class="small text-uppercase text-muted bg-light">
                                            <tr>
                                                <th class="ps-4">Image</th>
                                                <th>Product Name</th>
                                                <th>Category</th>
                                                <th>Sub Category</th>
                                                <th>Size</th>
                                                <th style="text-align: end;">₱ Price</th>
                                                <th>Vatable</th>
                                                <th>Status</th>
                                                <th class="text-end pe-4">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($row = $showProduct->fetch()): ?>
                                            <tr class="border-top">
                                                <td class="ps-4">
                                                    <?php if (!empty($row['image_path'])): ?>
                                                        <img src="../pages/uploads/products/<?= htmlspecialchars($row['image_path']) ?>" 
                                                            alt="Product" class="rounded" width="50" height="50" style="object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 50px; height: 50px;">
                                                            <i class="fas fa-box text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($row['prodName']) ?></div>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($row['category']) ?></span>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold text-dark" ><?= htmlspecialchars($row['subName']) ?></span>
                                                </td>
                                                <td><p class="text-dark"><?= htmlspecialchars($row['size']) ?></p></td>
                                                <td><p class="fw-semibold text-dark"><?= number_format($row['price'], 2) ?></p></td>
                                                <td><p class="text-dark"><?= htmlspecialchars($row['vatable']) ?></p></td>
                                                <td><p class="text-dark"><?= htmlspecialchars($row['status']) ?></p></td>
                                                <td class="text-end pe-4">
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm edit-product-btn" 
                                                            data-product-id="<?= md5($row['product_id']) ?>"
                                                            data-product-name="<?= htmlspecialchars($row['prodName']) ?>" style="border: solid 1px #43A047;">
                                                            <i class="fas fa-edit" style="color: #43A047;"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger delete-product-btn" 
                                                            data-product-id="<?= md5($row['product_id']) ?>"
                                                            data-product-name="<?= htmlspecialchars($row['prodName']) ?>">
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
            


<!-- Add Product Modal-->
<div class="modal fade" id="addNewProduct" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header text-white" style="background: #5e3517;">
        <h5 class="modal-title text-white" id="exampleModalLabel">
          <i class="fa fa-coffee text-white" aria-hidden="true"></i>
          New Product
        </h5>
      </div>
      <form id="employeeForm" action="php/addproduct.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row">
            <div class="col col-lg-6">
              <div class="form-group">
                <label>Product Image</label>
                <input type="file" class="form-control" name="product_image" id="product_image" accept="image/png, image/jpeg">
                <small class="text-muted">Only PNG and JPEG files are allowed (max 2MB)</small>
              </div>
            </div>
            <div class="col col-lg-6">
              <div class="form-group">
                <label for="">Product Name</label>
                <input type="text" class="form-control" name="prodName" value="" placeholder="Enter product name..." required>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col col-lg-6">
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
            </div>
            <div class="col col-lg-6">
              <!-- Sub Category -->
              <div class="form-group">
                <label>Sub Category</label>
                <select class="form-control" name="subcat_id" id="subcat_id" required>
                  <option disabled selected><sub>Please select a Category first</sub></option>
                  <?php 
                  // Get all subcategories once
                  $allSubcategories = [];
                  $categoryFunctions = [
                    'showSubCatCold',
                    'showHotDrinksSub',
                    'showSubDessert',
                    'showSubFastFoodMenu',
                    'showSubPastaMenu',
                    'showSubFoodMenu'
                  ];
                  
                  foreach ($categoryFunctions as $func) {
                    if (function_exists($func)) {
                      $subcats = call_user_func($func);
                      if (is_array($subcats)) {
                        $allSubcategories = array_merge($allSubcategories, $subcats);
                      }
                    }
                  }
                  
                  if (!empty($allSubcategories)) {
                    foreach ($allSubcategories as $row) {
                      echo '<option class="subcat-option" value="'.htmlspecialchars($row['subcat_id']).'" data-category="'.htmlspecialchars($row['category_id']).'" style="display:none;">';
                      echo htmlspecialchars($row['subName']);
                      echo '</option>';
                    }
                  }
                  ?>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col col-lg-6">
              <div class="form-group">
                <label for="">Price</label>
                <input type="number" class="form-control" name="price" value="" placeholder="0.00" style="text-align: right;" required>
              </div>
            </div>
            <div class="col col-lg-6">
              <!-- Sizes -->
              <div class="form-group">
                <label>Size</label>
                <select class="form-control" name="size_id" required>
                  <option disabled selected><sub>Please select a Size</sub></option>
                  <?php if (!empty($showSizes)): ?>
                    <?php foreach ($showSizes as $row): ?>
                      <?php if (is_array($row)): ?>
                        <option value="<?= htmlspecialchars($row['size_id']) ?>">
                          <?= htmlspecialchars($row['sizes']) ?>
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
          </div>
          <div class="row">
            <div class="col col-lg-6">
              <div class="form-group">
                <label for="">Vatable</label>
                <select class="form-control" name="vatable" required>
                  <option disabled selected><sub>Is this item vatable?</sub></option>
                  <?php if (!empty($showVatable1)): ?>
                    <?php foreach ($showVatable1 as $row): ?>
                      <?php if (is_array($row)): ?>
                        <option value="<?= htmlspecialchars($row['vat_id']) ?>">
                          <?= htmlspecialchars($row['isVatable']) ?>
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
            <div class="col col-lg-6">
              <div class="form-group">
                <label for="">Status</label>
                <select class="form-control" name="status" required>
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
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <input type="submit" class="btn btn-primary" value="Add Product" style="padding: 12px 20px;">
        </div>
      </form>
    </div>
  </div>
</div>

<!-- edit modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: #5e3517">
                <h1 class="modal-title fs-5 text-white" id="editModalLabel">Edit Product</h1>
            </div>
            <div class="modal-body">
                <?php if(!empty($productData)): ?>
                <form id="editProductForm" action="product.php?product_id=<?= $productData['product_id'] ?? ''; ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col col-lg-6">
                            <div class="form-group">
                                <label>Product Image</label>
                                <input type="file" class="form-control" name="product_image" id="editProductImage" accept="image/png, image/jpeg">
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                             <div class="form-group">
                                <label >Product Name</label>
                                <input type="text" class="form-control" name="prodName" value="<?= htmlspecialchars($productData['prodName'] ?? ''); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col col-lg-6">
                            <!-- Category -->
                            <div class="form-group">
                                <label>Product Category</label>
                                <select class="form-control" name="category_id" id="edit_category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($showCategory as $category): ?>
                                        <?php $selected = ($category['category_id'] == ($productData['category_id'] ?? '')) ? 'selected' : ''; ?>
                                        <option value="<?= htmlspecialchars($category['category_id']) ?>" <?= $selected; ?>>
                                            <?= htmlspecialchars($category['category']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                            <!-- Sub Category -->
                            <div class="form-group">
                                <label>Product Sub Category</label>
                                <select class="form-control" name="subcat_id" id="edit_subcat_id" required>
                                    <option value="">Select Sub Category</option>
                                    <?php foreach($showSubCat as $subcat): ?>
                                        <?php $selected = ($subcat['subcat_id'] == ($productData['subcat_id'] ?? '')) ? 'selected' : ''; ?>
                                        <option value="<?= htmlspecialchars($subcat['subcat_id']) ?>" <?= $selected; ?> data-category="<?= htmlspecialchars($subcat['category_id']) ?>">
                                            <?= htmlspecialchars($subcat['subName']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col col-lg-6">
                            <!-- Price -->
                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" step="0.01" class="form-control" name="price" value="<?= htmlspecialchars($productData['price'] ?? ''); ?>" style="text-align: right;" required>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                            <!-- Size -->
                            <div class="form-group">
                                <label>Size</label>
                                <select class="form-control" name="size_id" required>
                                    <option value="">Select Size</option>
                                    <?php foreach($showSizes as $size): ?>
                                        <?php $selected = ($size['size_id'] == ($productData['size_id'] ?? '')) ? 'selected' : ''; ?>
                                        <option value="<?= htmlspecialchars($size['size_id']) ?>" <?= $selected; ?>>
                                            <?= htmlspecialchars($size['sizes']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col col-lg-6">
                            <div class="form-group">
                                <label>Vatable</label>
                                <select class="form-control" name="vatable" required>
                                    <option value="">Select VAT Option</option>
                                    <?php foreach($showVatable as $vat): ?>
                                        <?php $selected = ($vat['vat_id'] == ($productData['vatable'] ?? '')) ? 'selected' : ''; ?>
                                        <option value="<?= htmlspecialchars($vat['vat_id']) ?>" <?= $selected; ?>>
                                            <?= htmlspecialchars($vat['isVatable']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control" name="status" required>
                                    <option value="">Select Status</option>
                                    <?php foreach($showStatus as $status): ?>
                                        <?php $selected = ($status['status_id'] == ($productData['status'] ?? '')) ? 'selected' : ''; ?>
                                        <option value="<?= htmlspecialchars($status['status_id']) ?>" <?= $selected; ?>>
                                            <?= htmlspecialchars($status['status']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="product_id" value="<?= isset($_GET['product_id']) ? htmlspecialchars($_GET['product_id']) : ''; ?>">
                <?php else: ?>
                    <div class="alert alert-warning">No product data found.</div>
                <?php endif; ?>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" form="editProductForm" class="btn btn-primary" name="update_product" style="padding: 12px 20px;">Update Product</button>
                </div>
            </div>
        </div>                
    </div>

<!-- end Edit modal -->



<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle form submission for add product
    const addProductForm = document.querySelector('#addNewProduct form');
    if(addProductForm) {
        addProductForm.addEventListener('submit', function(e) {
            const categorySelect = document.querySelector('#category_id');
            const subcategorySelect = document.querySelector('#subcat_id');
            
            // Check if category is empty or default
            if(!categorySelect.value || categorySelect.querySelector('option:first-child').selected) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Category',
                    text: 'Please select a product category'
                });
                return;
            }
            
            // Check if subcategory is empty or default
            if(!subcategorySelect.value || subcategorySelect.querySelector('option:first-child').selected) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Sub Category',
                    text: 'Please select a product sub category'
                });
                return;
            }
        });
    }
    
    // Handle form submission for edit product
    const editProductForm = document.querySelector('#editProductForm');
    if(editProductForm) {
        editProductForm.addEventListener('submit', function(e) {
            const categorySelect = document.querySelector('#edit_category_id');
            const subcategorySelect = document.querySelector('#edit_subcat_id');
            
            // Check if category is empty
            if(!categorySelect.value) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Category',
                    text: 'Please select a product category'
                });
                return;
            }
            
            // Check if subcategory is empty
            if(!subcategorySelect.value) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Sub Category',
                    text: 'Please select a product sub category'
                });
                return;
            }
        });
    }
});
</script>
        
<?php if (isset($_SESSION['success_message'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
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
                title: 'Error!',
                text: '<?php echo $_SESSION['error_message']; ?>'
            });
            <?php unset($_SESSION['error_message']); ?>
        });
    </script>
<?php endif; ?>
<?php if (isset($_SESSION['update_success']) && $_SESSION['update_success']): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Product has been successfully updated'
            });
            <?php unset($_SESSION['update_success']); ?>
        });
    </script>
<?php endif; ?>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Store the product ID when warning modal is shown
                    var currentProductId = null;
                    
                    
                    
                    
                    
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
// Add this to your existing JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Handle subcategory filtering in edit modal
    const editCategorySelect = document.getElementById('edit_category_id');
    const editSubcategorySelect = document.getElementById('edit_subcat_id');
    const editSubcategoryOptions = editSubcategorySelect.querySelectorAll('option');

    if (editCategorySelect && editSubcategorySelect) {
        editCategorySelect.addEventListener('change', function() {
            const selectedCategoryId = this.value;
            
            // Reset and show default option
            editSubcategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
            
            if (selectedCategoryId) {
                // Show only subcategories for the selected category
                editSubcategoryOptions.forEach(option => {
                    if (option.getAttribute('data-category') === selectedCategoryId) {
                        editSubcategorySelect.appendChild(option.cloneNode(true));
                    }
                });
            }
        });

        // Trigger change event to set initial state if category is already selected
        if (editCategorySelect.value) {
            editCategorySelect.dispatchEvent(new Event('change'));
        }
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Use event delegation for edit and delete buttons
    document.addEventListener('click', function(e) {
        // Check if edit button was clicked
        if (e.target.closest('.edit-product-btn')) {
            const button = e.target.closest('.edit-product-btn');
            const productId = button.getAttribute('data-product-id');
            
            // Direct redirect to edit the product (no confirmation)
            window.location.href = 'product.php?product_id=' + productId;
        }
        
        // Check if delete button was clicked
        if (e.target.closest('.delete-product-btn')) {
            const button = e.target.closest('.delete-product-btn');
            const productId = button.getAttribute('data-product-id');
            const productName = button.getAttribute('data-product-name');
            
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete the product: "${productName}". This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to delete the product using the same pattern as category.php
                    window.location.href = `product.php?delete_product=${productId}`;
                }
            });
        }
    });

    // Check if URL has MD5 hashed product_id parameter and trigger edit modal
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('product_id')) {
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
        
        // Add event listener to properly close the modal and remove backdrop
        editModal._element.addEventListener('hidden.bs.modal', function() {
            // Remove the product_id parameter without reloading
            history.replaceState({}, document.title, window.location.pathname);
            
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
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manual modal handling to avoid Bootstrap conflicts
    const addButton = document.querySelector('[data-bs-target="#addNewProduct"]');
    
    if (addButton) {
        addButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            const modalElement = document.getElementById('addNewProduct');
            if (modalElement) {
                // Remove any existing modal backdrops
                const existingBackdrops = document.querySelectorAll('.modal-backdrop');
                existingBackdrops.forEach(backdrop => backdrop.remove());
                
                // Remove any modal-open classes
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                
                // Show the modal manually
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            } else {
                console.error('Modal element not found');
            }
        });
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

    <!-- footer -->
    <?php
    //   include "includes/footer.php";
    ?>
  <!-- end footer -->
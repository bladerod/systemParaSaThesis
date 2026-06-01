
<!-- Add Product Modal-->
<div class="modal fade" id="addNewProduct" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header text-white" style="background: #5e3517;">
        <h5 class="modal-title text-white" id="exampleModalLabel">
          <i class="fa fa-coffee text-white" aria-hidden="true"></i>
          New Product
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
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
                <label for="">Price <small class="text-muted">(cost/item)</small></label>
                <input type="number" class="form-control" name="price" value="" placeholder="Enter cost of product per item..." required>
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
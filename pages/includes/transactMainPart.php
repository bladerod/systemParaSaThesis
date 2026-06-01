<div class="" style="margin: 95px 0 0 0; padding: 0 25px 0 25px;"> 
        <div class="content">
            <div class="d-flex">
                <div class="p-2 w-100">
                    <div class="position-relative">
                        <input class="ps-5" type="text" id="search" placeholder="Search drinks or snacks..." style="margin-bottom: 0;" oninput="this.value = this.value.replace(/[^a-z], [^A-Z]/g, '');">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-4">
                            <i class="bx bx-search" style="transform: translate(0%,10%)"></i>
                        </span>
                        <span class="position-absolute top-50 end-0 translate-middle-y pe-4 search-clear" style="display: none; cursor: pointer;">
                            <i class="bx bx-x" style="font-size: 1.5rem;"></i>
                        </span>
                        <span class="position-absolute top-50 end-0 translate-middle-y pe-4 search-loading" style="display: none;">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </span>
                    </div>
                    <style>
                        .table-primary {
                            background-color: #e3f2fd !important;
                        }
                        .discount-select-checkbox:checked {
                            background-color: #3e2723;
                            border-color: #3e2723;
                        }
                        /* Category scroll container styling */
                        .category-scroll-container {
                            display: flex;
                            overflow-x: auto;
                            padding: 15px 0;
                            border-bottom: 1px solid #ddd;
                            -webkit-overflow-scrolling: touch;
                            scrollbar-width: thin;
                            scrollbar-color: transparent transparent;
                        }

                        /* Hide the scrollbar on non-hover */
                        .category-scroll-container::-webkit-scrollbar {
                            height: 4px;
                            background: transparent;
                        }

                        .category-scroll-container::-webkit-scrollbar-thumb {
                            background-color: transparent;
                            border-radius: 10px;
                        }

                        .category-scroll-container::-webkit-scrollbar-track {
                            background: transparent;
                        }

                        /* Nav tabs wrapper */
                        .nav-tabs-scroll-wrapper {
                            display: flex;
                            flex-wrap: nowrap;
                            min-width: max-content;
                        }

                        /* Nav tabs styling for horizontal scroll */
                        .scroll {
                            display: flex;
                            flex-wrap: nowrap;
                            border-bottom: none;
                            margin-bottom: 0;
                            padding-bottom: 0;
                        }

                        .scroll .nav-item {
                            flex: 0 0 auto;
                            margin-right: 8px;
                        }

                        .scroll .nav-link {
                            white-space: nowrap;
                            border: 1px solid #dee2e6;
                            border-radius: 8px;
                            padding: 10px 20px;
                            margin: 0 4px;
                            transition: all 0.3s ease;
                            background-color: #f8f9fa;
                            color: #495057;
                        }

                        .scroll .nav-link:hover {
                            border-color: #adb5bd;
                            background-color: #e9ecef;
                            transform: translateY(-2px);
                        }

                        .scroll .nav-link.active {
                            background-color: #3e2723;
                            border-color: #3e2723;
                            color: white;
                            font-weight: bold;
                        }

                        /* Remove Bootstrap's default bottom border from nav-tabs */
                        .scroll {
                            border-bottom: none;
                        }

                        /* Optional: Add hover effect for the scroll container */
                        .category-scroll-container:hover::-webkit-scrollbar-thumb {
                            background-color: #c1c1c1;
                        }

                        .category-scroll-container:hover {
                            scrollbar-color: #c1c1c1 transparent;
                        }
                        .is-valid {
                            border-color: #28a745 !important;
                        }

                        .is-invalid {
                            border-color: #dc3545 !important;
                        }

                        .rfid-feedback {
                            font-size: 0.875rem;
                            margin-top: 0.25rem !important;
                        }
                        .discount-option:hover {
                            background-color: #f8f9fa !important;
                            border-color: #3e2723 !important;
                        }

                        .discount-option.selected {
                            background-color: #e3f2fd !important;
                            border-color: #3e2723 !important;
                        }

                        .discount-btn.active {
                            background-color: #3e2723 !important;
                            border-color: #3e2723 !important;
                            color: white !important;
                        }
                    </style>
                <div class="" style="margin-top: 20px;">
                    <div class="category-scroll-container">
                        <ul class="nav scroll" id="myTab" role="tablist" style="max-width: 400px;">
                            <?php
                            if (!empty($showCategory)) {
                                $first = true;
                                foreach ($showCategory as $index => $cat) {
                                    $categoryName = htmlspecialchars($cat['category']);
                                    $tabId = str_replace(' ', '-', strtolower($categoryName)) . '-tab';
                                    $activeClass = $first ? 'active' : '';
                                    $selected = $first ? 'true' : 'false';
                                    
                                    echo '
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link tab categoryBtn ' . $activeClass . '" id="' . $tabId . '-nav" data-bs-toggle="tab" data-bs-target="#' . $tabId . '" type="button" role="tab" aria-controls="' . $tabId . '" aria-selected="' . $selected . '" style="padding: 10px 20px; margin: 0; border-radius: 5px; white-space: nowrap;">' . $categoryName . '</button>
                                    </li>';
                                    
                                    $first = false;
                                }
                            } else {
                                echo '<p>No categories found.</p>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
                    
                    <div class="tab-content" id="product-grid">
                    <?php
                        if (!empty($showCategory)) {
                            $first = true;
                            foreach ($showCategory as $index => $cat) {
                                $categoryName = htmlspecialchars($cat['category']);
                                $tabId = str_replace(' ', '-', strtolower($categoryName)) . '-tab';
                                $activeClass = $first ? 'show active' : '';
                                
                                // Get the appropriate subcategory data based on the category
                                $subcategoryFunction = $categoryMap[$categoryName] ?? null;
                                $subcategories = $subcategoryFunction ? call_user_func($subcategoryFunction) : [];
                                
                                echo '
                                    <div class="tab-pane fade ' . $activeClass . '" id="' . $tabId . '" role="tabpanel" aria-labelledby="' . $tabId . '-nav" tabindex="0" style="padding: 0;">
                                        <div class="form-group" style="margin-bottom: 0;">
                                            <label class="mb-2">Sub Category</label>
                                            <div class="d-flex flex-wrap gap-2 subcategory-buttons" data-category="' . $cat['category_id'] . '" >';
                                                if (!empty($subcategories)) {
                                                    $firstSubcat = true; // Initialize the flag for each category
                                                    foreach ($subcategories as $row) {
                                                        if (is_array($row)) {
                                                            $active = $firstSubcat ? 'active' : '';
                                                            echo '<button type="button" class="btn subcategory-btn ' . $active . '" 
                                                                data-subcat-id="' . htmlspecialchars($row['subcat_id']) . '" style="margin-bottom: 0;">
                                                                ' . htmlspecialchars($row['subName']) . '
                                                                </button>';
                                                            $firstSubcat = false; // Only the first one gets active class
                                                        }
                                                    }
                                                } else {
                                                    echo '<button class="btn btn-outline-secondary" disabled>No Subcategories Available</button>';
                                                }
                                            echo '</div>
                                        </div>
                                    <div class="product-grid-container" >
                                        <div class="product-grid" id="products-' . $tabId . '" style="height: 400px;">';
                                            if (!empty($subcategories)) {
                                                $firstSubcatId = $subcategories[0]['subcat_id'] ?? null;
                                                if ($firstSubcatId) {
                                                    // Get distinct product names with image paths
                                                    $query = "SELECT DISTINCT p.product_id, p.prodName, p.image_path, v.vatable, v.stock
                                                                FROM product p
                                                                JOIN vwproduct v ON p.product_id = v.product_id
                                                                WHERE p.subcat_id = ? AND p.isActive = 1 AND v.status = 'Active'
                                                                ORDER BY p.product_id ASC";
                                                    $result = $conn->prepare($query);
                                                    $result->execute([$firstSubcatId]);
                                                    $products = $result->fetchAll(PDO::FETCH_ASSOC);

                                                    $displayedProducts = [];
                                                    
                                                    foreach ($products as $product) {
                                                        if (in_array($product['prodName'], $displayedProducts)) {
                                                            continue;
                                                        }
                                                        $content=substr(nl2br($product['prodName']),0,11);
                                                        $displayedProducts[] = $product['prodName'];
                                                        
                                                        $dynamicStock = getProductStockFromIngredients($product['product_id']);
                                                        // Get sizes for this product
                                                        $sizesQuery = "SELECT size_id, size, price FROM vwproduct WHERE product_id = ?";
                                                        $sizesResult = $conn->prepare($sizesQuery);
                                                        $sizesResult->execute([$product['product_id']]);
                                                        $sizes = $sizesResult->fetchAll(PDO::FETCH_ASSOC);
                                                        
                                                        $imagePath = getProductImagePath($product['image_path']);
                                                        ?>
                                                        
                                                            <div class="product-card" data-product-id="<?php echo htmlspecialchars($product['product_id']); ?>" data-category="<?php echo htmlspecialchars($cat['category']); ?>" data-vatable="<?php echo htmlspecialchars($product['vatable']); ?>" data-stock="<?php echo htmlspecialchars($dynamicStock); ?>">
                                                                <div class="product-content-wrapper" style="margin-bottom: 0;">
                                                                    <div class="product-image">
                                                                        <img src="<?= $imagePath; ?>" alt="<?php echo htmlspecialchars($product['prodName']); ?>">
                                                                    </div>
                                                                    
                                                                    <div class="product-content" style="margin-bottom: 0;">
                                                                        <?php 
                                                                        // Get all available sizes for this product
                                                                        $sizesQuery = "SELECT p.size_id, s.sizes, p.price 
                                                                                    FROM product p 
                                                                                    JOIN sizes s ON p.size_id = s.size_id 
                                                                                    WHERE p.prodName = ? AND p.subcat_id = ? AND p.isActive = 1
                                                                                    ORDER BY p.size_id";
                                                                        $sizesResult = $conn->prepare($sizesQuery);
                                                                        $sizesResult->execute([$product['prodName'], $firstSubcatId]);
                                                                        $sizes = $sizesResult->fetchAll(PDO::FETCH_ASSOC);
                                                                        
                                                                        $hasActiveSize = false;
                                                                        foreach ($sizes as $size): 
                                                                            if (strtoupper(trim($size['sizes'])) === 'N/A') {
                                                                            }
                                                                            
                                                                            // Make the first size active by default if none is active yet
                                                                            $isActive = (!$hasActiveSize) ? 'active' : '';
                                                                            if ($isActive) $hasActiveSize = true;
                                                                        ?>
                                                                            <div class="size-option <?php echo $isActive; ?>" 
                                                                                data-size-id="<?php echo htmlspecialchars($size['size_id']); ?>"
                                                                                data-price="<?php echo htmlspecialchars($size['price']); ?>" style="padding: 0px; font-size: 15px; visibility: collapse;">
                                                                                <?php echo htmlspecialchars($size['sizes']); ?>
                                                                            </div>
                                                                            <?php endforeach; ?>
                                                                    </div>
                                                                </div>
                                                                <div class="row mt-3" >
                                                                    <div class="row col-lg-10">
                                                                        <h2 class="product-name" style="display: none;"><?= $product['prodName'];?></h2>
                                                                        <h4 class="trimmed-name" style="font-size: 1.2rem; font-weight: 600;"><?= strlen($product['prodName']) > 8 ? substr($product['prodName'], 0, 10).'...' : $product['prodName']; ?></h4>
                                                                        <div class="price-display">
                                                                            <span class="current-price">₱<?php 
                                                                                // Display the price of the active size (default to first size)
                                                                                echo number_format($sizes[0]['price'], 2); 
                                                                            ?></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row col-lg-2" style="width: 35%;">
                                                                        <button class="add-to-cart">
                                                                            <i class="fa fa-plus" aria-hidden="true" style="font-size: 20px; transform: translateY(10%); display:-moz-stack;"></i>
                                                                        </button>   
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php
                                                    }
                                                }
                                            }
                                        echo '</div>
                                    </div>
                                    </div>';
                                    
                                    $first = false;
                                }
                            }
                        ?>
                    </div>
                </div>
                
                    
                    <div class="order-panel-container mb-0">
                        <div class="order-panel" style="background-color: white; border-radius: 25px; padding: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); height: 700px; display: flex; flex-direction: column;">
                            <div class="receipt-header">
                                <div class="row">
                                    <div class="col col-lg-12 d-flex justify-content-between align-items-center">
                                        
                                        <div class="" style="margin-left: auto; margin-right:auto;">
                                            <h5 style="font-weight: bolder; font-size: 30px; color: #212121; margin: 0; text-align: center;">Current Order</h5>
                                            <h5 style="font-weight: bolder; font-size: 15px; color: #212121; margin: 0; text-align: center;" id="transactionIdDisplay">00000000-000000-0000</h5>
                                            <input type="hidden" name="transact_id" id="transact_id" value="" class="transact_id">
                                        </div>
                                       

                                    </div>
                                </div>
                            </div>

                            
                            <p style="color:#212121; font-weight: bolder;">Order list</p>
                            <div class="order-items" style="max-height: 700px; height: 400px; flex: 1; overflow-y: auto; margin-bottom: 25px; border: 2px solid #3E2723; border-radius: 24px;">
                            <table class="table order-table" style="width: 100%;  ">
                                <thead style="position: initial; visibility:collapse;">
                                    <tr style="border-bottom: 1px dashed #000; ">
                                        <th style="text-align: center; padding: 8px 0; width: 5%;">#</th>
                                        <th style="text-align: center; padding: 8px 0;">Qty</th>
                                        <th style="text-align: center; padding: 8px 0;">Item</th>
                                        <th style="text-align: center; padding: 8px 0;">Price</th>
                                        <th style="text-align: center; padding: 8px 0;">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="orderItems" style="border-bottom: 1px dashed #ddd;">
                                    <!-- Order items will be added here -->
                                </tbody>
                            </table>
                        </div>
                            
                            <div class="payment-summary">
                                <div class="discount-buttons" style="display: flex; gap: 10px;">
                                    <button class="btn btn-outline-primary discount-btn" data-discount-type="discount" style="flex: 1; border-radius: 20px; font-weight: bold;">
                                        Discount
                                    </button>
                                </div>
                                
                                <div class="payment-row" style="display: flex; justify-content: space-between; margin: 5px 0; font-size: 15px;">
                                    <span>Sub total</span>
                                    <span id="orderSubtotal">₱0.00</span>
                                </div>
                                <div class="payment-row" style="display: flex; justify-content: space-between; margin: 5px 0; font-size: 15px;">
                                    <?php 
                                        $tax_rate = tax_rate();
                                        while($row = $tax_rate->fetch()):
                                    ?>
                                    <span>VAT (<?php echo htmlspecialchars($row['tax_rate']); ?>%) </span>
                                    <span id="orderTax">₱0.00</span>
                                    <?php endwhile;?>
                                </div>
                                <div class="payment-row" style="display: flex; justify-content: space-between; margin: 5px 0; font-size: 15px;">
                                    <span>Discount</span>
                                    <span id="discount">₱0.00</span>
                                </div>
                                <div class="payment-row" style="display: none; justify-content: space-between; margin: 5px 0; font-size: 15px;">
                                    <span>Vatable Sales</span>
                                    <span id="vatableSales">₱0.00</span>
                                </div>
                                <div class="payment-row" style="display: flex; justify-content: space-between; margin-bottom: 15px; font-weight: bold; font-size: 26px;">
                                    <span>Total</span>
                                    <span id="amountDue">₱0.00</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col col-lg-4">
                                    <button id="holdOrderBtn"  >Hold Order</button>
                                </div>
                                <div class="col col-lg-4">
                                    <button id="completeOrderBtn">Checkout</button>
                                </div>
                                <div class="col col-lg-4">
                                    <button class="btn" id="voidOrderBtn">Void</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Modals -->
            <!-- Transaction History Modal -->
            <div class="modal fade" id="transactionHistoryModal" tabindex="-1" aria-labelledby="transactionHistoryModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered" >
                    <div class="modal-content" style="width: 1500px;">
                        <div class="modal-header text-white" style="background-color: #3e2723;">
                            <h5 class="modal-title text-white" id="transactionHistoryModalLabel">Transaction History</h5>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="transactionHistoryTable">
                                    <thead>
                                        <tr>
                                            <th style="display: none;">Transact ID</th>
                                            <th>Transaction #</th>
                                            <th>Date & Time</th>
                                            <th>Customer</th>
                                            <th>Order Type</th>
                                            <th>Items</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="transactionHistoryTableBody">
                                        <!-- Transactions will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Membership Modal -->
            <div class="modal fade" id="membershipModal" tabindex="-1" aria-labelledby="membershipModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white" id="membershipModalLabel">Membership Card</h5>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-4">
                                <i class="bx bx-id-card" style="font-size: 3rem; color: #3E2723;"></i>
                                <p>Please tap your membership card</p>
                            </div>
                            <div class="form-group">
                                <label for="rfidInput">RFID Code</label>
                                <input type="text" class="form-control" id="rfidInput" placeholder="Tap RFID card" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            </div>
                            
                            <div id="memberInfo" style="display: none;">
                                <hr>
                                <div class="row">
                                    <div class="col col-lg-4">
                                        <div class="d-flex">
                                            <span class="fw-bold" style="color: #000; margin-right: 20px;">Member Name:</span>
                                            <span id="memberName"></span>
                                        </div>
                                        <div class="d-flex" style="display: none;">
                                            <span class="fw-bold" style="color: #000; display: none; ">Membership ID:</span>
                                            <span id="memberId" style="display: none;"></span>
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="d-flex ">
                                            <span class="fw-bold" style="color: #000;margin-right: 20px;">Valid Until:</span>
                                            <span id="validityPeriod"></span>
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="d-flex">
                                            <span class="fw-bold" style="color: #000; margin-right: 20px;">Gender:</span>
                                            <span id="memberGender"></span>
                                        </div>
                                    </div>
                                    <div class="col col-lg-2">
                                        <div class="d-flex ">
                                            <span class="fw-bold" style="color: #000; margin-right: 20px;">Balance:</span>
                                            <span id="memberBalance" class="text-success fw-bold">₱0.00</span>
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col col-lg-10">
                                        <h5 class="mb-3">Frequently Purchased Items</h5>
                                    </div>
                                    <div class="col col-lg-2" style="float: right;">
                                        <button class="btn btn-primary" id="addLoadBtn">Add Load</button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover align-middle mb-0" id="frequentProductsTable" style="width:100%">
                                        <thead class="small text-uppercase" style="background-color: #614c3d;">
                                            <tr>
                                                <th class="text-white">Product</th>
                                                <th class="text-white">Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be loaded via DataTables -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="applyMemberBtn" class="btn btn-primary" style="display: none;">Apply Membership</button>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Hold Order Modal -->
            <div class="modal fade" id="holdOrdersModal" tabindex="-1" aria-labelledby="holdOrdersModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered" >
                    <div class="modal-content" >
                        <div class="modal-header" style="background-color: #3e2723;">
                            <h5 class="modal-title text-white" id="holdOrdersModalLabel">Held Orders</h5>
                        </div>
                        <div class="modal-body">
                        <table class="table table-striped" id="heldOrdersTable">
                            <thead>
                                <tr>
                                    <th>Transaction #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Time Remaining</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="holdOrdersTableBody">
                                <!-- Held orders will be loaded here -->
                            </tbody>
                        </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- hold Order modal -->

            <!-- PWD/Senior Discount Verification Modal -->
            <div class="modal fade" id="discountVerificationModal" tabindex="-1" aria-labelledby="discountVerificationModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header text-white">
                            <h5 class="modal-title text-white" id="discountVerificationModalLabel">Discount Verification</h5>
                        </div>
                        <div class="modal-body">
                            <form id="discountVerificationForm">
                                <input type="hidden" id="discountTypeInput">
                                <div class="mb-3">
                                    <label for="customerNameInput" class="form-label">Customer Name</label>
                                    <input type="text" class="form-control" id="customerNameInput" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')" required>
                                </div>
                                <div class="mb-3" id="idNumberField">
                                    <label for="idNumberInput" class="form-label">ID Number</label>
                                    <input type="text" class="form-control" id="idNumberInput" required>
                                </div>
                                <div class="mb-3" id="oscaNumberField" style="display: none;">
                                    <label for="oscaNumberInput" class="form-label">OSCA ID Number</label>
                                    <input type="text" class="form-control" id="oscaNumberInput">
                                </div>
                                <div class="mb-3" id="bookletNumberField" style="display: none;">
                                    <label for="bookletNumberInput" class="form-label">Booklet Number</label>
                                    <input type="text" class="form-control" id="bookletNumberInput">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="verifyDiscountBtn">Verify & Apply Discount</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Warning Modal for No Payment Method Selected -->
            <div class="modal fade" id="noPaymentMethodModal" tabindex="-1" aria-labelledby="noPaymentMethodModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title text-white" id="noPaymentMethodModalLabel">Warning</h5>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex align-items-center">
                                <i class='bx bx-error' style="font-size: 2rem; color: #ffc107; margin-right: 15px;"></i>
                                <div>
                                    <h5>Payment Method Required</h5>
                                    <p class="mb-0">Please select a payment method before confirming your order.</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Membership Renewal Modal -->
            <div class="modal fade" id="renewMembershipModal" tabindex="-1" aria-labelledby="renewMembershipModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #3e2723;">
                            <h5 class="modal-title text-white" id="renewMembershipModalLabel">Renew Membership</h5>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="renewRfidInput">Scan Membership Card</label>
                                <input type="text" class="form-control" id="renewRfidInput" placeholder="Tap RFID card" minlength="10" maxlength="20" oninput="this.value = this.value.replace(/[^0-9]/g, ''); ">
                            </div>
                            <div id="renewMemberInfo" style="display: none; margin-top: 15px;">
                                <hr>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <span class="fw-bold">Member Name:</span>
                                            <span id="renewMemberName"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                     <div class="col-md-6">
                                        <div class="mb-3">
                                            <span class="fw-bold">Current Expiry:</span>
                                            <span id="renewMemberExpiry"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="display: none;">
                                        <div class="mb-3">
                                            <span class="fw-bold">Membership ID:</span>
                                            <span id="renewMemberId"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <span class="fw-bold">New Expiry:</span>
                                            <span id="newExpiryDate"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <span class="fw-bold">Renewal Fee:</span>
                                    <span class="text-success fw-bold">₱300.00</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="confirmRenewBtn" class="btn btn-primary" style="display: none;">Confirm Renewal</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Member Modal -->
            <div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #3e2723;">
                            <h5 class="modal-title text-white">Add Member</h5>
                        </div>
                        <form id="addMemberForm" action="php/add_member.php" method="POST">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" name="fname" id="fname" required onkeypress="return /[a-z]/i.test(event.key)">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" name="lname" id="lname" required onkeypress="return /[a-z]/i.test(event.key)">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" id="email" required>
                                </div>
                                <div class="row">
                                    <div class="col col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Birthdate</label>
                                            <input type="date" class="form-control" name="birthdate" id="birthdate" 
                                                max="<?= date('Y-m-d', strtotime('-18 years')); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col col-lg-6">
                                        <div class="form-group">
                                            <label>Gender</label>
                                            <select class="form-control" name="gender" id="email" required>
                                                <option disabled selected><sub>Select Gender</sub></option>
                                                <?php if (!empty($showGender)): ?>
                                                    <?php foreach ($showGender as $row): ?>
                                                        <?php if (is_array($row)): ?>
                                                            <option value="<?= htmlspecialchars($row['gender_id']) ?>">
                                                                <?= htmlspecialchars($row['gender']) ?>
                                                            </option>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">RFID Code</label>
                                    <input type="text" class="form-control" name="rfid_code" id="rfid_code" required onkeypress="return /[0-9]/i.test(event.key)" minlength="10" maxlength="20" autofocus>
                                    <div class="rfid-feedback mt-1 small"></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary" >Add Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

<!-- Add Load Modal -->
<div class="modal fade" id="addLoadModal" tabindex="-1" aria-labelledby="addLoadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #3e2723;">
                <h5 class="modal-title text-white" id="addLoadModalLabel">Add Load</h5>
            </div>
            <div class="modal-body">
                <!-- Add hidden input for member ID -->
                <input type="hidden" id="addLoadMemberId">
                
                <div class="form-group">
                    <label>Select Amount</label>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <button type="button" class="btn btn-outline-primary preset-amount" data-amount="100">₱100</button>
                        <button type="button" class="btn btn-outline-primary preset-amount" data-amount="200">₱200</button>
                        <button type="button" class="btn btn-outline-primary preset-amount" data-amount="300">₱300</button>
                        <button type="button" class="btn btn-outline-primary preset-amount" data-amount="500">₱500</button>
                        <button type="button" class="btn btn-outline-primary preset-amount" data-amount="1000">₱1000</button>
                    </div>
                    <label>Enter custom amount (minimum ₱100)</label>
                    <input type="number" class="form-control" id="loadAmount" min="100" step="100" placeholder="Enter amount">
                </div>
                <div class="form-group mt-2">
                    <label>New Balance:</label>
                    <span id="newBalance" class="fw-bold">₱0.00</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAddLoad">Add to Order</button>
            </div>
        </div>
    </div>
</div>

<!-- Admin Password Verification Modal -->
<div class="modal fade" id="adminPasswordModal" tabindex="-1" aria-labelledby="adminPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white" id="adminPasswordModalLabel">Admin Verification</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="adminPasswordInput">Enter Admin Password</label>
                    <input type="password" class="form-control" id="adminPasswordInput" placeholder="Password">
                    <div id="passwordError" class="text-danger mt-2" style="display: none;">Incorrect password</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="verifyAdminBtn">Verify</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="productOptionsModal" tabindex="-1" aria-labelledby="productOptionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #3e2723;">
                <h5 class="modal-title text-white" id="productOptionsModalLabel">Product Options</h5>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <h4 id="modalProductName"></h4>
                </div>
                
                <!-- Size Selection -->
                <div class="mb-3">
                    <h6>Available Sizes</h6>
                    <div class="d-flex flex-wrap gap-2" id="modalSizeOptions">
                        <!-- Sizes will be added here dynamically -->
                    </div>
                </div>
                
            <!-- Sugar Level -->
            <div class="mb-3">
                <h6>Sugar Level</h6>
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="sugarLevel" id="sugar100" autocomplete="off" value="100%">
                    <label class="btn btn-outline-primary" for="sugar100" style="border: 1px solid #3e2723; color: #3e2723;">100%</label>
                    
                    <input type="radio" class="btn-check" name="sugarLevel" id="sugar75" autocomplete="off" value="75%">
                    <label class="btn btn-outline-primary" for="sugar75" style="border: 1px solid #3e2723; color: #3e2723;">75%</label>
                    
                    <input type="radio" class="btn-check" name="sugarLevel" id="sugar50" autocomplete="off" value="50%">
                    <label class="btn btn-outline-primary" for="sugar50" style="border: 1px solid #3e2723; color: #3e2723;">50%</label>
                    
                    <input type="radio" class="btn-check" name="sugarLevel" id="sugar25" autocomplete="off" value="25%">
                    <label class="btn btn-outline-primary" for="sugar25" style="border: 1px solid #3e2723; color: #3e2723;">25%</label>
                    
                    <input type="radio" class="btn-check" name="sugarLevel" id="sugar0" autocomplete="off" value="0%" checked>
                    <label class="btn btn-outline-primary" for="sugar0" style="border: 1px solid #3e2723; color: #3e2723;">0%</label>
                </div>
            </div>
                
                <!-- Quantity -->
                <div class="mb-3">
                    <h6>Quantity</h6>
                    <div class="input-group">
                        <button class="btn btn-outline-secondary" type="button" id="decreaseQty">-</button>
                        <input type="text" class="form-control text-center" id="modalQuantity" value="1" readonly style="height: 43px">
                        <button class="btn btn-outline-secondary" type="button" id="increaseQty">+</button>
                    </div>
                </div>
                
                <!-- Special Instructions -->
                <div class="mb-3">
                    <h6>Special Instructions</h6>
                    <textarea class="form-control" id="specialInstructions" rows="2" placeholder="E.g. No ice, extra hot, etc."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAddToOrder">Add to Order</button>
            </div>
        </div>
    </div>
</div>


<!-- Void Transaction Modal -->
<div class="modal fade" id="voidTransactionModal" tabindex="-1" aria-labelledby="voidTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white" id="voidTransactionModalLabel">Void Transaction</h5>
            </div>
            <div class="modal-body">
                <form id="voidTransactionForm">
                    <div class="form-group mb-3">
                        <label for="transactionSearchInput">Search Transaction</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="transactionSearchInput" placeholder="Search by transaction number, customer name, or date..." style="height: 40px;">
                            <button class="btn btn-outline-secondary" type="button" id="refreshTransactionsBtn">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label>Select Transaction to Void</label>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Select</th>
                                        <th>Transaction #</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="transactionListBody">
                                    <!-- Transactions will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-2">
                            <div class="spinner-border spinner-border-sm" role="status" id="transactionLoading" style="display: none;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="voidReasonTextarea">Reason for Voiding</label>
                        <textarea class="form-control" id="voidReasonTextarea" rows="3" required placeholder="Enter reason for voiding this transaction..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="submitVoidBtn" disabled>Submit Void</button>
            </div>
        </div>
    </div>
</div>

<!-- Admin Verification Modal for Remove Item -->
<div class="modal fade" id="editAdminPasswordModal" tabindex="-1" aria-labelledby="editAdminPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white" id="editAdminPasswordModalLabel">Admin Verification Required</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="editAdminPasswordInput">Enter Admin Password to Remove Item</label>
                    <input type="password" class="form-control" id="editAdminPasswordInput" placeholder="Password">
                    <div id="editPasswordError" class="text-danger mt-2" style="display: none;">Incorrect password</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel Removal</button>
                <button type="button" class="btn btn-danger" id="verifyEditAdminBtn">Verify & Remove</button>
            </div>
        </div>
    </div>
</div>

<!-- Discount Selection Modal -->
<div class="modal fade" id="discountSelectionModal" tabindex="-1" aria-labelledby="discountSelectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #3e2723;">
                <h5 class="modal-title text-white" id="discountSelectionModalLabel">
                    <i class="fas fa-tags me-2"></i>Select Discount
                </h5>
            </div>
            <div class="modal-body">
                <div class="discount-list">
                    <?php
                    // Get active discounts from database
                    $discountQuery = "SELECT * FROM vwdiscount WHERE status = 'Active' AND isDeleted = 0 order by discount_id DESC";
                    $discountResult = $conn->query($discountQuery);
                    $discounts = $discountResult->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (!empty($discounts)): 
                        foreach($discounts as $discount): 
                            $discountName = $discount['disc_name'];
                            $discountType = strtolower(str_replace(' ', '', $discountName)); // Remove spaces for consistency
                            
                            // Better detection for PWD/Senior discounts
                            $requiresVerification = false;
                            if (stripos($discountName, 'pwd') !== false || 
                                stripos($discountName, 'senior') !== false || 
                                stripos($discountName, 'senior citizen') !== false) {
                                $requiresVerification = true;
                            }
                    ?>
                        <div class="discount-option mb-3 p-3 border rounded" 
                            data-discount-type="<?= htmlspecialchars($discountType) ?>" 
                            data-discount-name="<?= htmlspecialchars($discountName) ?>"
                            data-discount-rate="<?= htmlspecialchars($discount['discount']) ?>"
                            data-requires-verification="<?= $requiresVerification ? 'true' : 'false' ?>"
                            style="cursor: pointer; transition: all 0.3s ease;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-bold"><?= htmlspecialchars($discountName) ?></h6>
                                    <p class="mb-0 text-muted small"><?= htmlspecialchars($discount['discount']) ?>% discount</p>
                                </div>
                                <div class="text-end">
                                    <?php if($requiresVerification): ?>
                                        <span class="badge bg-warning text-white">ID Required</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-tags fa-2x text-muted mb-3"></i>
                            <p class="text-muted">No discounts available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="applySelectedDiscount" style="display: none;">
                    Apply Discount
                </button>
            </div>
        </div>
    </div>
</div>


<!-- Edit Item Options Modal -->
<div class="modal fade" id="editItemOptionsModal" tabindex="-1" aria-labelledby="editItemOptionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #3e2723;">
                <h5 class="modal-title text-white" id="editItemOptionsModalLabel">Edit Item Options & Discount Selection</h5>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <h4 id="editSelectedItemName"></h4>
                    <p class="text-muted">Apply discount to individual items:</p>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Apply Discount</th>
                                <th>Item #</th>
                                <th>Size</th>
                                <th>Price</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody id="editItemsList">
                            <!-- Items will be populated here -->
                        </tbody>
                    </table>
                </div>

                <div class="border-top pt-3 mt-3">
                    <h6>Edit Options for All Items</h6>
                    <div class="mb-3">
                        <label class="form-label">Sugar Level</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="editSugarLevel" id="editSugar100" autocomplete="off" value="100%">
                            <label class="btn btn-outline-primary" for="editSugar100" style="border: 1px solid #3e2723; color: #3e2723;">100%</label>
                            
                            <input type="radio" class="btn-check" name="editSugarLevel" id="editSugar75" autocomplete="off" value="75%">
                            <label class="btn btn-outline-primary" for="editSugar75" style="border: 1px solid #3e2723; color: #3e2723;">75%</label>
                            
                            <input type="radio" class="btn-check" name="editSugarLevel" id="editSugar50" autocomplete="off" value="50%">
                            <label class="btn btn-outline-primary" for="editSugar50" style="border: 1px solid #3e2723; color: #3e2723;">50%</label>
                            
                            <input type="radio" class="btn-check" name="editSugarLevel" id="editSugar25" autocomplete="off" value="25%">
                            <label class="btn btn-outline-primary" for="editSugar25" style="border: 1px solid #3e2723; color: #3e2723;">25%</label>
                            
                            <input type="radio" class="btn-check" name="editSugarLevel" id="editSugar0" autocomplete="off" value="0%" checked>
                            <label class="btn btn-outline-primary" for="editSugar0" style="border: 1px solid #3e2723; color: #3e2723;">0%</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Special Instructions</label>
                        <textarea class="form-control" id="editSpecialInstructions" rows="2" placeholder="E.g. No ice, extra hot, etc."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger me-auto" id="removeItemBtn">
                    <i class="fas fa-trash me-1"></i> Remove Item
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveItemChangesBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>


<!-- Cash Balance Modal -->
<div class="modal fade" id="cashBalanceModal" tabindex="-1" aria-labelledby="cashBalanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #3e2723;">
                <h5 class="modal-title text-white" id="cashBalanceModalLabel">Cash Balance Management</h5>
            </div>
            <div class="modal-body">
                <div id="cashBalanceAlert" style="display: none; color: #fff;"></div>
                
                <!-- Opening Balance Section -->
                <div id="openingBalanceSection">
                    <div class="form-group mb-3">
                        <label for="openingBalance" class="form-label">Opening Cash Balance</label>
                        <input type="number" class="form-control" id="openingBalance" min="0" step="0.01" placeholder="0.00" style="text-align: right;">
                        <div class="form-text">Enter the starting cash amount for your shift.</div>
                    </div>
                    <button type="button" class="btn btn-primary w-100" id="startShiftBtn">Start Shift</button>
                </div>
                
                <!-- Closing Balance Section -->
                <div id="closingBalanceSection" style="display: none;">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Opening Balance</label>
                            <div class="form-control" id="displayOpeningBalance" style="text-align: right; background-color: #f8f9fa;">₱0.00</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Total Cash Sales</label>
                            <div class="form-control" id="totalCashSales" style="text-align: right; background-color: #f8f9fa;">₱0.00</div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="closingBalance" class="form-label">Closing Cash Balance</label>
                        <input type="number" class="form-control" id="closingBalance" min="0" step="0.01" placeholder="0.00" style="text-align: right;">
                        <div class="form-text">Count the actual cash in drawer.</div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Expected Cash</label>
                        <div class="form-control" id="expectedCash" style="text-align: right; background-color: #f8f9fa; font-weight: bold;">₱0.00</div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Difference</label>
                        <div class="form-control" id="cashDifference" style="text-align: right; font-weight: bold;">₱0.00</div>
                    </div>
                    
                    <button type="button" class="btn btn-success w-100" id="endShiftBtn">End Shift</button>
                </div>
                
                <!-- Current Shift Info -->
                <div id="currentShiftInfo" style="display: none; margin-top: 15px; padding: 10px; background-color: #e8f5e8; border-radius: 5px;">
                    <h6>Current Shift</h6>
                    <div class="row">
                        <div class="col-6">
                            <small>Opening Balance:</small>
                            <div id="currentOpeningBalance" class="fw-bold">₱0.00</div>
                        </div>
                        <div class="col-6">
                            <small>Started:</small>
                            <div id="shiftStartTime" class="fw-bold">-</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

            <!-- Payment Method Modal -->
            <div class="modal fade" id="paymentMethodModal" tabindex="-1" aria-labelledby="paymentMethodModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white" id="paymentMethodModalLabel" >Order Summary & Payment</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <!-- Order Summary Column -->
                                <div class="col-md-6 border-end">
                                    <h6 class="mb-3">Order Summary</h6>
                                    <div class="order-summary-items" style="max-height: 300px; overflow-y: auto; padding: 10px;">
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <thead >
                                                <tr style="border-bottom: 1px dashed #000;">
                                                    <th style="text-align: left; padding: 8px 0;">Qty</th>
                                                    <th style="text-align: left; padding: 8px 0;">Item</th>
                                                    <th style="text-align: right; padding: 8px 0;">Price</th>
                                                    <th style="text-align: right; padding: 8px 0;">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Order items will be added here dynamically -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <hr>
                                    <div class="order-summary-totals">
                                        <div class="order-summary-totals">
                                            <div class="d-flex justify-content-between fw-bold text-dark">
                                                <span>Total:</span>
                                                <span id="modalSubtotal">₱0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-dark">
                                                <span>Tax (12%):</span>
                                                <span id="modalTax">₱0.00</span>
                                            </div>
                                            <div class="payment-row text-dark" style="display: flex; justify-content: space-between; margin: 0px 0;">
                                                <span style="font-size: 14px; color: #616161;">Discount</span>
                                                <span id="modalDiscount">₱0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-dark">
                                                <span>Vatable Sales:</span>
                                                <span id="modalVatable">₱0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-dark" style="visibility: collapse;">
                                                <span>Vatable Sales:</span>
                                                <span id="modalTotal">₱0.00</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="payment-summary mt-3">
                                        <div class="d-flex justify-content-between">
                                            <span style="visibility: collapse;">Total Amount:</span>
                                            <span style="visibility: collapse;" id="paymentTotalAmount">₱0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-dark">
                                            <span>Primary Payment:</span>
                                            <span id="primaryPaymentAmount">₱0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-dark">
                                            <span>Secondary Payment:</span>
                                            <span id="secondaryPaymentAmount">₱0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between fw-bold text-dark">
                                            <span>Remaining Balance:</span>
                                            <span id="remainingBalance">₱0.00</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Payment Method Column -->
                                <div class="col-md-6">
                                    <div class="customer-info" style="margin-bottom: 20px;">
                                        <p style="color: #212121; font-weight: bolder; margin-bottom: 5px; ">Customer name</p>
                                        <input class="customerName" type="text" style="border-radius: 30px; width: 100%; height: 40px; padding: 20px; ">
                                    </div>
                                    <!-- Moved order-option here -->
                                    <div class="order-option mb-3" style="display: flex; margin-bottom: 20px; border: 2px solid #3E2723; border-radius: 25px;">
                                        <div class="order-option-btn selected" data-type="dine-in" style="flex: 1; padding: 10px; text-align: center; border-radius: 24px; cursor: pointer; font-weight: bolder; transition: all 0.2s; background-color: #3e2723; color: white;">Dine in</div>
                                        <div class="order-option-btn" data-type="takeout" style="flex: 1; padding: 10px; text-align: center; border-radius: 25px; cursor: pointer; font-weight: bolder; transition: all 0.2s;">Take Out</div>
                                    </div>
                                    
                                    <h6 class="mb-3">Mode of Payment</h6>
                                    <div class="payment-options">
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <button class="btn btn-outline-primary w-100 payment-option" data-payment-type="cash">
                                                    <i class='bx bx-money'></i> Cash
                                                </button>
                                            </div>
                                            <div class="col-6">
                                                <button class="btn btn-outline-success w-100 payment-option" data-payment-type="gcash">
                                                    <i class='bx bx-credit-card'></i> GCash
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <button class="btn btn-outline-info w-100 payment-option" data-payment-type="membership">
                                                    <i class='bx bx-id-card'></i> Membership
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="payment-fields mt-3">
                                        <!-- Cash Fields -->
                                        <div id="cashFields" style="display: none;">
                                            <div class="form-group">
                                                <label>Amount Received</label>
                                                <input type="number" class="form-control" id="amountReceived" min="0" step="0.01" placeholder="0.00" style="text-align: right;">
                                            </div>
                                            <div class="form-group mt-2">
                                                <div class="row">
                                                    <div class="col col-lg-9">
                                                        <label>Change:</label>
                                                    </div>
                                                    <div class="col col-lg-3">
                                                        <span id="changeAmount" class="fw-bold">₱0.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- GCash Fields -->
                                        <div id="gcashFields" style="display: none;">
                                            <div class="form-group">
                                                <label>GCash Reference Number</label>
                                                <input type="number" class="form-control" minlength="13" maxlength="13" id="gcashReference" oninput="this.value = this.value.slice(0, 13)">
                                            </div>
                                            <div class="form-group">
                                                <label>Amount Paid via GCash</label>
                                                <input type="number" class="form-control" id="gcashAmount" min="0" step="0.01" placeholder="0.00" style="text-align: right;">
                                            </div>
                                        </div>

                                        <!-- Membership Fields -->
                                        <div id="membershipFields" style="display: none;">
                                            <div class="form-group">
                                                <input type="hidden" class="form-control" id="membershipCard" placeholder="Tap RFID card" disabled>
                                            </div>
                                            <div class="form-group">
                                                <label>Amount Paid via Membership</label>
                                                <input type="number" class="form-control" id="membershipAmount" min="0" step="0.01" style="text-align: right;" readonly>
                                            </div>
                                            <div class="form-group mt-2" id="memberBalanceInfo" style="display: none;">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="text-muted small">Member Balance:</span>
                                                    <span id="paymentMemberBalance" class="fw-bold text-success">₱0.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <a id="confirmPaymentBtn" class="btn btn-primary" target="_blank">Confirm Payment</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Print Area (hidden) -->
            <div id="printArea" style="display: none;">
                <div style="width: 70mm; font-family: Arial, sans-serif; padding: 5px;">
                    <div style="text-align: center; margin-bottom: 10px;">
                        <h3 style="margin: 5px 0; font-size: 30px;">Spot777 Cafe</h3>
                        <p style="margin: 3px 0; font-size: 10px;">Order Receipt</p>
                        <p style="margin: 3px 0; font-size: 10px;">Quirino Hwy, Novaliches, Quezon City, 1123 Metro Manila, Novaplaza Mall level 3 Food Court</p>
                    </div>
                    <div id="details">
                        <p style="margin: 3px 0; font-size: 10px;"></p>
                        <p style="margin: 3px 0; font-size: 10px;" value="">Crew: <?php echo htmlspecialchars($_SESSION['name']); ?></p>
                        <p style="margin: 3px 0; font-size: 10px;" id="printDateTime">Date:</p>
                    </div>
                    
                    <div id="printOrderItems" style="margin-bottom: 10px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 1px dashed #000; text-align: center;">
                                    <th style="text-align: left; padding: 2px 0; font-size: 10px; ">Qty</th>
                                    <th style="text-align: left; padding: 2px 0; font-size: 10px; ">Item</th>
                                    <th style="text-align: right; padding: 2px 0;font-size: 10px; ">Price</th>
                                    <th style="text-align: right; padding: 2px 0; font-size: 10px;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Order items will be added here -->
                            </tbody>
                        </table>
                    </div>
                    
                    <hr style="border-top: 1px dashed #000; margin: 5px 0;">
                    
                    <table style="width: 100%; margin-bottom: 5px;">

                    </table>
                    
                    <div id="printPaymentDetails" style="margin-top: 10px;">
                        <!-- Payment details will be added here -->
                    </div>
                    
                    <hr style="border-top: 1px dashed #000; margin: 5px 0;">
                    
                    <div style="text-align: center; margin-top: 10px; font-size: 10px;">
                        <p style="font-size: 15px;">But the Lord is with me like a mighty warrior; so my persecutors will stumble and not prevail. They will fail and be thoroughly disgraced; their dishonor will never be forgotten. <p style="font-weight: bolder; font-size: 12px;">Jeremiah 20:11</p></p>
                        <p style="font-size: 15px;">Thank you for your order! <br/> Please come again</p>
                    </div>
                </div>
            </div>
            <!-- End Print Area (hidden) -->

<!-- end Modals -->
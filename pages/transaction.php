<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))){
        header("location:login.php");
    }
require_once "php/db.php";
require_once "php/function.php";
require_once "php/updatemember.php";
$showGender = showGender();
$showSubCat = showSubCatCold();
$showSubHotDrinks = showHotDrinksSub();
$showSubDessert = showSubDessert();
$showFastFoodMenu = showSubFastFoodMenu();
$showPastaMenu = showSubPastaMenu();
$showFoodMenu = showSubFoodMenu();
$showCategory = showCategory();
$showSizes = showSizes();
$membershipPriceData = membershipPrice();
$membershipDiscountData = membershipDiscount();

if ($membershipPriceData && $row = $membershipPriceData->fetch()) {
    $membershipPrice = floatval($row['price']);
}

if ($membershipDiscountData && $row = $membershipDiscountData->fetch()) {
    $membershipDiscount = floatval($row['discount']);
}

function getProductImagePath($imagePath) {
    $defaultImage = '../assets/img/No_Image_Available.jpg';
    
    if (empty($imagePath)) {
        return $defaultImage;
    }
    
    // Check if the image exists in the uploads directory
    $fullPath = '../pages/uploads/products/' . $imagePath;
    if (file_exists($fullPath)) {
        return $fullPath;
    }
    
    return $defaultImage;
}

// Update this part in transaction.php
$categoryMap = [
    'Cold Drinks' => 'showSubCatCold',
    'Hot Drinks' => 'showHotDrinksSub',
    'Desserts' => 'showSubDessert',
    'Fastfood Menu' => 'showSubFastFoodMenu',
    'Pasta Menu' => 'showSubPastaMenu',  
    'Food Menu' => 'showSubFoodMenu'
];
?>
<?php include "includes/sidebar.php"; ?>
<link rel="stylesheet" href="style/transactionModule.css">


<?php 
include "includes/transactionSideBar.php";
 ?>
<?php
require_once "php/session_tracker.php";
?>
<main class=" position-relative max-height-vh-100 h-100 border-radius-lg" style="margin-left: 55px;">
<?php include "includes/transactNavbar.php"; ?>
    
<?php include "includes/transactMainPart.php"; ?>
</main>

<?php include "includes/transactModals.php";?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Constants
    const DISCOUNT_RATE = 0.2;
    const MEMBERSHIP_DISCOUNT_RATE = <?php echo $membershipDiscount; ?> / 100;
    console.log(MEMBERSHIP_DISCOUNT_RATE);
    const MEMBERSHIP_PRICE = <?php echo $membershipPrice; ?>;
    const MEMBERSHIP_RENEWAL_PRICE = 300.00;
    <?php 
        $tax_rate = tax_rate();
        while($row = $tax_rate->fetch()):
    ?>
    const TAX_RATE = <?php echo htmlspecialchars($row['tax_rate']) / 100 ?> ;
    <?php endwhile;?>
    const DEFAULT_TRANSACTION_ID = '00000000-000000';
    const MIN_RFID_LENGTH = 10;
    const USER_ROLE = '<?php echo $_SESSION["role"]; ?>';
    const IS_ADMIN = USER_ROLE === 'Admin';
    const IS_OWNER = USER_ROLE === 'Owner';
    const IS_CASHIER = USER_ROLE === 'Cashier';
    console.log(IS_ADMIN);
    console.log(IS_CASHIER);

    // DOM Elements
    const elements = {
        searchInput: document.getElementById('search'),
        orderItemsContainer: document.getElementById('orderItems'),
        completeOrderBtn: document.getElementById('completeOrderBtn'),
        holdOrderBtn: document.getElementById('holdOrderBtn'),
        voidOrderBtn: document.getElementById('voidOrderBtn'),
        paymentModal: new bootstrap.Modal(document.getElementById('paymentMethodModal')),
        holdOrdersModal: new bootstrap.Modal(document.getElementById('holdOrdersModal')),
        noPaymentModal: new bootstrap.Modal(document.getElementById('noPaymentMethodModal')),
        confirmPaymentBtn: document.getElementById('confirmPaymentBtn'),
        showHeldOrdersBtn: document.getElementById('showHeldOrdersBtn'),
        amountReceivedInput: document.getElementById('amountReceived'),
        customerNameInput: document.querySelector('.customerName'),
        transactionIdDisplay: document.getElementById('transactionIdDisplay')
    };

    // Membership elements
    const membership = {
        modal: new bootstrap.Modal(document.getElementById('membershipModal')),
        rfidInput: document.getElementById('rfidInput'),
        memberInfo: document.getElementById('memberInfo'),
        applyBtn: document.getElementById('applyMemberBtn'),
        name: document.getElementById('memberName'),
        id: document.getElementById('memberId'),
        validity: document.getElementById('validityPeriod'),
        balance: document.getElementById('memberBalance'),
        btn: document.getElementById('membership')
    };

    // Application State
    const state = {
        currentDiscountType: null,
        selectedPaymentMethods: [], 
        searchTimeout: null,
        currentOrder: [],
        currentMember: null,
        newMemberData: null,
        currentProduct: null,
        currentProductSizes: [],
        currentSelectedSize: null,
        currentEditItem: null,
        currentApprover: null
    };




    const checkRfidExists = async (rfidCode) => {
        try {
            const response = await fetch('php/check_rfid.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `rfid_number=${encodeURIComponent(rfidCode)}&checkType=rfid`
            });
            
            const data = await response.json();
            return !data.available; // Return true if exists, false if available
        } catch (error) {
            console.error('Error checking RFID:', error);
            return false;
        }
    };

    document.getElementById('addMemberForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        const rfidCode = formData.get('rfid_code');
        
        // Reset any previous validation states
        const rfidInput = document.getElementById('rfid_code');
        rfidInput.classList.remove('is-invalid', 'is-valid');
        
        // Basic validation
        const fname = formData.get('fname');
        const lname = formData.get('lname');
        const email = formData.get('email');
        const birthdate = formData.get('birthdate');
        const gender = formData.get('gender');
        
        if (!fname || !lname || !email || !birthdate || !gender || !rfidCode) {
            helpers.showAlert('Error!', 'Please fill in all required fields', 'error');
            return;
        }
        
        // Validate RFID length
        if (rfidCode.length < 10) {
            helpers.showAlert('Invalid RFID', 'RFID code must be at least 10 characters long', 'error');
            return;
        }
        
        try {
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            
            // Final RFID check before adding member
            const rfidExists = await checkRfidExists(rfidCode);
            
            if (rfidExists) {
                helpers.showAlert(
                    'RFID Already Exists', 
                    'This RFID code is already registered to another member. Please use a different RFID card.',
                    'error'
                );
                // Mark the RFID input as invalid
                rfidInput.classList.add('is-invalid');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            // Check if member exists (name and birthdate or email)
            const memberExists = await checkMemberExists(formData);
            
            if (memberExists) {
                helpers.showAlert(
                    'Member Already Exists', 
                    'A member with the same name and birthdate or email already exists in our system.',
                    'error'
                );
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            // **CHANGED: Save member to database immediately**
            const saveResponse = await fetch('php/add_member.php', {
                method: 'POST',
                body: formData
            });
            
            const saveData = await saveResponse.json();
            
            if (saveData.success) {
                // Close the modal using Bootstrap's modal method
                const addMemberModal = bootstrap.Modal.getInstance(document.getElementById('addMemberModal'));
                addMemberModal.hide();
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                
                // Reset form
                this.reset();
                
                // Show success message
                helpers.showAlert(
                    'Member Added Successfully', 
                    'The new member has been registered successfully!', 
                    'success'
                );
                
                // **OPTIONAL: Automatically add membership fee to order**
                // If you want to automatically add the membership fee after successful registration:
                orderFunctions.addItem(
                    'new_member', 
                    'New Membership Registration', 
                    'na', 
                    'N/A', 
                    1, 
                    MEMBERSHIP_PRICE,
                    'Membership',
                    'non-vat'
                );
               
                
            } else {
                throw new Error(saveData.error || 'Failed to add member');
            }
            
        } catch (error) {
            console.error('Error:', error);
            helpers.showAlert('Error', error.message, 'error');
        } finally {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Add Member';
            }
        }
    });

    function checkMemberExists(formData) {
        return new Promise((resolve, reject) => {
            fetch('php/check_member.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resolve(data.exists);
                } else {
                    reject(data.message || 'Error checking member');
                }
            })
            .catch(error => reject(error));
        });
    }

    const checkPaymentFields = () => {
        console.log('=== Checking payment fields ===');
        
        // Check if payment fields container exists
        const paymentFieldsContainer = document.querySelector('.payment-fields');
        if (!paymentFieldsContainer) {
            console.error('Payment fields container not found!');
            return false;
        }
        
        // Check if individual payment fields exist
        const cashFields = document.getElementById('cashFields');
        const gcashFields = document.getElementById('gcashFields');
        const membershipFields = document.getElementById('membershipFields');
        
        if (!cashFields) console.error('Cash fields not found!');
        if (!gcashFields) console.error('GCash fields not found!');
        if (!membershipFields) console.error('Membership fields not found!');
        
        // Make sure container is visible
        paymentFieldsContainer.style.display = 'block';
        paymentFieldsContainer.style.visibility = 'visible';
        paymentFieldsContainer.style.opacity = '1';
        
        return true;
    };


    const renewMembershipFunctions = {
        showModal: () => {
            // Reset the renew membership form
            renewMembershipFunctions.resetForm();
            
            // Show the renew membership modal instead of payment modal
            const renewModal = new bootstrap.Modal(document.getElementById('renewMembershipModal'));
            renewModal.show();
            
            // Focus on RFID input
            document.getElementById('renewRfidInput').focus();
        },

        handleRfidInput: async function() {
            if (this.value.length >= 10) { // Minimum RFID length
                try {
                    // Get member info
                    const response = await fetch('php/getMemberByRFID.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: `rfid_code=${encodeURIComponent(this.value)}`
                    });
                    
                    const data = await response.json();
                    
                    if (data.success && data.member) {
                        // Display member info
                        document.getElementById('renewMemberName').textContent = data.member.name;
                        document.getElementById('renewMemberId').textContent = data.member.members_id;
                        
                        const currentExpiry = new Date(data.member.validityPeriod);
                        document.getElementById('renewMemberExpiry').textContent = currentExpiry.toLocaleDateString();
                        
                        // Calculate new expiry (1 year from now)
                        const newExpiry = new Date();
                        newExpiry.setFullYear(newExpiry.getFullYear() + 1);
                        document.getElementById('newExpiryDate').textContent = newExpiry.toLocaleDateString();
                        
                        // Store member ID for renewal
                        document.getElementById('confirmRenewBtn').dataset.memberId = data.member.members_id;
                        
                        // Show member info and confirm button
                        document.getElementById('renewMemberInfo').style.display = 'block';
                        document.getElementById('confirmRenewBtn').style.display = 'block';
                    } else {
                        helpers.showAlert('Member Not Found', data.message || 'No member found with this RFID code', 'error');
                        renewMembershipFunctions.resetForm();
                    }
                } catch (error) {
                    console.error('Error:', error);
                    helpers.showAlert('Error', 'Failed to check membership', 'error');
                    renewMembershipFunctions.resetForm();
                }
            }
        },

        confirmRenewal: async function() {
            const memberId = this.dataset.memberId;
            if (!memberId) return;

            try {
                helpers.toggleButtonLoading(this, true, 'Processing...');
                
                // First, process the renewal in the database
                const renewalResponse = await fetch('php/renewMembership.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `member_id=${memberId}`
                });
                
                const renewalData = await renewalResponse.json();
                
                if (renewalData.success) {
                    // Only add renewal fee to order if database renewal was successful
                    orderFunctions.addItem(
                        'membership_renewal', 
                        'Membership Renewal Fee', 
                        'na', 
                        'N/A', 
                        1, 
                        MEMBERSHIP_RENEWAL_PRICE,
                        'Membership',
                        'non-vat'
                    );
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('renewMembershipModal'));
                    modal.hide();
                    
                    helpers.showAlert('Success', 'Membership renewed successfully! New expiry: ' + renewalData.new_expiry, 'success');
                } else {
                    throw new Error(renewalData.message || 'Failed to process renewal');
                }
            } catch (error) {
                console.error('Error:', error);
                helpers.showAlert('Error', error.message, 'error');
            } finally {
                helpers.toggleButtonLoading(this, false);
                renewMembershipFunctions.resetForm();
            }
        },

        resetForm: () => {
            document.getElementById('renewRfidInput').value = '';
            document.getElementById('renewMemberInfo').style.display = 'none';
            document.getElementById('confirmRenewBtn').style.display = 'none';
            delete document.getElementById('confirmRenewBtn').dataset.memberId;
        }
    };




    // Helper Functions
    const helpers = {
        showAlert: (title, text, icon, showCancel = false, customConfig = {}) => {
            const options = {
                title,
                text,
                icon,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                ...customConfig // Spread any custom configuration
            };
            if (showCancel) {
                options.showCancelButton = true;
                options.cancelButtonColor = '#d33';
                options.confirmButtonText = 'Yes';
                options.cancelButtonText = 'Cancel';
            }
            return Swal.fire(options);
        },



        toggleButtonLoading: (button, isLoading, originalText = null) => {
            if (!button) {
                console.error('Button element not found');
                return;
            }
            
            if (isLoading) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Hold Order';
            } else {
                button.disabled = false;
                button.innerHTML = originalText || button.dataset.originalText || button.textContent;
            }
        },

        formatCurrency: (amount) => {
            if (isNaN(amount)) {
                console.error('Invalid amount for currency formatting:', amount);
                return '₱0.00';
            }
            const formattedAmount = parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            return `₱${formattedAmount}`;
        },

        // New helper function to safely get text content
        getTextContent: (selector, parent = document) => {
            const element = parent.querySelector(selector);
            if (!element) {
                console.error(`Element not found with selector: ${selector}`);
                return '';
            }
            return element.textContent || '';
        },

        // New helper function to safely parse currency
        parseCurrency: (currencyString) => {
            if (!currencyString) return 0;
            const numericValue = parseFloat(currencyString.replace(/[^0-9.-]+/g, ''));
            return isNaN(numericValue) ? 0 : numericValue;
        },

        // New helper for edit admin verification
        verifyEditAdmin: async () => {
            const password = document.getElementById('editAdminPasswordInput').value;
            if (!password) {
                document.getElementById('editPasswordError').textContent = 'Please enter password';
                document.getElementById('editPasswordError').style.display = 'block';
                return false;
            }

            try {
                const response = await fetch('php/verifyAdmin.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `password=${encodeURIComponent(password)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    return true;
                } else {
                    document.getElementById('editPasswordError').textContent = data.message || 'Incorrect password';
                    document.getElementById('editPasswordError').style.display = 'block';
                    return false;
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('editPasswordError').textContent = 'Error verifying password';
                document.getElementById('editPasswordError').style.display = 'block';
                return false;
            }
        },
        cleanupModalBackdrops: () => {
            // Remove all modal backdrops
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => backdrop.remove());
            
            // Reset body styles
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            
            // Also check for any leftover modal-open classes
            document.querySelectorAll('.modal-open').forEach(el => {
                el.classList.remove('modal-open');
            });
        }
        
    };

    const updateMemberBalanceDisplay = () => {
        if (state.currentMember && document.getElementById('memberBalanceInfo')) {
            const memberBalance = parseFloat(membership.balance.textContent.replace(/[^0-9.-]/g, '')) || 0;
            document.getElementById('paymentMemberBalance').textContent = helpers.formatCurrency(memberBalance);
            document.getElementById('memberBalanceInfo').style.display = 'block';
        } else {
            const memberBalanceInfo = document.getElementById('memberBalanceInfo');
            if (memberBalanceInfo) {
                memberBalanceInfo.style.display = 'none';
            }
        }
    };
    
    // Edit Item Functions
    const editItemFunctions = {
        showOptionsModal: function(itemId) {
            // Store the item being edited
            const row = document.querySelector(`tr[data-item-id="${itemId}"]`);
            if (!row) return;
            
            const nameElement = row.querySelector('.fw-bold');
            // Get the full name from title attribute, or fall back to text content
            const itemName = nameElement.getAttribute('title') || nameElement.textContent;
            const quantity = parseInt(row.querySelector('.item-qty').textContent);
            const specialInstructions = row.dataset.specialInstructions || '';
            const sugarLevel = row.dataset.sugarLevel || '20%';
            
            state.currentEditItem = {
                id: itemId,
                row: row,
                name: itemName, // Store the full name
                quantity: quantity,
                specialInstructions: specialInstructions,
                sugarLevel: sugarLevel
            };
            
            // Show options modal directly (no admin verification)
            this.showEditOptionsModal();
        },
        
        showEditOptionsModal: function() {
            if (!state.currentEditItem) return;
            
            const modal = new bootstrap.Modal(document.getElementById('editItemOptionsModal'));
            const item = state.currentEditItem;
            
            // Get the full product name from the row's data attribute or use the stored name
            const row = state.currentEditItem.row;
            const fullNameElement = row.querySelector('.fw-bold');
            let fullProductName = item.name;
            
            // If the element has a title attribute with the full name, use that
            if (fullNameElement && fullNameElement.hasAttribute('title')) {
                fullProductName = fullNameElement.getAttribute('title');
            } else {
                // Otherwise, reconstruct the full name by removing the trimming
                fullProductName = item.name;
                if (fullProductName.includes('...')) {
                    console.log('Full product name not available, using stored name');
                }
            }
            
            // Set the full product name in the modal header
            document.getElementById('editSelectedItemName').textContent = fullProductName;
            
            // Populate the items list with only the selected item's quantities
            this.populateItemsList();
            
            // Populate sugar level and special instructions with current values
            const sugarLevel = item.sugarLevel || '0%';
            document.querySelectorAll('input[name="editSugarLevel"]').forEach(radio => {
                radio.checked = (radio.value === sugarLevel);
            });
            document.getElementById('editSpecialInstructions').value = item.specialInstructions || '';
            
            modal.show();
        },
        populateItemsList: function() {
            const itemsList = document.getElementById('editItemsList');
            itemsList.innerHTML = '';
            
            const row = state.currentEditItem.row;
            const itemId = state.currentEditItem.id;
            const productName = state.currentEditItem.name;
            const size = row.querySelector('small').textContent.replace('Size: ', '');
            const quantity = parseInt(row.querySelector('.item-qty').textContent);
            const price = row.querySelector('.item-price').value;
            
            // Create a row for each quantity
            for (let i = 1; i <= quantity; i++) {
                const uniqueItemId = `${itemId}_${i}`; // Create unique ID for each quantity
                const isCurrentlyDiscounted = row.classList.contains('discounted-item');
                
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <input type="checkbox" class="form-check-input discount-select-checkbox" 
                            data-item-id="${uniqueItemId}" data-parent-id="${itemId}"
                            ${isCurrentlyDiscounted ? 'checked' : ''} style="border: 1px solid #000;">
                    </td>
                    <td>Item ${i}</td>
                    <td>${size}</td>
                    <td>${helpers.formatCurrency(price)}</td>
                    <td>
                        <span class="badge bg-secondary">${row.dataset.sugarLevel || '0%'}</span>
                        ${row.dataset.specialInstructions ? `<span class="badge bg-info">${row.dataset.specialInstructions}</span>` : ''}
                    </td>
                `;
                itemsList.appendChild(tr);
            }
            
            // Add event listeners for checkboxes
            itemsList.querySelectorAll('.discount-select-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const row = this.closest('tr');
                    if (this.checked) {
                        row.classList.add('table-primary');
                    } else {
                        row.classList.remove('table-primary');
                    }
                });
            });
        },
        
        saveChanges: function() {
            if (!state.currentEditItem) return;
            
            const specialInstructions = document.getElementById('editSpecialInstructions').value.trim();
            const sugarLevel = document.querySelector('input[name="editSugarLevel"]:checked').value;
            
            // Update the current item's sugar level and special instructions
            const originalRow = state.currentEditItem.row;
            const itemId = state.currentEditItem.id;
            const productName = state.currentEditItem.name; // This is the full name
            const size = originalRow.querySelector('small').textContent.replace('Size: ', '');
            const price = parseFloat(originalRow.querySelector('.item-price').value);
            const originalQuantity = parseInt(originalRow.querySelector('.item-qty').textContent);
            
            // Get discount selections
            const checkboxes = document.querySelectorAll('.discount-select-checkbox');
            let discountedItems = [];
            let nonDiscountedItems = [];
            
            checkboxes.forEach((checkbox, index) => {
                if (checkbox.checked) {
                    discountedItems.push(index + 1);
                } else {
                    nonDiscountedItems.push(index + 1);
                }
            });
            
            // Remove the original row
            originalRow.remove();
            
            // Create separate rows for discounted and non-discounted items
            
            // Create discounted items row (if any)
            if (discountedItems.length > 0) {
                const discountedRow = document.createElement('tr');
                discountedRow.className = 'order-item discounted-item';
                discountedRow.dataset.itemId = `${itemId}_discounted`;
                discountedRow.dataset.category = originalRow.dataset.category;
                discountedRow.dataset.vatable = originalRow.dataset.vatable;
                discountedRow.dataset.specialInstructions = specialInstructions;
                discountedRow.dataset.sugarLevel = sugarLevel;
                
                let baseName = productName.replace(/\((\d+%)\)/g, '').replace(/ - .*$/g, '').trim();
                let fullDisplayName = `${baseName} (${sugarLevel})`;
                if (specialInstructions) {
                    fullDisplayName += ` - ${specialInstructions}`;
                }
                
                // Trim the display name like in the product cards (10 characters)
                const trimmedDisplayName = fullDisplayName.length > 10 ? 
                    fullDisplayName.substring(0, 10) + '...' : fullDisplayName;
                
                discountedRow.innerHTML = `
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd; text-align: center; display: none;">
                        <input type="checkbox" class="discount-item-checkbox" data-item-id="${itemId}_discounted" checked>
                    </td>
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd; text-align: center;">
                        <div class="quantity-controls" style="display: flex; align-items: center; justify-content: center; gap: 5px;">
                            <button class="btn-sm btn-outline-secondary decrease-qty" type="button" style="padding: 2px 6px; border: solid #000 1px; border-radius: 24px;">-</button>
                            <span class="item-qty" style="min-width: 20px; text-align: center;">${discountedItems.length}</span>
                            <button class="btn-sm btn-outline-secondary increase-qty" type="button" style="padding: 2px 6px; border: solid #000 1px; border-radius: 24px;">+</button>
                        </div>
                    </td>
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd;">
                        <div class="fw-bold" title="${fullDisplayName}">${trimmedDisplayName}</div>
                        <small class="text-muted">Size: ${size}</small>
                        <small class="text-success d-block"><i>Discounted</i></small>
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        ${helpers.formatCurrency(price)}
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        <span class="item-total">${helpers.formatCurrency(price * discountedItems.length)}</span>
                        <input type="hidden" class="item-price" value="${price}">
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        <button class="btn btn-sm btn-outline-primary edit-btn">
                            <i class="fas fa-edit" style="color: #43A047;"></i>
                        </button>
                    </td>
                `;
                elements.orderItemsContainer.appendChild(discountedRow);
            }
            
            // Create non-discounted items row (if any)
            if (nonDiscountedItems.length > 0) {
                const nonDiscountedRow = document.createElement('tr');
                nonDiscountedRow.className = 'order-item';
                nonDiscountedRow.dataset.itemId = `${itemId}_nondiscounted`;
                nonDiscountedRow.dataset.category = originalRow.dataset.category;
                nonDiscountedRow.dataset.vatable = originalRow.dataset.vatable;
                nonDiscountedRow.dataset.specialInstructions = specialInstructions;
                nonDiscountedRow.dataset.sugarLevel = sugarLevel;
                
                let baseName = productName.replace(/\((\d+%)\)/g, '').replace(/ - .*$/g, '').trim();
                let fullDisplayName = `${baseName} (${sugarLevel})`;
                if (specialInstructions) {
                    fullDisplayName += ` - ${specialInstructions}`;
                }
                
                // Trim the display name like in the product cards (10 characters)
                const trimmedDisplayName = fullDisplayName.length > 10 ? 
                    fullDisplayName.substring(0, 10) + '...' : fullDisplayName;
                
                nonDiscountedRow.innerHTML = `
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd; text-align: center; display: none;">
                        <input type="checkbox" class="discount-item-checkbox" data-item-id="${itemId}_nondiscounted">
                    </td>
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd; text-align: center;">
                        <div class="quantity-controls" style="display: flex; align-items: center; justify-content: center; gap: 5px;">
                            <button class="btn-sm btn-outline-secondary decrease-qty" type="button" style="padding: 2px 6px; border: solid #000 1px; border-radius: 24px;">-</button>
                            <span class="item-qty" style="min-width: 20px; text-align: center;">${nonDiscountedItems.length}</span>
                            <button class="btn-sm btn-outline-secondary increase-qty" type="button" style="padding: 2px 6px; border: solid #000 1px; border-radius: 24px;">+</button>
                        </div>
                    </td>
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd;">
                        <div class="fw-bold" title="${fullDisplayName}">${trimmedDisplayName}</div>
                        <small class="text-muted">Size: ${size}</small>
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        ${helpers.formatCurrency(price)}
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        <span class="item-total">${helpers.formatCurrency(price * nonDiscountedItems.length)}</span>
                        <input type="hidden" class="item-price" value="${price}">
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        <button class="btn btn-sm btn-outline-primary edit-btn">
                            <i class="fas fa-edit" style="color: #43A047;"></i>
                        </button>
                    </td>
                `;
                elements.orderItemsContainer.appendChild(nonDiscountedRow);
            }
            
            // Update order totals
            orderFunctions.updateTotals();
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('editItemOptionsModal'));
            modal.hide();
            
            // Reset current edit item
            state.currentEditItem = null;
        },
        
        showRemoveConfirmation: function() {
            if (!state.currentEditItem) return;
            
            const itemName = state.currentEditItem.name;
            const quantity = state.currentEditItem.quantity;
            
            let message = `Are you sure you want to remove "${itemName}" (${quantity} item${quantity > 1 ? 's' : ''}) from the order?`;
            
            // If user is admin, remove directly without admin verification
            if (IS_ADMIN || IS_OWNER) {
                helpers.showAlert(
                    'Remove Item', 
                    message,
                    'warning',
                    true,
                    {
                        confirmButtonText: 'Yes, Remove Item',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6'
                    }
                ).then((result) => {
                    if (result.isConfirmed) {
                        // Close the edit options modal first
                        const editModal = bootstrap.Modal.getInstance(document.getElementById('editItemOptionsModal'));
                        if (editModal) {
                            editModal.hide();
                        }
                        
                        // Remove item directly for admin
                        this.removeItem();
                    }
                });
            } else {
                // For cashier, show admin verification
                helpers.showAlert(
                    'Remove Item', 
                    message,
                    'warning',
                    true,
                    {
                        confirmButtonText: 'Yes, Remove Item',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6'
                    }
                ).then((result) => {
                    if (result.isConfirmed) {
                        // Close the edit options modal first
                        const editModal = bootstrap.Modal.getInstance(document.getElementById('editItemOptionsModal'));
                        if (editModal) {
                            editModal.hide();
                        }
                        
                        setTimeout(() => {
                            this.showAdminVerification();
                        }, 300);
                    }
                });
            }
        },
    
        showAdminVerification: function() {
            // Get the modal element
            const adminModalElement = document.getElementById('editAdminPasswordModal');
            
            // Clean up any existing modal instance
            let adminModal = bootstrap.Modal.getInstance(adminModalElement);
            if (adminModal) {
                adminModal.dispose();
            }
            
            // Create new modal instance
            adminModal = new bootstrap.Modal(adminModalElement);
            
            // Reset form
            document.getElementById('editAdminPasswordInput').value = '';
            document.getElementById('editPasswordError').style.display = 'none';
            
            // Set up event listeners for the modal
            adminModalElement.addEventListener('hidden.bs.modal', function() {
                // Clean up when modal is closed
                helpers.cleanupModalBackdrops();
            });
            
            // Show the modal
            adminModal.show();
        },
                
        verifyAndRemove: async function() {
            const password = document.getElementById('editAdminPasswordInput').value;
            if (!password) {
                document.getElementById('editPasswordError').textContent = 'Please enter password';
                document.getElementById('editPasswordError').style.display = 'block';
                return;
            }

            try {
                const response = await fetch('php/verifyAdmin.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `password=${encodeURIComponent(password)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Close admin verification modal
                    const adminModal = bootstrap.Modal.getInstance(document.getElementById('editAdminPasswordModal'));
                    if (adminModal) {
                        adminModal.hide();
                        helpers.cleanupModalBackdrops();
                    }
                    
                    // Remove the entire item
                    this.removeItem();
                } else {
                    document.getElementById('editPasswordError').textContent = data.message || 'Incorrect password';
                    document.getElementById('editPasswordError').style.display = 'block';
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('editPasswordError').textContent = 'Error verifying password';
                document.getElementById('editPasswordError').style.display = 'block';
            }
        },
        
        removeItem: function() {
            if (!state.currentEditItem) return;
            
            const originalRow = state.currentEditItem.row;
            const itemName = state.currentEditItem.name;
            const quantity = state.currentEditItem.quantity;
            
            // Remove the entire row
            originalRow.remove();
            
            // Update order totals
            orderFunctions.updateTotals();
            
            // Close the edit modal if it's still open
            const editModal = bootstrap.Modal.getInstance(document.getElementById('editItemOptionsModal'));
            if (editModal) {
                editModal.hide();
            }
            
            // Show success message
            // helpers.showAlert(
            //     'Item Removed', 
            //     `"${itemName}" (${quantity} item${quantity > 1 ? 's' : ''}) has been successfully removed from the order.`,
            //     'success'
            // );
            
            // Reset current edit item
            state.currentEditItem = null;
        },
    };

    document.getElementById('removeItemBtn').addEventListener('click', function() {
        editItemFunctions.showRemoveConfirmation();
    });

    document.getElementById('verifyEditAdminBtn').addEventListener('click', function() {
        editItemFunctions.verifyAndRemove();
    });

    // document.getElementById('editIncreaseQty').addEventListener('click', function() {
    //     editItemFunctions.updateQuantity(1);
    // });

    // document.getElementById('editDecreaseQty').addEventListener('click', function() {
    //     editItemFunctions.updateQuantity(-1);
    // });

    document.getElementById('saveItemChangesBtn').addEventListener('click', function() {
        editItemFunctions.saveChanges();
    });

    // Event delegation for edit buttons (stays the same)
    document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-btn')) {
            const row = e.target.closest('tr.order-item');
            if (row) {
                const itemId = row.dataset.itemId;
                editItemFunctions.showOptionsModal(itemId);
            }
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('subcategory-btn')) {
            subcategoryFunctions.handle(e.target);
        }
    });

    const addLoadFunctions = {
        showModal: function() {
            // Get the member ID from the RFID input
            const memberId = membership.rfidInput.dataset.memberId;
            console.log(memberId);
            if (!memberId) {
                helpers.showAlert('Error', 'No member selected. Please scan membership card first.', 'error');
                return;
            }
            
            // Store member ID in the hidden field
            document.getElementById('addLoadMemberId').value = memberId;
            
            const modal = new bootstrap.Modal(document.getElementById('addLoadModal'));
            modal.show();
            
            // Reset form when modal is shown
            document.getElementById('loadAmount').value = '';
            document.querySelectorAll('.preset-amount').forEach(btn => {
                btn.classList.remove('active', 'btn-primary');
                btn.classList.add('btn-outline-primary');
            });
            document.getElementById('newBalance').textContent = '₱0.00';
            
            // Set up event listeners for preset amounts
            document.querySelectorAll('.preset-amount').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.preset-amount').forEach(b => {
                        b.classList.remove('active', 'btn-primary');
                        b.classList.add('btn-outline-primary');
                    });
                    
                    this.classList.add('active', 'btn-primary');
                    this.classList.remove('btn-outline-primary');
                    
                    document.getElementById('loadAmount').value = this.dataset.amount;
                    addLoadFunctions.updateNewBalance();
                });
            });
            
            document.getElementById('loadAmount').addEventListener('input', addLoadFunctions.updateNewBalance);
        },

        updateNewBalance: function() {
                const currentBalance = parseFloat(membership.balance.textContent.replace(/[^0-9.-]/g, '')) || 0;
                const loadAmount = parseFloat(document.getElementById('loadAmount').value) || 0;
                const newBalance = currentBalance + loadAmount;
                
                document.getElementById('newBalance').textContent = helpers.formatCurrency(newBalance);
            },

        // In the addLoadFunctions object, update the addToOrder function:
        addToOrder: function() {
            const loadAmount = parseFloat(document.getElementById('loadAmount').value) || 0;
            const memberId = document.getElementById('addLoadMemberId').value;
            
            if (loadAmount < 100) {
                helpers.showAlert('Invalid Amount', 'Minimum load amount is ₱100', 'error');
                return false;
            }
            
            if (!memberId) {
                helpers.showAlert('Error', 'No member selected', 'error');
                return false;
            }
            
            // FIX: Use 'membership_load' as product_id and ensure price is set correctly
            orderFunctions.addItem(
                'membership_load',           // product_id - use consistent ID
                'Membership Load',           // name
                'load',                      // size_id
                'N/A', 
                1, 
                loadAmount,                  // price - this is crucial
                'Membership',                // category
                'non-vat',                   // VAT status
                '',                          // sugarLevel
                '',                          // specialInstructions
                memberId                     // Pass member ID
            );
            
            // Store the member ID in the state
            state.currentMember = {
                id: memberId,
                name: membership.name.textContent,
                rfid: membership.rfidInput.value
            };
            
            // Close modals
            membership.modal.hide();
            bootstrap.Modal.getInstance(document.getElementById('addLoadModal')).hide();
            
            // Update customer name in order panel
            if (elements.customerNameInput) {
                elements.customerNameInput.value = state.currentMember.name;
            }
            
            return true;
        }
    };

    const voidTransactionFunctions = {
        showPasswordModal: () => {
            // If user is admin, skip password verification and show void modal directly
            if (IS_ADMIN || IS_OWNER) {
                // For admin, set the current approver to the logged-in admin
                state.currentApprover = {
                    id: <?php echo $_SESSION['employee_id']; ?>,
                    name: '<?php echo $_SESSION['name']; ?>'
                };
                
                voidTransactionFunctions.loadTransactions();
                const voidModal = new bootstrap.Modal(document.getElementById('voidTransactionModal'));
                voidModal.show();
            } else {
                // For cashier, require admin verification
                const modal = new bootstrap.Modal(document.getElementById('adminPasswordModal'));
                document.getElementById('adminPasswordInput').value = '';
                document.getElementById('passwordError').style.display = 'none';
                modal.show();
            }
        },

        verifyAdmin: async () => {
            // This function is only called for cashiers, so no changes needed here
            const password = document.getElementById('adminPasswordInput').value;
            if (!password) {
                document.getElementById('passwordError').textContent = 'Please enter password';
                document.getElementById('passwordError').style.display = 'block';
                return;
            }

            try {
                const response = await fetch('php/verifyAdmin.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `password=${encodeURIComponent(password)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Store the approver information
                    state.currentApprover = {
                        id: data.admin_id,
                        name: data.admin_name
                    };

                    // Close password modal
                    const passwordModal = bootstrap.Modal.getInstance(document.getElementById('adminPasswordModal'));
                    passwordModal.hide();
                    
                    // Load transactions and show void modal
                    await voidTransactionFunctions.loadTransactions();
                    const voidModal = new bootstrap.Modal(document.getElementById('voidTransactionModal'));
                    voidModal.show();
                } else {
                    document.getElementById('passwordError').textContent = data.message || 'Incorrect password';
                    document.getElementById('passwordError').style.display = 'block';
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('passwordError').textContent = 'Error verifying password';
                document.getElementById('passwordError').style.display = 'block';
            }
        },

        loadTransactions: async (searchTerm = '') => {
            try {
                const loadingElement = document.getElementById('transactionLoading');
                const tableBody = document.getElementById('transactionListBody');
                
                loadingElement.style.display = 'inline-block';
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Loading transactions...</td></tr>';

                const response = await fetch(`php/getTransactions.php?search=${encodeURIComponent(searchTerm)}`);
                const data = await response.json();

                tableBody.innerHTML = '';

                if (data.success && data.transactions.length > 0) {
                    data.transactions.forEach(transaction => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>
                                <input type="radio" name="selectedTransaction" value="${transaction.transactionID}" class="transaction-radio">
                            </td>
                            <td>${transaction.transactionID}</td>
                            <td>${transaction.customerName || 'Walk-in'}</td>
                            <td>${new Date(transaction.date + ' ' + transaction.time).toLocaleString()}</td>
                            <td>${helpers.formatCurrency(transaction.total)}</td>
                        `;
                        tableBody.appendChild(row);
                    });

                    // Add event listeners to radio buttons
                    document.querySelectorAll('.transaction-radio').forEach(radio => {
                        radio.addEventListener('change', voidTransactionFunctions.handleTransactionSelection);
                    });
                } else {
                    tableBody.innerHTML = '<tr><td colspan="5" class="text-center">No transactions found</td></tr>';
                }
            } catch (error) {
                console.error('Error loading transactions:', error);
                document.getElementById('transactionListBody').innerHTML = 
                    '<tr><td colspan="5" class="text-center text-danger">Error loading transactions</td></tr>';
            } finally {
                document.getElementById('transactionLoading').style.display = 'none';
            }
        },

        handleTransactionSelection: function() {
            const submitVoidBtn = document.getElementById('submitVoidBtn');
            submitVoidBtn.disabled = !this.checked;
        },

        submitVoid: async () => {
            const selectedTransaction = document.querySelector('input[name="selectedTransaction"]:checked');
            const reason = document.getElementById('voidReasonTextarea').value.trim();
            
            if (!selectedTransaction) {
                helpers.showAlert('Selection Required', 'Please select a transaction to void.', 'warning');
                return;
            }
            
            if (!reason) {
                helpers.showAlert('Reason Required', 'Please enter a reason for voiding the transaction.', 'warning');
                return;
            }

            const transactionNumber = selectedTransaction.value;

            // Check if we have approver information
            if (!state.currentApprover) {
                helpers.showAlert('Error', 'Admin verification required', 'error');
                return;
            }

            try {
                const response = await fetch('php/voidTransaction.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        transaction_id: transactionNumber,
                        reason: reason,
                        employee_id: <?php echo $_SESSION['employee_id']; ?>,
                        approver_id: state.currentApprover.id
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    helpers.showAlert(
                        'Success', 
                        `Transaction ${transactionNumber} has been voided successfully. Approved by: ${state.currentApprover.name}`, 
                        'success'
                    );
                    
                    // Close the modal
                    const voidModal = bootstrap.Modal.getInstance(document.getElementById('voidTransactionModal'));
                    voidModal.hide();
                    
                    // Clear the form
                    document.getElementById('voidReasonTextarea').value = '';
                    document.getElementById('transactionSearchInput').value = '';
                    document.getElementById('submitVoidBtn').disabled = true;
                    
                    // Clear approver information
                    state.currentApprover = null;
                } else {
                    throw new Error(data.message || 'Failed to void transaction');
                }
            } catch (error) {
                console.error('Error:', error);
                helpers.showAlert('Error', error.message, 'error');
            }
        },

        searchTransactions: () => {
            const searchTerm = document.getElementById('transactionSearchInput').value.trim();
            voidTransactionFunctions.loadTransactions(searchTerm);
        }
    };

    // Membership Functions
    const membershipFunctions = {
        showModal: () => {
            membership.modal.show();
            membership.rfidInput.focus();
        },

        handleRfidInput: async function() {
            if (this.value.length >= MIN_RFID_LENGTH) {
                try {
                    // Get member info
                    const memberResponse = await fetch('php/getMemberByRFID.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: `rfid_code=${encodeURIComponent(this.value)}`
                    });
                    
                    const memberData = await memberResponse.json();
                    
                    if (memberData.success && memberData.member) {
                        // Check if membership is expired
                        const validityPeriod = new Date(memberData.member.validityPeriod);
                        const today = new Date();
                        
                        if (validityPeriod < today) {
                            // Membership is expired - show error message
                            helpers.showAlert(
                                'Membership Expired', 
                                `This membership card expired on ${validityPeriod.toLocaleDateString()}. Please renew your membership to continue using benefits.`,
                                'error'
                            );
                            membershipFunctions.resetForm();
                            return;
                        }
                        
                        // Membership is valid - display member info
                        membership.name.textContent = memberData.member.name;
                        membership.id.textContent = memberData.member.members_id;
                        document.getElementById('memberGender').textContent = memberData.member.gender || 'N/A';
                        membership.validity.textContent = validityPeriod.toLocaleDateString();
                        membership.balance.textContent = helpers.formatCurrency(memberData.member.balance);
                        membership.applyBtn.dataset.memberId = memberData.member.members_id;
                        
                        this.dataset.memberId = memberData.member.members_id;
                        membership.memberInfo.style.display = 'block';
                        membership.applyBtn.style.display = 'block';
                        
                        // Always show the Add Load button when member is found
                        document.getElementById('addLoadBtn').style.display = 'block';
                        
                        // Get member's transaction history
                        try {
                            const transactionsResponse = await fetch(`php/get_member_transactions.php?member_id=${memberData.member.members_id}`);
                            const transactionsData = await transactionsResponse.json();
                            
                            // Initialize DataTable
                            const table = $('#frequentProductsTable').DataTable({
                                destroy: true, // Destroy previous instance if exists
                                data: transactionsData.success && transactionsData.products ? transactionsData.products : [],
                                columns: [
                                    { data: 'product', title: 'Product' },
                                    { data: 'quantity', title: 'Quantity' },
                                ],
                                order: [[1, 'desc']], // Sort by quantity descending
                                pageLength: 5,
                                lengthMenu: [[5, 10, 25], [5, 10, 25]],
                                responsive: true,
                                dom: '<"top"lf>rt<"bottom"ip><"clear">',
                                language: {
                                    emptyTable: 'No purchase history found'
                                }
                            });

                            // Ensure table is redrawn
                            table.draw();
                        } catch (error) {
                            console.error('Error loading transaction history:', error);
                            $('#frequentProductsTable').DataTable({
                                destroy: true,
                                data: [],
                                columns: [
                                    { title: 'Product' },
                                    { title: 'Quantity' },
                                ],
                                language: {
                                    emptyTable: 'Error loading purchase history'
                                }
                            }).draw();
                        }
                    } else {
                        helpers.showAlert('Member Not Found', memberData.message || 'No member found with this RFID code', 'error');
                        membershipFunctions.resetForm();
                    }
                } catch (error) {
                    console.error('Error:', error);
                    helpers.showAlert('Error', 'Failed to check membership', 'error');
                    membershipFunctions.resetForm();
                }
            }
        },

        apply: function() {
            if (!this.dataset.memberId) {
                return;
            }

            // Set the current member in state
            state.currentMember = {
                id: this.dataset.memberId,
                name: membership.name.textContent
            };

            if (elements.customerNameInput) {
                elements.customerNameInput.value = state.currentMember.name;
            }

            // Close membership modal
            membership.modal.hide();

            // Set discount type to membership AND set the discount rate
            state.currentDiscountType = 'membership';
            
            // Set the selected discount with membership rate
            state.selectedDiscount = {
                type: 'membership',
                requiresVerification: false,
                rate: <?php echo $membershipDiscount; ?> // This should be your membership discount rate from PHP
            };
            
            // Update discount button to show membership discount
            const discountBtn = document.querySelector('.discount-btn[data-discount-type="discount"]');
            if (discountBtn) {
                discountBtn.innerHTML = `<i class="fas fa-tag me-1"></i> MEMBERSHIP (${<?php echo $membershipDiscount; ?>}%)`;
                discountBtn.classList.add('active');
            }
            
            // Update totals to reflect the discount
            orderFunctions.updateTotals();

            // Automatically select membership payment method
            document.querySelector('.payment-option[data-payment-type="membership"]').click();
            document.getElementById('membershipCard').value = membership.rfidInput.value;
        },

        resetForm: () => {
            membership.rfidInput.value = '';
            membership.memberInfo.style.display = 'none';
            membership.applyBtn.style.display = 'none';

            // Clear gender field
            const genderElement = document.getElementById('memberGender');
            if (genderElement) {
                genderElement.textContent = '';
            }

            if ($.fn.DataTable.isDataTable('#frequentProductsTable')) {
                $('#frequentProductsTable').DataTable().destroy();
            }
            document.getElementById('frequentProductsTable').innerHTML = `
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody></tbody>
            `;
            delete membership.rfidInput.dataset.memberId;
            if (elements.customerNameInput && state.currentMember && 
                elements.customerNameInput.value === state.currentMember.name) {
                elements.customerNameInput.value = '';
            }
            state.currentMember = null;
        }
    };

    // Transaction Functions
    const transactionFunctions = {
        generateId: () => {
            const now = new Date();
            const datePart = now.toISOString().slice(2, 10).replace(/-/g, '');
            const timePart = now.toTimeString().slice(0, 8).replace(/:/g, '');
            return `${datePart}-${timePart}`;
        },

        displayId: () => {
            const id = transactionFunctions.generateId();
            elements.transactionIdDisplay.textContent = id;
            return id;
        },

        generateInvoiceNumber: () => {
            const date = new Date();
            const datePart = date.getFullYear().toString().substr(-2) + 
                            String(date.getMonth() + 1).padStart(2, '0') + 
                            String(date.getDate()).padStart(2, '0');
            const randomPart = String(Math.floor(Math.random() * 10000)).padStart(4, '0');
            return `${datePart}-${randomPart}`;
        }
    };

    // Order Functions
        const orderFunctions = {
            updateTotals: () => {
                const items = Array.from(document.querySelectorAll('.order-item'));
                let total = 0;
                let discountAmount = 0;
                let vatableTotal = 0; 
                let nonVatableTotal = 0; 
                
                // Reset all items first
                items.forEach(row => {
                    row.classList.remove('vat-exempt');
                    delete row.dataset.vatExempt;
                });
                
                // Normalize discount type for comparison
                const currentDiscount = state.currentDiscountType ? state.currentDiscountType.toLowerCase() : '';
                const isPwdSeniorDiscount = currentDiscount.includes('pwd') || currentDiscount.includes('senior');
                
                console.log('Current discount type:', state.currentDiscountType);
                console.log('Is PWD/Senior discount:', isPwdSeniorDiscount);
                
                // Calculate total and separate vatable vs non-vatable items
                items.forEach(row => {
                    const price = parseFloat(row.querySelector('.item-price').value) || 0;
                    const quantity = parseInt(row.querySelector('.item-qty').textContent.trim()) || 0;
                    const itemTotal = price * quantity;
                    const isVatable = row.dataset.vatable === 'vat';
                    
                    // Check if this item is checked for discount
                    const discountCheckbox = row.querySelector('.discount-item-checkbox');
                    const isDiscounted = discountCheckbox ? discountCheckbox.checked : false;
                    
                    // VAT exemption logic for PWD/Senior discounts
                    const isVatExemptDueToDiscount = isPwdSeniorDiscount && isDiscounted && isVatable;
                    
                    // Final VAT status
                    const isVatExempt = !isVatable || isVatExemptDueToDiscount;
                    
                    console.log('Item:', row.dataset.itemId, 'Vatable:', isVatable, 'Discounted:', isDiscounted, 'VAT Exempt:', isVatExempt);
                    
                    if (isVatExempt) {
                        nonVatableTotal += itemTotal;
                        row.classList.add('vat-exempt');
                        row.dataset.vatExempt = 'true';
                    } else {
                        vatableTotal += itemTotal;
                    }
                    
                    // Calculate discount only for checked items
                    if (isDiscounted && state.currentDiscountType) {
                        let discountRate = 0;
                        
                        // Get the correct discount rate
                        if (state.currentDiscountType === 'membership') {
                            discountRate = MEMBERSHIP_DISCOUNT_RATE;
                        } else if (state.selectedDiscount && state.selectedDiscount.rate) {
                            discountRate = state.selectedDiscount.rate / 100;
                        } else {
                            discountRate = DISCOUNT_RATE; // Default 20%
                        }
                        
                        discountAmount += itemTotal * discountRate;
                        
                        // Add/remove discounted class based on checkbox
                        row.classList.add('discounted-item');
                    } else {
                        row.classList.remove('discounted-item');
                    }
                    
                    total += itemTotal;
                });

                // Calculate VAT only for vatable items (those not exempt)
                const vat = vatableTotal * TAX_RATE;
                
                // Vatable sales is the total of items that are subject to VAT
                const vatableSales = vatableTotal;
                
                let amountDue = total + vat - discountAmount;
                
                // Update order panel
                const updateElement = (id, value) => {
                    const element = document.getElementById(id);
                    if (element) element.textContent = value;
                };
                
                updateElement('orderSubtotal', helpers.formatCurrency(total));
                updateElement('orderTax', helpers.formatCurrency(vat));
                updateElement('vatableSales', helpers.formatCurrency(vatableSales));
                updateElement('discount', discountAmount > 0 ? 
                    `${helpers.formatCurrency(discountAmount)}` : helpers.formatCurrency(0));
                updateElement('amountDue', helpers.formatCurrency(amountDue));
                
                // Store these values for use in payment modal
                state.currentOrder = {
                    total,
                    vat,
                    vatableSales,
                    discountAmount,
                    amountDue,
                    nonVatableTotal,
                    vatableTotal,
                    isVatExempt: isPwdSeniorDiscount
                };
                
                console.log('Final totals - VAT:', vat, 'Vatable Sales:', vatableSales, 'Non-vatable:', nonVatableTotal);
                
                return {
                    total,
                    vat,
                    vatableSales,
                    discountAmount,
                    amountDue,
                    nonVatableTotal,
                    vatableTotal
                };
            },

        addItem: (id, name, sizeId, sizeName, qty, price, category, vatable = 'vat', sugarLevel = '', specialInstructions = '', memberId = null) => {
            const itemId = `${id}_${sizeId}_${sugarLevel}_${specialInstructions}`.replace(/\s+/g, '_');
            let existingItem = document.querySelector(`tr[data-item-id="${itemId}"]`);
            const trimmedName = name.length > 10 ? name.substring(0, 10) + '...' : name;
            
            if (existingItem) {
                const qtyElement = existingItem.querySelector('.item-qty');
                const newQty = parseInt(qtyElement.textContent) + qty;
                qtyElement.textContent = newQty;
                existingItem.querySelector('.item-total').textContent = helpers.formatCurrency(newQty * price);
            } else {
                const row = document.createElement('tr');
                row.className = 'order-item';
                row.dataset.itemId = itemId;
                row.dataset.category = category;
                row.dataset.vatable = vatable;
                row.dataset.sugarLevel = sugarLevel;
                row.dataset.specialInstructions = specialInstructions;
                
                // Store member ID if provided (for membership load)
                if (memberId) {
                    row.dataset.memberId = memberId;
                }
                
                row.innerHTML = `
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd; text-align: center; display: none;">
                        <input type="checkbox" class="discount-item-checkbox" data-item-id="${itemId}">
                    </td>
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd; text-align: center;">
                        <div class="quantity-controls" style="display: flex; align-items: center; justify-content: center; gap: 5px;">
                            <button class="btn-sm btn-outline-secondary decrease-qty" type="button" style="padding: 2px 4px; border: solid #000 1px; border-radius: 24px;">-</button>
                            <span class="item-qty" style="min-width: 20px; text-align: center;">${qty}</span>
                            <button class="btn-sm btn-outline-secondary increase-qty" type="button" style="padding: 2px 4px; border: solid #000 1px; border-radius: 24px;">+</button>
                        </div>
                    </td>
                    <td style="padding: 8px 0; border-bottom: 1px dashed #ddd;">
                        <div class="fw-bold" title="${name}">${trimmedName}</div>
                        <small class="text-muted">Size: ${sizeName}</small>
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        ${helpers.formatCurrency(price)}
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        <span class="item-total">${helpers.formatCurrency(qty * price)}</span>
                        <input type="hidden" class="item-price" value="${price}">
                    </td>
                    <td style="padding: 8px 0; text-align: right; border-bottom: 1px dashed #ddd;">
                        <button class="btn btn-sm btn-outline-primary edit-btn">
                            <i class="fas fa-edit" style="color: #43A047;"></i>
                        </button>
                    </td>
                `;
                elements.orderItemsContainer.appendChild(row);
            }
            
            orderFunctions.updateTotals();
        },

        handleQuantityChange: function(button, change) {
            const row = button.closest('.order-item');
            const qtyElement = row.querySelector('.item-qty');
            const price = parseFloat(row.querySelector('.item-price').value);
            
            let newQty = parseInt(qtyElement.textContent) + change;
            newQty = Math.max(1, newQty); // Minimum quantity is 1
            
            qtyElement.textContent = newQty;
            row.querySelector('.item-total').textContent = helpers.formatCurrency(newQty * price);
            
            orderFunctions.updateTotals();
        },

        handleItemAction: (e) => {
            const row = e.target.closest('tr.order-item');
            if (!row) return;
            
            if (e.target.closest('.remove-item')) {
                row.remove();
                orderFunctions.updateTotals();
            }
        }
    };

    // Payment Functions
    const paymentFunctions = {
        showModal: () => {
            if (elements.orderItemsContainer.children.length === 0) {
                helpers.showAlert('Cannot checkout an empty order', 'Please add items to the order before checking out.', 'warning');
                return;
            }
            
            paymentFunctions.populateSummary();
            paymentFunctions.resetModal();
            elements.paymentModal.show();
        },

        populateSummary: () => {
            const { total, vat, vatableSales, discountAmount, amountDue, nonVatableTotal, vatableTotal } = orderFunctions.updateTotals();
            const orderItemsContainer = document.querySelector('.order-summary-items tbody');
            if (!orderItemsContainer) {
                console.error('Order summary items container not found');
                return;
            }
            
            orderItemsContainer.innerHTML = '';
            
            const orderItems = Array.from(document.querySelectorAll('.order-item')).map(row => {
                const [productId, sizeId] = row.dataset.itemId.split('_');
                const isDiscounted = row.classList.contains('discounted-item');
                const price = parseFloat(row.querySelector('.item-price').value);
                const quantity = parseInt(row.querySelector('.item-qty').textContent);
                const total = parseFloat(row.querySelector('.item-total').textContent.replace(/[^0-9.-]/g, ''));
                const category = row.dataset.category;

                // Calculate discount amount based on discount type
                let itemDiscountAmount = 0;
                let isVatExempt = false;
                
                if (isDiscounted && state.currentDiscountType) {
                    const discountRate = state.currentDiscountType === 'membership' ? MEMBERSHIP_DISCOUNT_RATE : DISCOUNT_RATE;
                    itemDiscountAmount = price * quantity * discountRate;
                    
                    // Mark if this item is VAT exempt (PWD/Senior)
                    if (state.currentDiscountType === 'pwd' || state.currentDiscountType === 'senior') {
                        isVatExempt = true;
                    }
                }
                
                return {
                    product_id: productId,
                    size_id: sizeId,
                    product_name: row.querySelector('.fw-bold').textContent,
                    size: row.querySelector('small').textContent.replace('Size: ', ''),
                    category: category,
                    quantity: quantity,
                    price: price,
                    total: total,
                    discounted: isDiscounted,
                    discount_amount: itemDiscountAmount,
                    vat_exempt: isVatExempt
                };
            });

            // Safely update elements with null checks
            const safeUpdateElement = (id, value) => {
                const element = document.getElementById(id);
                if (element) {
                    element.textContent = value;
                } else {
                    console.warn(`Element with id '${id}' not found`);
                }
            };

            // Update modal display with safe element access
            safeUpdateElement('modalSubtotal', helpers.formatCurrency(total));
            safeUpdateElement('modalDiscount', discountAmount > 0 ? 
                `-${helpers.formatCurrency(discountAmount)}` : helpers.formatCurrency(0));
            safeUpdateElement('modalTax', helpers.formatCurrency(vat));
            safeUpdateElement('modalVatable', helpers.formatCurrency(vatableSales));
            safeUpdateElement('modalTotal', helpers.formatCurrency(amountDue));
            
            // Update payment summary safely
            const paymentTotalElement = document.getElementById('paymentTotalAmount');
            if (paymentTotalElement) {
                paymentTotalElement.textContent = helpers.formatCurrency(amountDue);
            }
            
            // Store these values in state.currentOrder
            state.currentOrder = {
                items: orderItems,
                total,
                discountAmount,
                vat,
                vatableSales,
                amountDue,
                nonVatableTotal,
                vatableTotal
            };

            // Add items to summary with proper VAT exemption labels
            orderItems.forEach(item => {
                const itemRow = document.createElement('tr');
                itemRow.style.borderBottom = '1px dashed #ddd';
                
                let discountBadge = '';
                if (item.discounted && state.currentDiscountType) {
                    let discountText = '';
                    let discountRate = 0;
                    
                    // Get the actual discount rate from the selected discount
                    if (state.selectedDiscount && state.selectedDiscount.rate) {
                        discountRate = state.selectedDiscount.rate;
                    } else {
                        // Fallback to default rates if selectedDiscount is not available
                        if (state.currentDiscountType === 'membership') {
                            discountRate = <?php echo $membershipDiscount; ?>;
                        } else if (state.currentDiscountType === 'pwd' || state.currentDiscountType === 'senior' || state.currentDiscountType === 'seniorcitizen') {
                            discountRate = 20; // PWD/Senior default rate
                        } else {
                            discountRate = 20; // Default fallback
                        }
                    }
                    
                    discountText = `${discountRate}% OFF`;
                    
                    // FIX: Properly handle VAT exempt badge
                    
                    
                    discountBadge = `<span class="badge bg-success ms-2">${discountText}</span>`;
                }
                
                itemRow.innerHTML = `
                    <td class="text-dark" style="padding: 8px 0;">${item.quantity}</td>
                    <td class="text-dark" style="padding: 8px 0;">
                        <div class="fw-bold">${item.product_name}</div>
                        <div class="text-muted small">${item.size}</div>
                    </td>
                    <td class="text-dark" style="padding: 8px 0; text-align: right;">${helpers.formatCurrency(item.price)}</td>
                    <td class="text-dark" style="padding: 8px 0; text-align: right;">
                        ${helpers.formatCurrency(item.total)}<br>
                        ${discountBadge}
                    </td>
                `;
                orderItemsContainer.appendChild(itemRow);
            });
            
            // Safely update the order summary totals section
            const orderSummaryTotals = document.querySelector('.order-summary-totals');
            if (orderSummaryTotals) {
                let totalsHTML = `
                    <div class="d-flex justify-content-between fw-bold text-dark">
                        <span>Subtotal:</span>
                        <span id="modalSubtotal">${helpers.formatCurrency(total)}</span>
                    </div>
                `;
                
                totalsHTML += `
                    <div class="d-flex justify-content-between text-dark">
                        <span>VAT (12%):</span>
                        <span>${helpers.formatCurrency(vat)}</span>
                    </div>
                    <div class="d-flex justify-content-between text-dark">
                        <span>Discount:</span>
                        <span>${helpers.formatCurrency(discountAmount)}</span>
                    </div>
                `;
                
                totalsHTML += `
                    <div class="d-flex justify-content-between fw-bold mt-2 border-top pt-2 text-dark">
                        <span>Total Amount:</span>
                        <span id="modalTotal">${helpers.formatCurrency(amountDue)}</span>
                    </div>
                `;
                
                orderSummaryTotals.innerHTML = totalsHTML;
            }
            
            paymentFunctions.updatePaymentSummary();
        },

        resetModal: () => {
            state.selectedPaymentMethods = []; // Reset to empty array
            
            document.querySelectorAll('.payment-option').forEach(btn => {
                btn.classList.remove('active', 'btn-primary', 'btn-success', 'btn-info');
                const paymentType = btn.dataset.paymentType;
                btn.classList.add(`btn-outline-${paymentType === 'cash' ? 'primary' : 
                                paymentType === 'gcash' ? 'success' : 
                                paymentType === 'membership' ? 'info' : 'secondary'}`);
            });
            
            // Make sure payment fields container is visible
            const paymentFieldsContainer = document.querySelector('.payment-fields');
            if (paymentFieldsContainer) {
                paymentFieldsContainer.style.display = 'block';
            }
            
            // Hide individual payment fields
            const cashFields = document.getElementById('cashFields');
            const gcashFields = document.getElementById('gcashFields');
            const membershipFields = document.getElementById('membershipFields');
            
            if (cashFields) cashFields.style.display = 'none';
            if (gcashFields) gcashFields.style.display = 'none';
            if (membershipFields) membershipFields.style.display = 'none';
            
            // Clear input values
            document.getElementById('amountReceived').value = '';
            document.getElementById('gcashReference').value = '';
            document.getElementById('gcashAmount').value = '';
            document.getElementById('membershipAmount').value = '';
            document.getElementById('changeAmount').textContent = helpers.formatCurrency(0);
            
            const memberBalanceInfo = document.getElementById('memberBalanceInfo');
            if (memberBalanceInfo) {
                memberBalanceInfo.style.display = 'none';
            }
            
            paymentFunctions.updatePaymentSummary();
        },

        selectMethod: function() {
            const paymentType = this.dataset.paymentType;
            
            // Toggle selection - if already selected, remove it
            const index = state.selectedPaymentMethods.indexOf(paymentType);
            
            if (index > -1) {
                // Remove from selection
                state.selectedPaymentMethods.splice(index, 1);
                this.classList.remove('active');
                this.classList.remove(`btn-${paymentType === 'cash' ? 'primary' : 
                                    paymentType === 'gcash' ? 'success' : 
                                    paymentType === 'membership' ? 'info' : 'secondary'}`);
                this.classList.add(`btn-outline-${paymentType === 'cash' ? 'primary' : 
                                paymentType === 'gcash' ? 'success' : 
                                paymentType === 'membership' ? 'info' : 'secondary'}`);
            } else {
                // Add to selection
                state.selectedPaymentMethods.push(paymentType);
                this.classList.add('active');
                this.classList.add(`btn-${paymentType === 'cash' ? 'primary' : 
                                paymentType === 'gcash' ? 'success' : 
                                paymentType === 'membership' ? 'info' : 'secondary'}`);
                this.classList.remove(`btn-outline-${paymentType === 'cash' ? 'primary' : 
                                paymentType === 'gcash' ? 'success' : 
                                paymentType === 'membership' ? 'info' : 'secondary'}`);
            }
            
            // Force update payment fields
            setTimeout(() => {
                paymentFunctions.updatePaymentFields();
            }, 100);
        },

        updatePaymentFields: () => {
            
            // Get all payment field elements
            const cashFields = document.getElementById('cashFields');
            const gcashFields = document.getElementById('gcashFields');
            const membershipFields = document.getElementById('membershipFields');
            const paymentFieldsContainer = document.querySelector('.payment-fields');
            
            

            // Hide all payment fields first
            if (cashFields) cashFields.style.display = 'none';
            if (gcashFields) gcashFields.style.display = 'none';
            if (membershipFields) membershipFields.style.display = 'none';

            // Show the main payment fields container
            if (paymentFieldsContainer) {
                paymentFieldsContainer.style.display = 'block';
            }

            // Show fields based on selected payment methods
            if (state.selectedPaymentMethods.includes('cash')) {
                if (cashFields) {
                    cashFields.style.display = 'block';
                }
            }
            
            if (state.selectedPaymentMethods.includes('gcash')) {
                if (gcashFields) {
                    gcashFields.style.display = 'block';
                }
            }
            
            if (state.selectedPaymentMethods.includes('membership')) {
                if (membershipFields) {
                    membershipFields.style.display = 'block';
                    
                    // Auto-fill membership amount to remaining balance
                    const total = parseFloat(document.getElementById('modalTotal')?.textContent.replace(/[^0-9.-]/g, '') || 0);
                    let otherPayments = 0;
                    
                    // Calculate payments from other methods
                    if (state.selectedPaymentMethods.includes('cash')) {
                        otherPayments += parseFloat(document.getElementById('amountReceived')?.value) || 0;
                    }
                    if (state.selectedPaymentMethods.includes('gcash')) {
                        otherPayments += parseFloat(document.getElementById('gcashAmount')?.value) || 0;
                    }
                    
                    const remainingBalance = Math.max(0, total - otherPayments);
                    document.getElementById('membershipAmount').value = remainingBalance.toFixed(2);
                    
                    updateMemberBalanceDisplay();
                }
            }
            
            paymentFunctions.updatePaymentSummary();
        },

        updatePaymentSummary: () => {
            const totalElement = document.getElementById('modalTotal');
            if (!totalElement) {
                console.error('Total element not found');
                return;
            }
            
            const total = parseFloat(totalElement.textContent.replace(/[^0-9.-]/g, '')) || 0;
            let cashAmount = 0;
            let gcashAmount = 0;
            let membershipAmount = 0;
            
            // Calculate amounts for each selected payment method
            if (state.selectedPaymentMethods.includes('cash')) {
                const amountReceived = document.getElementById('amountReceived');
                cashAmount = amountReceived ? parseFloat(amountReceived.value) || 0 : 0;
            }
            
            if (state.selectedPaymentMethods.includes('gcash')) {
                const gcashAmountInput = document.getElementById('gcashAmount');
                gcashAmount = gcashAmountInput ? parseFloat(gcashAmountInput.value) || 0 : 0;
            }
            
            if (state.selectedPaymentMethods.includes('membership')) {
                const membershipAmountInput = document.getElementById('membershipAmount');
                membershipAmount = membershipAmountInput ? parseFloat(membershipAmountInput.value) || 0 : 0;
                updateMemberBalanceDisplay();
            }
            
            // Calculate total paid and remaining balance
            const totalPaid = cashAmount + gcashAmount + membershipAmount;
            const remainingBalance = Math.max(0, total - totalPaid);
            
            // Safely update display
            const safeUpdate = (id, value) => {
                const element = document.getElementById(id);
                if (element) element.textContent = value;
            };
            
            // Update payment breakdown
            safeUpdate('primaryPaymentAmount', helpers.formatCurrency(cashAmount));
            safeUpdate('secondaryPaymentAmount', helpers.formatCurrency(gcashAmount));
            safeUpdate('remainingBalance', helpers.formatCurrency(remainingBalance));
            
            // Calculate change for cash payments
            let change = 0;
            if (state.selectedPaymentMethods.includes('cash')) {
                const cashPayment = cashAmount;
                const nonCashPayments = gcashAmount + membershipAmount;
                change = Math.max(0, cashPayment - (total - nonCashPayments));
            }
            safeUpdate('changeAmount', helpers.formatCurrency(change));
        },

        calculateChange: function() {
            paymentFunctions.updatePaymentSummary();
        },

        confirm: async () => {
            const total = parseFloat(document.getElementById('modalTotal').textContent.replace(/[^0-9.-]/g, '')) || 0;
            
            // Check if at least one payment method is selected
            if (state.selectedPaymentMethods.length === 0) {
                helpers.showAlert(
                    'Payment Method Required', 
                    'Please select a payment method before confirming your order.', 
                    'warning'
                );
                return;
            }
            
            // Validate payment amounts
            let cashAmount = 0;
            let gcashAmount = 0;
            let membershipAmount = 0;
            let paymentDetails = [];
            let totalPaid = 0;
            
            // Cash validation
            if (state.selectedPaymentMethods.includes('cash')) {
                cashAmount = parseFloat(document.getElementById('amountReceived').value) || 0;
                
                if (cashAmount <= 0) {
                    helpers.showAlert('Invalid Amount', 'Please enter a valid cash payment amount.', 'warning');
                    return;
                }
                
                paymentDetails.push({
                    method: 'cash',
                    amount: cashAmount,
                    change: 0, // Will be calculated below
                    reference: null
                });
                totalPaid += cashAmount;
            }

            // GCash validation
            if (state.selectedPaymentMethods.includes('gcash')) {
                gcashAmount = parseFloat(document.getElementById('gcashAmount').value) || 0;
                const reference = document.getElementById('gcashReference').value.trim();
                
                if (!reference) {
                    helpers.showAlert('GCash Reference Required', 'Please enter the GCash reference number.', 'warning');
                    return;
                }
                
                if (gcashAmount <= 0) {
                    helpers.showAlert('Invalid Amount', 'Please enter a valid GCash payment amount.', 'warning');
                    return;
                }
                
                paymentDetails.push({
                    method: 'gcash',
                    amount: gcashAmount,
                    reference: reference,
                    change: 0
                });
                totalPaid += gcashAmount;
            }

            // Membership validation
            if (state.selectedPaymentMethods.includes('membership')) {
                membershipAmount = parseFloat(document.getElementById('membershipAmount').value) || 0;
                const cardNumber = document.getElementById('membershipCard').value.trim();
                
                if (!cardNumber) {
                    helpers.showAlert('Membership Card Required', 'Please scan the membership card.', 'warning');
                    return;
                }
                
                if (membershipAmount <= 0) {
                    helpers.showAlert('Invalid Amount', 'Please enter a valid membership payment amount.', 'warning');
                    return;
                }
                
                // Check if member has sufficient balance
                const memberBalance = parseFloat(membership.balance.textContent.replace(/[^0-9.-]/g, ''));
                if (membershipAmount > memberBalance) {
                    helpers.showAlert('Insufficient Balance', `Member balance (${helpers.formatCurrency(memberBalance)}) is less than requested amount (${helpers.formatCurrency(membershipAmount)}).`, 'error');
                    return;
                }
                
                paymentDetails.push({
                    method: 'membership',
                    amount: membershipAmount,
                    reference: cardNumber,
                    change: 0
                });
                totalPaid += membershipAmount;
            }
            
            // Calculate remaining balance after all payments
            const remainingBalance = total - totalPaid;
            
            if (remainingBalance > 0) {
                helpers.showAlert(
                    'Insufficient Payment',
                    `The total payment (${helpers.formatCurrency(totalPaid)}) is less than the order total (${helpers.formatCurrency(total)}). Remaining balance: ${helpers.formatCurrency(remainingBalance)}`,
                    'warning'
                );
                return;
            }

            const hasCash = paymentDetails.some(payment => payment.method === 'cash');

            if (remainingBalance > 0 && !hasCash) {
                helpers.showAlert(
                    'Insufficient Payment',
                    `The total payment (${helpers.formatCurrency(totalPaid)}) is less than the order total (${helpers.formatCurrency(total)}). Remaining balance: ${helpers.formatCurrency(remainingBalance)}`,
                    'warning'
                );
                return;
            }

            if (hasCash) {
                const cashPayment = cashAmount;
                const nonCashPayments = gcashAmount + membershipAmount;
                const change = Math.max(0, cashPayment - (total - nonCashPayments));
                
                // Update the cash payment details with change
                const cashPaymentDetail = paymentDetails.find(p => p.method === 'cash');
                if (cashPaymentDetail) {
                    cashPaymentDetail.change = change;
                }
            }

            const hasNewMember = state.currentOrder.items && state.currentOrder.items.some(item => item.product_id === 'new_member');
            
            try {
                helpers.toggleButtonLoading(elements.confirmPaymentBtn, true, 'Confirm Payment');
                
                const transactionId = elements.transactionIdDisplay?.textContent || 
                                    transactionFunctions.generateId();
                const isHeldOrder = transactionId !== DEFAULT_TRANSACTION_ID;
                
                const orderData = paymentFunctions.prepareOrderData(paymentDetails);
                
                // Create form data with all required fields
                const formData = new FormData();
                formData.append('transact_id', orderData.dbData.transact_id);
                formData.append('transactionID', orderData.dbData.transactionID);
                formData.append('order', JSON.stringify(orderData.dbData.order));
                formData.append('total', orderData.dbData.total);
                formData.append('vat', orderData.dbData.vat); // Add VAT
                formData.append('paymentDetails', JSON.stringify(orderData.dbData.paymentDetails));
                formData.append('orderType', orderData.dbData.orderType);
                formData.append('customerName', orderData.dbData.customerName);
                formData.append('isHeldOrder', isHeldOrder ? '0' : '1');
                
                // Only add new member data if payment is confirmed
                if (hasNewMember && state.newMemberData) {
                    formData.append('new_member', 'true');
                    formData.append('fname', state.newMemberData.fname);
                    formData.append('lname', state.newMemberData.lname);
                    formData.append('email', state.newMemberData.email);
                    formData.append('birthdate', state.newMemberData.birthdate);
                    formData.append('gender', state.newMemberData.gender);
                    formData.append('rfid_code', state.newMemberData.rfid_code);
                }

                if (state.currentMember) {
                    formData.append('members_id', state.currentMember.id);
                }

                if (orderData.dbData.discountType) {
                    formData.append('discountType', orderData.dbData.discountType);
                    formData.append('discountAmount', orderData.dbData.discountAmount);
                }

                const response = await fetch('php/saveTransaction.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                if (!data.success) {
                    Swal.fire('Error!', data.message, 'error');
                }

                if (data.success) {
                    // Print receipt (thermal first, browser fallback)
                    await paymentFunctions.printReceipt(orderData);
                    
                    // Clear the new member data after successful payment
                    if (hasNewMember) {
                        state.newMemberData = null;
                    }
                    
                    // Close modal
                    elements.paymentModal.hide();
                } else {
                    throw new Error(data.message || 'Transaction failed');
                }
            } catch (error) {
                console.error('Payment Error:', error);
                helpers.showAlert('Error', 'Failed to save transaction: ' + error.message, 'error');
            } finally {
                helpers.toggleButtonLoading(elements.confirmPaymentBtn, false);
            }
        },

        prepareOrderData: (paymentDetails) => {
            const transact_id = document.querySelector('.transact_id').value;
            
            // Get order summary values
            const subtotal = parseFloat(document.getElementById('orderSubtotal').textContent.replace(/[^0-9.-]/g, '')) || 0;
            const discountAmount = Math.abs(parseFloat(document.getElementById('discount').textContent.replace(/[^0-9.-]/g, ''))) || 0;
            const vat = parseFloat(document.getElementById('orderTax').textContent.replace(/[^0-9.-]/g, '')) || 0;
            const amountDue = parseFloat(document.getElementById('amountDue').textContent.replace(/[^0-9.-]/g, '')) || 0;

            const items = Array.from(document.querySelectorAll('.order-item')).map(row => {
                const [productId, sizeId] = row.dataset.itemId.split('_');
                const isDiscounted = row.classList.contains('discounted-item');
                const isVatExempt = row.classList.contains('vat-exempt');
                
                const quantityElement = row.querySelector('.item-qty');
                const quantity = quantityElement ? parseInt(quantityElement.textContent) : 1;
                const price = parseFloat(row.querySelector('.item-price').value);
                const total = price * quantity;
                
                // Calculate VAT for this specific item
                let itemVatAmount = 0;
                if (!isVatExempt && row.dataset.vatable === 'vat') {
                    // Calculate item's proportional VAT
                    const itemSubtotal = price * quantity;
                    const itemDiscount = isDiscounted ? itemSubtotal * (state.currentDiscountType === 'membership' ? MEMBERSHIP_DISCOUNT_RATE : DISCOUNT_RATE) : 0;
                    const itemNet = itemSubtotal - itemDiscount;
                    itemVatAmount = itemNet * TAX_RATE;
                }
                
                const nameElement = row.querySelector('.fw-bold');
                const productName = nameElement ? (nameElement.getAttribute('title') || nameElement.textContent) : 'Unknown Product';
                const isMembershipLoad = productId === 'membership_load';
                
                return {
                    product_id: productId,
                    size_id: sizeId,
                    product_name: productName, 
                    size: row.querySelector('small').textContent.replace('Size: ', ''),
                    quantity: quantity,
                    price: price,
                    total: total,
                    discounted: isDiscounted,
                    discount_amount: isDiscounted ? price * quantity * (state.currentDiscountType === 'membership' ? MEMBERSHIP_DISCOUNT_RATE : DISCOUNT_RATE) : 0,
                    vat: itemVatAmount, // Individual item VAT
                    vat_exempt: isVatExempt,
                    is_membership_load: isMembershipLoad,
                    member_id: isMembershipLoad ? (row.dataset.memberId || null) : null,
                    sugarLevel: row.dataset.sugarLevel || '100%', 
                    specialInstructions: row.dataset.specialInstructions || '' 
                };
            });

            const orderTypeElement = document.querySelector('.order-option-btn.selected');
            const orderType = orderTypeElement ? orderTypeElement.dataset.type : 'dine in';
            
            const transactionId = elements.transactionIdDisplay?.textContent || transactionFunctions.generateId();
            const isHeldOrder = /^\d+$/.test(transactionId);

            // Find membership load item
            const membershipLoadItem = items.find(item => item.is_membership_load);
            const loadAmount = membershipLoadItem ? membershipLoadItem.price : 0;
            const memberId = membershipLoadItem ? membershipLoadItem.member_id : (state.currentMember ? state.currentMember.id : null);

            state.currentOrder = {
                dbData: {
                    transact_id: transact_id,
                    transactionID: isHeldOrder ? transactionId : transactionFunctions.generateId(),
                    order: items, // This now includes individual item VAT
                    total: amountDue,
                    vat: vat, // Total VAT for the order
                    subtotal: subtotal,
                    discountAmount: discountAmount,
                    paymentDetails: paymentDetails,
                    orderType: orderType,
                    customerName: elements.customerNameInput?.value || 'Walk-in',
                    discountType: state.currentDiscountType,
                    membership: state.currentMember ? {
                        id: state.currentMember.id,
                        name: state.currentMember.name
                    } : null,
                    isHeldOrder: isHeldOrder,
                    load_amount: loadAmount,
                    members_id: memberId
                },
                items: items,  
                subtotal: subtotal,
                discount: discountAmount,
                vat: vat,
                total: amountDue,
                paymentDetails: paymentDetails,
                orderType: orderType
            };

            if (state.currentOrder.dbData) {
                state.currentOrder.dbData.members_id = state.currentMember?.id;
            }

            return state.currentOrder;
        },

        printReceipt: async (orderData) => {
            try {
                // First, try thermal printing
                const printResponse = await fetch('php/printReceipt.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        ...orderData,
                        crewName: '<?php echo htmlspecialchars($_SESSION['name']); ?>',
                        dateTime: new Date().toLocaleString('en-US', {
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        })
                    })
                });

                // Check if response is OK
                if (!printResponse.ok) {
                    throw new Error(`HTTP error! status: ${printResponse.status}`);
                }

                const textResponse = await printResponse.text();
                console.log('Raw response:', textResponse);

                let printResult;
                try {
                    printResult = JSON.parse(textResponse);
                } catch (parseError) {
                    console.error('JSON parse error:', parseError);
                    throw new Error('Invalid response from printer server');
                }

                if (printResult.success) {
                    console.log('Receipt printed successfully via thermal printer');
                    
                    // Close all modals first
                    const paymentModal = bootstrap.Modal.getInstance(document.getElementById('paymentMethodModal'));
                    if (paymentModal) {
                        paymentModal.hide();
                    }
                    
                    // Clean up modal backdrops
                    helpers.cleanupModalBackdrops();
                    
                    // Clear the order and update UI
                    elements.orderItemsContainer.innerHTML = '';
                    if (elements.customerNameInput) {
                        elements.customerNameInput.value = '';
                    }
                    state.currentDiscountType = null;
                    state.currentMember = null;
                    state.newMemberData = null;
                    document.querySelectorAll('.discount-btn').forEach(btn => btn.classList.remove('active'));
                    orderFunctions.updateTotals();
                    
                    // Generate new transaction ID
                    if (elements.transactionIdDisplay) {
                        elements.transactionIdDisplay.textContent = transactionFunctions.generateId();
                    }
                    
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 100);
                } else {
                    // If thermal printing fails, fall back to browser printing
                    console.warn('Thermal printing failed:', printResult.message);
                    await paymentFunctions.fallbackBrowserPrint(orderData);
                }
                
            } catch (error) {
                console.error('Thermal printing error:', error);
                // Fall back to browser printing
                await paymentFunctions.fallbackBrowserPrint(orderData);
            }
        },

        fallbackBrowserPrint: async (orderData) => {
        return new Promise((resolve) => {
            const printArea = document.getElementById('printArea');
            const printOrderItems = printArea.querySelector('tbody');
            const details = document.getElementById('details');

            // Get current date and time
            const now = new Date();
            const formattedDate = now.toLocaleString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            // Clear previous content
            printOrderItems.innerHTML = '';
            details.innerHTML = '';

            // Add transaction details
            details.innerHTML = `
                <p style="margin: 3px 0; font-size: 10px;">Transaction #: ${orderData.dbData.transactionID}</p>
                <p style="margin: 3px 0; font-size: 10px;">Order Type: ${orderData.dbData.orderType.charAt(0).toUpperCase() + orderData.dbData.orderType.slice(1)}</p>
                <p style="margin: 3px 0; font-size: 10px;">Crew: <?php echo htmlspecialchars($_SESSION['name']); ?></p>
                <p style="margin: 3px 0; font-size: 10px;">Date: ${formattedDate}</p>
            `;

            // Add member info if applicable
            if (orderData.dbData.membership) {
                details.innerHTML += `
                    <p style="margin: 3px 0; font-size: 10px;">Member: ${orderData.dbData.membership.name}</p>
                `;
            }

            // Add VAT exemption notice for PWD/Senior
            const isPwdSeniorDiscount = orderData.dbData.discountType === 'pwd' || orderData.dbData.discountType === 'senior';
            if (isPwdSeniorDiscount) {
                details.innerHTML += `
                    <p style="margin: 3px 0; font-size: 10px; font-weight: bold; color: #d32f2f;">
                        ${orderData.dbData.discountType.toUpperCase()} - VAT EXEMPT TRANSACTION
                    </p>
                `;
            }

            // NEW: Calculate VAT-exempt amount for browser printing
            let vatExemptAmount = 0;
            let discountedItemsCount = 0;

            // Add order items and calculate VAT-exempt amount
            orderData.items.forEach(item => {
                const quantity = isNaN(item.quantity) ? 1 : parseInt(item.quantity);
                const isDiscounted = item.discounted;
                
                // Calculate VAT-exempt amount for discounted items in PWD/Senior transactions
                if (isPwdSeniorDiscount && isDiscounted) {
                    const discountAmount = item.discount_amount || 0;
                    const netValue = (item.price * quantity) - discountAmount;
                    vatExemptAmount += netValue;
                    discountedItemsCount++;
                }

                const vatExemptNotice = item.vat_exempt && isPwdSeniorDiscount ? ' (VAT EXEMPT)' : '';

                printOrderItems.innerHTML += `
                    <tr style="border-bottom: 1px dashed #ddd;">
                        <td style="padding: 2px 0;font-size: 10px;">${quantity}</td>
                        <td style="padding: 2px 0;font-size: 10px;">${item.product_name}${item.size ? ` (${item.size})` : ''}${vatExemptNotice}
                        </td>
                        <td style="text-align: right; padding: 2px 0; margin-right: 2px; font-size: 10px;">${helpers.formatCurrency(item.price)}</td>
                        <td style="text-align: right; padding: 2px 0 0 2px; font-size: 10px;">${helpers.formatCurrency(item.total)}</td>
                    </tr>
                `;
            });

            // Add totals section
            printOrderItems.innerHTML += `
                <tr>
                    <td colspan="3" style="padding: 2px 0; font-size: 10px;">Subtotal:</td>
                    <td style="text-align: right; padding: 2px 0; font-size: 10px;">${helpers.formatCurrency(orderData.subtotal)}</td>
                </tr>
            `;

            // NEW: Show VAT-exempt amount for PWD/Senior discounted items
            if (isPwdSeniorDiscount && vatExemptAmount > 0) {
                printOrderItems.innerHTML += `
                    <tr>
                        <td colspan="3" style="padding: 2px 0; font-size: 10px;">VAT-Exempt Amount (${discountedItemsCount} items):</td>
                        <td style="text-align: right; padding: 2px 0; font-size: 10px;">${helpers.formatCurrency(vatExemptAmount)}</td>
                    </tr>
                `;
            }

            // Add discount line if applicable
            if (orderData.discount > 0) {
                let discountTypeText = '';
                let discountRate = 0;
                
                if (state.selectedDiscount && state.selectedDiscount.rate) {
                    discountRate = state.selectedDiscount.rate;
                } else {
                    // Fallback logic
                    if (orderData.dbData.discountType === 'membership') {
                        discountRate = <?php echo $membershipDiscount; ?>;
                    } else if (orderData.dbData.discountType === 'pwd' || orderData.dbData.discountType === 'senior' || orderData.dbData.discountType === 'seniorcitizen') {
                        discountRate = 20;
                    } else {
                        discountRate = 20;
                    }
                }
                
                // Create proper discount type text
                if (orderData.dbData.discountType === 'pwd') {
                    discountTypeText = `PWD (${discountRate}%)`;
                } else if (orderData.dbData.discountType === 'senior' || orderData.dbData.discountType === 'seniorcitizen') {
                    discountTypeText = `Senior (${discountRate}%)`;
                } else if (orderData.dbData.discountType === 'membership') {
                    discountTypeText = `Membership (${discountRate}%)`;
                } else {
                    discountTypeText = `Discount (${discountRate}%)`;
                }
                
                printOrderItems.innerHTML += `
                    <tr>
                        <td colspan="3" style="padding: 2px 0; font-size: 10px;">Discount ${discountTypeText}:</td>
                        <td style="text-align: right; padding: 2px 0; font-size: 10px;">${helpers.formatCurrency(orderData.discount)}</td>
                    </tr>
                `;
            }

            // Only show VAT if it's not a PWD/Senior transaction or if there are non-discounted items
            if (!isPwdSeniorDiscount || orderData.vat > 0) {
                printOrderItems.innerHTML += `
                    <tr>
                        <td colspan="3" style="padding: 2px 0; font-size: 10px;">VAT (12%):</td>
                        <td style="text-align: right; padding: 2px 0; font-size: 10px;">${helpers.formatCurrency(orderData.vat)}</td>
                    </tr>
                `;
            }

        printOrderItems.innerHTML += `
            <tr>
                <td colspan="3" style="padding: 2px 0; font-size: 10px; font-weight: bold;">Total Amount:</td>
                <td style="text-align: right; padding: 2px 0; font-size: 10px; font-weight: bold;">${helpers.formatCurrency(orderData.total)}</td>
            </tr>
        `;

                // Add payment details
                const paymentDetails = document.getElementById('printPaymentDetails');
                paymentDetails.innerHTML = '';
                
                orderData.dbData.paymentDetails.forEach(payment => {
                    paymentDetails.innerHTML += `
                        <div style="margin-bottom: 5px;">
                            <div class="d-flex justify-content-between">
                                <div style="font-size: 10px;">${payment.method.charAt(0).toUpperCase() + payment.method.slice(1)}:</div>
                                <div style="font-size: 10px;">${helpers.formatCurrency(payment.amount)}</div>
                            </div>
                            ${payment.reference ? `
                                <div class="d-flex justify-content-between">
                                    <div style="font-size: 10px;">Reference:</div>
                                    <div style="font-size: 10px;">${payment.reference}</div>
                                </div>
                            ` : ''}
                            ${payment.change > 0 ? `
                                <div class="d-flex justify-content-between">
                                    <div style="font-size: 10px;">Change:</div>
                                    <div style="font-size: 10px;">${helpers.formatCurrency(payment.change)}</div>
                                </div>
                            ` : ''}
                        </div>
                    `;
                });

                // Print logic
                const originalContent = document.body.innerHTML;
                const originalTitle = document.title;
                
                document.body.innerHTML = printArea.innerHTML;
                document.title = `Receipt_${orderData.dbData.transactionID}`;
                
                setTimeout(() => {
                    window.print();
                    
                    setTimeout(() => {
                        document.body.innerHTML = originalContent;
                        document.title = originalTitle;
                        
                        // Clear the order and update UI after browser print
                        elements.orderItemsContainer.innerHTML = '';
                        if (elements.customerNameInput) {
                            elements.customerNameInput.value = '';
                        }
                        state.currentDiscountType = null;
                        document.querySelectorAll('.discount-btn').forEach(btn => btn.classList.remove('active'));
                        orderFunctions.updateTotals();
                        
                        // Generate new transaction ID
                        if (elements.transactionIdDisplay) {
                            elements.transactionIdDisplay.textContent = transactionFunctions.generateId();
                        }
                        
                        resolve();
                    }, 500);
                }, 100);
            });
        }
    };

    document.getElementById('verifyAdminBtn').addEventListener('click', voidTransactionFunctions.verifyAdmin);
    document.getElementById('submitVoidBtn').addEventListener('click', voidTransactionFunctions.submitVoid);
    document.getElementById('renewMembership').addEventListener('click', renewMembershipFunctions.showModal);
    document.getElementById('renewRfidInput').addEventListener('input', renewMembershipFunctions.handleRfidInput);
    document.getElementById('confirmRenewBtn').addEventListener('click', renewMembershipFunctions.confirmRenewal);
    document.getElementById('addLoadBtn').addEventListener('click', addLoadFunctions.showModal);
    document.getElementById('confirmAddLoad').addEventListener('click', function() {
        addLoadFunctions.addToOrder();
    });


    const heldOrderTimerFunctions = {
        // Function to start timers for all held orders
        startTimers: function() {
            // Clean up expired orders first
            this.cleanupExpiredOrders();
            
            // Update timers every second
            setInterval(() => {
                this.updateTimers();
            }, 1000);
            
            // Clean up expired orders every 30 seconds
            setInterval(() => {
                this.cleanupExpiredOrders();
            }, 30000);
        },
        
        // Update the displayed timers
        updateTimers: function() {
            const timerElements = document.querySelectorAll('.held-order-timer');
            timerElements.forEach(timerElement => {
                const timeRemaining = timerElement.textContent;
                if (timeRemaining !== 'Expired') {
                    const [minutes, seconds] = timeRemaining.split(':').map(Number);
                    let totalSeconds = minutes * 60 + seconds - 1;
                    
                    if (totalSeconds <= 0) {
                        timerElement.textContent = 'Expired';
                        timerElement.classList.add('text-danger', 'fw-bold');
                        
                        // Disable the load button for expired orders
                        const loadButton = timerElement.closest('tr').querySelector('.load-held-order');
                        if (loadButton) {
                            loadButton.disabled = true;
                            loadButton.classList.remove('btn-primary');
                            loadButton.classList.add('btn-secondary');
                        }
                        
                        // Add expired row styling
                        const row = timerElement.closest('tr');
                        if (row) {
                            row.classList.add('table-danger');
                        }
                        
                    } else {
                        const newMinutes = Math.floor(totalSeconds / 60);
                        const newSeconds = totalSeconds % 60;
                        timerElement.textContent = `${newMinutes.toString().padStart(2, '0')}:${newSeconds.toString().padStart(2, '0')}`;
                        
                        // Change color when less than 5 minutes remaining
                        if (totalSeconds < 300) {
                            timerElement.classList.add('text-warning', 'fw-bold');
                        }
                    }
                }
            });
        },
        
        // Clean up expired orders from the database
        cleanupExpiredOrders: function() {
            fetch('php/cleanupExpiredHeldOrders.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.deleted_count > 0) {
                        console.log(`Cleaned up ${data.deleted_count} expired held orders`);
                        // Reload the held orders table if it's open
                        const holdOrdersModal = document.getElementById('holdOrdersModal');
                        if (holdOrdersModal && holdOrdersModal.classList.contains('show')) {
                            // Check if heldOrderFunctions is available
                            if (typeof heldOrderFunctions !== 'undefined' && heldOrderFunctions.load) {
                                heldOrderFunctions.load();
                            }
                        }
                    }
                })
                .catch(error => console.error('Error cleaning up expired orders:', error));
        }
    };


    // Held Orders Functions
    const heldOrderFunctions = {
        load: async () => {
            try {
                const response = await fetch('php/getHeldOrders.php');
                const data = await response.json();
                const tableBody = document.getElementById('holdOrdersTableBody');
                
                if (!tableBody) {
                    console.error('Hold orders table body not found');
                    return;
                }
                
                tableBody.innerHTML = data.length ? '' : '<tr><td colspan="8" class="text-center">No held orders found</td></tr>';
                
                data.forEach(order => {
                    try {
                        let orderItems = [];
                        if (order.order && order.order !== 'Array') {
                            try {
                                orderItems = JSON.parse(order.order);
                            } catch (e) {
                                console.error('Error parsing order JSON:', e);
                                orderItems = [];
                            }
                        }
                        
                        const orderDate = new Date(`${order.date} ${order.time}`);
                        const row = document.createElement('tr');
                        
                        // Add styling for expired orders
                        if (order.expired) {
                            row.classList.add('table-danger');
                        }
                        
                        row.innerHTML = `
                            <td>${order.transactionID || 'N/A'}</td>
                            <td>${order.customerName || 'Walk-in'}</td>
                            <td>${orderItems.length} items</td>
                            <td>${helpers.formatCurrency(order.total)}</td>
                            <td>${orderDate.toLocaleString()}</td>
                            <td class="held-order-timer ${order.expired ? 'text-danger fw-bold' : (parseInt(order.time_remaining?.split(':')[0]) < 5 ? 'text-warning fw-bold' : '')}">
                                ${order.time_remaining || '00:00'}
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary load-held-order" data-order-id="${order.transact_id}" ${order.expired ? 'disabled' : ''}>
                                    Load
                                </button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    } catch (error) {
                        console.error('Error processing order:', order.transact_id, error);
                    }
                });

                // Add event listeners for load buttons
                document.querySelectorAll('.load-held-order').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const orderId = this.dataset.orderId;
                        if (orderId && typeof heldOrderFunctions.loadSingle === 'function') {
                            heldOrderFunctions.loadSingle(orderId);
                        }
                    });
                });
                
                // Start timers for the displayed orders
                if (typeof heldOrderTimerFunctions.updateTimers === 'function') {
                    heldOrderTimerFunctions.updateTimers();
                }
                
                return data;
            } catch (error) {
                console.error('Error loading held orders:', error);
                const tableBody = document.getElementById('holdOrdersTableBody');
                if (tableBody) {
                    tableBody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error loading held orders</td></tr>';
                }
                throw error;
            }
        },
        
        loadSingle: async (orderId) => {
            try {
                const response = await fetch(`php/getHeldOrder.php?id=${orderId}`);
                const data = await response.json();
                if (!data) throw new Error('Order not found');

                // Clear current order
                elements.orderItemsContainer.innerHTML = '';
                if (elements.customerNameInput) {
                    elements.customerNameInput.value = data.customerName;
                }

                // Store the transaction ID
                document.querySelector('.order-panel').dataset.transaction_Id = data.transact_id;
                if (elements.transactionIdDisplay) {
                    elements.transactionIdDisplay.textContent = data.transactionID || transactionFunctions.displayId();
                }
                if (document.querySelector('.transact_id')) {
                    document.querySelector('.transact_id').value = data.transact_id;
                }

                // Parse the order items
                let orderItems = [];
                if (data.order && data.order !== 'Array') {
                    try {
                        orderItems = JSON.parse(data.order);
                    } catch (e) {
                        console.error('Error parsing order JSON:', e);
                        orderItems = [];
                    }
                }

                // Add each item to the order with proper VAT status
                orderItems.forEach(item => {
                    const quantity = parseInt(item.quantity || item.qty || 1);
                    const price = parseFloat(item.price || 0);
                    const productId = String(item.product_id || '');
                    const sizeId = String(item.size_id || 'na');
                    const sizeName = String(item.size || 'N/A');
                    const productName = String(item.product_name || item.name || 'Unknown Product');
                    const vatable = String(item.vatable || item.vat_status || 'vat');
                    const category = String(item.category || 'Unknown');
                    const sugarLevel = String(item.sugarLevel || '100%'); // Get sugar level from saved order
                    const specialInstructions = String(item.specialInstructions || '');

                    orderFunctions.addItem(
                        productId, 
                        productName, 
                        sizeId, 
                        sizeName, 
                        quantity, 
                        price,
                        category,
                        vatable,
                        sugarLevel, // Pass the saved sugar level
                        specialInstructions
                    );
                });

                // Apply discount if exists
                if (data.discountType && data.discountType !== 'none') {
                    state.currentDiscountType = data.discountType;
                    const discountBtn = document.querySelector(`.discount-btn[data-discount-type="${data.discountType}"]`);
                    if (discountBtn) {
                        discountBtn.classList.add('active');
                    }
                    
                    // Apply discount to items that were originally discounted
                    document.querySelectorAll('.order-item').forEach(row => {
                        // You might want to check if this specific item was discounted in the held order
                        // For now, we'll apply discount to all items like the original behavior
                        row.classList.add('discounted-item');
                    });
                }

                // Update totals to ensure proper VAT calculation
                orderFunctions.updateTotals();
                
                // Close the modal
                const holdOrdersModal = bootstrap.Modal.getInstance(document.getElementById('holdOrdersModal'));
                if (holdOrdersModal) {
                    holdOrdersModal.hide();
                }

                // helpers.showAlert('Success', 'Held order loaded successfully!', 'success');
            } catch (error) {
                console.error('Error loading held order:', error);
                helpers.showAlert('Error', 'Failed to load held order: ' + error.message, 'error');
            }
        },


        hold: async () => {
            if (elements.orderItemsContainer.children.length === 0) {
                helpers.showAlert('Cannot Hold Empty Order', 'Please add items to the order before holding.', 'warning');
                return;
            }

            const result = await helpers.showAlert(
                'Hold Current Order?',
                'This will save the current order to be retrieved later.',
                'question',
                true
            );

            if (!result.isConfirmed) return;

            const orderItems = Array.from(elements.orderItemsContainer.children).map(row => {
                const [productId, sizeId] = row.dataset.itemId.split('_');
                return {
                    product_id: productId,
                    size_id: sizeId,
                    product_name: row.querySelector('.fw-bold').textContent,
                    size: row.querySelector('small').textContent.replace('Size: ', ''),
                    quantity: parseInt(row.querySelector('.item-qty').textContent),
                    price: parseFloat(row.querySelector('.item-price').value),
                    vatable: row.dataset.vatable || 'vat', // ADD THIS LINE
                    category: row.dataset.category || 'Unknown' // ADD THIS LINE
                };
            });

            const customerName = elements.customerNameInput.value || 'Walk-in';
            const subtotal = parseFloat(document.getElementById('orderSubtotal').textContent.replace('₱', '')) || 0;
            const discount = (state.currentDiscountType && state.currentDiscountType !== 'none') ? subtotal * DISCOUNT_RATE : 0;
            const tax = (state.currentDiscountType && state.currentDiscountType !== 'none') ? 0 : (subtotal - discount) * TAX_RATE;
            const total = (subtotal - discount) + tax;
            const transactionID = elements.transactionIdDisplay.textContent;

            try {
                helpers.toggleButtonLoading(elements.holdOrderBtn, true, 'Hold Order');
                
                const response = await fetch('php/holdOrder.php', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        order: orderItems,
                        total: total,
                        customerName: customerName,
                        discountType: state.currentDiscountType || 'none',
                        discountAmount: discount,
                        transactionID: transactionID,
                        employee_id: <?php echo $_SESSION['employee_id']; ?>
                    })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                if (!data.success) {
                    throw new Error(data.message || 'Failed to hold order');
                }

                elements.orderItemsContainer.innerHTML = '';
                elements.customerNameInput.value = '';
                orderFunctions.updateTotals();
                transactionFunctions.displayId();
            } catch (error) {
                console.error('Error:', error);
            } finally {
                helpers.toggleButtonLoading(elements.holdOrderBtn, false);
            }
        }
    };

    // Product Functions
    const productFunctions = {
        handleSizeSelection: (sizeOption) => {
            const card = sizeOption.closest('.product-card');
            card.querySelectorAll('.size-option').forEach(option => {
                option.classList.remove('active');
            });
            sizeOption.classList.add('active');
            
            const price = sizeOption.dataset.price;
            card.querySelector('.current-price').textContent = helpers.formatCurrency(price);
        },

        adjustQuantity: (button, change) => {
            const quantityElement = button.parentElement.querySelector('.quantity');
            const newValue = Math.max(1, parseInt(quantityElement.textContent) + change);
            quantityElement.textContent = newValue;
        },

        confirmAddToOrder: function() {
            const productId = state.currentProduct.dataset.productId;
            const quantity = parseInt(document.getElementById('modalQuantity').value);
            const selectedSize = document.querySelector('.size-option.active');
            const sizeId = selectedSize ? selectedSize.dataset.sizeId : 'na';
            const size = selectedSize ? selectedSize.textContent.trim() : 'N/A';
            const price = selectedSize ? parseFloat(selectedSize.dataset.price) : state.currentProduct.querySelector('.current-price').textContent.replace('₱', '');
            const vatable = state.currentProduct.dataset.vatable === 'Yes' ? 'Yes' : 'No';
            const name = state.currentProduct.querySelector('.product-name').textContent;

            // NEW: AJAX check for ingredient availability
            fetch('php/ajax_handler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=check_can_make&product_id=${productId}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.can_make) {
                    // Proceed to add if available
                    orderFunctions.addItem(productId, name, sizeId, size, quantity, price, vatable);
                    bootstrap.Modal.getInstance(document.getElementById('productOptionsModal')).hide();
                    helpers.cleanupModalBackdrops();
                } else {
                    helpers.showAlert('Insufficient Ingredients', data.message || 'Not enough ingredients to make this product.', 'error');
                }
            })
            .catch(error => {
                console.error('Error checking availability:', error);
                helpers.showAlert('Error', 'Failed to check product availability.', 'error');
            });
        },

        addToCart: (button) => {
            const card = button.closest('.product-card');
            const productId = card.dataset.productId;
            const productName = card.querySelector('.product-name').textContent || card.querySelector('.trimmed-name').textContent;
            const productCategory = card.dataset.category; 
            const productVatable = card.dataset.vatable || 'Yes';
            const activeSizeOption = card.querySelector('.size-option.active');
            
            if (!activeSizeOption) {
                return;
            }
            
            const sizeId = activeSizeOption.dataset.sizeId;
            const sizeName = activeSizeOption.textContent.trim();
            const price = parseFloat(activeSizeOption.dataset.price);
            const quantity = parseInt(card.querySelector('.quantity').textContent);
            
            orderFunctions.addItem(
                productId, 
                productName, 
                sizeId, 
                sizeName, 
                quantity, 
                price, 
                productCategory, 
                productVatable,
                defaultSugarLevel,
                ''
            );
            card.querySelector('.quantity').textContent = '1';
        },
        showOptionsModal: function(button) {
            // Clean up any existing modal instances first
            const existingModal = bootstrap.Modal.getInstance(document.getElementById('productOptionsModal'));
            if (existingModal) {
                existingModal.dispose();
            }
            
            const buttonElement = button instanceof jQuery ? button[0] : button;
            const card = buttonElement.closest('.product-card');
            
            if (!card) {
                console.error('Could not find product card');
                return;
            }
            
            const productStock = parseInt(card.dataset.stock) || 0;
            const productName = card.querySelector('.product-name')?.textContent || 
                            card.querySelector('.trimmed-name')?.textContent;
            
            if (productStock <= 0) {
                helpers.showAlert(
                    'Out of Stock', 
                    `"${productName}" is currently out of stock. Do you want to continue anyway?`,
                    'warning',
                    true, // Show cancel button
                    {
                        confirmButtonText: 'Continue',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33'
                    }
                ).then((result) => {
                    if (result.isConfirmed) {
                        // User chose to continue, proceed with showing the options modal
                        this.proceedWithOptionsModal(card, productName, productStock);
                    }
                    // If cancelled, do nothing (modal won't open)
                });
                return;
            }
             this.proceedWithOptionsModal(card, productName, productStock);
        },
        proceedWithOptionsModal: function(card, productName, productStock) {
            const existingModal = bootstrap.Modal.getInstance(document.getElementById('productOptionsModal'));
            if (existingModal) {
                existingModal.dispose();
            }
            
            const productId = card.dataset.productId;
            const productCategory = card.dataset.category;
            
            if (!productName) {
                console.error('Could not find product name');
                return;
            }

            const sizeOptions = Array.from(card.querySelectorAll('.size-option')).map(option => ({
                id: option.dataset.sizeId,
                name: option.textContent.trim(),
                price: parseFloat(option.dataset.price)
            }));
            
            state.currentProduct = {
                id: productId,
                name: productName,
                category: productCategory
            };
            state.currentProductSizes = sizeOptions;
            
            // Initialize the modal
            const modalElement = document.getElementById('productOptionsModal');
            const modal = new bootstrap.Modal(modalElement);
            
            document.getElementById('modalProductName').textContent = productName;
            
            const modalBody = modalElement.querySelector('.modal-body');
            let stockWarning = modalBody.querySelector('.stock-warning');
            
            if (productStock <= 0) {
                if (!stockWarning) {
                    stockWarning = document.createElement('div');
                    modalBody.insertBefore(stockWarning, modalBody.firstChild);
                }
                stockWarning.style.display = 'block';
            } else if (stockWarning) {
                stockWarning.style.display = 'none';
            }

            const sizeContainer = document.getElementById('modalSizeOptions');
            sizeContainer.innerHTML = '';
            
            sizeOptions.forEach((size, index) => {
                const sizeOption = document.createElement('div');
                sizeOption.className = `size-option ${index === 0 ? 'active' : ''}`;
                sizeOption.dataset.sizeId = size.id;
                sizeOption.dataset.price = size.price;
                sizeOption.innerHTML = `
                    ${size.name}
                    <span class="size-price">${helpers.formatCurrency(size.price)}</span>
                `;
                
                sizeOption.addEventListener('click', () => {
                    sizeContainer.querySelectorAll('.size-option').forEach(opt => opt.classList.remove('active'));
                    sizeOption.classList.add('active');
                    state.currentSelectedSize = size;
                });
                
                sizeContainer.appendChild(sizeOption);
            });
            
            if (sizeOptions.length > 0) {
                state.currentSelectedSize = sizeOptions[0];
            }
            
            document.getElementById('modalQuantity').value = '1';
            document.getElementById('sugar0').checked = true;
            document.getElementById('specialInstructions').value = '';
            
            // Show the modal
            modal.show();
        },

        handleModalQuantityChange: function(change) {
                const quantityInput = document.getElementById('modalQuantity');
                let newValue = parseInt(quantityInput.value) + change;
                newValue = Math.max(1, newValue);
                quantityInput.value = newValue;
            },
        confirmAddToOrder: function() {
            if (!state.currentProduct || !state.currentSelectedSize) return;
            
            const quantity = parseInt(document.getElementById('modalQuantity').value);
            const sugarLevel = document.querySelector('input[name="sugarLevel"]:checked').value;
            const specialInstructions = document.getElementById('specialInstructions').value.trim();
            
            // Get the vatable status from the original product card
            const originalCard = document.querySelector(`.product-card[data-product-id="${state.currentProduct.id}"]`);
            const vatable = originalCard ? originalCard.dataset.vatable : 'vat';
            
            // Create the product name with sugar level and special instructions
            let productName = state.currentProduct.name;
            if (sugarLevel || specialInstructions) {
                productName += ` (${sugarLevel}`;
                if (specialInstructions) {
                    productName += ` - ${specialInstructions}`;
                }
                productName += ')';
            }
            
            // Add the item to the order with all selected options
            orderFunctions.addItem(
                state.currentProduct.id,
                productName,
                state.currentSelectedSize.id,
                state.currentSelectedSize.name,
                quantity,
                state.currentSelectedSize.price,
                state.currentProduct.category,
                vatable, // Pass the vatable status
                sugarLevel, // Pass sugar level
                specialInstructions // Pass special instructions
            );
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('productOptionsModal'));
            if (modal) {
                modal.hide();
                helpers.cleanupModalBackdrops();
            }
        }
        
    };

    // Search Functions
    const searchFunctions = {
    init: function() {
        this.setupEventListeners();
    },
    
    setupEventListeners: function() {
        const self = this;
        
        // Search input event with debouncing
        $('#search').on('input', function() {
            const searchTerm = $(this).val().trim();
            
            // Show/hide clear button
            if (searchTerm.length > 0) {
                $('.search-clear').show();
            } else {
                $('.search-clear').hide();
                self.clearSearchResults();
                return;
            }
            
            // Clear previous timeout
            if (state.searchTimeout) {
                clearTimeout(state.searchTimeout);
            }
            
            // Show loading indicator
            $('.search-loading').show();
            
            // Set new timeout for debouncing
            state.searchTimeout = setTimeout(() => {
                self.performSearch(searchTerm);
            }, 300);
        });
        
        // Clear search button
        $('.search-clear').on('click', function() {
            $('#search').val('').trigger('input');
            $(this).hide();
        });
        
        // Keyboard shortcuts
        $('#search').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('').trigger('input');
                $('.search-clear').hide();
            }
        });
    },
    
    performSearch: function(searchTerm) {
        const self = this;
        
        // Clean up any existing modals before searching
        const existingModal = bootstrap.Modal.getInstance(document.getElementById('productOptionsModal'));
        if (existingModal) {
            existingModal.hide();
            helpers.cleanupModalBackdrops();
        }
        
        $.ajax({
            url: 'searchProducts.php',
            method: 'GET',
            data: { term: searchTerm },
            beforeSend: function() {
                // Show loading in all product grids
                $('.product-grid').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');
            },
            success: function(response) {
                // Update all product grids with search results
                $('.product-grid').html(response);
                
                // Reinitialize event listeners for the loaded products
                initializeProductEventListeners();
                
                // If no results found, show message
                if ($('.product-card').length === 0 && searchTerm.length > 0) {
                    $('.product-grid').html('<div class="col-12 text-center py-5"><h4>No products found matching your search.</h4></div>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Search error:', error);
                $('.product-grid').html('<div class="col-12 text-center py-5"><p class="text-danger">Error loading search results</p></div>');
            },
            complete: function() {
                $('.search-loading').hide();
            }
        });
    },
    
    clearSearchResults: function() {
        const self = this;
        
        // Clean up any existing modals before reloading
        const existingModal = bootstrap.Modal.getInstance(document.getElementById('productOptionsModal'));
        if (existingModal) {
            existingModal.hide();
            helpers.cleanupModalBackdrops();
        }
        
        // Clear all product grids when search is empty
        $('.product-grid').each(function() {
            const $grid = $(this);
            const tabId = $grid.attr('id').replace('products-', '');
            const $activeSubcatBtn = $(`#${tabId} .subcategory-btn.active`);
            
            if ($activeSubcatBtn.length) {
                const subcatId = $activeSubcatBtn.data('subcat-id');
                const categoryId = $activeSubcatBtn.closest('.subcategory-buttons').data('category');
                
                // Show loading indicator
                $grid.html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');
                
                // Reload the original products for this subcategory
                let url;
                if (subcatId === 'all') {
                    url = `php/getAllProducts.php?category_id=${categoryId}`;
                } else {
                    url = `getProduct.php?subcat_id=${subcatId}&distinct=true`;
                }
                
                $.ajax({
                    url: url,
                    method: 'GET',
                    success: function(response) {
                        $grid.html(response);
                        // Reinitialize event listeners for the loaded products
                        initializeProductEventListeners($grid);
                    },
                    error: function() {
                        $grid.html('<p class="text-danger">Error loading products</p>');
                    }
                });
            }
        });
    },
};

// Initialize product event listeners with jQuery
function initializeProductEventListeners(container) {
    // Use event delegation for dynamic content
    $(container || document).on('click', '.size-option', function() {
        const $card = $(this).closest('.product-card');
        $card.find('.size-option').removeClass('active');
        $(this).addClass('active');
        
        const price = $(this).data('price');
        $card.find('.current-price').text(helpers.formatCurrency(price));
    });
    
    $(container || document).on('click', '.decrease, .increase', function() {
        const $quantityElement = $(this).siblings('.quantity');
        const change = $(this).hasClass('decrease') ? -1 : 1;
        const newValue = Math.max(1, parseInt($quantityElement.text()) + change);
        $quantityElement.text(newValue);
    });
    
    // FIX: Change this to use the options modal instead of direct add-to-cart
    $(container || document).on('click', '.add-to-cart', function() {
        productFunctions.showOptionsModal($(this)[0]);
    });
}



    // Subcategory Functions
    const subcategoryFunctions = {
        handle: async (btn) => {
            const subcatId = btn.dataset.subcatId;
            const tabId = btn.closest('.tab-pane').id;
            const categoryId = btn.closest('.subcategory-buttons').dataset.category;
            const productsContainer = document.getElementById(`products-${tabId}`);
            
            if (!subcatId || !productsContainer) return;
            
            btn.closest('.subcategory-buttons').querySelectorAll('.subcategory-btn').forEach(b => {
                b.classList.remove('active');
            });
            btn.classList.add('active');
            
            productsContainer.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';
            
            try {
                let url;
                if (subcatId === 'all') {
                    url = `php/getAllProducts.php?category_id=${categoryId}`;
                } else {
                    url = `getProduct.php?subcat_id=${subcatId}&distinct=true`;
                }
                
                const response = await fetch(url);
                if (!response.ok) throw new Error('Network response was not ok');
                productsContainer.innerHTML = await response.text();
                
                // Reinitialize product event listeners for the newly loaded products
                initializeProductEventListeners(productsContainer);
            } catch (error) {
                console.error('Fetch error:', error);
                productsContainer.innerHTML = '<p class="text-danger">Error loading products</p>';
            }
        }
    };

    // Discount Functions
    const discountFunctions = {
        showSelectionModal: () => {
            const modal = new bootstrap.Modal(document.getElementById('discountSelectionModal'));
            
            // Reset selection
            document.querySelectorAll('.discount-option').forEach(option => {
                option.style.backgroundColor = '';
                option.style.borderColor = '#dee2e6';
            });
            document.getElementById('applySelectedDiscount').style.display = 'none';
            
            modal.show();
        },

        selectDiscount: (element) => {
            // Remove previous selection
            document.querySelectorAll('.discount-option').forEach(option => {
                option.style.backgroundColor = '';
                option.style.borderColor = '#dee2e6';
            });
            
            // Highlight selected discount
            element.style.backgroundColor = '#e3f2fd';
            element.style.borderColor = '#3e2723';
            
            // Store selected discount data
            const discountType = element.dataset.discountType;
            const requiresVerification = element.dataset.requiresVerification === 'true';
            const discountRate = parseFloat(element.dataset.discountRate);
            
            state.selectedDiscount = {
                type: discountType,
                requiresVerification: requiresVerification,
                rate: discountRate
            };
            
            // Show apply button
            document.getElementById('applySelectedDiscount').style.display = 'block';
        },

        applySelected: () => {
            if (!state.selectedDiscount) {
                console.error('No discount selected');
                return;
            }
            
            const discountType = state.selectedDiscount.type;
            const requiresVerification = state.selectedDiscount.requiresVerification;
            
            // console.log('Selected discount:', discountType);
            // console.log('Requires verification:', requiresVerification);
            
            // Close selection modal first
            const selectionModal = bootstrap.Modal.getInstance(document.getElementById('discountSelectionModal'));
            if (selectionModal) {
                selectionModal.hide();
            }
            
            if (requiresVerification) {
                console.log('Showing verification modal for:', discountType);
                // Show verification modal for PWD/Senior using your existing modal
                discountFunctions.showVerificationModal(discountType);
            } else {
                // console.log('Applying discount directly:', discountType);
                // Apply discount directly for other types
                discountFunctions.applyDiscount(discountType);
            }
        },

        showVerificationModal: (discountType) => {
            console.log('Attempting to show verification modal for:', discountType);
            
            // Get the modal element
            const modalElement = document.getElementById('discountVerificationModal');
            if (!modalElement) {
                console.error('Verification modal element not found!');
                return;
            }
            
            // Clean up any existing modal instance
            let verificationModal = bootstrap.Modal.getInstance(modalElement);
            if (verificationModal) {
                verificationModal.dispose();
            }
            
            // Create new modal instance
            verificationModal = new bootstrap.Modal(modalElement);
            
            // Set up modal based on discount type
            document.getElementById('discountTypeInput').value = discountType;
            
            // Set the modal title based on discount type
            let modalTitle = `${discountType.toUpperCase()} Discount Verification`;
            if (discountType.includes('senior')) {
                modalTitle = 'Senior Citizen Discount Verification';
            } else if (discountType.includes('pwd')) {
                modalTitle = 'PWD Discount Verification';
            }
            document.getElementById('discountVerificationModalLabel').textContent = modalTitle;
            
            // Show/hide appropriate fields based on discount type
            const oscaField = document.getElementById('oscaNumberField');
            const bookletField = document.getElementById('bookletNumberField');
            const idNumberInput = document.getElementById('idNumberInput');
            
            if (discountType.includes('senior')) {
                if (oscaField) oscaField.style.display = 'block';
                if (bookletField) bookletField.style.display = 'block';
                if (idNumberInput) idNumberInput.placeholder = 'Senior Citizen ID Number';
            } else {
                if (oscaField) oscaField.style.display = 'none';
                if (bookletField) bookletField.style.display = 'none';
                if (idNumberInput) idNumberInput.placeholder = 'PWD ID Number';
            }
            
            // Clear form
            const verificationForm = document.getElementById('discountVerificationForm');
            if (verificationForm) {
                verificationForm.reset();
            }
            
            // Set up verification button
            const verifyBtn = document.getElementById('verifyDiscountBtn');
            if (verifyBtn) {
                verifyBtn.onclick = () => {
                    discountFunctions.verifyAndApplyDiscount(discountType);
                };
            }
            
            // Show the modal after a brief delay to ensure everything is set up
            setTimeout(() => {
                verificationModal.show();
                console.log('Verification modal should be visible now');
            }, 100);
        },

        verifyAndApplyDiscount: async (discountType) => {
            const customerName = document.getElementById('customerNameInput').value.trim();
            const idNumber = document.getElementById('idNumberInput').value.trim();
            
            if (!customerName || !idNumber) {
                helpers.showAlert('Validation Error', 'Please fill in all required fields', 'error');
                return;
            }
            
            // For senior citizens, require either OSCA ID or booklet number
            let oscaNumber = '';
            let bookletNumber = '';
            
            if (discountType === 'senior' || discountType === 'senior citizen') {
                oscaNumber = document.getElementById('oscaNumberInput').value.trim();
                bookletNumber = document.getElementById('bookletNumberInput').value.trim();
                
                if (!oscaNumber && !bookletNumber) {
                    helpers.showAlert('Validation Error', 'Please provide either OSCA ID or Booklet number', 'error');
                    return;
                }
            }
            
            console.log('Sending verification data:', {
                discountType,
                customerName,
                idNumber,
                oscaNumber,
                bookletNumber
            });
            
            try {
                // Get current transaction ID
                const transactionId = elements.transactionIdDisplay?.textContent || transactionFunctions.generateId();
                
                // Prepare form data
                const formData = new URLSearchParams();
                formData.append('transaction_id', transactionId);
                formData.append('discount_type', discountType);
                formData.append('customer_name', customerName);
                formData.append('id_number', idNumber);
                
                // Only append OSCA and booklet numbers if they exist
                if (oscaNumber) formData.append('osca_number', oscaNumber);
                if (bookletNumber) formData.append('booklet_number', bookletNumber);
                
                console.log('Form data:', formData.toString());
                
                // Save verification data to database
                const verificationResponse = await fetch('php/save_discount_verification.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                });
                
                const verificationData = await verificationResponse.json();
                console.log('Verification response:', verificationData);
                
                if (!verificationData.success) {
                    console.error('Failed to save verification:', verificationData.message);
                    // Continue with discount application even if saving verification fails
                } else {
                    console.log('Verification saved successfully');
                }
                
                // Apply discount
                discountFunctions.applyDiscount(discountType, customerName);
                
                // Update customer name in order panel
                if (elements.customerNameInput) {
                    elements.customerNameInput.value = customerName;
                }
                
                // Close verification modal
                const verificationModal = bootstrap.Modal.getInstance(document.getElementById('discountVerificationModal'));
                if (verificationModal) {
                    verificationModal.hide();
                }
                
            } catch (error) {
                console.error('Error saving verification:', error);
                // Still apply the discount even if verification saving fails
                discountFunctions.applyDiscount(discountType, customerName);
                
                if (elements.customerNameInput) {
                    elements.customerNameInput.value = customerName;
                }
                
                const verificationModal = bootstrap.Modal.getInstance(document.getElementById('discountVerificationModal'));
                if (verificationModal) {
                    verificationModal.hide();
                }
            }
        },


        applyDiscount: (discountType, customerName = '') => {
            // Normalize discount type for consistent comparison
            let normalizedType = discountType.toLowerCase();
            if (normalizedType.includes('senior')) {
                normalizedType = 'senior';
            } else if (normalizedType.includes('pwd')) {
                normalizedType = 'pwd';
            }
            
            state.currentDiscountType = normalizedType;
            
            // Update discount button text and style
            const discountBtn = document.querySelector('.discount-btn[data-discount-type="discount"]');
            if (discountBtn) {
                discountBtn.innerHTML = `<i class="fas fa-tag me-1"></i> ${discountType.toUpperCase()} (${state.selectedDiscount.rate}%)`;
                discountBtn.classList.add('active');
            }
            
            // Force update totals to recalculate with discount
            orderFunctions.updateTotals();
        },

        removeDiscount: () => {
            state.currentDiscountType = null;
            state.selectedDiscount = null;
            
            // Reset discount button
            const discountBtn = document.querySelector('.discount-btn[data-discount-type="discount"]');
            if (discountBtn) {
                discountBtn.innerHTML = `<i class="fas fa-tags me-1"></i> Apply Discount`;
                discountBtn.classList.remove('active');
            }
            
            // Remove discount from all items
            document.querySelectorAll('.order-item').forEach(row => {
                row.classList.remove('discounted-item');
                delete row.dataset.vatExempt;
            });
            
            // Force update totals to remove discount
            orderFunctions.updateTotals();
            
        },

        handleDiscountButton: (button) => {
            const discountType = button.dataset.discountType;
            
            if (discountType === 'discount') {
                if (state.currentDiscountType) {
                    // If discount is already applied, show option to remove
                    helpers.showAlert(
                        'Remove Discount?', 
                        `A ${state.currentDiscountType.toUpperCase()} discount is currently applied. Do you want to remove it?`,
                        'question',
                        true
                    ).then((result) => {
                        if (result.isConfirmed) {
                            discountFunctions.removeDiscount();
                        }
                    });
                } else {
                    // Show discount selection modal
                    discountFunctions.showSelectionModal();
                }
            }
        }
    };

    // Order Type Functions
    const orderTypeFunctions = {
        handle: function() {
            document.querySelectorAll('.order-option-btn').forEach(btn => {
                const isActive = btn === this;
                btn.classList.toggle('selected', isActive);
                btn.style.backgroundColor = isActive ? '#3e2723' : '';
                btn.style.color = isActive ? 'white' : '';
            });
        }
    };

    const cashBalanceFunctions = {
        modal: null,
        
        init: function() {
            this.modal = new bootstrap.Modal(document.getElementById('cashBalanceModal'));
            
            // Event listeners
            document.getElementById('cashBalanceBtn').addEventListener('click', () => {
                this.showModal();
            });
            
            document.getElementById('startShiftBtn').addEventListener('click', () => {
                this.startShift();
            });
            
            document.getElementById('endShiftBtn').addEventListener('click', () => {
                this.endShift();
            });
            
            document.getElementById('closingBalance').addEventListener('input', () => {
                this.calculateDifference();
            });
        },
        
        showModal: async function() {
            try {
                const response = await fetch('php/get_cash_balance.php');
                const data = await response.json();
                
                if (data.success) {
                    this.updateModalDisplay(data);
                } else {
                    this.showAlert(data.message, 'error');
                }
            } catch (error) {
                console.error('Error loading cash balance:', error);
                this.showAlert('Error loading cash balance information', 'error');
            }
            
            this.modal.show();
        },
        
        updateModalDisplay: function(data) {
            const hasOpenShift = data.currentShift !== false;
            
            if (hasOpenShift) {
                // Show closing balance section
                document.getElementById('openingBalanceSection').style.display = 'none';
                document.getElementById('closingBalanceSection').style.display = 'block';
                document.getElementById('currentShiftInfo').style.display = 'block';
                
                // Populate current shift info
                document.getElementById('currentOpeningBalance').textContent = 
                    helpers.formatCurrency(data.currentShift.opening_balance);
                document.getElementById('displayOpeningBalance').textContent = 
                    helpers.formatCurrency(data.currentShift.opening_balance);
                document.getElementById('totalCashSales').textContent = 
                    helpers.formatCurrency(data.cashSales);
                document.getElementById('shiftStartTime').textContent = 
                    new Date(data.currentShift.shift_start).toLocaleString();
                
                // Calculate expected cash
                const expectedCash = parseFloat(data.currentShift.opening_balance) + parseFloat(data.cashSales);
                document.getElementById('expectedCash').textContent = helpers.formatCurrency(expectedCash);
                
                // Reset closing balance input
                document.getElementById('closingBalance').value = '';
                this.calculateDifference();
                
            } else {
                // Show opening balance section
                document.getElementById('openingBalanceSection').style.display = 'block';
                document.getElementById('closingBalanceSection').style.display = 'none';
                document.getElementById('currentShiftInfo').style.display = 'none';
                
                // Reset opening balance input
                document.getElementById('openingBalance').value = '';
            }
            
            this.hideAlert();
        },
        
        calculateDifference: function() {
            const expectedCash = parseFloat(document.getElementById('expectedCash').textContent.replace(/[^0-9.-]/g, '')) || 0;
            const closingBalance = parseFloat(document.getElementById('closingBalance').value) || 0;
            const difference = closingBalance - expectedCash;
            
            const differenceElement = document.getElementById('cashDifference');
            differenceElement.textContent = helpers.formatCurrency(Math.abs(difference));
            
            if (difference > 0) {
                differenceElement.style.color = '#28a745'; // Green for over
                differenceElement.innerHTML = helpers.formatCurrency(Math.abs(difference)) + ' <small>(Over)</small>';
            } else if (difference < 0) {
                differenceElement.style.color = '#dc3545'; // Red for short
                differenceElement.innerHTML = helpers.formatCurrency(Math.abs(difference)) + ' <small>(Short)</small>';
            } else {
                differenceElement.style.color = '#6c757d'; // Gray for exact
                differenceElement.innerHTML = helpers.formatCurrency(Math.abs(difference)) + ' <small>(Exact)</small>';
            }
        },
        
        startShift: async function() {
            const openingBalance = parseFloat(document.getElementById('openingBalance').value);
            
            if (isNaN(openingBalance) || openingBalance < 0) {
                this.showAlert('Please enter a valid opening balance', 'error');
                return;
            }
            
            try {
                const response = await fetch('php/start_shift.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ opening_balance: openingBalance })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showAlert('Shift started successfully!', 'success');
                    setTimeout(() => {
                        this.modal.hide();
                        // Refresh the modal to show closing balance section
                        this.showModal();
                    }, 1500);
                } else {
                    this.showAlert(data.message, 'error');
                }
            } catch (error) {
                console.error('Error starting shift:', error);
                this.showAlert('Error starting shift', 'error');
            }
        },
        
        endShift: async function() {
            const closingBalance = parseFloat(document.getElementById('closingBalance').value);
            
            if (isNaN(closingBalance) || closingBalance < 0) {
                this.showAlert('Please enter a valid closing balance', 'error');
                return;
            }
            
            // Confirm ending shift
            const result = await helpers.showAlert(
                'End Shift?',
                'Are you sure you want to end your shift? This action cannot be undone.',
                'warning',
                true
            );
            
            if (!result.isConfirmed) return;
            
            try {
                const response = await fetch('php/end_shift.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ closing_balance: closingBalance })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showAlert('Shift ended successfully!', 'success');
                    setTimeout(() => {
                        this.modal.hide();
                    }, 1500);
                } else {
                    this.showAlert(data.message, 'error');
                }
            } catch (error) {
                console.error('Error ending shift:', error);
                this.showAlert('Error ending shift', 'error');
            }
        },
        
        showAlert: function(message, type) {
            const alertElement = document.getElementById('cashBalanceAlert');
            alertElement.innerHTML = `
                <div class="alert bg-${type === 'error' ? 'danger' : 'success'} alert-dismissible fade show" role="alert" style="color: #fff;">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            alertElement.style.display = 'block';
        },
        
        hideAlert: function() {
            document.getElementById('cashBalanceAlert').style.display = 'none';
        }
    };


    // Initialize the application
    function init() {
        document.getElementById('addLoadBtn').addEventListener('click', addLoadFunctions.showModal);
        elements.voidOrderBtn.addEventListener('click', voidTransactionFunctions.showPasswordModal);
        // Update current date
        const updateCurrentDateTime = () => {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: 'numeric',
                minute: 'numeric',
                hour12: true
            };
            document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', options);
        };
        updateCurrentDateTime();
        setInterval(updateCurrentDateTime, 60000);

        document.getElementById('addMemberModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('addMemberForm').reset();
        });


        // Generate and display transaction ID
        transactionFunctions.displayId();
        cashBalanceFunctions.init();

        document.addEventListener('click', e => {
            if (e.target.classList.contains('add-to-cart')) {
                productFunctions.showOptionsModal(e.target);
            }
        });
        
        // Add modal quantity controls
        document.getElementById('increaseQty').addEventListener('click', () => productFunctions.handleModalQuantityChange(1));
        document.getElementById('decreaseQty').addEventListener('click', () => productFunctions.handleModalQuantityChange(-1));
        
        // Add confirm button handler
        document.getElementById('confirmAddToOrder').addEventListener('click', productFunctions.confirmAddToOrder);

        const productOptionsModal = document.getElementById('productOptionsModal');
        if (productOptionsModal) {
            // Clean up backdrop when modal is hidden
            productOptionsModal.addEventListener('hidden.bs.modal', function() {
                helpers.cleanupModalBackdrops();
            });
            
            // Add event listener for the Cancel button
            const cancelBtn = productOptionsModal.querySelector('.btn-secondary');
            if (cancelBtn) {
                cancelBtn.addEventListener('click', function() {
                    const modal = bootstrap.Modal.getInstance(productOptionsModal);
                    if (modal) {
                        modal.hide();
                        setTimeout(helpers.cleanupModalBackdrops, 150);
                    }
                });
            }
        }

        // Add RFID validation for Add Member modal
        const rfidInput = document.getElementById('rfid_code');
        if (rfidInput) {
            let rfidTimeout;
            rfidInput.addEventListener('input', function() {
                clearTimeout(rfidTimeout);
                const rfid = this.value.trim();
                
                // Clear previous validation states
                this.classList.remove('is-valid', 'is-invalid');
                const feedbackElement = this.closest('.form-group').querySelector('.rfid-feedback');
                if (feedbackElement) feedbackElement.innerHTML = '';
                
                if (rfid.length < 3) {
                    // Clear feedback if input is too short
                    return;
                }
                
                // Only check when we have sufficient length (at least 10 characters for meaningful check)
                if (rfid.length >= 10) {
                    rfidTimeout = setTimeout(() => {
                        fetch('php/check_rfid.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: `rfid_number=${encodeURIComponent(rfid)}&checkType=rfid`
                        })
                        .then(response => response.json())
                        .then(data => {
                            const rfidGroup = this.closest('.form-group');
                            let feedbackElement = rfidGroup.querySelector('.rfid-feedback');
                            
                            if (!feedbackElement) {
                                feedbackElement = document.createElement('div');
                                feedbackElement.className = 'rfid-feedback mt-1 small';
                                rfidGroup.appendChild(feedbackElement);
                            }
                            
                            if (!data.available) {
                                feedbackElement.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> RFID already registered to another member</span>';
                                this.classList.add('is-invalid');
                                this.classList.remove('is-valid');
                            } else {
                                feedbackElement.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> RFID available</span>';
                                this.classList.remove('is-invalid');
                                this.classList.add('is-valid');
                            }
                        })
                        .catch(error => {
                            console.error('RFID check error:', error);
                            // Don't set invalid state on error - let backend handle it
                            this.classList.remove('is-invalid', 'is-valid');
                        });
                    }, 500);
                }
            });
        }


        // Set up event listeners
        function setupEventListeners() {

            document.getElementById('amountReceived')?.addEventListener('input', paymentFunctions.calculateChange);
            document.getElementById('gcashAmount')?.addEventListener('input', paymentFunctions.calculateChange);
            document.getElementById('membershipAmount')?.addEventListener('input', paymentFunctions.calculateChange);

            // Add these event listeners to your setupEventListeners function
            document.getElementById('transactionSearchInput').addEventListener('input', 
                voidTransactionFunctions.searchTransactions);

            document.getElementById('refreshTransactionsBtn').addEventListener('click', () => {
                document.getElementById('transactionSearchInput').value = '';
                voidTransactionFunctions.loadTransactions();
            });

            // Add debounced search
            let searchTimeout;
            document.getElementById('transactionSearchInput').addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    voidTransactionFunctions.searchTransactions();
                }, 3000);
            });


            document.getElementById('amountReceived')?.addEventListener('input', () => {
                paymentFunctions.updatePaymentSummary();
                paymentFunctions.updatePaymentFields(); // Update membership amount if needed
            });

            document.getElementById('gcashAmount')?.addEventListener('input', () => {
                paymentFunctions.updatePaymentSummary();
                paymentFunctions.updatePaymentFields(); // Update membership amount if needed
            });

            document.getElementById('membershipAmount')?.addEventListener('input', function() {
                updateMemberBalanceDisplay();
                paymentFunctions.updatePaymentSummary();
            });


            // Discount buttons
            document.querySelectorAll('.discount-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    discountFunctions.handleDiscountButton(this);
                });
            });
            
            // Discount selection modal events
            document.addEventListener('click', function(e) {
                if (e.target.closest('.discount-option')) {
                    const discountOption = e.target.closest('.discount-option');
                    discountFunctions.selectDiscount(discountOption);
                }
            });

            document.getElementById('applySelectedDiscount').addEventListener('click', function() {
                discountFunctions.applySelected();
            });

            // Order type selection
            document.querySelectorAll('.order-option-btn').forEach(btn => {
                btn.addEventListener('click', orderTypeFunctions.handle);
            });
            
            // Product interactions
            elements.orderItemsContainer.addEventListener('click', (e) => {
                if (e.target.classList.contains('decrease-qty') || e.target.closest('.decrease-qty')) {
                    const button = e.target.classList.contains('decrease-qty') ? e.target : e.target.closest('.decrease-qty');
                    orderFunctions.handleQuantityChange(button, -1);
                }
                if (e.target.classList.contains('increase-qty') || e.target.closest('.increase-qty')) {
                    const button = e.target.classList.contains('increase-qty') ? e.target : e.target.closest('.increase-qty');
                    orderFunctions.handleQuantityChange(button, 1);
                }
            });
            
            // Order management
            elements.orderItemsContainer.addEventListener('click', orderFunctions.handleItemAction);
            elements.completeOrderBtn.addEventListener('click', paymentFunctions.showModal);
            elements.holdOrderBtn.addEventListener('click', heldOrderFunctions.hold);
            elements.voidOrderBtn.addEventListener('click', orderFunctions.void);
            
            // Payment handling
            document.querySelectorAll('.payment-option').forEach(btn => {
                btn.addEventListener('click', paymentFunctions.selectMethod);
            });
            elements.amountReceivedInput.addEventListener('input', paymentFunctions.calculateChange);
            elements.confirmPaymentBtn.addEventListener('click', paymentFunctions.confirm);
            
            // Held orders
            elements.showHeldOrdersBtn.addEventListener('click', async () => {
                try {
                    const heldOrders = await heldOrderFunctions.load();
                    
                    if (heldOrders.length === 0) {
                        helpers.showAlert(
                            'No Held Orders', 
                            'There are currently no orders on hold.', 
                            'info',
                            false,
                            {
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#3E2723'
                            }
                        );
                        return;
                    }

                    // Initialize DataTable after loading data
                    if ($.fn.DataTable.isDataTable('#heldOrdersTable')) {
                        $('#heldOrdersTable').DataTable().destroy();
                    }
                    
                    $('#heldOrdersTable').DataTable({
                        "pageLength": 5,
                        "lengthMenu": [5, 10, 25, 50],
                        "order": [[4, 'desc']], // Sort by date descending
                        "columnDefs": [
                            { "orderable": false, "targets": [5] } // Make action column not sortable
                        ]
                    });
                    
                    elements.holdOrdersModal.show();
                } catch (error) {
                    console.error('Error:', error);
                }
            });

            // Membership
            membership.btn.addEventListener('click', membershipFunctions.showModal);
            membership.rfidInput.addEventListener('input', membershipFunctions.handleRfidInput);
            membership.applyBtn.addEventListener('click', membershipFunctions.apply);
            
            elements.orderItemsContainer.addEventListener('change', (e) => {
                if (e.target.classList.contains('discount-item-checkbox')) {
                    const row = e.target.closest('.order-item');
                    if (e.target.checked && state.currentDiscountType) {
                        row.classList.add('discounted-item');
                    } else {
                        row.classList.remove('discounted-item');
                    }
                    orderFunctions.updateTotals();
                }
            });
        }
        initializeProductEventListeners();
        setupEventListeners();
        searchFunctions.init();
        if (typeof heldOrderTimerFunctions !== 'undefined' && heldOrderTimerFunctions.startTimers) {
            heldOrderTimerFunctions.startTimers();
        }
    }
    init();
});
</script>

<!-- footer -->
<?php include "includes/footer.php"; ?>
<!-- end footer -->
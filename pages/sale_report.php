<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))){
        header("location:login");
    }
require_once "php/db.php";
require_once "php/function.php";

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage");
}

// Get transaction data
$transactions = saleReport();

// Build filter conditions
$filterConditions = [];
$filterParams = [];

// Date From filter
if (!empty($_GET['dateFrom'])) {
    $filterConditions[] = "DATE(date) >= ?";
    $filterParams[] = $_GET['dateFrom'];
}

// Date To filter
if (!empty($_GET['dateTo'])) {
    $filterConditions[] = "DATE(date) <= ?";
    $filterParams[] = $_GET['dateTo'];
}

// Payment Method filter
if (!empty($_GET['paymentMethod'])) {
    $filterConditions[] = "paymentMethod = ?";
    $filterParams[] = $_GET['paymentMethod'];
}

// Status filter
if (isset($_GET['status']) && $_GET['status'] !== '') {
    $filterConditions[] = "status = ?";
    $filterParams[] = $_GET['status'];
}

// Build the query
$query = "SELECT * FROM vwtransaction WHERE status = 0";
if (!empty($filterConditions)) {
    $query .= " AND " . implode(" AND ", $filterConditions);
}
$query .= " ORDER BY transact_id DESC";

try {
    $result = $conn->prepare($query);
    $result->execute($filterParams);
    $transactions = $result;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    // Fallback to original function if error
    $transactions = saleReport();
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
    
    /* Status colors */
    .badge-success {
        background-color: #28a745;
    }
    .badge-warning {
        background-color: #ffc107;
    }
    .badge-danger {
        background-color: #dc3545;
    }
    
    /* Payment method badges */
    .badge-primary {
        background-color: #007bff;
    }
    .badge-info {
        background-color: #17a2b8;
    }
    .filter-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.5rem;
    border: 1px solid #e9ecef;
}

.filter-section .form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 0.5rem;
}

.filter-section .form-control,
.filter-section .form-select {
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
}

.filter-section .btn {
    border-radius: 0.375rem;
}
#datatablesSimple td:nth-child(8){
    text-align: right !important;
}

/* Tendered column */
#datatablesSimple td:nth-child(9) {
    text-align: right !important;
}

/* Change column */
#datatablesSimple td:nth-child(10) {
    text-align: right !important;
}

/* Items Table column alignment */
#modalItemsTable td:nth-child(4) { /* Price column */
    text-align: right !important;
}

#modalItemsTable td:nth-child(5) { /* Total column */
    text-align: right !important;
}

#modalItemsTable td:nth-child(6) { /* Discount column */
    text-align: right !important;
}

/* Also align the footer amounts */
#modalItemsTable tfoot td:nth-child(2),
#modalItemsTable tfoot td:nth-child(3),
#modalItemsTable tfoot td:nth-child(4) {
    text-align: right !important;
}

/* Modal enhancements */
#transactionDetailsModal .modal-header {
    background: linear-gradient(135deg, #3db1b0, #2a8a89);
}

#transactionDetailsModal .nav-tabs .nav-link {
    color: #495057;
    font-weight: 500;
}



#transactionDetailsModal .table th {
    background-color: #f8f9fa;
    font-weight: 600;
}


/* Print button styling */
#printReceiptBtn {
    background-color: #28a745;
    border-color: #28a745;
    padding: 8px 20px;
    font-weight: 500;
}

#printReceiptBtn:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

/* Badge styling */
.badge-success {
    background-color: #28a745;
}

.badge-warning {
    background-color: #ffc107;
    color: #212529;
}

.badge-danger {
    background-color: #dc3545;
}

#modalPaymentsTable td:nth-child(3) { /* Amount column */
    text-align: right !important;
}

#modalPaymentsTable td:nth-child(4) { /* Change column */
    text-align: right !important;
}

/* Also align the footer amounts in payment table */
#modalPaymentsTable tfoot td:nth-child(2),
#modalPaymentsTable tfoot td:nth-child(4) {
    text-align: right !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    #transactionDetailsModal .modal-dialog {
        margin: 10px;
    }
    
    #transactionDetailsModal .transaction-info {
        font-size: 0.9rem;
    }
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
                <h5 class="mb-3">Transaction History</h5>
                 
                <div class="card mb-4 p-3">
                    <div class=" m-4 ">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Date From</label>
                                <input type="date" class="form-control" name="dateFrom" value="<?= $_GET['dateFrom'] ?? '' ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date To</label>
                                <input type="date" class="form-control" name="dateTo" value="<?= $_GET['dateTo'] ?? '' ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Payment Method</label>
                                <select class="form-select" name="paymentMethod">
                                    <option value="">All Methods</option>
                                    <option value="cash" <?= (isset($_GET['paymentMethod']) && $_GET['paymentMethod'] == 'cash') ? 'selected' : '' ?>>Cash</option>
                                    <option value="gcash" <?= (isset($_GET['paymentMethod']) && $_GET['paymentMethod'] == 'gcash') ? 'selected' : '' ?>>GCash</option>
                                    <option value="membership" <?= (isset($_GET['paymentMethod']) && $_GET['paymentMethod'] == 'membership') ? 'selected' : '' ?>>Membership</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="">All Statuses</option>
                                    <option value="0" <?= (isset($_GET['status']) && $_GET['status'] == '0') ? 'selected' : '' ?>>Completed</option>
                                    <option value="1" <?= (isset($_GET['status']) && $_GET['status'] == '1') ? 'selected' : '' ?>>Pending</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2 mb-0" style="padding: 11px 20px;">Apply</button>
                                <a href="sale_report.php" class="btn btn-outline-secondary mb-0">Clear</a>
                            </div>
                        </form>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                                <thead class="small text-uppercase text-muted bg-light">
                                    <tr>
                                        <th class="ps-4">Transaction #</th>
                                        <th>Date and Time</th>
                                        <th >User</th>
                                        <th>Customer</th>
                                        <th>Payment Method</th>
                                        <th>Reference</th>
                                        <th>Order Type</th>
                                        <th>₱ Amount</th>
                                        <th>₱ Tendered</th>
                                        <th>₱ Change</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $transactions->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr class="border-top">
                                            <td class="ps-4">
                                                <p class="text-dark"><?= htmlspecialchars($row['transactionID'] ?? 'N/A') ?></p>
                                                
                                            </td>
                                            <td>
                                                <p class="text-dark">
                                                    <?= htmlspecialchars($row['date']) ?>
                                                    <br>
                                                    <?= htmlspecialchars($row['time']) ?>
                                                </p>
                                                
                                            </td>
                                            <td>
                                                <p class="text-dark"><?= htmlspecialchars($row['employee'] ?? 'N/A') ?></p>
                                                
                                            </td>
                                            <td>
                                                <p class="text-dark"><?= htmlspecialchars($row['customerName'] ?? 'Walk-in') ?></p>
                                                
                                            </td>
                                            <td>
                                                <span class="badge" style="color:rgb(37, 37, 37); font-weight: 500; font-size: 13px;"> 
                                                    <?= ucfirst(htmlspecialchars($row['paymentMethod'] ?? 'N/A')) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <p class="text-dark"><?= htmlspecialchars($row['reference'] ?? 'N/A') ?></p>
                                                
                                            </td>
                                            <td>
                                                <p class="text-dark"><?= ucfirst(htmlspecialchars($row['orderType'] ?? 'N/A')) ?></p>
                                                
                                            </td>
                                            <td><p class="text-dark"><?= number_format($row['total'], 2) ?></p></td>
                                            <td><p class="text-dark"><?= number_format($row['amountReceived'], 2) ?></p></td>
                                            <td><p class="text-dark"><?= number_format($row['change'], 2) ?></p></td>
                                            <td>
                                                <span class="badge 
                                                    <?= $row['status'] == 0 ? 'badge-success' : 
                                                        ($row['status'] == 1 ? 'badge-warning' : 'badge-danger') ?>">
                                                    <?= $row['status'] == 0 ? 'Completed' : 
                                                        ($row['status'] == 1 ? 'On Hold' : 'Cancelled') ?>
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <button class="btn btn-sm btn-outline-primary view-details" 
                                                        data-transaction-id="<?= $row['transact_id'] ?>"
                                                        data-transactionID="<?= $row['transactionID'] ?>"
                                                        data-transaction-data='<?=json_encode($row) ?>'>
                                                    <i class="fas fa-eye"></i> View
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
                
<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionDetailsModal" tabindex="-1" aria-labelledby="transactionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="transactionDetailsModalLabel">Transaction Details</h5>
            </div>
            <div class="modal-body">
                <!-- Status and Header Info -->
                <div class="transaction-info">
                    <div class="row">
                        <div class="col col-lg-6">
                            <p class="mb-1"><strong>Transaction id:</strong> <span id="modalTransactionId"></span></p>
                            <p class="mb-1"><strong>User:</strong> <span id="modalEmployee"></span></p>
                        </div>
                        <div class="col col-lg-6">
                            <p class="mb-1"><strong>Reference:</strong> <span id="modalReference"></span></p>
                            <p class="mb-0"><strong>Transaction Date:</strong> <span id="modalFullDate"></span></p>
                            <p class="text-muted" id="modalProcessDate"></p>
                        </div>
                    </div>
                </div>

                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs mb-3" id="transactionTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link m-0 active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">
                            Details
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link m-0" id="items-tab" data-bs-toggle="tab" data-bs-target="#items" type="button" role="tab" aria-controls="items" aria-selected="true">
                            Items
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link m-0" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments" type="button" role="tab" aria-controls="payments" aria-selected="false">
                            Payments
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link m-0" id="options-tab" data-bs-toggle="tab" data-bs-target="#options" type="button" role="tab" aria-controls="options" aria-selected="false">
                            Options
                        </button>
                    </li>
                </ul>

                <!-- Tabs Content -->
                <div class="tab-content" id="transactionTabsContent">
                    <!-- Details Tab -->
                    <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Transaction Information</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Order Type:</strong> <span id="modalOrderType"></span></li>
                                    <li><strong>Customer:</strong> <span id="modalCustomer"></span></li>
                                    <li><strong>Status:</strong> <span id="modalStatus"></span></li>
                                    <li><strong>Payment Method:</strong> <span id="modalPaymentMethod"></span></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Additional Information</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Date:</strong> <span id="modalDate"></span></li>
                                    <li><strong>Time:</strong> <span id="modalTime"></span></li>
                                    <li><strong>Discount Type:</strong> <span id="modalDiscountType">None</span></li>
                                    <li><strong>Discount Amount:</strong> ₱<span id="modalDiscountAmount">0.00</span></li>
                                    <li><strong>VAT Amount (12%):</strong> ₱<span id="modalVatAmount">0.00</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Items Tab -->
                    <div class="tab-pane fade" id="items" role="tabpanel" aria-labelledby="items-tab">
                        <div class="table-responsive">
                            <table id="modalItemsTable" class="table table-hover align-middle mb-0">
                                <thead class="small text-uppercase text-muted bg-light">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>Size</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th>Discount</th>
                                    </tr>
                                </thead>
                                <tbody id="modalOrderItems">
                                    <!-- Order items will be inserted here by JavaScript -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                        <td colspan="4"><strong>₱<span id="modalSubtotal">0.00</span></strong></td>
                                    </tr>
                                    <tr id="discountRow" style="display: none;">
                                        <td colspan="3" class="text-end"><strong>Discount:</strong></td>
                                        <td colspan="4"><strong>-₱<span id="modalDiscount">0.00</span></strong></td>
                                    </tr>
                                    <tr id="vatRow">
                                        <td colspan="3" class="text-end"><strong>VAT (12%):</strong></td>
                                        <td colspan="4"><strong>₱<span id="modalVat">0.00</span></strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                        <td colspan="4"><strong>₱<span id="modalTotal">0.00</span></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Payments Tab -->
                    <div class="tab-pane fade" id="payments" role="tabpanel" aria-labelledby="payments-tab">
                        <div class="table-responsive">
                            <table id="modalPaymentsTable" class="table table-hover align-middle mb-0">
                                <thead class="small text-uppercase text-muted bg-light">
                                    <tr>
                                        <th class="ps-4">Payment Method</th>
                                        <th>Reference</th>
                                        <th>Amount</th>
                                        <th>Change</th>
                                    </tr>
                                </thead>
                                <tbody id="modalPaymentDetails">
                                    <!-- Payment details will be inserted here by JavaScript -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="text-end"><strong>Total Received:</strong></td>
                                        <td><strong>₱<span id="modalAmountReceived">0.00</span></strong></td>
                                        <td class="text-end"><strong>Total Change:</strong></td>
                                        <td><strong>₱<span id="modalTotalChange">0.00</span></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Options Tab -->
                    <div class="tab-pane fade" id="options" role="tabpanel" aria-labelledby="options-tab">
                        <button class="btn btn-success" id="printReceiptBtn">
                            <i class="fas fa-print"></i> Print Receipt
                        </button>
                        
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - initializing transaction history page');
    
    const helpers = {
        showAlert: (title, text, icon) => {
            return Swal.fire({
                title,
                text,
                icon,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        },
        
        formatCurrency: (amount) => {
            if (isNaN(amount)) return '₱0.00';
            return '₱' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
    };

    // Handle view details button clicks using event delegation
    document.addEventListener('click', function(event) {
        if (event.target.closest('.view-details')) {
            event.preventDefault();
            const button = event.target.closest('.view-details');
            console.log('View button clicked - transaction ID:', button.getAttribute('data-transaction-id'));
            
            const transactionId = button.getAttribute('data-transaction-id');
            const transactionData = button.getAttribute('data-transaction-data');
            
            if (!transactionId) {
                console.error('No transaction ID found');
                alert('Error: No transaction ID found');
                return;
            }
            
            try {
                // Parse the transaction data
                const parsedData = transactionData ? JSON.parse(transactionData) : {};
                console.log('Transaction data parsed successfully');
                
                // Populate modal with basic data
                populateTransactionModal(parsedData, transactionId);
                
                // Show the modal
                const modalElement = document.getElementById('transactionDetailsModal');
                if (modalElement) {
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                    console.log('Modal shown successfully');
                } else {
                    console.error('Modal element not found');
                }
                
            } catch (error) {
                console.error('Error:', error);
                alert('Error loading transaction data: ' + error.message);
            }
        }
    });

    // Print receipt functionality
    const printBtn = document.getElementById('printReceiptBtn');
    if (printBtn) {
        printBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Print receipt button clicked');
            
            // Get the transaction data from the modal
            const transactionId = document.getElementById('modalTransactionId').textContent;
            
            if (!transactionId || transactionId === 'N/A') {
                helpers.showAlert('Error', 'Cannot print receipt: Invalid transaction ID', 'error');
                return;
            }
            
            printReceipt(transactionId);
        });
    }

    function populateTransactionModal(transactionData, transactionId) {
        console.log('Populating modal for transaction:', transactionId);
        
        // Basic information
        setElementText('modalTransactionId', transactionData.transactionID || 'N/A');
        setElementText('modalEmployee', transactionData.employee || 'N/A');
        setElementText('modalReference', transactionData.reference || 'N/A');
        setElementText('modalOrderType', transactionData.orderType || 'N/A');
        setElementText('modalCustomer', transactionData.customerName || 'Walk-in');
        setElementText('modalPaymentMethod', transactionData.paymentMethod || 'N/A');
        setElementText('modalDate', transactionData.date || 'N/A');
        setElementText('modalTime', transactionData.time || 'N/A');
        setElementText('modalDiscountType', transactionData.discountType || 'None');
        setElementText('modalDiscountAmount', transactionData.discountAmount ? parseFloat(transactionData.discountAmount).toFixed(2) : '0.00');
        
        // Combined date fields
        setElementText('modalFullDate', `${transactionData.date || ''} ${transactionData.time || ''}`.trim());
        setElementText('modalProcessDate', `Process DT: ${transactionData.date || ''} ${transactionData.time || ''}`.trim());
        
        // Status
        const statusElement = document.getElementById('modalStatus');
        if (statusElement) {
            statusElement.innerHTML = '';
            const statusBadge = document.createElement('span');
            statusBadge.className = transactionData.status == 0 ? 'badge bg-success' : 
                                   (transactionData.status == 1 ? 'badge bg-warning' : 'badge bg-danger');
            statusBadge.textContent = transactionData.status == 0 ? 'Completed' : 
                                    (transactionData.status == 1 ? 'On Hold' : 'Cancelled');
            statusElement.appendChild(statusBadge);
        }
        
        // Show loading state
        showLoadingState();
        
        // Fetch detailed data
        fetchTransactionDetails(transactionId);
    }

    function setElementText(elementId, text) {
        const element = document.getElementById(elementId);
        if (element) {
            element.textContent = text;
        } else {
            console.warn('Element not found:', elementId);
        }
    }

    function showLoadingState() {
        const orderItemsBody = document.getElementById('modalOrderItems');
        if (orderItemsBody) {
            orderItemsBody.innerHTML = '<tr><td colspan="7" class="text-center">Loading items...</td></tr>';
        }
        
        const paymentDetailsBody = document.getElementById('modalPaymentDetails');
        if (paymentDetailsBody) {
            paymentDetailsBody.innerHTML = '<tr><td colspan="4" class="text-center">Loading payment details...</td></tr>';
        }

        setElementHTML('modalPaymentDetails', '<tr><td colspan="4" class="text-center">Loading payment details...</td></tr>');
        
        // Reset totals
        setElementText('modalSubtotal', '0.00');
        setElementText('modalTotal', '0.00');
        setElementText('modalAmountReceived', '0.00');
        setElementText('modalTotalChange', '0.00');
        setElementText('modalVatAmount', '0.00');
        setElementText('modalVat', '0.00');
        
        // Destroy any existing DataTable
        if (window.itemsDataTable) {
        window.itemsDataTable.destroy();
        window.itemsDataTable = null;
        }
        if (window.paymentsDataTable) {
            window.paymentsDataTable.destroy();
            window.paymentsDataTable = null;
        }
    }

    function setElementHTML(elementId, html) {
        const element = document.getElementById(elementId);
        if (element) {
            element.innerHTML = html;
        }
    }

    function formatNumberWithCommas(number) {
        if (typeof number === 'string') {
            number = parseFloat(number);
        }
        
        if (isNaN(number)) return '0.00';
        
        // Format with commas for thousands and fixed 2 decimal places
        return number.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }

    function fetchTransactionDetails(transactionId) {
        console.log('Fetching details for transaction ID:', transactionId);

        if (!transactionId || transactionId <= 0) {
            console.error('Invalid transaction ID:', transactionId);
            showErrorState('Invalid transaction ID');
            return;
        }

        // Use transact_id as parameter name
        const url = `php/get_transaction_details?transact_id=${transactionId}`;
        console.log('Fetching from URL:', url);

        fetch(url)
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Received detailed data:', data);
                if (data.success) {
                    populateDetailedData(data);
                } else {
                    throw new Error(data.message || 'Failed to fetch transaction details');
                }
            })
            .catch(error => {
                console.error('Error fetching details:', error);
                showErrorState(error.message);
            });
    }

    function populateDetailedData(data) {
        const transaction = data.transaction || {};
        const orderItems = data.orderItems || [];
        const paymentDetails = data.paymentDetails || [];
        const totalVatFromItems = data.totalVatFromItems || 0;

        console.log('Order items with VAT:', orderItems);
        console.log('Total VAT from items:', totalVatFromItems);

        // Clear the table body
        const orderItemsBody = document.getElementById('modalOrderItems');
        if (orderItemsBody) {
            orderItemsBody.innerHTML = '';

            if (orderItems.length === 0) {
                orderItemsBody.innerHTML = '<tr><td colspan="7" class="text-center">No items found</td></tr>';
            } else {
                let itemsHTML = '';
                orderItems.forEach(item => {
                    const discountInfo = item.discounted ? '<span class="badge bg-success">Discounted</span>' : '';
                    const discountAmount = item.discount_amount || 0;
                    const itemTotal = (item.price || 0) * (item.quantity || 1);
                    const vatExempt = item.vat_exempt ? '<span class="badge bg-info">VAT EXEMPT</span>' : '';
                    const itemVat = item.vat || 0;
                    
                    // Show VAT amount per item if available
                    const vatInfo = itemVat > 0 ? `<div style="font-size: 11px; color: #666;">VAT: ₱${formatNumberWithCommas(itemVat.toFixed(2))}</div>` : '';
                    
                    itemsHTML += `
                        <tr>
                            <td class="ps-4">
                                <div>
                                    <strong>${item.product_name || 'Unknown Item'}</strong>
                                    ${discountInfo}
                                    ${vatExempt}
                                    ${vatInfo}
                                </div>
                            </td>
                            <td>${item.size || 'N/A'}</td>
                            <td>${item.quantity || 1}</td>
                            <td style="text-align: right;">₱${formatNumberWithCommas((item.price || 0).toFixed(2))}</td>
                            <td style="text-align: right;">₱${formatNumberWithCommas(itemTotal.toFixed(2))}</td>
                            <td style="text-align: right;">${discountAmount > 0 ? '₱' + formatNumberWithCommas(discountAmount.toFixed(2)) : '-'}</td>
                        </tr>
                    `;
                });
                orderItemsBody.innerHTML = itemsHTML;
            }
        }

        // Initialize Simple DataTable for items
        const itemsTable = document.getElementById('modalItemsTable');
        if (itemsTable) {
            // Destroy existing DataTable if it exists
            if (window.itemsDataTable) {
                window.itemsDataTable.destroy();
            }
            
            // Initialize new DataTable
            window.itemsDataTable = new simpleDatatables.DataTable(itemsTable, {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                perPageSelect: [5, 10, 15, 20],
                labels: {
                    placeholder: "Search items...",
                    searchTitle: "Search within table",
                    pageTitle: "Page {page}",
                    perPage: "items per page",
                    noRows: "No items to display",
                    info: "Showing {start} to {end} of {rows} items",
                    noResults: "No results match your search query"
                }
            });
        }

        // Populate payment details
        const paymentDetailsBody = document.getElementById('modalPaymentDetails');
        if (paymentDetailsBody) {
            if (paymentDetails.length === 0) {
                paymentDetailsBody.innerHTML = '<tr><td colspan="4" class="text-center">No payment details found</td></tr>';
            } else {
                let paymentsHTML = '';
                let totalReceived = 0;
                let totalChange = 0;
                
                paymentDetails.forEach(payment => {
                    const paymentAmount = parseFloat(payment.amount) || 0;
                    const changeAmount = parseFloat(payment.change_amount) || 0;
                    
                    totalReceived += paymentAmount;
                    totalChange += changeAmount;
                    
                    paymentsHTML += `
                        <tr>
                            <td>${payment.payment_method || 'Unknown'}</td>
                            <td>${payment.reference_number || '-'}</td>
                            <td>₱${formatNumberWithCommas(paymentAmount.toFixed(2))}</td>
                            <td>₱${formatNumberWithCommas(changeAmount.toFixed(2))}</td>
                        </tr>
                    `;
                });
                paymentDetailsBody.innerHTML = paymentsHTML;
                
                setElementText('modalAmountReceived', formatNumberWithCommas(totalReceived.toFixed(2)));
                setElementText('modalTotalChange', formatNumberWithCommas(totalChange.toFixed(2)));
            }
        }

        // Initialize Simple DataTable for payments
        const paymentsTable = document.getElementById('modalPaymentsTable');
        if (paymentsTable) {
            // Destroy existing DataTable if it exists
            if (window.paymentsDataTable) {
                window.paymentsDataTable.destroy();
            }
            
            // Initialize new DataTable
            window.paymentsDataTable = new simpleDatatables.DataTable(paymentsTable, {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                perPageSelect: [5, 10, 15, 20],
                labels: {
                    placeholder: "Search payments...",
                    searchTitle: "Search within table",
                    pageTitle: "Page {page}",
                    perPage: "payments per page",
                    noRows: "No payments to display",
                    info: "Showing {start} to {end} of {rows} payments",
                    noResults: "No results match your search query"
                }
            });
        }

        // Calculate subtotal
        const subtotal = orderItems.reduce((sum, item) => sum + ((parseFloat(item.price) || 0) * (parseInt(item.quantity) || 1)), 0);
        
        // Use the VAT from items (already calculated in PHP)
        const totalVat = totalVatFromItems;
        
        // Update the display with VAT information
        setElementText('modalSubtotal', formatNumberWithCommas(subtotal.toFixed(2)));
        setElementText('modalVat', formatNumberWithCommas(totalVat.toFixed(2)));
        setElementText('modalVatAmount', formatNumberWithCommas(totalVat.toFixed(2)));
        
        const transactionTotal = parseFloat(transaction.total) || 0;
        setElementText('modalTotal', formatNumberWithCommas(transactionTotal.toFixed(2)));

        // Show/hide discount row
        const discountAmount = transaction.discountAmount ? parseFloat(transaction.discountAmount) : 0;
        const discountRow = document.getElementById('discountRow');
        if (discountRow) {
            if (discountAmount > 0) {
                discountRow.style.display = '';
                setElementText('modalDiscount', formatNumberWithCommas(discountAmount.toFixed(2)));
            } else {
                discountRow.style.display = 'none';
            }
        }

        console.log('VAT display updated - Total VAT:', totalVat);
    }

    function showErrorState(errorMessage) {
        const orderItemsBody = document.getElementById('modalOrderItems');
        if (orderItemsBody) {
            orderItemsBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Error loading items: ' + errorMessage + '</td></tr>';
        }
        
        const paymentDetailsBody = document.getElementById('modalPaymentDetails');
        if (paymentDetailsBody) {
            paymentDetailsBody.innerHTML = '<tr><td colspan="4" class="text-center text-danger">Error loading payment details: ' + errorMessage + '</td></tr>';
        }
        
        // Destroy any existing DataTables
        if (window.itemsDataTable) {
            window.itemsDataTable.destroy();
            window.itemsDataTable = null;
        }
        if (window.paymentsDataTable) {
            window.paymentsDataTable.destroy();
            window.paymentsDataTable = null;
        }
    }

    function printReceipt(transactionId) {
        console.log('Print receipt function called for:', transactionId);
        
        // Show loading state
        const printBtn = document.getElementById('printReceiptBtn');
        const originalText = printBtn.innerHTML;
        printBtn.disabled = true;
        printBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Printing...';
        
        // Get data from the modal
        const vatAmount = parseFloat(document.getElementById('modalVatAmount').textContent) || 0;
        const employeeName = document.getElementById('modalEmployee').textContent.trim();
        
        // Get payment details from the Payments tab in the modal - FIXED CELL ORDER
        const paymentDetails = [];
        const paymentRows = document.querySelectorAll('#modalPaymentDetails tr');
        paymentRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 4) {
                // CORRECT CELL ORDER: [0]=payment_method, [1]=reference, [2]=amount, [3]=change
                const paymentMethod = cells[0].textContent.trim();
                const referenceNumber = cells[1].textContent.trim();
                const paymentAmount = parseFloat(cells[2].textContent.replace('₱', '').replace(/,/g, '')) || 0;
                const changeAmount = parseFloat(cells[3].textContent.replace('₱', '').replace(/,/g, '')) || 0;
                
                paymentDetails.push({
                    payment_method: paymentMethod,
                    reference_number: referenceNumber,
                    amount: paymentAmount,
                    change_amount: changeAmount
                });
            }
        });
        
        console.log('Extracted payment details:', paymentDetails);
        
        // Fetch transaction data for printing
        fetch(`php/get_transaction_print_data.php?transaction_id=${encodeURIComponent(transactionId)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Print data received:', data);
                if (data.success) {
                    // Prepare print data with ALL necessary fields
                    const printData = {
                        transactionID: data.printData.transactionID,
                        items: data.printData.items || data.printData.dbData?.order || [],
                        subtotal: data.printData.subtotal || 0,
                        total: data.printData.total || 0,
                        discountAmount: data.printData.discountAmount || 0,
                        discountType: data.printData.discountType || '',
                        vat: vatAmount,
                        orderType: data.printData.orderType || '',
                        customerName: data.printData.customerName || 'Walk-in Customer',
                        crewName: employeeName,
                        dateTime: new Date().toLocaleString('en-US', {
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }),
                        paymentDetails: paymentDetails.length > 0 ? paymentDetails.map(payment => ({
                            method: payment.payment_method, 
                            payment_method: payment.payment_method, 
                            amount: payment.amount,
                            reference: payment.reference_number,
                            change: payment.change_amount
                        })) : (data.printData.paymentDetails || data.printData.dbData?.paymentDetails || [])
                    };
                    
                    console.log('Final print data with payment details:', printData.paymentDetails);
                    
                    // Send to thermal printer
                    return fetch('php/printReceipt.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(printData)
                    });
                } else {
                    throw new Error(data.message || 'Failed to get transaction data');
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Print server response was not ok: ' + response.status);
                }
                return response.json();
            })
            .then(printResult => {
                console.log('Print response:', printResult);
            
            })
            .catch(error => {
                console.error('Print error:', error);
                helpers.showAlert('Error', 'Failed to print receipt: ' + error.message, 'error');
            })
            .finally(() => {
                // Reset button state
                printBtn.disabled = false;
                printBtn.innerHTML = originalText;
            });
    }

    function fallbackBrowserPrint(transactionId, vatAmount = 0) {
        console.log('Using browser print fallback for transaction:', transactionId);
        
        // Fetch transaction data for browser printing
        fetch(`php/get_transaction_print_data.php?transaction_id=${encodeURIComponent(transactionId)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const printData = data.printData;
                    // Add VAT data to print data
                    printData.vat = vatAmount;
                    generateBrowserReceipt(printData);
                } else {
                    throw new Error(data.message || 'Failed to get transaction data');
                }
            })
            .catch(error => {
                console.error('Browser print error:', error);
                helpers.showAlert('Print Error', 'Failed to print receipt: ' + error.message, 'error');
            });
    }

    function generateBrowserReceipt(printData) {
        const printWindow = window.open('', '_blank', 'width=350,height=600,scrollbars=yes');
        
        if (!printWindow) {
            helpers.showAlert('Error', 'Please allow popups for this site to print receipts', 'error');
            return;
        }
        
        // Build the order items HTML with VAT
        const orderItemsHtml = printData.dbData.order.map(item => {
            const itemTotal = (item.price || 0) * (item.quantity || 1);
            const itemVat = item.vat || 0;
            const discountBadge = item.discounted ? '<div style="font-size: 10px; color: #28a745;">Discounted</div>' : '';
            const vatExemptBadge = item.vat_exempt ? '<div style="font-size: 10px; color: #17a2b8;">VAT EXEMPT</div>' : '';
            const vatInfo = !item.vat_exempt ? `<div style="font-size: 10px; color: #6c757d;">VAT: ₱${itemVat.toFixed(2)}</div>` : '';
            
            return `
                <div class="item-row">
                    <div class="item-qty">${item.quantity}</div>
                    <div class="item-name">
                        ${item.product_name}${item.size ? ` (${item.size})` : ''}
                        ${discountBadge}
                        ${vatExemptBadge}
                        ${vatInfo}
                    </div>
                    <div class="item-price">₱${itemTotal.toFixed(2)}</div>
                </div>
            `;
        }).join('');
        
        // Build the payment details HTML separately
        let paymentDetailsHtml = '';
        if (printData.dbData.paymentDetails && printData.dbData.paymentDetails.length > 0) {
            paymentDetailsHtml = printData.dbData.paymentDetails.map(payment => {
                const paymentMethod = payment.payment_method || payment.method || 'Unknown';
                const paymentAmount = parseFloat(payment.amount) || 0;
                const changeAmount = parseFloat(payment.change_amount) || parseFloat(payment.change) || 0;
                
                return `
                    <div class="item-row">
                        <div>${paymentMethod}:</div>
                        <div>₱${paymentAmount.toFixed(2)}</div>
                    </div>
                    ${changeAmount > 0 ? `<div class="item-row">Change: ₱${changeAmount.toFixed(2)}</div>` : ''}`
            }).join('');
            
            paymentDetailsHtml = `
                <div style="margin-top: 10px;">
                    <div><strong>Payment:</strong></div>
                    ${paymentDetailsHtml}
                </div>`;
        }
        
        const discountHtml = printData.dbData.discountAmount > 0 ? `
            <div class="item-row">
                <div>Discount:</div>
                <div>-₱${printData.dbData.discountAmount.toFixed(2)}</div>
            </div>
        ` : '';
        
        // Add VAT information
        const vatHtml = printData.vat > 0 ? `
            <div class="item-row">
                <div>VAT (12%):</div>
                <div>₱${printData.vat.toFixed(2)}</div>
            </div>
        ` : '';
        
        const customerHtml = printData.dbData.customerName ? `<div><strong>Customer:</strong> ${printData.dbData.customerName}</div>` : '';
        
        const receiptHtml = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Receipt - ${printData.dbData.transactionID}</title>
                <style>
                    body { 
                        font-family: 'Courier New', monospace; 
                        font-size: 12px; 
                        margin: 10px; 
                        line-height: 1.2;
                    }
                    .header { text-align: center; font-weight: bold; margin-bottom: 10px; }
                    .line { border-bottom: 1px dashed #000; margin: 5px 0; }
                    .item-row { display: flex; justify-content: space-between; margin: 2px 0; }
                    .item-name { flex: 2; }
                    .item-qty { flex: 1; text-align: center; }
                    .item-price { flex: 1; text-align: right; }
                    .total-row { font-weight: bold; margin-top: 5px; }
                    .footer { text-align: center; margin-top: 15px; font-size: 10px; }
                    @media print {
                        body { margin: 0; padding: 10px; }
                        .no-print { display: none; }
                    }
                    button { 
                        padding: 5px 10px; 
                        margin: 0 5px; 
                        background: #007bff; 
                        color: white; 
                        border: none; 
                        border-radius: 3px; 
                        cursor: pointer;
                    }
                    button:hover { background: #0056b3; }
                </style>
            </head>
            <body>
                <div class="header">
                    <div style="font-size: 14px;">Spot777 Cafe</div>
                    <div>Order Receipt</div>
                </div>
                
                <div class="line"></div>
                
                <div>
                    <div><strong>Transaction #:</strong> ${printData.dbData.transactionID}</div>
                    <div><strong>Date:</strong> ${printData.dateTime || new Date().toLocaleString()}</div>
                    <div><strong>Order Type:</strong> ${printData.dbData.orderType}</div>
                    <div><strong>Crew:</strong> ${printData.crewName}</div>
                    ${customerHtml}
                </div>
                
                <div class="line"></div>
                
                <div style="margin: 10px 0;">
                    <div class="item-row" style="font-weight: bold;">
                        <div class="item-qty">Qty</div>
                        <div class="item-name">Item</div>
                        <div class="item-price">Amount</div>
                    </div>
                    <div class="line"></div>
                    ${orderItemsHtml}
                </div>
                
                <div class="line"></div>
                
                <div style="margin-top: 10px;">
                    <div class="item-row">
                        <div>Subtotal:</div>
                        <div>₱${printData.subtotal.toFixed(2)}</div>
                    </div>
                    ${discountHtml}
                    ${vatHtml}
                    <div class="item-row total-row">
                        <div>TOTAL:</div>
                        <div>₱${printData.total.toFixed(2)}</div>
                    </div>
                </div>
                
                ${paymentDetailsHtml}
                
                <div class="footer">
                    <div>Thank you for your order!</div>
                    <div>Please come again</div>
                </div>
                
                <div class="no-print" style="margin-top: 20px; text-align: center;">
                    <button onclick="window.print()">Print Receipt</button>
                    <button onclick="window.close()">Close</button>
                </div>
            </body>
            </html>
        `;
        
        printWindow.document.write(receiptHtml);
        printWindow.document.close();
    }
    
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
// Handle view details button clicks
document.addEventListener('DOMContentLoaded', function() {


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
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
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
    // include "includes/footer ";
?>
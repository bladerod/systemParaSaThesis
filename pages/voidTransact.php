<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))){
        header("location:login.php");
    }
require_once "php/db.php";
require_once "php/function.php";

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

// Get transaction data
$transactions = getVoidedTransactions();
?>
  
<!-- sidebar -->
<?php
    include "includes/sidebar.php";
?>

<style>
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
                        <h5 class="mb-0 text-dark fw-semibold">Void Transaction History</h5>
                            <div class="d-flex">
                                <!-- <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#filterModal">
                                    <i class="fas fa-filter me-1"></i>
                                    Filter
                                </button> -->
                            </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                                <thead class="small text-uppercase text-muted bg-light">
                                    <tr>
                                        <th class="ps-4">Transaction #</th>
                                        <th>Date</th>
                                        <th>User</th>
                                        <th>Approver</th>
                                        <th>Customer</th>
                                        <th>Payment Method</th>
                                        <th>Reference</th>
                                        <th>Order Type</th>
                                        <th>₱ Total Amount</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $voidedTransactions = getVoidedTransactions();
                                    while($row = $voidedTransactions->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr class="border-top">
                                            <td class="ps-4">
                                                <?= htmlspecialchars($row['transactionID'] ?? 'N/A') ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($row['date']) ?>
                                                <br>
                                                <?= htmlspecialchars($row['time']) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($row['employee']) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($row['approver']) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($row['customerName'] ?? 'Walk-in') ?>
                                            </td>
                                            <td>
                                                <span class="badge" style="color:rgb(37, 37, 37); font-weight: 500; font-size: 13px;"> 
                                                    <?= ucfirst(htmlspecialchars($row['paymentMethod'] ?? 'N/A')) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($row['reference'] ?? 'N/A') ?>
                                            </td>
                                            <td>
                                                <?= ucfirst(htmlspecialchars($row['orderType'] ?? 'N/A')) ?>
                                            </td>
                                            <td class="fw-semibold"><?= number_format($row['total'], 2) ?></td>
                                            <td>
                                                <?= htmlspecialchars($row['reason'] ?? 'No reason provided') ?>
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

                <!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Transaction Information</h6>
                        <ul class="list-unstyled">
                            <li><strong>Transaction ID:</strong> <span id="modalTransactionId"></span></li>
                            <li><strong>Date:</strong> <span id="modalDate"></span></li>
                            <li><strong>Time:</strong> <span id="modalTime"></span></li>
                            <li><strong>Customer:</strong> <span id="modalCustomer"></span></li>
                            <li><strong>Order Type:</strong> <span id="modalOrderType"></span></li>
                            <li><strong>Payment Method:</strong> <span id="modalPaymentMethod"></span></li>
                            <li><strong>Status:</strong> <span id="modalStatus"></span></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Payment Summary</h6>
                        <ul class="list-unstyled">
                            <li><strong>Subtotal:</strong> ₱<span id="modalSubtotal">0.00</span></li>
                            <li><strong>Discount:</strong> ₱<span id="modalDiscount">0.00</span></li>
                            <li><strong>Total:</strong> ₱<span id="modalTotal">0.00</span></li>
                            <li><strong>Amount Received:</strong> ₱<span id="modalAmountReceived">0.00</span></li>
                            <li><strong>Change:</strong> ₱<span id="modalChange">0.00</span></li>
                        </ul>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="modalOrderItems">
                            <!-- Order items will be inserted here by JavaScript -->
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


                <!-- Filter Modal -->
                <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header text-white" style="background-color: #5e3517;">
                                <h5 class="modal-title text-white" id="filterModalLabel">Filter Transactions</h5>
                            </div>
                            <form method="GET" action="">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="dateFrom" class="form-label">From Date</label>
                                        <input type="date" class="form-control" id="dateFrom" name="dateFrom">
                                    </div>
                                    <div class="mb-3">
                                        <label for="dateTo" class="form-label">To Date</label>
                                        <input type="date" class="form-control" id="dateTo" name="dateTo">
                                    </div>
                                    <div class="mb-3">
                                        <label for="paymentMethod" class="form-label">Payment Method</label>
                                        <select class="form-control" id="paymentMethod" name="paymentMethod">
                                            <option value="">All Methods</option>
                                            <option value="cash">Cash</option>
                                            <option value="gcash">GCash</option>
                                            <option value="membership">Membership</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-control" id="status" name="status">
                                            <option value="">All Statuses</option>
                                            <option value="0">Completed</option>
                                            <option value="1">Pending</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" style="padding: 12px;">Apply Filter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Success Modal -->
                <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title">Success</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p id="successMessage">Operation completed successfully.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
                <script>
// Handle view details button clicks
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.view-details').forEach(button => {
        button.addEventListener('click', function() {
            const transactionId = this.getAttribute('data-transaction-id');
            
            if (!transactionId) {
                console.error('No transaction ID found');
                return;
            }
            
            console.log('Fetching details for transaction ID:', transactionId); // Debug log
            
            // Show loading state
            const modal = document.getElementById('orderDetailsModal');
            const modalBody = modal.querySelector('.modal-body');
            modalBody.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
            
            // Fetch transaction details via AJAX
            fetch(`php/get_transaction_details.php?transact_id=${transactionId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Restore modal content
                        modalBody.innerHTML = `
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6>Transaction Information</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Transaction ID:</strong> <span id="modalTransactionId"></span></li>
                                        <li><strong>Date:</strong> <span id="modalDate"></span></li>
                                        <li><strong>Time:</strong> <span id="modalTime"></span></li>
                                        <li><strong>Customer:</strong> <span id="modalCustomer"></span></li>
                                        <li><strong>Order Type:</strong> <span id="modalOrderType"></span></li>
                                        <li><strong>Payment Method:</strong> <span id="modalPaymentMethod"></span></li>
                                        <li><strong>Status:</strong> <span id="modalStatus"></span></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Payment Summary</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Subtotal:</strong> ₱<span id="modalSubtotal">0.00</span></li>
                                        <li><strong>Discount:</strong> ₱<span id="modalDiscount">0.00</span></li>
                                        <li><strong>Total:</strong> ₱<span id="modalTotal">0.00</span></li>
                                        <li><strong>Amount Received:</strong> ₱<span id="modalAmountReceived">0.00</span></li>
                                        <li><strong>Change:</strong> ₱<span id="modalChange">0.00</span></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Size</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modalOrderItems"></tbody>
                                </table>
                            </div>
                        `;
                        
                        // Populate transaction info
                        document.getElementById('modalTransactionId').textContent = data.transaction.transactionID || 'N/A';
                        document.getElementById('modalDate').textContent = data.transaction.date;
                        document.getElementById('modalTime').textContent = data.transaction.time;
                        document.getElementById('modalCustomer').textContent = data.transaction.customerName || 'Walk-in';
                        document.getElementById('modalOrderType').textContent = data.transaction.orderType || 'N/A';
                        document.getElementById('modalPaymentMethod').textContent = data.transaction.paymentMethod || 'N/A';
                        
                        const statusBadge = document.createElement('span');
                        statusBadge.className = data.transaction.status == 0 ? 'badge badge-success' : 
                                              (data.transaction.status == 1 ? 'badge badge-warning' : 'badge badge-danger');
                        statusBadge.textContent = data.transaction.status == 0 ? 'Completed' : 
                                               (data.transaction.status == 1 ? 'On Hold' : 'Cancelled');
                        document.getElementById('modalStatus').appendChild(statusBadge);
                        
                        // Calculate subtotal from order items
                        const subtotal = data.orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                        
                        // Populate payment summary
                        document.getElementById('modalSubtotal').textContent = subtotal.toFixed(2);
                        document.getElementById('modalTotal').textContent = data.transaction.total.toFixed(2);
                        document.getElementById('modalAmountReceived').textContent = data.transaction.amountReceived ? data.transaction.amountReceived.toFixed(2) : '0.00';
                        document.getElementById('modalChange').textContent = data.transaction.change ? data.transaction.change.toFixed(2) : '0.00';
                        
                        const discountAmount = data.transaction.discountAmount ? parseFloat(data.transaction.discountAmount) : 0;
                        document.getElementById('modalDiscount').textContent = discountAmount.toFixed(2);
                        
                        // Populate order items
                        const orderItemsBody = document.getElementById('modalOrderItems');
                        orderItemsBody.innerHTML = '';
                        
                        data.orderItems.forEach(item => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${item.product_name}</td>
                                <td>${item.size}</td>
                                <td>${item.quantity}</td>
                                <td>₱${item.price.toFixed(2)}</td>
                                <td>₱${(item.price * item.quantity).toFixed(2)}</td>
                            `;
                            orderItemsBody.appendChild(row);
                        });
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    modalBody.innerHTML = `<div class="alert alert-danger">An error occurred while fetching transaction details: ${error.message}</div>`;
                });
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
});
</script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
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
                    // include "includes/footer.php";
                ?>
                <!-- end footer -->
<?php
    session_start();
    if(!(isset($_SESSION['employee_id']))){
        header("location:login");
    }

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}
require_once "php/db.php";
require_once "php/function.php";

// Get date range from GET parameters or set default
$dateFrom = $_GET['dateFrom'] ?? date('Y-m-d', strtotime('-7 days'));
$dateTo = $_GET['dateTo'] ?? date('Y-m-d');

// Build filter conditions for summary data
$filterConditions = [];
$filterParams = [];

// Date From filter
if (!empty($dateFrom)) {
    $filterConditions[] = "DATE(date) >= ?";
    $filterParams[] = $dateFrom;
}

// Date To filter
if (!empty($dateTo)) {
    $filterConditions[] = "DATE(date) <= ?";
    $filterParams[] = $dateTo;
}

// Build the query for summary data
// Build the query for summary data
$summaryQuery = "SELECT 
                COUNT(*) as total_sales,
                SUM(total) as total_revenue,
                SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as total_voids,
                SUM(CASE WHEN status = 2 THEN total ELSE 0 END) as void_amount
                FROM vwtransaction 
                WHERE status IN (0, 2)";

if (!empty($filterConditions)) {
    $summaryQuery .= " AND " . implode(" AND ", $filterConditions);
}

try {
    $summaryStmt = $conn->prepare($summaryQuery);
    $summaryStmt->execute($filterParams);
    $summaryData = $summaryStmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $summaryData = ['total_sales' => 0, 'total_revenue' => 0, 'total_voids' => 0, 'void_amount' => 0];
}

// Payment method breakdown
$paymentQuery = "SELECT 
                pd.payment_method,
                SUM(pd.amount) as total_amount,
                COUNT(DISTINCT pd.transaction_id) as transaction_count
                FROM payment_details pd
                JOIN transactiontb t ON pd.transaction_id = t.transact_id
                WHERE t.status = 0";

if (!empty($filterConditions)) {
    $paymentQuery .= " AND " . implode(" AND ", $filterConditions);
}

$paymentQuery .= " GROUP BY pd.payment_method";

try {
    $paymentStmt = $conn->prepare($paymentQuery);
    $paymentStmt->execute($filterParams);
    $paymentData = $paymentStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $paymentData = [];
}

// Calculate total discounts
$discountQuery = "SELECT SUM(discountAmount) as total_discounts 
                  FROM transactiontb 
                  WHERE status = 0";

if (!empty($filterConditions)) {
    $discountQuery .= " AND " . implode(" AND ", $filterConditions);
}

try {
    $discountStmt = $conn->prepare($discountQuery);
    $discountStmt->execute($filterParams);
    $discountData = $discountStmt->fetch(PDO::FETCH_ASSOC);
    $totalDiscounts = $discountData['total_discounts'] ?? 0;
} catch (PDOException $e) {
    $totalDiscounts = 0;
}

// Get item sales data
$itemSalesQuery = "SELECT 
                  t.`order` as order_data,
                  t.status,
                  t.total
                  FROM vwtransaction t
                  WHERE t.status IN (0, 2)";

if (!empty($filterConditions)) {
    $itemSalesQuery .= " AND " . implode(" AND ", $filterConditions);
}

try {
    $itemSalesStmt = $conn->prepare($itemSalesQuery);
    $itemSalesStmt->execute($filterParams);
    $transactions = $itemSalesStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Process order data to aggregate item sales
    $itemSalesData = [];
    foreach ($transactions as $transaction) {
        $orderData = json_decode($transaction['order_data'], true);
        
        if (is_array($orderData)) {
            foreach ($orderData as $item) {
                $productName = $item['name'] ?? 'Unknown Product';
                $price = floatval($item['price'] ?? 0);
                $quantity = intval($item['quantity'] ?? 0);
                $isVoided = ($transaction['status'] == 2);
                
                if (!isset($itemSalesData[$productName])) {
                    $itemSalesData[$productName] = [
                        'sales_count' => 0,
                        'total_sales' => 0,
                        'refunded_count' => 0,
                        'balance' => 0
                    ];
                }
                
                $itemTotal = $price * $quantity;
                
                if ($isVoided) {
                    $itemSalesData[$productName]['refunded_count'] += $quantity;
                    // For voided transactions, only add to refunded_count
                    // Don't add to total_sales or balance
                } else {
                    $itemSalesData[$productName]['sales_count'] += $quantity;
                    $itemSalesData[$productName]['total_sales'] += $itemTotal;
                    $itemSalesData[$productName]['balance'] += $itemTotal;
                }
            }
        }
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $itemSalesData = [];
}

// Calculate revenue
$revenue = ($summaryData['total_revenue'] ?? 0) - ($summaryData['void_amount'] ?? 0);

?>

<!-- sidebar -->
<?php
    include "includes/sidebar.php";
?>
<style>
*{
    color: #000;
}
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

/* Summary Report Styles */
.summary-card {
    background: white;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    margin-bottom: 1.5rem;
}

.summary-header {
    background: #5e3517;
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 0.5rem 0.5rem 0 0;
}

.summary-body {
    padding: 1.5rem;
}

.summary-table {
    width: 100%;
    border-collapse: collapse;
}

.summary-table th {
    background-color: #f8f9fa;
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid #dee2e6;
    font-weight: 600;
}

.summary-table td {
    padding: 0.75rem;
    border-bottom: 1px solid #dee2e6;
}

.summary-total {
    background-color: #f8f9fa;
    font-weight: 600;
}

.report-period {
    color: #6c757d;
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.print-btn {
    background-color: #28a745;
    border-color: #28a745;
}

.print-btn:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

.pdf-btn {
    background-color: #8B0000;
    border-color: #8B0000;
    font-size: 0.875rem;
    margin-left: 10px;
    margin-bottom: 0;
}

.pdf-btn:hover {
    background-color: #4c0000ff;
    border-color: #4c0000ff;
}

/* Professional Print Styles */
@media print {
    @page {
        size: A4 portrait;
        margin: 15mm 10mm 20mm 10mm;
    }
    
    /* Reset and hide non-print elements */
    body * {
        color: #000;
        margin-right: 20px;
        margin-left: 20px;
        visibility: hidden;
    }
    
    body {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: 'Arial', sans-serif;
        font-size: 10pt;
        background: white !important;
        color: #000 !important;
        overflow: visible !important;
    }
    
    /* Show only report content */
    .main-content,
    .main-content * {
        visibility: visible;
        margin: 0 !important;
    }
    
    .main-content {
        margin-bottom: 10mm !important;
        position: absolute;
        left: 0px;
        top: 20px;
        width: 100% !important;
        padding: 0 !important;
    }

    .main-content .container-fluid:first-child {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    
    /* Hide UI elements */
    .navbar, .breadcrumb, .filter-section, .btn,
    .mobiletoggle, .sidebar, #mobileSidenav,
    .sidenav-backdrop, .summary-card .summary-header {
        display: none !important;
        visibility: hidden !important;
    }
    
    /* Container adjustments */
    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        page-break-inside: avoid;
    }
    

    
    /* Business info header */
    .main-content .container-fluid::before {
        content: 'SPOT777CAFE';
        display: block;
        text-align: center;
        font-size: 18pt;
        font-weight: bold;
        color: #5e3517;
        letter-spacing: 1px;
        margin-bottom: 15px;
        margin-top: 10px;
    }
    

    /* Section headers */
    h5 {
        text-align: center;
    }

    h3 {
        font-size: 11pt;
        font-weight: bold;
        text-align: center;
        margin: 10px 0 5px 0 !important;
        color: #000;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        page-break-after: avoid;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    /* Report period */
    .report-period {
        text-align: center;
        font-size: 9pt;
        font-style: italic;
        color: #555;
        margin: 0 0 10px 0 !important;
        padding: 0 !important;
    }
    
    .summary-table th {
        background-color: #5e3517 !important;
        color: white !important;
        border: 1px solid #333 !important;
        padding: 6px 4px !important;
        font-weight: bold;
        text-align: center;
        font-size: 9pt;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .summary-table td {
        border: 1px solid #999 !important;
        padding: 5px 4px !important;
        color: #000;
    }
    
    .summary-table tbody tr:nth-child(25n) {
        page-break-after: always;
        break-after: page;
    }


    /* Zebra striping for better readability */
    .summary-table tbody tr:nth-child(even) {
        background-color: #f9f9f9 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    /* Column alignment */
    .summary-table td:first-child {
        text-align: left;
        padding-left: 8px !important;
    }
    
    .summary-table td:not(:first-child) {
        text-align: right;
        padding-right: 8px !important;
    }
    
    /* Item Sales table specific widths */
    .summary-table thead tr th:first-child {
        width: 45%;
    }
    .summary-table thead tr th:nth-child(2) {
        width: 12%;
    }
    .summary-table thead tr th:nth-child(3) {
        width: 18%;
    }
    .summary-table thead tr th:nth-child(4) {
        width: 12%;
    }
    .summary-table thead tr th:nth-child(5) {
        width: 18%;
    }
    
    /* Summary totals row */
    .summary-total {
        background-color: #e8e8e8 !important;
        font-weight: bold !important;
        border-top: 2px solid #333 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    /* Footer */
    .main-content::after {
        content: 'Generated on: ' attr(data-print-date) ' | Spot777Cafe System';
        display: block;
        text-align: center;
        font-size: 8pt;
        color: #666;
        margin-top: 30px;
        padding-top: 10px;
        border-top: 1px solid #ccc;
        page-break-inside: avoid;
    }
    
    .signature-grid {
        display: flex;
        justify-content: space-between;
        margin-top: 50px;
    }
    
    .signature-box {
        text-align: center;
        width: 40%;
    }
    
    .signature-line {
        border-top: 1px solid #000;
        margin-bottom: 5px;
    }
    
    .signature-label {
        font-size: 9pt;
        color: #000;
    }
    
    /* Page break control */
    .report-section {
        page-break-inside: avoid;
        margin-bottom: 15px;
    }
    
    h3 + .report-period {
        page-break-before: avoid;
    }
    
    /* Remove extra margins */
    .container-fluid,.py-4, .mb-3, .mb-4, .mt-4 {
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Ensure proper spacing between sections */
    .report-section + .report-section {
        margin-top: 25px;
    }
}

/* Screen-only styles */
@media screen {
    .print-only {
        display: none;
    }
    
    .signature-section {
        display: none;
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
                <h5 >Summary Reports</h5>
                 <div class="filter-section mb-4">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Date From</label>
                            <input type="date" class="form-control" name="dateFrom" value="<?= $dateFrom ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date To</label>
                            <input type="date" class="form-control" name="dateTo" value="<?= $dateTo ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2 mb-0" style="padding: 11px 20px;">Filter</button>
                            <!-- <button type="button" class="btn btn-success print-btn mb-0" onclick="printReport()">Print</button> -->
                            <button type="button" class="btn btn-info pdf-btn" onclick="downloadPDF()">
                                </i> Save as PDF
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Summary Report Section -->
                <div class="summary-card">
                    <div class="summary-body">
                        <!-- Financial Summary Section -->
                        <div class="report-section">
                            <h3 class="">Financial Summary</h3>
                            <div class="report-period">
                                (<?= date('d/m/Y', strtotime($dateFrom)) ?> - <?= date('d/m/Y', strtotime($dateTo)) ?>)
                            </div>
                            <div class="table-responsive">
                                <table class="summary-table">
                                    <thead>
                                        <tr>
                                            <th>Metric</th>
                                            <th>Count</th>
                                            <th style="text-align: center;">Amount (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Gross Sales</td>
                                            <td><?= $summaryData['total_sales'] ?? 0 ?></td>
                                            <td style="text-align: right;">₱<?= number_format($summaryData['total_revenue'] ?? 0, 2) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Less: Voids</td>
                                            <td><?= $summaryData['total_voids'] ?? 0 ?></td>
                                            <td style="text-align: right;">₱<?= number_format($summaryData['void_amount'] ?? 0, 2) ?></td>
                                        </tr>
                                        <?php if ($totalDiscounts > 0): ?>
                                        <tr>
                                            <td>Less: Discounts</td>
                                            <td></td>
                                            <td style="text-align: right;">₱<?= number_format($totalDiscounts, 2) ?></td>
                                        </tr>
                                        <?php endif; ?>
                                        <tr class="summary-total">
                                            <td><strong>Net Revenue</strong></td>
                                            <td><strong><?= ($summaryData['total_sales'] ?? 0) - ($summaryData['total_voids'] ?? 0) ?></strong></td>
                                            <td style="text-align: right;"><strong>₱<?= number_format($revenue - $totalDiscounts, 2) ?></strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Payment Methods Section -->
                        <?php if (!empty($paymentData)): ?>
                        <div class="report-section mt-4">
                            <h3 class="">Payment Methods</h3>
                            <div class="table-responsive">
                                <table class="summary-table">
                                    <thead>
                                        <tr>
                                            <th>Payment Method</th>
                                            <th>Transactions</th>
                                            <th>Amount (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($paymentData as $payment): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($payment['payment_method']) ?></td>
                                            <td><?= $payment['transaction_count'] ?></td>
                                            <td style="text-align: right;">₱<?= number_format($payment['total_amount'], 2) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Item Sales Section -->
                        <div class="report-section mt-4">
                            <h3 class="">Item Sales</h3>
                            <div class="report-period">
                                (<?= date('d/m/Y', strtotime($dateFrom)) ?> - <?= date('d/m/Y', strtotime($dateTo)) ?>)
                            </div>
                            <div class="table-responsive">
                                <table class="summary-table">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th># Sales</th>
                                            <th>Total</th>
                                            <th># Refunded</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($itemSalesData)): ?>
                                            <?php foreach ($itemSalesData as $productName => $item): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($productName) ?></td>
                                                    <td><?= $item['sales_count'] ?></td>
                                                    <td style="text-align: right;">₱<?= number_format($item['total_sales'], 2) ?></td>
                                                    <td><?= $item['refunded_count'] ?></td>
                                                    <td style="text-align: right;">₱<?= number_format($item['balance'], 2) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No sales data found for the selected period.</td>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function setupMobileSidebar() {
        const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
        const mobileSidenav = document.getElementById('mobileSidenav');
        const sidenavBackdrop = document.getElementById('sidenavBackdrop');
        
        if (mobileSidebarToggle && mobileSidenav) {
            mobileSidebarToggle.addEventListener('click', function() {
                mobileSidenav.classList.add('sidenav-shown');
                sidenavBackdrop.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });
            
            if (sidenavBackdrop) {
                sidenavBackdrop.addEventListener('click', function() {
                    mobileSidenav.classList.remove('sidenav-shown');
                    sidenavBackdrop.style.display = 'none';
                    document.body.style.overflow = '';
                });
            }
            
            const mobileMenuLinks = mobileSidenav.querySelectorAll('.nav-link');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (!this.getAttribute('data-bs-toggle') || this.getAttribute('data-bs-toggle') !== 'collapse') {
                        mobileSidenav.classList.remove('sidenav-shown');
                        sidenavBackdrop.style.display = 'none';
                        document.body.style.overflow = '';
                    }
                });
            });
        }
    }
    setupMobileSidebar();
});
function formatNumberWithCommas(number) {
    // Handle both numbers and strings
    if (typeof number === 'string') {
        // Remove existing commas and format
        const num = number.replace(/,/g, '');
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

</script>
<script>
function downloadPDF() {
    // Get the current date for the filename
    const currentDate = new Date().toISOString().split('T')[0];
    const dateFrom = document.querySelector('input[name="dateFrom"]').value;
    const dateTo = document.querySelector('input[name="dateTo"]').value;
    
    let filename = `SPOT777CAFE_Summary_Reports_${currentDate}`;
    if (dateFrom && dateTo) {
        filename += `_${dateFrom}_to_${dateTo}`;
    }
    
    // Show loading message
    Swal.fire({
        title: 'Generating PDF',
        text: 'Please wait while we prepare your report...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Get all table rows
    const rows = document.querySelectorAll('.summary-table tbody tr');
    
    // Check if there are any items to display
    const hasItems = rows.length > 0;
    
    // Calculate totals from the page data
    const totals = calculateGrandTotals();
    const paymentData = getPaymentData();
    
    // Create PDF content
    let pdfContent = '';
    
    if (hasItems) {
        // Split rows into chunks of 25
        const rowChunks = [];
        for (let i = 0; i < rows.length; i += 25) {
            rowChunks.push(Array.from(rows).slice(i, i + 25));
        }
        
        // Create PDF content for each page with items
        const pdfPages = rowChunks.map((chunk, pageIndex) => {
            const isFirstPage = pageIndex === 0;
            const isLastPage = pageIndex === rowChunks.length - 1;
            
            return `
                <div style="font-family: Arial, sans-serif; padding: 20px; background: white; color: black; page-break-after: ${!isLastPage ? 'always' : 'auto'};">
                    ${isFirstPage ? `
                        <!-- Header - Only on first page -->
                        <div style="text-align: center;">
                            <h1 style="color: #5e3517; margin: 0; font-size: 28px; font-weight: bold;">SPOT777CAFE</h1>
                            <h2 style="color: #333; font-size: 20px;">Summary Reports</h2>
                        </div>
                        
                        <!-- Item Sales Section Header - Only on first page -->
                        <div>
                            <h3 style="text-align: center; color: #000; margin: 0 0 5px 0; font-size: 16px; font-weight: bold;">
                                ITEM SALES
                            </h3>
                        </div>
                    ` : ''}
                    
                    <!-- Item Sales Table -->
                    <table style="width: 100%; border-collapse: collapse; font-size: 11px; margin: 0 auto;">
                        <thead>
                            <tr>
                                <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Item</th>
                                <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: center; font-weight: bold;"># Sales</th>
                                <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: right; font-weight: bold;">Total</th>
                                <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: center; font-weight: bold;"># Refunded</th>
                                <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: right; font-weight: bold;">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${generateTableRows(chunk)}
                            ${isLastPage ? generateGrandTotalsRow() : ''}
                        </tbody>
                    </table>
                    
                    ${isLastPage ? generatePaymentMethodsSection(paymentData) : ''}
                    
                    ${isLastPage ? generateSummarySection(true, totals) : ''}
                    
                    <!-- Footer -->
                    <div style="text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ccc; color: #666; font-size: 9px;">
                        ${isLastPage ? `
                            Generated on ${new Date().toLocaleDateString('en-US', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric' 
                            })} at ${new Date().toLocaleTimeString('en-US', { 
                                hour: '2-digit', 
                                minute: '2-digit' 
                            })} | SPOT777CAFE System
                        ` : `
                            Page ${pageIndex + 1} of ${rowChunks.length} | SPOT777CAFE System
                        `}
                    </div>
                </div>
            `;
        });
        
        pdfContent = pdfPages.join('');
    } else {
        // No items - only show summary section
        pdfContent = `
            <div style="font-family: Arial, sans-serif; padding: 20px; background: white; color: black;">
                <!-- Header -->
                <div style="text-align: center; margin-bottom: 30px;">
                    <h1 style="color: #5e3517; margin: 0; font-size: 28px; font-weight: bold;">SPOT777CAFE</h1>
                    <h2 style="color: #333; margin: 10px 0; font-size: 20px;">Summary Reports</h2>
                </div>
                
                ${generatePaymentMethodsSection(paymentData)}
                
                ${generateSummarySection(false, {salesCount: 0, totalSales: 0, refundedCount: 0, balance: 0})}
                
                <!-- Footer -->
                <div style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #ccc; color: #666; font-size: 10px;">
                    Generated on ${new Date().toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric' 
                    })} at ${new Date().toLocaleTimeString('en-US', { 
                        hour: '2-digit', 
                        minute: '2-digit' 
                    })} | SPOT777CAFE System
                </div>
            </div>
        `;
    }
    
    // Create temporary container
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = pdfContent;
    document.body.appendChild(tempDiv);
    
    // Generate PDF
    html2pdf()
        .set({
            margin: 15,
            filename: filename + '.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { 
                scale: 2,
                useCORS: true,
                logging: false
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
    
    // Function to generate table rows from chunk
    function generateTableRows(rowsChunk) {
        let rowsHTML = '';
        
        rowsChunk.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 5 && !cells[0].textContent.includes('GRAND TOTAL')) {
                rowsHTML += `
                    <tr>
                        <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">${cells[0].textContent}</td>
                        <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${cells[1].textContent}</td>
                        <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">${cells[2].textContent}</td>
                        <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${cells[3].textContent}</td>
                        <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">${cells[4].textContent}</td>
                    </tr>
                `;
            }
        });
        
        return rowsHTML;
    }
    
    // Function to calculate grand totals
    function calculateGrandTotals() {
        const rows = document.querySelectorAll('.summary-table tbody tr');
        let grandTotals = {
            salesCount: 0,
            totalSales: 0,
            refundedCount: 0,
            balance: 0
        };
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 5 && !cells[0].textContent.includes('GRAND TOTAL')) {
                grandTotals.salesCount += parseInt(cells[1].textContent.replace(/,/g, '')) || 0;
                grandTotals.totalSales += parseFloat(cells[2].textContent.replace(/[₱,]/g, '')) || 0;
                grandTotals.refundedCount += parseInt(cells[3].textContent.replace(/,/g, '')) || 0;
                grandTotals.balance += parseFloat(cells[4].textContent.replace(/[₱,]/g, '')) || 0;
            }
        });
        
        return grandTotals;
    }
    
    // Function to get payment data from the page
    function getPaymentData() {
        const paymentRows = document.querySelectorAll('#paymentMethodsBody tr');
        const paymentData = [];
        
        paymentRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 3) {
                paymentData.push({
                    method: cells[0].textContent,
                    transactions: parseInt(cells[1].textContent.replace(/,/g, '')) || 0,
                    amount: parseFloat(cells[2].textContent.replace(/[₱,]/g, '')) || 0
                });
            }
        });
        
        return paymentData;
    }
    
    // Function to generate grand totals row
    function generateGrandTotalsRow() {
        const totals = calculateGrandTotals();
        return `
            <tr style="background-color: #e8e8e8; font-weight: bold; border-top: 2px solid #333;">
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">GRAND TOTAL</td>
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${formatNumberWithCommas(totals.salesCount)}</td>
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱${formatNumberWithCommas(totals.totalSales.toFixed(2))}</td>
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${formatNumberWithCommas(totals.refundedCount)}</td>
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱${formatNumberWithCommas(totals.balance.toFixed(2))}</td>
            </tr>
        `;
    }
    
    // Function to generate payment methods section
    function generatePaymentMethodsSection(paymentData) {
        if (!paymentData || paymentData.length === 0) {
            return '';
        }
        
        let paymentRowsHTML = '';
        let totalTransactions = 0;
        let totalAmount = 0;
        
        paymentData.forEach(payment => {
            totalTransactions += payment.transactions;
            totalAmount += payment.amount;
            
            paymentRowsHTML += `
                <tr>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">${payment.method}</td>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${formatNumberWithCommas(payment.transactions)}</td>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱${formatNumberWithCommas(payment.amount.toFixed(2))}</td>
                </tr>
            `;
        });
        
        // Add totals row
        paymentRowsHTML += `
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">TOTAL</td>
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${formatNumberWithCommas(totalTransactions)}</td>
                <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱${formatNumberWithCommas(totalAmount.toFixed(2))}</td>
            </tr>
        `;
        
        return `
            <!-- Payment Methods Section -->
            <div style="margin-top: 30px;">
                <h3 style="text-align: center; color: #000; margin: 20px 0 10px 0; font-size: 16px; font-weight: bold;">
                    PAYMENT METHODS
                </h3>
                <table style="width: 100%; border-collapse: collapse; font-size: 11px; margin: 0 auto;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Payment Method</th>
                            <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Transactions</th>
                            <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: right; font-weight: bold;">Amount (₱)</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${paymentRowsHTML}
                    </tbody>
                </table>
            </div>
        `;
    }
    
    // Function to generate summary section (updated to match Financial Summary structure)
    function generateSummarySection(hasItems, totals) {
        const grossSalesCount = totals.salesCount;
        const grossSalesAmount = totals.totalSales;
        const voidsCount = totals.refundedCount;
        const voidAmount = totals.totalSales - totals.balance;
        const netRevenue = totals.balance;
        const netSalesCount = grossSalesCount - voidsCount;
        
        return `
            <!-- Summary Section -->
            <div style="margin-top: 30px;">
                <h3 style="text-align: center; color: #000; margin: 20px 0 10px 0; font-size: 16px; font-weight: bold;">
                    FINANCIAL SUMMARY
                </h3>
                
                <!-- Summary Table -->
                <table style="width: 100%; border-collapse: collapse; font-size: 11px; margin: 0 auto;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Metric</th>
                            <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Count</th>
                            <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: right; font-weight: bold;">Amount (₱)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">Gross Sales</td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${formatNumberWithCommas(grossSalesCount)}</td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱${formatNumberWithCommas(grossSalesAmount.toFixed(2))}</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">Less: Voids</td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${formatNumberWithCommas(voidsCount)}</td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱${formatNumberWithCommas(voidAmount.toFixed(2))}</td>
                        </tr>
                        <tr style="background-color: #f0f0f0; font-weight: bold;">
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">Net Revenue</td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">${formatNumberWithCommas(netSalesCount)}</td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱${formatNumberWithCommas(netRevenue.toFixed(2))}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;
    }
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function loadSummaryReport() {
        const dateFrom = document.querySelector('input[name="dateFrom"]').value;
        const dateTo = document.querySelector('input[name="dateTo"]').value;
        
        // Show loading state
        const summaryBody = document.querySelector('.summary-body');
        summaryBody.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        
        // Fetch summary data
        fetch(`php/get_summary_report_data.php?dateFrom=${dateFrom}&dateTo=${dateTo}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    updateSummaryReport(data);
                } else {
                    showError('Failed to load report data: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('An error occurred while loading the report: ' + error.message);
            });
    }

    function updateSummaryReport(data) {
        const summaryBody = document.querySelector('.summary-body');
        
        // Update report period
        const fromDate = new Date(data.dateFrom).toLocaleDateString('en-GB');
        const toDate = new Date(data.dateTo).toLocaleDateString('en-GB');
        
        summaryBody.innerHTML = `
            <!-- Financial Summary Section -->
            <div class="report-section">
                <h3 class="">Financial Summary</h3>
                <div class="report-period">
                    (${fromDate} - ${toDate})
                </div>
                <div class="table-responsive">
                    <table class="summary-table">
                        <thead>
                            <tr>
                                <th>Metric</th>
                                <th>Count</th>
                                <th>Amount (₱)</th>
                            </tr>
                        </thead>
                        <tbody id="financialSummaryBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment Methods Section -->
            <div class="report-section mt-4" id="paymentMethodsSection">
                <h5 class="">Payment Methods</h5>
                <div class="table-responsive">
                    <table class="summary-table">
                        <thead>
                            <tr>
                                <th>Payment Method</th>
                                <th>Transactions</th>
                                <th>Amount (₱)</th>
                            </tr>
                        </thead>
                        <tbody id="paymentMethodsBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Item Sales Section -->
            <div class="report-section mt-4">
                <h3 class="">Item Sales</h3>
                <div class="report-period">
                    (${fromDate} - ${toDate})
                </div>
                <div class="table-responsive">
                    <table class="summary-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th># Sales</th>
                                <th>Total</th>
                                <th># Refunded</th>
                                <th>Balance</th>
                            </tr>
                        </thead>
                        <tbody id="itemSalesBody">
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        
        // Calculate totals from item sales data for Financial Summary
        let financialTotalSales = 0;
        let financialTotalRevenue = 0;
        let financialTotalVoids = 0;
        let financialVoidAmount = 0;

        // Populate Item Sales and calculate totals
        const itemSalesBody = document.getElementById('itemSalesBody');
        if (data.item_sales && data.item_sales.length > 0) {
            let itemSalesHTML = '';
            let totalSalesCount = 0;
            let totalSalesAmount = 0;
            let totalRefundedCount = 0;
            let totalBalance = 0;
            
            data.item_sales.forEach(item => {
                // Clean product name
                let cleanProductName = escapeHtml(item.product_name);
                cleanProductName = cleanProductName.replace(/\s*\(\d+%\)\s*/g, '');
                cleanProductName = cleanProductName.replace(/\s*-\s*discount\s*/gi, '');
                cleanProductName = cleanProductName.replace(/\s*discount\s*/gi, '');
                cleanProductName = cleanProductName.trim();
                
                // Add to totals
                totalSalesCount += parseInt(item.sales_count) || 0;
                totalSalesAmount += parseFloat(item.total_sales) || 0;
                totalRefundedCount += parseInt(item.refunded_count) || 0;
                totalBalance += parseFloat(item.balance) || 0;
                
                itemSalesHTML += `
                    <tr>
                        <td>${cleanProductName}</td>
                        <td>${formatNumberWithCommas(item.sales_count || 0)}</td>
                        <td style="text-align: right;">₱${formatNumberWithCommas((parseFloat(item.total_sales) || 0).toFixed(2))}</td>
                        <td>${formatNumberWithCommas(item.refunded_count || 0)}</td>
                        <td style="text-align: right;">₱${formatNumberWithCommas((parseFloat(item.balance) || 0).toFixed(2))}</td>
                    </tr>
                `;
            });
            
            // Add footer row with totals
            itemSalesHTML += `
                <tr class="summary-total">
                    <td><strong>GRAND TOTAL</strong></td>
                    <td><strong>${formatNumberWithCommas(totalSalesCount)}</strong></td>
                    <td style="text-align: right;"><strong>₱${formatNumberWithCommas(totalSalesAmount.toFixed(2))}</strong></td>
                    <td><strong>${formatNumberWithCommas(totalRefundedCount)}</strong></td>
                    <td style="text-align: right;"><strong>₱${formatNumberWithCommas(totalBalance.toFixed(2))}</strong></td>
                </tr>
            `;
            
            itemSalesBody.innerHTML = itemSalesHTML;
            
            // Set financial totals from item sales
            financialTotalSales = totalSalesCount;
            financialTotalRevenue = totalSalesAmount;
            financialTotalVoids = totalRefundedCount;
            financialVoidAmount = totalSalesAmount - totalBalance;
        } else {
            itemSalesBody.innerHTML = '<tr><td colspan="5" class="text-center">No sales data found for the selected period.</td></tr>';
        }

        // Populate Financial Summary using totals from Item Sales
        const financialSummaryBody = document.getElementById('financialSummaryBody');
        let financialHTML = `
            <tr>
                <td>Gross Sales</td>
                <td>${formatNumberWithCommas(financialTotalSales)}</td>
                <td style="text-align: right;">₱${formatNumberWithCommas(financialTotalRevenue.toFixed(2))}</td>
            </tr>
            <tr>
                <td>Less: Voids</td>
                <td>${formatNumberWithCommas(financialTotalVoids)}</td>
                <td style="text-align: right;">₱${formatNumberWithCommas(financialVoidAmount.toFixed(2))}</td>
            </tr>
        `;

        // Net Revenue (Gross Sales - Voids)
        const netRevenue = financialTotalRevenue - financialVoidAmount;
        const netSalesCount = financialTotalSales - financialTotalVoids;

        financialHTML += `
            <tr class="summary-total">
                <td><strong>Net Revenue</strong></td>
                <td><strong>${formatNumberWithCommas(netSalesCount)}</strong></td>
                <td style="text-align: right;"><strong>₱${formatNumberWithCommas(netRevenue.toFixed(2))}</strong></td>
            </tr>
        `;
        
        financialSummaryBody.innerHTML = financialHTML;
        
        // Populate Payment Methods
        const paymentMethodsBody = document.getElementById('paymentMethodsBody');
        const paymentMethodsSection = document.getElementById('paymentMethodsSection');
        
        if (data.payment_methods && data.payment_methods.length > 0) {
            let paymentHTML = '';
            data.payment_methods.forEach(payment => {
                paymentHTML += `
                    <tr>
                        <td>${escapeHtml(payment.payment_method)}</td>
                        <td>${formatNumberWithCommas(payment.transaction_count)}</td>
                        <td style="text-align: right;">₱${formatNumberWithCommas((parseFloat(payment.total_amount) || 0).toFixed(2))}</td>
                    </tr>
                `;
            });
            paymentMethodsBody.innerHTML = paymentHTML;
            paymentMethodsSection.style.display = 'block';
        } else {
            paymentMethodsBody.innerHTML = '<tr><td colspan="3" class="text-center">No payment data found for the selected period.</td></tr>';
            paymentMethodsSection.style.display = 'block';
        }
    }
    
    function showError(message) {
        const summaryBody = document.querySelector('.summary-body');
        summaryBody.innerHTML = `<div class="alert alert-danger">${message}</div>`;
    }
    
    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
    
    // Load initial report
    loadSummaryReport();
    
    // Add event listener to filter form
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();
        loadSummaryReport();
    });
});
</script>

<!-- footer -->
<?php
    // include "includes/footer.php";
?>
<!-- end footer -->
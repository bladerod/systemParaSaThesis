<?php
session_start();
if (!isset($_SESSION['employee_id'])) {
    header("location: login");
    exit();
}

require_once "php/db.php";

// Build filter conditions
$filterConditions = [];
$filterParams = [];

// Date From filter
if (!empty($_GET['date_from'])) {
    $filterConditions[] = "DATE(mr.renewal_date) >= ?";
    $filterParams[] = $_GET['date_from'];
}

// Date To filter
if (!empty($_GET['date_to'])) {
    $filterConditions[] = "DATE(mr.renewal_date) <= ?";
    $filterParams[] = $_GET['date_to'];
}

// Member filter
if (!empty($_GET['filter_member'])) {
    $filterConditions[] = "mr.members_id = ?";
    $filterParams[] = $_GET['filter_member'];
}

// Status filter
if (!empty($_GET['filter_status'])) {
    if ($_GET['filter_status'] == 'active') {
        $filterConditions[] = "mr.new_expiry > CURDATE()";
    } elseif ($_GET['filter_status'] == 'expired') {
        $filterConditions[] = "mr.new_expiry <= CURDATE()";
    }
}

// Build the query for renewal history
$renewalQuery = "
    SELECT 
        mr.renewal_id,
        mr.members_id,
        CONCAT(m.fname, ' ', m.lname) AS member_name,
        m.rfid_code,
        mr.renewal_date,
        mr.renewal_fee,
        mr.old_expiry,
        mr.new_expiry,
        CONCAT(e.fname, ' ', e.lname) AS processed_by
    FROM membership_renewals mr
    LEFT JOIN membership m ON mr.members_id = m.members_id
    LEFT JOIN employee e ON mr.processed_by = e.employee_id
    WHERE mr.isDeleted = 0
";

// Add filter conditions if any
if (!empty($filterConditions)) {
    $renewalQuery .= " AND " . implode(" AND ", $filterConditions);
}

$renewalQuery .= " ORDER BY mr.renewal_date DESC";

try {
    $renewalStmt = $conn->prepare($renewalQuery);
    $renewalStmt->execute($filterParams);
    $renewalHistory = $renewalStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    // Fallback to original query without filters
    $renewalQuery = "
        SELECT 
            mr.renewal_id,
            mr.members_id,
            CONCAT(m.fname, ' ', m.lname) AS member_name,
            m.rfid_code,
            mr.renewal_date,
            mr.renewal_fee,
            mr.old_expiry,
            mr.new_expiry,
            CONCAT(e.fname, ' ', e.lname) AS processed_by
        FROM membership_renewals mr
        LEFT JOIN membership m ON mr.members_id = m.members_id
        LEFT JOIN employee e ON mr.processed_by = e.employee_id
        WHERE mr.isDeleted = 0
        ORDER BY mr.renewal_date DESC
    ";
    $renewalStmt = $conn->prepare($renewalQuery);
    $renewalStmt->execute();
    $renewalHistory = $renewalStmt->fetchAll(PDO::FETCH_ASSOC);
}

// Calculate statistics based on filtered data
$totalRenewals = count($renewalHistory);
$totalRevenue = 0;
$renewalsThisMonth = 0;
$currentMonth = date('Y-m');

foreach ($renewalHistory as $renewal) {
    $totalRevenue += $renewal['renewal_fee'];
    if (date('Y-m', strtotime($renewal['renewal_date'])) === $currentMonth) {
        $renewalsThisMonth++;
    }
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage");
}
?>

<?php include "includes/sidebar.php"; ?>

<style>
    :root {
        --primary-color: #4f46e5;
        --primary-dark: #4338ca;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --info-color: #06b6d4;
        --dark-color: #1f2937;
        --light-bg: #f9fafb;
        --border-color: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    body {
        background-color: var(--light-bg);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: var(--dark-color);
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 1rem 1rem;
        box-shadow: var(--shadow-lg);
    }

    .page-header h1 {
        font-size: 1.875rem;
        font-weight: 700;
        margin: 0;
    }

    .page-header .breadcrumb {
        background: transparent;
        margin: 0;
        padding: 0;
    }

    .page-header .breadcrumb-item,
    .page-header .breadcrumb-item a {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.875rem;
    }

    .page-header .breadcrumb-item.active {
        color: white;
    }

    /* Statistics Cards */
    .stats-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
        height: 100%;
    }

    .stats-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .stats-card .icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stats-card.primary .icon-wrapper {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .stats-card.success .icon-wrapper {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .stats-card.warning .icon-wrapper {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .stats-card.info .icon-wrapper {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
    }

    .stats-card .stats-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 600;
        color: #6b7280;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .stats-card .stats-value {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--dark-color);
        margin: 0;
    }

    /* Filter Section */
    .filter-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        margin-bottom: 1.5rem;
    }

    .filter-card h6 {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1rem;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-control,
    .form-select {
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Buttons */
    .btn {
        padding: 0.625rem 1.25rem;
        font-weight: 500;
        font-size: 0.875rem;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark) 0%, #3730a3 100%);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        background: transparent;
    }

    .btn-outline-primary:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-1px);
    }

    .btn-outline-secondary {
        border: 2px solid var(--border-color);
        color: #6b7280;
        background: transparent;
    }

    .btn-outline-secondary:hover {
        background: var(--border-color);
        color: var(--dark-color);
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 1rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .table-card .card-header {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        border-bottom: 2px solid var(--border-color);
        padding: 1.25rem 1.5rem;
    }

    .table-card .card-header h5 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark-color);
        margin: 0;
    }

    .table-card .card-body {
        padding: 0;
    }

    /* Table Styles */
    .table {
        margin: 0;
    }

    .table thead th {
        background: #f9fafb;
        color: #6b7280;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 1rem 1.25rem;
        border-bottom: 2px solid var(--border-color);
    }

    .table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f9fafb;
    }

    .table tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        font-size: 0.875rem;
    }

    .member-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .member-avatar {
        width: 40px;
        height: 40px;
        border-radius: 0.5rem;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.125rem;
    }

    .member-details h6 {
        margin: 0;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark-color);
    }

    .member-details p {
        margin: 0;
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* Badges */
    .badge {
        padding: 0.375rem 0.75rem;
        font-weight: 500;
        font-size: 0.75rem;
        border-radius: 0.375rem;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-secondary {
        background: #f3f4f6;
        color: #6b7280;
    }

    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: #d1d5db;
        margin-bottom: 1rem;
    }

    .empty-state h5 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #6b7280;
        margin: 0;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 1.5rem;
        }

        .stats-card .stats-value {
            font-size: 1.5rem;
        }

        .filter-card .row > div {
            margin-bottom: 1rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
        }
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
</style>
<?php include "includes/side_Bar.php"; ?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php include "includes/nav_bar.php"; ?>

    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Membership Renewal History</h5>
                    </div>
                    <div class="action-buttons">
                        <button class="btn btn-info pdf-btn" style="padding: 5px 20px; height: 40px;" onclick="downloadPDF()">
                            <i class="fas fa-download me-2"></i> Save as PDF
                        </button>
                        <button class="btn btn-success" onclick="exportToExcel()">
                            <i class="fas fa-file-excel me-2"></i>Export Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-card">
            <h6>Filter Options</h6>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Member</label>
                    <select class="form-select" name="filter_member">
                        <option value="">All Members</option>
                        <?php
                        $membersQuery = "SELECT members_id, CONCAT(fname, ' ', lname) as member_name FROM membership WHERE isActive = 1 ORDER BY member_name";
                        $membersStmt = $conn->prepare($membersQuery);
                        $membersStmt->execute();
                        $members = $membersStmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        foreach($members as $member): 
                            $selected = (isset($_GET['filter_member']) && $_GET['filter_member'] == $member['members_id']) ? 'selected' : '';
                        ?>
                            <option value="<?= $member['members_id'] ?>" <?= $selected ?>>
                                <?= htmlspecialchars($member['member_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control" name="date_from" value="<?= $_GET['date_from'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control" name="date_to" value="<?= $_GET['date_to'] ?? '' ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2" style="margin-top: 45px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Apply
                    </button>
                    <a href="membership_renewal_history" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Renewal History Table -->
        <div class="table-card">
            <div class="card-header">
                <h5><i class="fas fa-history me-2"></i>Renewal History</h5>
            </div>
            <div class="card-body ">
                <div class="table-responsive p-3">
                    <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Renewal Date</th>
                                <th>Old Expiry</th>
                                <th>New Expiry</th>
                                <th>Fee</th>
                                <th>Processed By</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($renewalHistory)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fas fa-history"></i>
                                            <h5>No Renewal History Found</h5>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($renewalHistory as $renewal): ?>
                                    <tr>
                                        <td>
                                            <div class="member-info">
                                                <div class="member-details">
                                                    <h6><?php echo htmlspecialchars($renewal['member_name']); ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($renewal['renewal_date'])); ?></td>
                                        <td><?php echo $renewal['old_expiry'] ? date('M j, Y', strtotime($renewal['old_expiry'])) : '<span class="text-muted">N/A</span>'; ?></td>
                                        <td><strong ><?php echo date('M j, Y', strtotime($renewal['new_expiry'])); ?></strong></td>
                                        <td><strong >₱<?php echo number_format($renewal['renewal_fee'], 2); ?></strong></td>
                                        <td><?php echo htmlspecialchars($renewal['processed_by']); ?></td>
                                        <td>
                                            <?php
                                            $newExpiry = new DateTime($renewal['new_expiry']);
                                            $today = new DateTime();
                                            $isActive = $newExpiry > $today;
                                            ?>
                                            <span class="badge <?php echo $isActive ? 'badge-success' : 'badge-secondary'; ?>">
                                                <?php echo $isActive ? 'Complete' : 'Incomplete'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    function downloadPDF() {
    // Get the current date for the filename
    const currentDate = new Date().toISOString().split('T')[0];
    const filename = `SPOT777CAFE_Renewal_History_${currentDate}`;
    
    // Show loading message
    Swal.fire({
        title: 'Generating PDF',
        text: 'Please wait while we prepare your report...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Create PDF content
    const pdfContent = `
        <div style="font-family: Arial, sans-serif; padding: 20px; background: white; color: black;">
            <!-- Header -->
            <div style="text-align: center; margin-bottom: 30px; border-bottom: 3px solid #5e3517; padding-bottom: 20px;">
                <h1 style="color: #5e3517; margin: 0; font-size: 28px; font-weight: bold;">SPOT777CAFE</h1>
                <h2 style="color: #333; margin: 10px 0; font-size: 20px;">Membership Renewal History Report</h2>
                <p style="margin: 0; color: #666;">Generated on: ${new Date().toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                })}</p>
            </div>
            
            <!-- Renewal History Table -->
            <table style="width: 100%; border-collapse: collapse; font-size: 10px; margin: 0 auto;">
                <thead>
                    <tr>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Member</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Renewal Date</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Old Expiry</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">New Expiry</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: right; font-weight: bold;">Fee</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Processed By</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($renewalHistory as $renewal): ?>
                        <tr>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;"><?php echo htmlspecialchars($renewal['member_name']); ?></td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;"><?php echo date('M j, Y', strtotime($renewal['renewal_date'])); ?></td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;"><?php echo $renewal['old_expiry'] ? date('M j, Y', strtotime($renewal['old_expiry'])) : 'N/A'; ?></td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;"><?php echo date('M j, Y', strtotime($renewal['new_expiry'])); ?></td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: right;">₱<?php echo number_format($renewal['renewal_fee'], 2); ?></td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;"><?php echo htmlspecialchars($renewal['processed_by']); ?></td>
                            <td style="border: 1px solid #999; padding: 6px 4px; text-align: center;">
                                <?php
                                $newExpiry = new DateTime($renewal['new_expiry']);
                                $today = new DateTime();
                                echo $newExpiry > $today ? 'Complete' : 'Incomplete';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    `;
    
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
}

// Helper function for number formatting
function formatNumberWithCommas(number) {
    if (typeof number === 'string') {
        const num = number.replace(/,/g, '');
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
</script>
<script>

    $(document).ready(function() {
        const dataTable = new simpleDatatables.DataTable("#datatablesSimple", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Search renewals...",
                perPage: "{select} entries per page",
                noRows: "No renewals found",
                info: "Showing {start} to {end} of {rows} renewals"
            }
        });
    });

    function exportToExcel() {
        const table = document.querySelector('#datatablesSimple');
        const wb = XLSX.utils.table_to_book(table, {sheet: "Renewal History"});
        XLSX.writeFile(wb, "membership_renewal_history_" + new Date().toISOString().split('T')[0] + ".xlsx");
    }

    // Sidebar toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidenav = document.querySelector('.sidenav');
        const mainContent = document.querySelector('.main-content');
        
        if (sidebarToggle && sidenav && mainContent) {
            sidebarToggle.addEventListener('click', function() {
                if (window.innerWidth >= 900) {
                    sidenav.classList.toggle('sidenav-hidden');
                    mainContent.classList.toggle('main-content-expanded');
                }
            });
        }
        
        window.addEventListener('resize', function() {
            if (window.innerWidth < 900) {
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
document.addEventListener('DOMContentLoaded', function() {
    setupMobileSidebar();
    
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
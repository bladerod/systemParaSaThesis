<?php
session_start();
if(!(isset($_SESSION['employee_id']))){
    header("location:login.php");
}
require_once "php/db.php";
require_once "php/function.php";
$showGender = showGender();
$genderUpdate = showGender();
$members = displayMembers();

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

// Handle member deletion
if (isset($_GET['delete_member'])) {
    $hashed_member_id = $_GET['delete_member'];
    
    try {
        // Find the actual member ID from the MD5 hash
        $allMembers = $conn->query("SELECT members_id FROM membership WHERE isActive=1")->fetchAll(PDO::FETCH_ASSOC);
        $actualId = null;
        
        foreach($allMembers as $member) {
            if(md5($member['members_id']) === $hashed_member_id) {
                $actualId = $member['members_id'];
                break;
            }
        }
        
        if ($actualId) {
            // Use soft delete instead of hard delete
            $deleteQuery = "UPDATE membership SET isActive = 0, isDeleted = 1 WHERE members_id = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->execute([$actualId]);
            
            if ($deleteStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Member deleted successfully!";
            } else {
                $_SESSION['error_message'] = "Member not found or already deleted.";
            }
        } else {
            $_SESSION['error_message'] = "Member not found.";
        }
        
        header("Location: members.php");
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: members.php");
        exit;
    }
}

// Get member data for editing if member_id is in URL
$memberData = [];
if(isset($_GET['member_id'])) {
    try {
        $allMembers = $conn->query("SELECT * FROM membership WHERE isActive=1")->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($allMembers as $member) {
            if(md5($member['members_id']) === $_GET['member_id']) {
                $memberData = $member;
                break;
            }
        }
        
        if(empty($memberData)) {
            $_SESSION['error_message'] = "Member not found";
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }
}

// Process update if form is submitted
if(isset($_POST['update_member'])) {
    $allMembers = $conn->query("SELECT * FROM membership WHERE isActive=1")->fetchAll(PDO::FETCH_ASSOC);
    
    $actualId = null;
    foreach($allMembers as $member) {
        if(md5($member['members_id']) === $_POST['member_id']) {
            $actualId = $member['members_id'];
            break;
        }
    }
    
    if($actualId) {
        // Get form data
        $fname = $_POST['fname'] ?? '';
        $lname = $_POST['lname'] ?? '';
        $email = $_POST['email'] ?? '';
        $birthdate = $_POST['birthdate'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $rfid_code = $_POST['rfid_code'] ?? '';
        
        try {
            // Update member in database - FIXED: removed extra comma
            $updateQuery = "UPDATE membership SET 
                            fname = ?, 
                            lname = ?, 
                            email = ?, 
                            birthdate = ?, 
                            gender_id = ?, 
                            rfid_code = ? 
                            WHERE members_id = ?";
            
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->execute([
                $fname, 
                $lname, 
                $email, 
                $birthdate, 
                $gender, 
                $rfid_code, 
                $actualId
            ]);
            
            if ($updateStmt->rowCount() > 0) {
                $_SESSION['success_message'] = "Member updated successfully!";
            } else {
                $_SESSION['error_message'] = "No changes made or member not found.";
            }
            
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Member not found.";
    }
    
    // Redirect to avoid form resubmission
    header("Location: members.php");
    exit();
}



$filterConditions = [];
$filterParams = [];

// Status filter
if (!empty($_GET['filter_status'])) {
    if ($_GET['filter_status'] == 'active') {
        $filterConditions[] = "m.validityPeriod > CURDATE()";
    } elseif ($_GET['filter_status'] == 'expired') {
        $filterConditions[] = "m.validityPeriod <= CURDATE()";
    }
}

// Gender filter
if (!empty($_GET['filter_gender'])) {
    $filterConditions[] = "m.gender_id = ?";
    $filterParams[] = $_GET['filter_gender'];
}

// Date From filter (created date)
if (!empty($_GET['date_from'])) {
    $filterConditions[] = "DATE(m.createdIn) >= ?";
    $filterParams[] = $_GET['date_from'];
}

// Date To filter (created date)
if (!empty($_GET['date_to'])) {
    $filterConditions[] = "DATE(m.createdIn) <= ?";
    $filterParams[] = $_GET['date_to'];
}

// Get members with filters
$membersQuery = "
    SELECT 
        m.members_id,
        CONCAT(m.fname, ' ', m.lname) AS name,
        m.email,
        m.birthdate,
        g.gender,
        m.rfid_code,
        m.createdIn,
        m.validityPeriod,
        m.isActive,
        m.isDeleted
    FROM membership m
    LEFT JOIN gender g ON m.gender_id = g.gender_id
    WHERE m.isActive = 1 AND m.isDeleted = 0
";

// Add filter conditions if any
if (!empty($filterConditions)) {
    $membersQuery .= " AND " . implode(" AND ", $filterConditions);
}

$membersQuery .= " ORDER BY m.createdIn DESC";

try {
    $membersStmt = $conn->prepare($membersQuery);
    $membersStmt->execute($filterParams);
    $members = $membersStmt;
} catch (PDOException $e) {
    // Fallback to original query without filters
    $members = displayMembers();
}

?>

<!-- sidebar -->
<?php include "includes/sidebar.php"; ?>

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

.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}
.badge.bg-warning {
    color: #000 !important;
    background-color: #ffc107 !important;
}

.badge.bg-success {
    background-color: #28a745 !important;
}

.badge.bg-danger {
    background-color: #dc3545 !important;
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
</style>

<?php include "./includes/side_Bar.php"; ?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
<!-- Navbar -->
<?php include "includes/nav_bar.php";?>
<!--end navbar -->
    <div class="container-fluid py-4">
        <!-- filter -->
        <div class="filter-card bg-white p-3 mb-3" style="border-radius: 14px;">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="filter_status">
                        <option value="">All Status</option>
                        <option value="active" <?= (isset($_GET['filter_status']) && $_GET['filter_status'] == 'active') ? 'selected' : '' ?>>Active</option>
                        <option value="expired" <?= (isset($_GET['filter_status']) && $_GET['filter_status'] == 'expired') ? 'selected' : '' ?>>Expired</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="filter_gender">
                        <option value="">All Genders</option>
                        <?php
                        $genderOptions = showGender();
                        if ($genderOptions && $genderOptions->rowCount() > 0): 
                            while($gender = $genderOptions->fetch(PDO::FETCH_ASSOC)): 
                                $selected = (isset($_GET['filter_gender']) && $_GET['filter_gender'] == $gender['gender_id']) ? 'selected' : '';
                        ?>
                            <option value="<?= htmlspecialchars($gender['gender_id']) ?>" <?= $selected ?>>
                                <?= htmlspecialchars($gender['gender']) ?>
                            </option>
                        <?php 
                            endwhile; 
                        endif; 
                        ?>
                    </select>
                </div>
                <!-- <div class="col-md-2">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control" name="date_from" value="<?= $_GET['date_from'] ?? '' ?>">
                </div>
                <div class="col-md-2
                ">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control" name="date_to" value="<?= $_GET['date_to'] ?? '' ?>">
                </div> -->
                <div class="col-md-4 d-flex align-items-end gap-2" style="margin-top: 44px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Apply
                    </button>
                    <a href="members.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </form>
        </div>
      <div class="card mb-4 p-3">
          <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0 text-dark fw-semibold">Membership Management</h5>
            <div class="action-buttons">
                <button type="button" class="btn btn-info pdf-btn" onclick="downloadPDF()">
                    <i class="fas fa-download me-2"></i> Save as PDF
                </button>
            </div>
          </div>
          <div class="card-body p-0">
          <div class="table-responsive">
                <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                    <thead class="small text-uppercase text-muted bg-light">
                        <tr>
                            <th class="ps-4">Name</th>
                            <th>Email</th>
                            <!-- <th>Birthdate</th> -->
                            <!-- <th>Gender</th> -->
                            <th>Created In</th>
                            <th>Validity Period</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $members->fetch()): 
                            $validityDate = strtotime($row['validityPeriod']);
                            $currentDate = time();
                            $daysUntilExpiry = floor(($validityDate - $currentDate) / (60 * 60 * 24));
                            
                            // Determine badge color and text
                            if ($validityDate < $currentDate) {
                                $badgeClass = 'bg-danger'; // Expired - Red
                                $statusText = 'Expired';
                            } elseif ($daysUntilExpiry <= 30) {
                                $badgeClass = 'bg-warning'; // Expiring soon - Orange/Yellow
                                $statusText = 'Expiring Soon';
                            } else {
                                $badgeClass = 'bg-success'; // Active - Green
                                $statusText = 'Active';
                            }
                        ?>
                        <tr class="border-top">
                            <td class="ps-4">
                                <div class="d-flex align-items-center text-dark">
                                    <div class="fw-semibold"><?= htmlspecialchars($row['name']) ?></div>
                                </div>
                            </td>
                            <td><p class=" text-dark"><?= htmlspecialchars($row['email']) ?></p></td>
                            <td><p class=" text-dark"><?= date('M d, Y', strtotime($row['createdIn'])) ?></p></td>
                            <td><p class=" text-dark"><?= date('M d, Y', strtotime($row['validityPeriod'])) ?></p></td>
                            <td>
                                <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                <?php if ($daysUntilExpiry <= 30 && $daysUntilExpiry > 0): ?>
                                    <small class="text-muted d-block">(<?= $daysUntilExpiry ?> days left)</small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                        data-bs-target="#viewMemberModal" data-member-id="<?= md5($row['members_id']) ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="members.php?member_id=<?= md5($row['members_id']) ?>" class="btn btn-sm" style="border: solid 1px #43A047;">
                                        <i class="fas fa-edit" style="color: #43A047;"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger delete-member-btn" 
                                        data-member-id="<?= md5($row['members_id']) ?>"
                                        data-member-name="<?= htmlspecialchars($row['name']) ?>">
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

<!-- Edit Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: #5e3517;">
                <h5 class="modal-title text-white" id="updateModalLabel">
                    <i class="fa fa-edit text-white"></i>
                    Edit Member
                </h5>
            </div>
            <?php if(!empty($memberData)): ?>
            <form id="updateMemberForm" method="POST" action="members.php">
                <input type="hidden" name="update_member" value="1">
                <input type="hidden" name="member_id" value="<?= isset($_GET['member_id']) ? htmlspecialchars($_GET['member_id']) : '' ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="fname" id="edit_fname" value="<?= htmlspecialchars($memberData['fname'] ?? '') ?>" required onkeypress="return /[a-z]/i.test(event.key)">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="lname" id="edit_lname" value="<?= htmlspecialchars($memberData['lname'] ?? '') ?>" required onkeypress="return /[a-z]/i.test(event.key)">
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Birthdate</label>
                                <input type="date" class="form-control" name="birthdate" id="edit_birthdate" value="<?= htmlspecialchars($memberData['birthdate'] ?? '') ?>" max="<?= date('Y-m-d', strtotime('-18 years')); ?>" required>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                            <div class="form-group">
                                <label for="">Gender</label>
                                <select class="form-control" name="gender" id="edit_gender" required>
                                    <option value="">Select Gender</option>
                                    <?php 
                                    // Get fresh gender data for the dropdown
                                    $genderOptions = showGender();
                                    if ($genderOptions && $genderOptions->rowCount() > 0): 
                                        while($gender = $genderOptions->fetch(PDO::FETCH_ASSOC)): 
                                            $selected = ($gender['gender_id'] == ($memberData['gender_id'] ?? '')) ? 'selected' : '';
                                    ?>
                                        <option value="<?= htmlspecialchars($gender['gender_id']) ?>" <?= $selected ?>>
                                            <?= htmlspecialchars($gender['gender']) ?>
                                        </option>
                                    <?php 
                                        endwhile; 
                                    else: 
                                    ?>
                                        <option value="">No Gender Available</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col col-lg-6">
                             <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="edit_email" value="<?= htmlspecialchars($memberData['email'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">RFID Code</label>
                                <input type="text" class="form-control" name="rfid_code" id="edit_rfid" value="<?= htmlspecialchars($memberData['rfid_code'] ?? '') ?>" minlength="10" maxlength="20" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 23px;">Update Member</button>
                </div>
            </form>
            <?php else: ?>
                <div class="modal-body">
                    <div class="alert alert-warning">No member data found.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- end update modal -->

<!-- View Member Modal -->
<div class="modal fade" id="viewMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #5e3517;">
                <h5 class="modal-title text-white">Member Details</h5>
            </div>
            <div class="modal-body" id="viewMemberModalBody">
                <!-- Content will be loaded here via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
function downloadPDF() {
    // Get the current date for the filename
    const currentDate = new Date().toISOString().split('T')[0];
    const filename = `SPOT777CAFE_Members_List_${currentDate}`;
    
    // Show loading message
    Swal.fire({
        title: 'Generating PDF',
        text: 'Please wait while we prepare your report...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Get table data from the page
    const tableRows = document.querySelectorAll('#datatablesSimple tbody tr');
    let tableContent = '';
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 5) {
            const name = cells[0].textContent.trim();
            const email = cells[1].textContent.trim();
            const createdIn = cells[2].textContent.trim();
            const validityPeriod = cells[3].textContent.trim();
            const statusBadge = cells[4].querySelector('.badge');
            const statusText = statusBadge ? statusBadge.textContent.trim() : 'Unknown';
            
            // Determine color based on status text
            let statusColor;
            if (statusText === 'Expired') {
                statusColor = '#dc3545'; // Red
            } else if (statusText === 'Expiring Soon') {
                statusColor = '#ffc107'; // Orange/Yellow
            } else {
                statusColor = '#28a745'; // Green
            }
            
            tableContent += `
                <tr>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">${name}</td>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">${email}</td>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">${createdIn}</td>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: left;">${validityPeriod}</td>
                    <td style="border: 1px solid #999; padding: 6px 4px; text-align: center; color: ${statusColor}; font-weight: bold;">${statusText}</td>
                </tr>
            `;
        }
    });
    
    // Create PDF content
    const pdfContent = `
        <div style="font-family: Arial, sans-serif; padding: 20px; background: white; color: black;">
            <!-- Header -->
            <div style="text-align: center; margin-bottom: 30px; border-bottom: 3px solid #5e3517; padding-bottom: 20px;">
                <h1 style="color: #5e3517; margin: 0; font-size: 28px; font-weight: bold;">SPOT777CAFE</h1>
                <h2 style="color: #333; margin: 10px 0; font-size: 20px;">Membership List Report</h2>
                <p style="margin: 0; color: #666;">Generated on: ${new Date().toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                })}</p>
            </div>
            
            <!-- Status Legend -->
            <div style="margin-top: 20px; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 9px; margin-bottom: 20px;">
                <strong>Status Legend:</strong> 
                <span style="color: #28a745; margin-left: 10px;">■ Active</span>
                <span style="color: #ffc107; margin-left: 10px;">■ Expiring Soon (≤30 days)</span>
                <span style="color: #dc3545; margin-left: 10px;">■ Expired</span>
            </div>

            <!-- Members Table -->
            <table style="width: 100%; border-collapse: collapse; font-size: 10px; margin: 0 auto;">
                <thead>
                    <tr>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Name</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Email</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Created Date</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: left; font-weight: bold;">Validity Period</th>
                        <th style="border: 1px solid #333; padding: 8px; background: #5e3517; color: white; text-align: center; font-weight: bold;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    ${tableContent}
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
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    <?php if(isset($_SESSION['success_message'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= $_SESSION['success_message'] ?>',
            timer: 3000,
            showConfirmButton: true
        });
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['error_message'])): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= $_SESSION['error_message'] ?>',
            timer: 4000,
            showConfirmButton: true
        });
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    // Auto-open edit modal when member_id is in URL
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('member_id')) {
        const editModal = new bootstrap.Modal(document.getElementById('updateModal'));
        editModal.show();
        
        // Add event listener to properly close the modal and remove URL parameter
        editModal._element.addEventListener('hidden.bs.modal', function() {
            // Remove the member_id parameter without reloading
            const newUrl = window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
            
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

    // Handle delete buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-member-btn')) {
            const button = e.target.closest('.delete-member-btn');
            const memberId = button.getAttribute('data-member-id');
            const memberName = button.getAttribute('data-member-name');
            
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete the member: ${memberName}. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `members.php?delete_member=${memberId}`;
                }
            });
        }
    });

    // View Member Modal
    const viewMemberModal = document.getElementById('viewMemberModal');
    if (viewMemberModal) {
        viewMemberModal.addEventListener('show.bs.modal', async function(event) {
            const button = event.relatedTarget;
            const memberId = button.getAttribute('data-member-id');
            const modalBody = document.getElementById('viewMemberModalBody');
            
            if (!modalBody || !memberId) return;
            
            modalBody.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading member details...</p>
                </div>
            `;
            
            try {
                // Load member basic information
                const memberResponse = await fetch(`php/get_member.php?id=${memberId}`);
                if (!memberResponse.ok) throw new Error('Failed to load member data');
                
                const memberData = await memberResponse.json();
                if (!memberData.success) throw new Error(memberData.message || 'Failed to load member data');
                
                // Load frequently purchased items
                const purchasesResponse = await fetch(`php/get_member_transactions.php?member_id=${memberData.data.members_id}`);
                let purchasesData = { success: false, products: [] };
                
                if (purchasesResponse.ok) {
                    purchasesData = await purchasesResponse.json();
                }
                
                const formatDate = (dateString) => {
                    if (!dateString) return 'N/A';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric' 
                    });
                };
                
                const getGenderDisplay = (genderData) => {
                    if (!genderData) return 'N/A';
                    if (typeof genderData === 'string') return genderData;
                    if (genderData.gender) return genderData.gender;
                    if (genderData.gender_id) {
                        // Map gender_id to gender name
                        const genderMap = {
                            1: 'Male',
                            2: 'Female',
                            3: 'Other'
                        };
                        return genderMap[genderData.gender_id] || 'N/A';
                    }
                    return 'N/A';
                };



                // Build the HTML content
                let modalContent = `
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Personal Information</h6>
                            <p><strong>Name:</strong> ${memberData.data.fname} ${memberData.data.lname}</p>
                            <p><strong>Email:</strong> ${memberData.data.email}</p>
                            <p><strong>Birthdate:</strong> ${formatDate(memberData.data.birthdate)}</p>
                            <p><strong>Gender:</strong> ${getGenderDisplay(memberData.data.gender || memberData.data)}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Membership Information</h6>
                            <p><strong>RFID Code:</strong> ${memberData.data.rfid_code}</p>
                            <p><strong>Created:</strong> ${formatDate(memberData.data.createdIn)}</p>
                            <p><strong>Valid From:</strong> ${formatDate(memberData.data.validityFrom)}</p>
                            <p><strong>Valid To:</strong> ${formatDate(memberData.data.validityPeriod)}</p>
                            <p><strong>Status:</strong> ${memberData.data.isActive ? 'Active' : 'Inactive'}</p>
                        </div>
                    </div>
                `;
                
                // Add Frequently Purchased Items section - matching transactionModals.php styling
                modalContent += `
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3">Frequently Purchased Items</h5>
                `;
                
                if (purchasesData.success && purchasesData.products && purchasesData.products.length > 0) {
                    modalContent += `
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0" id="memberFrequentProductsTable" style="width:100%">
                                <thead class="small text-uppercase" style="background-color: #614c3d;">
                                    <tr>
                                        <th class="text-white">Product</th>
                                        <th class="text-white">Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    purchasesData.products.forEach(product => {
                        modalContent += `
                            <tr>
                                <td>${product.product}</td>
                                <td>${product.quantity}</td>
                            </tr>
                        `;
                    });
                    
                    modalContent += `
                                </tbody>
                            </table>
                        </div>
                    `;
                } else {
                    modalContent += `
                        <div class="text-center py-4">
                            <i class='bx bx-package' style="font-size: 3rem; color: #6c757d; margin-bottom: 15px;"></i>
                            <p class="text-muted mb-0">No purchase history found for this member.</p>
                        </div>
                    `;
                }
                
                modalContent += `
                        </div>
                    </div>
                `;
                
                modalBody.innerHTML = modalContent;
                
                // Initialize DataTable if there are products
               if (purchasesData.success && purchasesData.products && purchasesData.products.length > 0) {
                    setTimeout(() => {
                        const table = document.getElementById('memberFrequentProductsTable');
                        if (table) {
                            // Check if DataTable is already initialized and destroy it
                            if (table._api) {
                                table._api.destroy();
                            }
                            
                            // Initialize DataTable with vanilla JS
                            const dataTable = new simpleDatatables.DataTable('#memberFrequentProductsTable', {
                                perPage: 5,
                                perPageSelect: [5, 10, 25],
                                sortable: true,
                                searchable: true,
                                fixedHeight: false
                            });
                            
                            // Store reference to the API
                            table._api = dataTable;
                        }
                    }, 100);
                }
                
            } catch (error) {
                console.error('Error loading member details:', error);
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error loading member details: ${error.message}
                    </div>
                `;
            }
        });
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
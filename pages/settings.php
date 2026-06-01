<?php 
session_start();
if(!(isset($_SESSION['role']))){
    header("location:login.php");
}
$role = $_SESSION['role'];
if($role === 'Cashier'){
    header("location: errorPage.php");
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

require_once "php/function.php";

$showRole = showRole();
$showStatus = showStatus();

$employee_id = $_SESSION['employee_id'];
$EmployeeData = [];
try {
    global $conn;
    $query = "SELECT * FROM employee WHERE employee_id = ?";
    $result = $conn->prepare($query);
    $result->execute([$employee_id]);
    $EmployeeData = $result->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching employee data: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_account_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $result = updatePassword($current_password, $new_password, $confirm_password);
    
    if ($result['success']) {
        $_SESSION['password_change_success'] = $result['message'];
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = $result['message'];
    }
    
    header("Location: ../pages/settings.php");
    exit();
}

// Handle Account Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_account_settings'])) {
    $result = updateAccountSettings($employee_id, $_POST);
    
    if ($result['success']) {
        $_SESSION['account_update_success'] = $result['message'];
        // Refresh employee data
        $query = "SELECT * FROM employee WHERE employee_id = ?";
        $result = $conn->prepare($query);
        $result->execute([$employee_id]);
        $EmployeeData = $result->fetch(PDO::FETCH_ASSOC);
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = $result['message'];
    }
    
    header("Location: settings.php");
    exit();
}

//tax
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_tax_rate'])) {
    $new_tax_rate = $_POST['tax_rate'];
    $result = updateTaxRate($new_tax_rate);
    
    if ($result['success']) {
        $_SESSION['tax_update_success'] = $result['message'];
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = $result['message'];
    }
    
    header("Location: ../pages/settings.php");
    exit();
}

// Handle Membership Price Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_membership_price'])) {
    $membership_price = $_POST['membership_price'];
    $result = updateMembershipPrice($membership_price);
    
    if ($result['success']) {
        $_SESSION['membership_update_success'] = $result['message'];
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = $result['message'];
    }
    
    header("Location: settings.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_membership_renew_price'])) {
    $membership_renew_price = $_POST['membership_renew_price'];
    $result = updateMembershipRenewPrice($membership_renew_price);
    
    if ($result['success']) {
        $_SESSION['membership_update_success'] = $result['message'];
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = $result['message'];
    }
    
    header("Location: settings.php");
    exit();
}

// Handle Membership Discount Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_membership_discount'])) {
    $membership_discount = $_POST['membership_discount'];
    $result = updateMembershipDiscount($membership_discount);
    
    if ($result['success']) {
        $_SESSION['membership_update_success'] = $result['message'];
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = $result['message'];
    }
    
    header("Location: settings.php");
    exit();
}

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
    
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<?php
    include "./includes/side_Bar.php";
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
   
<?php include "includes/nav_bar.php";?>

    <div class="container-fluid py-4">
        <h4 class="mb-0 text-dark fw-semibold mb-3">Settings</h4>
        <div class="card inventory-card">
            <div class="card-header bg-white p-0">
                
            </div>
            <div class="card-body p-3">
                <ul class="nav nav-tabs" id="content" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active m-0" style="color: #5e3517;" id="pills-membership-tab" data-bs-toggle="pill" data-bs-target="#pills-membership" type="button" role="tab" aria-controls="pills-membership" aria-selected="true">
                            Membership
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link m-0" style="color: #5e3517;" id="pills-tax-tab" data-bs-toggle="pill" data-bs-target="#pills-tax" type="button" role="tab" aria-controls="pills-tax" aria-selected="false">
                            Tax
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="content">
                    <div class="tab-pane fade show active" id="pills-membership" role="tabpanel" aria-labelledby="pills-membership-tab" tabindex="0">
                        <?php 
                            $memberprice = membershipPrice();
                            $memberdiscount = membershipDiscount();
                            $memberRenew = membershipRenew();
                            
                            $price_row = $memberprice->fetch();
                            $discount_row = $memberdiscount->fetch();
                            $renew_row = $memberRenew->fetch();
                        ?>
                        <h5 class="mb-0 text-dark fw-semibold mb-3 mt-3">Membership Settings</h5>
                        
                        <!-- Membership Price Form -->
                        <form action="" method="POST" id="membershipPriceForm">
                            <div class="mb-3">
                                <label class="form-label">Membership Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input class="form-control" type="number" name="membership_price" id="membership_price" 
                                        min="0" step="0.01" 
                                        value="<?php echo htmlspecialchars($price_row['price'] ?? '0'); ?>" 
                                        style="text-align: right;"
                                        required>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col col-lg-10"></div>
                                <div class="col col-lg-2">
                                    <button type="submit" name="update_membership_price" class="btn btn-primary">
                                        Save Price
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Membership Renewal Price -->
                        <form action="" method="POST" id="membershipRenewForm">
                            <div class="mb-3">
                                <label class="form-label">Membership Renewal Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input class="form-control" type="number" name="membership_renew_price" id="membership_renew_price" 
                                        min="0" step="0.01" 
                                        value="<?php echo htmlspecialchars($renew_row['price'] ?? '0'); ?>" 
                                        style="text-align: right;"
                                        required>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col col-lg-10"></div>
                                <div class="col col-lg-2">
                                    <button type="submit" name="update_membership_renew_price" class="btn btn-primary">
                                        Save Renewal Price
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Membership Discount Form -->
                        <form action="" method="POST" id="membershipDiscountForm">
                            <div class="mb-3">
                                <label class="form-label">Member Discount</label>
                                <div class="input-group">
                                    <span class="input-group-text">%</span>
                                    <input class="form-control" type="number" name="membership_discount" id="membership_discount" 
                                        min="0" max="100" 
                                        value="<?php echo htmlspecialchars($discount_row['discount'] ?? '0'); ?>" 
                                        style="text-align: right;"
                                        required>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col col-lg-10"></div>
                                <div class="col col-lg-2">
                                    <button type="submit" name="update_membership_discount" class="btn btn-primary">
                                        Save Discount
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-tax" role="tabpanel" aria-labelledby="pills-tax-tab" tabindex="0">
                        <?php 
                            $tax_rate = tax_rate();
                            $percent = "%";
                            while($row = $tax_rate->fetch()):
                        ?>
                        <h5 class="mb-0 text-dark fw-semibold mb-3 mt-3">Tax</h5>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Value Added Tax(VAT)</label>
                                <div class="input-group">
                                    <span class="input-group-text">%</span>
                                    <input class="form-control" type="number" name="tax_rate" id="tax_rate" 
                                    min="0" max="100" 
                                    value="<?php echo htmlspecialchars($row['tax_rate']); ?>" 
                                    style="text-align: right;"
                                    required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col col-lg-10">

                                </div>
                                <div class="col col-lg-2">
                                    <button type="submit" name="update_tax_rate" class="btn btn-primary">
                                        Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                        <?php endwhile; ?>
                        <div class="mt-5">
                            <h5 class="mb-3 text-dark fw-semibold">Tax Rate Change History</h5>
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date & Time</th>
                                            <th>Changed By</th>
                                            <th>Old Rate</th>
                                            <th>New Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $taxHistory = getTaxRateHistory();
                                        if ($taxHistory && $taxHistory->rowCount() > 0) {
                                            while($history = $taxHistory->fetch(PDO::FETCH_ASSOC)) {
                                                $change = $history['new_rate'] - $history['old_rate'];
                                                $change_class = $change > 0 ? 'text-success' : ($change < 0 ? 'text-danger' : 'text-muted');
                                                $change_symbol = $change > 0 ? '+' : '';
                                                
                                                echo "<tr>";
                                                echo "<td>" . date('M j, Y g:i A', strtotime($history['change_date'])) . "</td>";
                                                echo "<td>" . htmlspecialchars($history['fname'] . ' ' . $history['lname']) . "</td>";
                                                echo "<td>" . htmlspecialchars($history['old_rate']) . "%</td>";
                                                echo "<td>" . htmlspecialchars($history['new_rate']) . "%</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='5' class='text-center text-muted'>No tax rate change history found</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>    
        </div>
    </div>
</main>
<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="../assets/js/plugins/chartjs.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    setupMobileSidebar();
    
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
    
    // Sidebar toggle functionality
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

    <?php if (isset($_SESSION['alert_message'])): ?>
        Swal.fire({
            icon: '<?php echo $_SESSION['alert_type'] === 'success' ? 'success' : 'error'; ?>',
            title: '<?php echo $_SESSION['alert_type'] === 'success' ? 'Success!' : 'Error!'; ?>',
            text: '<?php echo $_SESSION['alert_message']; ?>',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
        <?php
        // Clear the session variables after displaying
        unset($_SESSION['alert_message']);
        unset($_SESSION['alert_type']);
        ?>
    <?php endif; ?>

    // Show success message for Tax rate update
    <?php if (isset($_SESSION['tax_update_success'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $_SESSION['tax_update_success']; ?>',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
        <?php unset($_SESSION['tax_update_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['membership_update_success'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $_SESSION['membership_update_success']; ?>',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
        <?php unset($_SESSION['membership_update_success']); ?>
    <?php endif; ?>
});
</script>
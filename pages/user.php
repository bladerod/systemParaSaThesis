<?php
session_start();
if(!(isset($_SESSION['employee_id']))){
    header("location:login.php");
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}

require_once "php/db.php";
require_once "php/function.php";
require_once "php/updateemployee.php";
$result_employee = displayEmployee();
$showGender = showGender();
$showRole = showRole();
$showStatus = showStatus();

$EmployeeData = [];
if(isset($_GET['employee_id'])) {
    // Find the actual employee ID from the MD5 hash
    $allEmployees = $conn->query("SELECT employee_id FROM employee")->fetchAll(PDO::FETCH_ASSOC);
    $actualId = null;
    
    foreach($allEmployees as $employee) {
        if(md5($employee['employee_id']) === $_GET['employee_id']) {
            $actualId = $employee['employee_id'];
            break;
        }
    }
    
    if($actualId) {
        $EmployeeData = showEmployeeData($actualId);
        if(!empty($EmployeeData)) {
            $EmployeeData = $EmployeeData[0];
        }
    }
}

// Process update if form is submitted
if(isset($_POST['update_employee'])) {
    $allEmployees = $conn->query("SELECT employee_id FROM employee")->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($_POST['pword']) || !empty($_POST['confirm_pword'])) {
        if ($_POST['pword'] !== $_POST['confirm_pword']) {
            $_SESSION['error_message'] = 'Password and confirm password do not match';
            header("Location: user");
            exit();
        }
    }

    $actualId = null;
    foreach($allEmployees as $employee) {
        if(md5($employee['employee_id']) === $_POST['employee_id']) {
            $actualId = $employee['employee_id'];
            break;
        }
    }
    
    if($actualId) {
        updateEmployee();
        $_SESSION['update_success'] = true;
        header("Location: user");
        exit();
    } else {
        $_SESSION['error_message'] = 'Employee not found';
        header("Location: user");
        exit();
    }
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
    
    .modal-header {
        border-radius: 0.5rem 0.5rem 0 0;
    }
    
    .form-control {
        border-radius: 0.375rem;
        padding: 0.5rem 0.75rem;
    }
    
    .action-buttons .btn {
        margin-right: 0.25rem;
        min-width: 70px;
    }
    
    .product-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 180px;
        border: 1px solid #e9ecef;
    }
    .is-valid {
    border-color: #28a745 !important;
}

.is-invalid {
    border-color: #dc3545 !important;
}

.username-feedback, .phone-feedback {
    font-size: 0.875rem;
}

/* Loading state for button */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.name-feedback {
    font-size: 0.875rem;
    margin-top: 0.25rem !important;
}

/* Ensure proper spacing for the name fields */
.row .col-lg-6:first-child .form-group {
    position: relative;
}
.fname-feedback, .lname-feedback {
    font-size: 0.875rem;
    margin-top: 0.25rem !important;
}

.name-validation-container {
    border-top: 1px solid #dee2e6;
    padding-top: 10px;
    margin-top: 10px;
}

.fullname-feedback {
    font-weight: 500;
}

.text-warning {
    color: #ffc107 !important;
}

.text-info {
    color: #0dcaf0 !important;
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
                    <h5 class="mb-0 text-dark fw-semibold">User Table</h5>
                    <a type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                        <i class="fas fa-plus me-1"></i>
                        New User
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-hover align-middle mb-0">
                            <thead class="small text-uppercase text-muted bg-light">
                                <tr>
                                    <th class="ps-4">Profile</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $result_employee->fetch()): ?>
                                <tr class="border-top">
                                    <td class="ps-4">
                                        <?php if (!empty($row['image_path'])): ?>
                                            <img src="uploads/employees/<?= htmlspecialchars($row['image_path']) ?>" 
                                                alt="Profile" class="rounded-circle" width="40" height="40">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-black"><?= htmlspecialchars($row['name']) ?></div>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-black">
                                            <?= htmlspecialchars($row['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-black">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group" role="group">
                                            <a href="#" class="btn btn-sm btn-outline-primary edit-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#updateModal" 
                                            data-employee-id="<?= md5($row['employee_id']) ?>">
                                                <i class="fas fa-edit" style="color: #43A047;"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger delete-employee-btn" 
                                                data-employee-id="<?= $row['employee_id'] ?>"
                                                data-employee-name="<?= htmlspecialchars($row['name']) ?>">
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
    <!-- edit Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, #5e3517 0%, #5e3517 35%, #5e3517 100%);">
                <h1 class="modal-title fs-5 text-white" id="updateModalLabel">Edit User</h1>
            </div>
            <div class="modal-body">
                <?php if(!empty($EmployeeData)): ?>
                <form action="user?employee_id=<?= isset($_GET['employee_id']) ? htmlspecialchars($_GET['employee_id']) : ''; ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="employee_id" value="<?= isset($_GET['employee_id']) ? htmlspecialchars($_GET['employee_id']) : ''; ?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col col-lg-4">
                                <!-- First Name -->
                                <div class="form-group">
                                    <label for="">Firstname</label>
                                    <input type="text" class="form-control" name="fname" value="<?= htmlspecialchars($EmployeeData['fname'] ?? ''); ?>" placeholder="Enter your firstname..." oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                                </div>
                            </div>
                            <div class="col col-lg-4">
                                <!-- Last Name -->
                                <div class="form-group">
                                    <label for="">Lastname</label>
                                    <input type="text" class="form-control" name="lname" value="<?= htmlspecialchars($EmployeeData['lname'] ?? ''); ?>" placeholder="Enter your lastname..." oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                                </div>
                            </div>
                            <div class="col col-lg-4">
                                <!-- Birthdate -->
                                <div class="form-group">
                                    <label for="">Birthdate</label>
                                    <input type="date" class="form-control" name="date" id="birthdate" 
                                        value="<?= htmlspecialchars($EmployeeData['birthdate'] ?? ''); ?>" 
                                        max="<?= date('Y-m-d', strtotime('-18 years')); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col col-lg-6">
                                <div class="form-group">
                                    <label for="">Username</label>
                                    <input type="text" class="form-control" name="txtUsername" value="<?= htmlspecialchars($EmployeeData['user_name'] ?? ''); ?>" placeholder="Enter your username..." required>
                                </div>
                            </div>
                            <div class="col col-lg-6">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" name="phoneNumber" value="<?= htmlspecialchars($EmployeeData['phone_number'] ?? ''); ?>" placeholder="Ex. 09XXXXXXXXX" required minlength="10" maxlength="11" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col col-lg-6">
                                <div class="form-group">
                                    <label for="">Change Password</label>
                                    <input type="password" class="form-control" name="pword" placeholder="Enter new password...">
                                    <small class="text-muted">Leave blank to keep current password</small>
                                </div>
                            </div>
                            <div class="col col-lg-6">
                                <div class="form-group">
                                    <label for="">Confirm Password</label>
                                    <input type="password" class="form-control" name="confirm_pword" placeholder="Confirm new password...">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col col-lg-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status" required>
                                        <option disabled selected><sub>Select Status</sub></option>
                                        <?php if (!empty($showStatus)): ?>
                                            <?php foreach ($showStatus as $row): ?>
                                                 <?php $selected = ($row['status_id'] == ($EmployeeData['status'] ?? '')) ? 'selected' : ''; ?>
                                                    <option value="<?= htmlspecialchars($row['status_id']) ?>" <?= $selected; ?>>
                                                        <?= htmlspecialchars($row['status']) ?>
                                                    </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col col-lg-6">
                                <div class="form-group">
                                    <label>Role</label>
                                    <select class="form-control" name="role" required>
                                        <option disabled selected><sub>Select Role</sub></option>
                                        <?php if (!empty($showRole)): ?>
                                            <?php foreach ($showRole as $row): ?>
                                                 <?php $selected = ($row['roleID'] == ($EmployeeData['roleID'] ?? '')) ? 'selected' : ''; ?>
                                                    <option value="<?= htmlspecialchars($row['roleID']) ?>" <?= $selected; ?>>
                                                        <?= htmlspecialchars($row['role']) ?>
                                                    </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                 <div class="col col-lg-6">
                                    <label>Profile Picture</label>
                                    <input type="file" class="form-control" name="employee_image" id="employee_image" accept="image/png, image/jpeg">
                                    <small class="text-muted">Leave empty to keep current image</small>
                                 </div>
                                 <div class="col col-lg-6">
                                    <div id="currentImageContainer" class="mt-2" style="display: flex; justify-content: center;">
                                        <?php if (!empty($EmployeeData['image_path'])): ?>
                                            <img id="currentProductImage" src="uploads/employees/<?= $EmployeeData['image_path'] ?>" style="max-width: 200px; max-height: 100px;" class="img-thumbnail">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-light d-flex mt-4 align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                                <i class="fas fa-user text-muted" style="font-size: 40px;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                 </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <input type="submit" class="btn btn-primary" style="padding: 12px 20px;" name="update_employee" value="Edit User">
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<!--  addEmployeeModal -->
<div class="modal fade " id="addEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, #5e3517 0%,  #5e3517 35%,  #5e3517 100%);">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Add User</h1>
            </div>
            <div class="modal-body">
            <form id="employeeForm" action="php/adduser" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col col-lg-4">
                        <div class="form-group">
                            <label>Firstname</label>
                            <input type="text" class="form-control" name="fname" id="fname" placeholder="Ex. Juan" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                        </div>
                    </div>
                    <div class="col col-lg-4">
                        <div class="form-group">
                            <label for="">Lastname</label>
                            <input type="text" class="form-control" name="lname" id="lname" placeholder="Ex. Dela Cruz" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                        </div>
                    </div>
                    <div class="col col-lg-4">
                        <div class="form-group">
                            <label for="">Birthdate</label>
                            <input type="date" class="form-control" name="date" id="birthdate" 
                                 max="<?= date('Y-m-d', strtotime('-18 years')); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col col-lg-6">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" name="txtUsername" id="txtUsername" placeholder="Enter username" required>
                        </div>
                    </div>
                    <div class="col col-lg-6">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" name="phoneNumber" id="phoneNumber" placeholder="Ex. 09XXXXXXXXX" required minlength="10" maxlength="11" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                    </div>
                </div>
                <!-- <div class="row">
                    <div class="col col-lg-6">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="pword" id="password" placeholder="Enter password" required minlength="6">
                        </div>
                    </div>
                    <div class="col col-lg-6">
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" class="form-control" name="confirm_pword" id="confirm_password" placeholder="Confirm password" required minlength="6">
                            <div class="invalid-feedback" id="password-error"></div>
                        </div>
                    </div>
                </div> -->
                <div class="row">
                    <div class="col col-lg-6">
                        <div class="form-group">
                            <label>Role</label>
                            <select class="form-control  " name="role" required>
                                <option disabled selected><sub>Select Role</sub></option>
                                <?php if (!empty($showRole)): ?>
                                    <?php foreach ($showRole as $row): ?>
                                        <?php if (is_array($row)): ?>
                                            <option value="<?= htmlspecialchars($row['roleID']) ?>">
                                                <?= htmlspecialchars($row['role']) ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col col-lg-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control  " name="status" required>
                                <option disabled selected><sub>Select Status</sub></option>
                                <?php if (!empty($showStatus)): ?>
                                    <?php foreach ($showStatus as $row): ?>
                                        <?php if (is_array($row)): ?>
                                            <option value="<?= htmlspecialchars($row['status_id']) ?>">
                                                <?= htmlspecialchars($row['status']) ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Profile Picture</label>
                    <input type="file" class="form-control" name="employee_image" id="employee_image" accept="image/png, image/jpeg">
                    <small class="text-muted">Only PNG and JPEG files are allowed (max 2MB)</small>
                </div>
            </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="validateEmployeeBtn" style="padding: 12px 20px;" class="btn btn-primary" data-bs-dismiss="modal">Add</button>
            </div>
        </div>
    </div>
</div>
                
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
        
        // Clear the session data after showing
        <?php unset($_SESSION['new_employee']); ?>
    });
</script>
<?php endif; ?>




<script>
document.addEventListener('DOMContentLoaded', function() {
    // Separate real-time first name validation
    const fnameInput = document.getElementById('fname');
    let fnameTimeout;
    
    if (fnameInput) {
        fnameInput.addEventListener('input', function() {
            clearTimeout(fnameTimeout);
            const fname = this.value.trim();
            
            if (fname.length < 2) {
                this.classList.remove('is-valid', 'is-invalid');
                const feedbackElement = this.closest('.form-group').querySelector('.fname-feedback');
                if (feedbackElement) feedbackElement.remove();
                return;
            }
            
            fnameTimeout = setTimeout(() => {
                fetch('php/check_employee.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `fname=${encodeURIComponent(fname)}&checkType=fname`
                })
                .then(response => response.json())
                .then(data => {
                    const fnameGroup = this.closest('.form-group');
                    let feedbackElement = fnameGroup.querySelector('.fname-feedback');
                    
                    if (!feedbackElement) {
                        feedbackElement = document.createElement('div');
                        feedbackElement.className = 'fname-feedback mt-1 small';
                        fnameGroup.appendChild(feedbackElement);
                    }
                    
                    if (!data.available) {
                        feedbackElement.innerHTML = `<span class="text-warning"><i class="fas fa-exclamation-triangle"></i> ${data.count} employees have this first name</span>`;
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    } else {
                        if (data.count > 0) {
                            feedbackElement.innerHTML = `<span class="text-info"><i class="fas fa-info-circle"></i> ${data.count} employee(s) have this first name</span>`;
                        } else {
                            feedbackElement.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> First name available</span>';
                        }
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                })
                .catch(error => {
                    console.error('First name check error:', error);
                });
            }, 600);
        });
    }
    
    // Separate real-time last name validation
    const lnameInput = document.getElementById('lname');
    let lnameTimeout;
    
    if (lnameInput) {
        lnameInput.addEventListener('input', function() {
            clearTimeout(lnameTimeout);
            const lname = this.value.trim();
            
            if (lname.length < 2) {
                this.classList.remove('is-valid', 'is-invalid');
                const feedbackElement = this.closest('.form-group').querySelector('.lname-feedback');
                if (feedbackElement) feedbackElement.remove();
                return;
            }
            
            lnameTimeout = setTimeout(() => {
                fetch('php/check_employee.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `lname=${encodeURIComponent(lname)}&checkType=lname`
                })
                .then(response => response.json())
                .then(data => {
                    const lnameGroup = this.closest('.form-group');
                    let feedbackElement = lnameGroup.querySelector('.lname-feedback');
                    
                    if (!feedbackElement) {
                        feedbackElement = document.createElement('div');
                        feedbackElement.className = 'lname-feedback mt-1 small';
                        lnameGroup.appendChild(feedbackElement);
                    }
                    
                    if (!data.available) {
                        feedbackElement.innerHTML = `<span class="text-warning"><i class="fas fa-exclamation-triangle"></i> ${data.count} employees have this last name</span>`;
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    } else {
                        if (data.count > 0) {
                            feedbackElement.innerHTML = `<span class="text-info"><i class="fas fa-info-circle"></i> ${data.count} employee(s) have this last name</span>`;
                        } else {
                            feedbackElement.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Last name available</span>';
                        }
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                })
                .catch(error => {
                    console.error('Last name check error:', error);
                });
            }, 600);
        });
    }
    
    // Combined full name validation (when both fields have values)
    function checkFullNameAvailability() {
        const fname = fnameInput.value.trim();
        const lname = lnameInput.value.trim();
        
        if (fname.length < 2 || lname.length < 2) {
            return;
        }
        
        fetch('php/check_employee.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `fname=${encodeURIComponent(fname)}&lname=${encodeURIComponent(lname)}&checkType=fullname`
        })
        .then(response => response.json())
        .then(data => {
            // Show full name validation in the first name field (or create a separate area)
            const nameContainer = document.querySelector('.name-validation-container');
            let fullNameFeedback = nameContainer ? nameContainer.querySelector('.fullname-feedback') : null;
            
            if (!nameContainer) {
                // Create container if it doesn't exist
                const newContainer = document.createElement('div');
                newContainer.className = 'name-validation-container mt-2';
                fnameInput.closest('.row').after(newContainer);
                fullNameFeedback = document.createElement('div');
                fullNameFeedback.className = 'fullname-feedback small';
                newContainer.appendChild(fullNameFeedback);
            }
            
            if (!fullNameFeedback) {
                fullNameFeedback = document.createElement('div');
                fullNameFeedback.className = 'fullname-feedback small';
                nameContainer.appendChild(fullNameFeedback);
            }
            
            if (!data.available) {
                fullNameFeedback.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle"></i> Employee "${fname} ${lname}" already exists!</span>`;
                fnameInput.classList.add('is-invalid');
                lnameInput.classList.add('is-invalid');
            } else {
                fullNameFeedback.innerHTML = `<span class="text-success"><i class="fas fa-check-circle"></i> Full name "${fname} ${lname}" is available</span>`;
                // Don't remove valid classes from individual name checks
            }
        })
        .catch(error => {
            console.error('Full name check error:', error);
        });
    }
    
    // Trigger full name check when both fields are filled
    if (fnameInput && lnameInput) {
        fnameInput.addEventListener('blur', checkFullNameAvailability);
        lnameInput.addEventListener('blur', checkFullNameAvailability);
    }
    
    // Real-time username availability check (keep existing)
    const usernameInput = document.querySelector('input[name="txtUsername"]');
    if (usernameInput) {
        let usernameTimeout;
        usernameInput.addEventListener('input', function() {
            clearTimeout(usernameTimeout);
            const username = this.value.trim();
            
            if (username.length < 3) {
                return;
            }
            
            usernameTimeout = setTimeout(() => {
                fetch('php/check_employee.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `username=${encodeURIComponent(username)}&checkType=username`
                })
                .then(response => response.json())
                .then(data => {
                    const usernameGroup = this.closest('.form-group');
                    let feedbackElement = usernameGroup.querySelector('.username-feedback');
                    
                    if (!feedbackElement) {
                        feedbackElement = document.createElement('div');
                        feedbackElement.className = 'username-feedback mt-1 small';
                        usernameGroup.appendChild(feedbackElement);
                    }
                    
                    if (!data.available) {
                        feedbackElement.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Username already taken</span>';
                        this.classList.add('is-invalid');
                    } else {
                        feedbackElement.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Username available</span>';
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                })
                .catch(error => {
                    console.error('Username check error:', error);
                });
            }, 500);
        });
    }
    
    // Real-time phone number validation (keep existing)
    const phoneInput = document.querySelector('input[name="phoneNumber"]');
    if (phoneInput) {
        let phoneTimeout;
        phoneInput.addEventListener('input', function() {
            clearTimeout(phoneTimeout);
            const phoneNumber = this.value.trim();
            
            if (phoneNumber.length < 10) {
                return;
            }
            
            phoneTimeout = setTimeout(() => {
                fetch('php/check_employee.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `phoneNumber=${encodeURIComponent(phoneNumber)}&checkType=phone`
                })
                .then(response => response.json())
                .then(data => {
                    const phoneGroup = this.closest('.form-group');
                    let feedbackElement = phoneGroup.querySelector('.phone-feedback');
                    
                    if (!feedbackElement) {
                        feedbackElement = document.createElement('div');
                        feedbackElement.className = 'phone-feedback mt-1 small';
                        phoneGroup.appendChild(feedbackElement);
                    }
                    
                    if (!data.available) {
                        feedbackElement.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Phone number already registered</span>';
                        this.classList.add('is-invalid');
                    } else {
                        feedbackElement.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Phone number available</span>';
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                })
                .catch(error => {
                    console.error('Phone check error:', error);
                });
            }, 500);
        });
    }
    
    document.getElementById('validateEmployeeBtn').addEventListener('click', function() {

        // Get form values
        const fname = document.getElementById('fname').value;
        const lname = document.getElementById('lname').value;
        const phoneNumber = document.querySelector('input[name="phoneNumber"]').value;
        const username = document.querySelector('input[name="txtUsername"]').value;
        const birthdate = document.getElementById('birthdate').value; // Add this line
        
        // Check if any field has invalid state
        const invalidFields = document.querySelectorAll('.is-invalid');
        if (invalidFields.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: 'Please fix the highlighted fields before submitting.',
                confirmButtonColor: '#3085d6',
            });
            return;
        }
        
        // Basic validation (remove password checks)
        if (!fname || !lname || !phoneNumber || !username || !birthdate) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Please fill in all required fields',
                confirmButtonColor: '#3085d6',
            });
            return;
        }
        
        // Show loading state
        const validateBtn = document.getElementById('validateEmployeeBtn');
        const originalText = validateBtn.innerHTML;
        validateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';
        validateBtn.disabled = true;
        
        // Send AJAX request to check if employee exists
        fetch('php/check_employee.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `fname=${encodeURIComponent(fname)}&lname=${encodeURIComponent(lname)}&phoneNumber=${encodeURIComponent(phoneNumber)}&username=${encodeURIComponent(username)}&checkType=all`
        })
        .then(response => response.json())
        .then(data => {
            // Reset button state
            validateBtn.innerHTML = originalText;
            validateBtn.disabled = false;
            
            if (data.error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message,
                    confirmButtonColor: '#3085d6',
                });
                return;
            }
            
            if (data.exists) {
                // Show detailed error messages
                let errorMessage = 'Cannot create account because:<br><ul>';
                data.errors.forEach(error => {
                    errorMessage += `<li>${error}</li>`;
                });
                errorMessage += '</ul>';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Failed!',
                    html: errorMessage,
                    confirmButtonColor: '#3085d6',
                });
            } else {
                // All validations passed, submit the form
                document.getElementById('employeeForm').submit();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Reset button state
            validateBtn.innerHTML = originalText;
            validateBtn.disabled = false;
            
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An error occurred while validating the form. Please try again.',
                confirmButtonColor: '#3085d6',
            });
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle edit button clicks - fixed version
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const employeeId = this.getAttribute('data-employee-id');
            
            // Update the modal form action URL
            const form = document.querySelector('#updateModal form');
            if (form) {
                form.action = `user?employee_id=${employeeId}`;
            }
            
            // Load the employee data via AJAX
            fetch(`user?employee_id=${employeeId}&ajax=1`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && Object.keys(data).length > 0) {
                        // Populate the form fields with the employee data
                        document.querySelector('input[name="fname"]').value = data.fname || '';
                        document.querySelector('input[name="lname"]').value = data.lname || '';
                        document.querySelector('input[name="txtUsername"]').value = data.user_name || '';
                        document.querySelector('input[name="phoneNumber"]').value = data.phone_number || '';
                        
                        // Set role dropdown
                        const roleSelect = document.querySelector('select[name="role"]');
                        if (roleSelect) {
                            Array.from(roleSelect.options).forEach(option => {
                                if (option.value == data.roleID) {
                                    option.selected = true;
                                }
                            });
                        }
                        
                        // Set status dropdown
                        const statusSelect = document.querySelector('select[name="status"]');
                        if (statusSelect) {
                            Array.from(statusSelect.options).forEach(option => {
                                if (option.value == data.isActive) {
                                    option.selected = true;
                                }
                            });
                        }
                        
                        // Update image preview if exists
                        const imagePreview = document.getElementById('currentProductImage');
                        if (data.image_path) {
                            imagePreview.src = `uploads/employees/${data.image_path}`;
                        }
                    } else {
                        console.error('No employee data received');
                    }
                })
                .catch(error => {
                    console.error('Error loading employee data:', error);
                    // Swal.fire({
                    //     icon: 'error',
                    //     title: 'Error!',
                    //     text: 'Failed to load employee data',
                    //     confirmButtonColor: '#3085d6',
                    // });
                });
            // Show the modal
            // const modal = new bootstrap.Modal(document.getElementById('updateModal'));
            // modal.show();
        });
    });
});
</script>

<script>
// Handle success messages with SweetAlert (similar to category.php)
<?php if (isset($_SESSION['update_success']) && $_SESSION['update_success']): ?>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Employee information has been successfully updated',
            confirmButtonColor: '#3085d6',
        });
        <?php unset($_SESSION['update_success']); ?>
    });
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'update_failed'): ?>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Failed to update employee information',
            confirmButtonColor: '#3085d6',
        });
    });
<?php endif; ?>
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Use event delegation for delete buttons
    document.addEventListener('click', function(e) {
        // Check if delete button was clicked
        if (e.target.closest('.delete-employee-btn')) {
            const button = e.target.closest('.delete-employee-btn');
            const employeeId = button.getAttribute('data-employee-id');
            const employeeName = button.getAttribute('data-employee-name');
            
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete the employee: ${employeeName}. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to delete the employee
                    window.location.href = `php/deleteemployee.php?employee_id=${employeeId}&delete=true`;
                }
            });
        }
    });
});
</script>
        <!-- update script -->
        <script>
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
        <!-- end update script -->



<script>
document.addEventListener('DOMContentLoaded', function() {
    const updateForm = document.querySelector('#updateModal form');
    if (updateForm) {
        updateForm.addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="pword"]').value;
            const confirmPassword = document.querySelector('input[name="confirm_pword"]').value;
            
            // Only validate if password fields are filled
            if (password || confirmPassword) {
                if (password && confirmPassword) {
                    const strength = validatePasswordStrength(password);
                    
                    if (!strength.isValid) {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Weak Password!',
                            html: 'Please ensure your password meets all the security requirements:<br>' +
                                  '• At least 12 characters<br>' +
                                  '• One uppercase letter<br>' +
                                  '• One lowercase letter<br>' +
                                  '• One number<br>' +
                                  '• One special character',
                            confirmButtonColor: '#3085d6',
                        });
                        return;
                    }
                    
                    if (password !== confirmPassword) {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Password Mismatch!',
                            text: 'Password and confirm password do not match.',
                            confirmButtonColor: '#3085d6',
                        });
                        return;
                    }
                } else {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Incomplete Password!',
                        text: 'Please fill in both password fields or leave both empty.',
                        confirmButtonColor: '#3085d6',
                    });
                    return;
                }
            }
        });
    }
});
</script>
<script>
// Handle error messages with SweetAlert
<?php if (isset($_SESSION['error_message'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?php echo $_SESSION['error_message']; ?>',
            confirmButtonColor: '#3085d6',
        });
        <?php unset($_SESSION['error_message']); ?>
    });
<?php endif; ?>
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {  

    function validatePasswordStrength(password) {
        const requirements = {
            length: password.length >= 12,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[!@#$%^&*()\-_=+{};:,<.>]/.test(password)
        };
        
        return {
            isValid: Object.values(requirements).every(Boolean),
            requirements: requirements
        };
    }


    // Password validation for edit form
    function setupEditPasswordValidation() {
        const editPassword = document.querySelector('input[name="pword"]');
        const editConfirmPassword = document.querySelector('input[name="confirm_pword"]');
        
        if (editPassword && editConfirmPassword) {
            function validateEditPassword() {
                const password = editPassword.value;
                const confirmPassword = editConfirmPassword.value;
                
                // Get or create feedback elements
                let strengthFeedback = editPassword.closest('.form-group').querySelector('.password-strength-feedback');
                let confirmFeedback = editConfirmPassword.closest('.form-group').querySelector('.password-confirm-feedback');
                
                if (!strengthFeedback) {
                    strengthFeedback = document.createElement('div');
                    strengthFeedback.className = 'password-strength-feedback mt-1 small';
                    editPassword.closest('.form-group').appendChild(strengthFeedback);
                }
                
                if (!confirmFeedback) {
                    confirmFeedback = document.createElement('div');
                    confirmFeedback.className = 'password-confirm-feedback mt-1 small';
                    editConfirmPassword.closest('.form-group').appendChild(confirmFeedback);
                }
                
                // Validate password strength
                if (password) {
                    const strength = validatePasswordStrength(password);
                    
                    if (!strength.isValid) {
                        editPassword.classList.add('is-invalid');
                        editPassword.classList.remove('is-valid');
                        
                        let strengthMessage = '<div class="text-danger"><i class="fas fa-times-circle"></i> Password must contain:</div><ul class="small mt-1 mb-0 ps-3">';
                        if (!strength.requirements.length) strengthMessage += '<li>At least 12 characters</li>';
                        if (!strength.requirements.uppercase) strengthMessage += '<li>One uppercase letter</li>';
                        if (!strength.requirements.lowercase) strengthMessage += '<li>One lowercase letter</li>';
                        if (!strength.requirements.number) strengthMessage += '<li>One number</li>';
                        if (!strength.requirements.special) strengthMessage += '<li>One special character</li>';
                        strengthMessage += '</ul>';
                        
                        strengthFeedback.innerHTML = strengthMessage;
                    } else {
                        editPassword.classList.remove('is-invalid');
                        editPassword.classList.add('is-valid');
                        strengthFeedback.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Strong password</span>';
                    }
                } else {
                    editPassword.classList.remove('is-invalid', 'is-valid');
                    strengthFeedback.innerHTML = '';
                }
                
                // Validate password confirmation
                if (password && confirmPassword) {
                    if (password !== confirmPassword) {
                        editConfirmPassword.classList.add('is-invalid');
                        editConfirmPassword.classList.remove('is-valid');
                        confirmFeedback.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Passwords do not match</span>';
                    } else {
                        editConfirmPassword.classList.remove('is-invalid');
                        editConfirmPassword.classList.add('is-valid');
                        confirmFeedback.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Passwords match</span>';
                    }
                } else {
                    editConfirmPassword.classList.remove('is-invalid', 'is-valid');
                    confirmFeedback.innerHTML = '';
                }
            }
            
            // Add event listeners
            editPassword.addEventListener('input', validateEditPassword);
            editPassword.addEventListener('blur', validateEditPassword);
            editConfirmPassword.addEventListener('input', validateEditPassword);
            editConfirmPassword.addEventListener('blur', validateEditPassword);
        }
    }

    setupEditPasswordValidation();
    // Handle success messages with SweetAlert
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'New employee has been successfully added',
            confirmButtonColor: '#3085d6',
        });
    <?php endif; ?>
    
    <?php if (isset($_GET['delete_success']) && $_GET['delete_success'] == 1): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Employee has been successfully deleted',
            confirmButtonColor: '#3085d6',
        });
    <?php endif; ?>
    
    <?php if (isset($_GET['error']) && $_GET['error'] == 'password_mismatch'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Password and confirm password do not match',
            confirmButtonColor: '#3085d6',
        });
    <?php endif; ?>
    
});
</script>
        
<!-- check if the input is already existing in the database -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('employee_image').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('currentProductImage').src = e.target.result;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-btn')) {
            const button = e.target.closest('.edit-btn');
            const employeeId = button.getAttribute('data-employee-id');
            window.location.href = 'user?employee_id=' + employeeId;
        }
    });

    // Check if URL has MD5 hashed employee_id parameter and trigger edit modal
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('employee_id')) {
        const updateModal = new bootstrap.Modal(document.getElementById('updateModal'));
        updateModal.show();
        
        // Add event listener to properly close the modal and remove backdrop
        updateModal._element.addEventListener('hidden.bs.modal', function() {
            // Remove the employee_id parameter without reloading
            history.replaceState({}, document.title, window.location.pathname);
            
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
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
<!-- <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script> -->

    <!-- footer -->
    <?php
    //   include "includes/footer.php";
    ?>
  <!-- end footer -->
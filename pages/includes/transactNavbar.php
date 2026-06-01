    <!-- Navbar -->
    <nav class="navbar fixed-top navbar-main navbar-expand-lg px-0 shadow-none bg-white" id="navbarBlur" data-scroll="true" 
    style="z-index: 999; max-width: 2000px; width: 100%;">
    <div class="d-flex align-items-center">
            <div class="navbar-brand me-3">
                
                <img src="../assets/img/logo.png" class="me-2" alt="Logo" style="height: 40px; margin-left: 15px;">
                <span class="fw-bold text-dark">Spot777Coffee</span>
            </div>
            <div class="current-date ms-3 d-none d-md-block">
                <span class="badge bg-light text-dark p-2">
                    <i class="bx bx-calendar me-1"></i>
                    <span id="currentDate"><?php echo date('F j, Y'); ?></span>
                </span>
            </div>
        </div>
      <div class="container-fluid py-1 px-3">
      <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <!-- Search bar (optional) -->
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
 
            </div>
            
            <ul class="navbar-nav d-flex align-items-center justify-content-end">
                <!-- User profile dropdown -->
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <?php if (!empty($_SESSION['image_path'])): ?>
                                    <img src="../pages/uploads/employees/<?= $_SESSION['image_path']?>" class="avatar avatar-sm rounded-circle" style="border: 1px solid #000;">
                                <?php else: ?>
                                    <img src="../assets/img/profile-picture.png" class="avatar avatar-sm rounded-circle" style="border: 1px solid #000;">
                                <?php endif; ?>
                            </div>
                            <span class="d-none d-md-block font-weight-bold"><?=$_SESSION['name']?></span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="profileDropdown" style="margin-top: 0; transform: translateX(-20%);">
                    <li >
                        <span class="d-none d-md-block font-weight-bold text-center"><?=$_SESSION['name']?></span>
                        <small class="d-none d-md-block text-center"><?=$_SESSION['role']?></small>
                        <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                    </ul>
                </li>
            </ul>
        </div>
      </div>
    </nav>
    <!--end navbar -->
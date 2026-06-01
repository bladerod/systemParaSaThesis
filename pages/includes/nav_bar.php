<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl bg-white mt-3" id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-3">
        <!-- button for mobile sidebar -->
        <button class="navbar me-2 mobiletoggle" type="button" id="mobileSidebarToggle" style="padding: 8px 10px; border: solid rgb(255, 255, 255); border-radius: 8px; background-color: #fff;">
            <span class="navbar-icon"><i class="fa fa-bars" aria-hidden="true"></i></span>
        </button>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            </div>
            
            <ul class="navbar-nav d-flex align-items-center justify-content-end">
                

            <div class="dropdown me-2 ms-3">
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
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="profileDropdown">
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                       <span class="d-none d-md-block font-weight-bold text-center"><?=$_SESSION['name']?></span>
                        <small class="d-none d-md-block text-center"><?=$_SESSION['role']?></small>
                        <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
            </ul>
        </div>
      </div>
    </nav>

    <style>
    .destoptoggle{
        visibility: hidden;
    }
    button, .mobiletoggle{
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
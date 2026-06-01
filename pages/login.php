<?php 
session_start();
$comment = '';
$login_error = false;
if(isset($_GET['try'])){
    $login_error = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../assets/img/logo.png">
    <title>Spot777Coffee</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<style>
    body{
        background: url(../assets/img/spot777background.jpg);
        background-color: #cccccc;
        height: 100vh;
        background-position: center;
        background-size: cover;
    }
    .btn-login{
      background-color: #49270c;
      transition: all 0.3s;
    }
    .btn-login:hover{
      background-color:rgb(31, 17, 5);
      color: #fff;
    }
    .card {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    h5{
        color: #49270c;
    }
</style>
<body>
<section class="vh-100">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100" style="width: 1000px; margin-left: auto; margin-right: auto;">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-white" style="border-radius: 1rem;">
          <div class="card-body p-4 text-center">
          <div class="login-header mb-3" style="display: inline-block;">
                    <div class="">
                        <h5 class="card-title text-center pb-0 fs-4">Spot777Coffee</h5>
                        <p class="text-center small">Please log in to continue</p>
                        <!-- <img src="../assets/img/spotlogo.png" alt="Company Logo" style="width: 120px;"> -->
                    </div>
                 
              </div>
              
              <?php echo $comment; ?>
              
              <form action="process_login.php" method="POST">
                  <div class="mb-3">
                      <div class="input-group">
                          <span class="input-group-text"><i class="fa fa-user" style="color: #49270c;"  aria-hidden="true"></i></span>
                          <input type="text" class="form-control p-3" id="email" placeholder="Username" name="txtUname" required>
                      </div>
                  </div>
                  
                  <div class="mb-4">
                      <div class="input-group">
                          <span class="input-group-text"><i class="fas fa-lock" style="color: #49270c;"></i></span>
                          <input type="password" class="form-control p-3" id="password" placeholder="Password" name="txtPword" required>
                          <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                              <i class="fas fa-eye"></i>
                          </button>
                      </div>
                  </div>
                  
                  <div class="d-flex justify-content-between mb-4">

                  </div>
                  
                  <button type="submit" class="btn btn-login w-100 mb-3 text-white p-3">
                      <i class="fas fa-sign-in-alt me-2"></i>Login
                  </button>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    <?php if($login_error): ?>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: 'Invalid Username or Password.',
                confirmButtonColor: '#49270c',
                timer: 5000,
                timerProgressBar: true
            });
        });
   <?php endif; ?>
</script>
</body>
</html>
<!--
=========================================================
* Soft UI Dashboard 3 - v1.1.0
=========================================================

* Product Page: https://www.creative-tim.com/product/soft-ui-dashboard
* Copyright 2024 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/logo.png">
  <title>
    Spot777Cafe
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <!-- Material Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <!-- CSS Files -->
  <link id="pagestyle" href="../assets/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />

  <style>
    #sidebarToggle{
      --size: 40px;
    --icon-color: #4a5568;
    --hover-bg: #edf2f7;
    --active-bg: #e2e8f0;
    --transition-speed: 0.2s;
    
    width: var(--size);
    height: var(--size);
    border: none;
    background: transparent;
    border-radius: 8px;
    cursor: pointer;
    padding: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    transition: all var(--transition-speed) ease;
    outline: none;
    }
    #sidebarToggle:hover {
    background: var(--hover-bg);
    }
    .navbar-toggler {
        border: none;
        background: transparent;
        padding: 0.5rem;
        cursor: pointer;
    }
    
    .navbar-toggler-icon {
        display: inline-block;
        width: 1.5em;
        height: 1.5em;
        vertical-align: middle;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%280, 0, 0, 0.55%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 100%;
    }
    
    @media (min-width: 900px) {
        .sidenav {
            transition: all 0.3s ease;
        }
        
        .sidenav-hidden {
            transform: translateX(-200%);
            width: 0;
            overflow: hidden;
        }
        
        .main-content-expanded {
            margin-left: 0 !important;
        }
    }
</style>

  <style>
    
    .discount-btn.active {
        background-color: #3E2723;
        color: white;
        border-color: #3E2723;
    }
    .discount-btn {
        color: #3E2723;
        border-color: #3E2723;
    }
    .discount-btn:hover {
        color: #3E2723;
        border-color: #3E2723;
    }
    .btn-group a{
      padding: 10px;
    }
    .edit-btn{
      border: 1px solid #43A047;
    }
    .edit-btn:hover{
      border: 1px solid #43A047;
    }
    /* Add to your existing styles */
.table {
    --bs-table-bg: transparent;
    --bs-table-striped-bg: rgba(0, 0, 0, 0.02);
    --bs-table-hover-bg: rgba(0, 0, 0, 0.03);
}

.table th {
    font-weight: 500;
    letter-spacing: 0.5px;
    font-size: 0.75rem;
    padding: 0.75rem 1rem;
}

.table td {
    padding: 1rem;
    border-top: 1px solid #f0f0f0;
}

.badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.card-header {
    background-color: white;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
}
    /* Warning Modal Styles */
  #noPaymentMethodModal .modal-header {
      background-color: #ffc107 !important;
  }

  #noPaymentMethodModal .bx-error {
      font-size: 2.5rem;
      color: #ffc107;
  }

  #noPaymentMethodModal h5 {
      color: #212529;
      font-weight: 600;
      margin-bottom: 5px;
  }
.addbtn {
  font-size: 18px;
  display: inline-block;
  outline: 0;
  border: 0;
  cursor: pointer;
  will-change: box-shadow,transform;
  background: #5e3517;
  box-shadow: 0px 0.01em 0.01em rgb(45 35 66 / 40%), 0px 0.3em 0.7em -0.01em rgb(45 35 66 / 30%), inset 0px -0.01em 0px rgb(58 65 111 / 50%);
  padding: 0 2em;
  border-radius: 0.3em;
  color: #fff;
  height: 2.6em;
  text-shadow: 0 1px 0 rgb(0 0 0 / 40%);
  transition: box-shadow 0.15s ease, transform 0.15s ease;
}

.addbtn:hover {
  box-shadow: 0px 0.1em 0.2em rgb(45 35 66 / 40%), 0px 0.4em 0.7em -0.1em rgb(45 35 66 / 30%), inset 0px -0.1em 0px #F5F5DC ;
  transform: translateY(-0.1em);
}

.addbtn:active {
  box-shadow: inset 0px 0.1em 0.6em #F5F5DC ;
  transform: translateY(0em);
}
    .modal-footer{
        padding: 10px 5px 0 0;
    }
    .addbtn{
        background-color: #5E3517;
        border-radius: 10px;
        color: #fff;
        padding: 10px;
    }
    .addbtn:hover{
        background-color:  #757575;
        color: white;
        transition: ease .7s;
    }
    .btnSearch{
      outline:1px solid  #5E3517 !important;
    }

  .nav-link .nav-link-text{
    font-weight: bolder;
    font-size: 15px;
  }
  .nav-link.active .icon {
    background-color: rgba(0, 0, 0, 0.1); 
    border-radius: 4px; 
  }
  .nav-link i {
    font-weight: 400;
    color: #000; 
  }
  .nav-link.active i {
    color: #fff; 
  }
  .nav-item .nav-link.active .icon {
    background: linear-gradient(90deg, #5E3517 0%, #5E3517 35%, #5E3517 100%)!important; 
  }
  .btn-primary{
    background: linear-gradient(90deg, #43A047 0%, #43A047  35%, #43A047  100%)!important; 
    
  }
  .text-primary{
    color: #3db1b0;
  }

  .nav-link.active .nav-link-text {
    color: #808080; 
  }
  .table img {
      border: 2px solid #dee2e6;
  }

  #employee_image {
      padding: 3px;
  }
  @media print {
    body {
        width: 80mm;
        margin: 0;
        padding: 0;
        font-size: 12px;
        font-family: Arial, sans-serif;
    }
    * {
        box-sizing: border-box;
    }
    hr {
        border-top: 1px dashed #000;
    }
    .d-flex {
        display: flex;
    }
    .justify-content-between {
        justify-content: space-between;
    }
    .mb-1 {
        margin-bottom: 0.25rem;
    }
    .text-center {
        text-align: center;
    }
}
.body{
  background-color: #F5F5F5;
}
  </style>
</head>

<body class="g-sidenav-show body"></body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    ?>
    <script>
        
        window.location = "../Guest/Login.php";
    </script>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="../Assets/Templates/Main/images/favicon.png" type="">

  <title> MalabarTales </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="../Assets/Templates/Main/css/bootstrap.css" />

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css"
    integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ=="
    crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="../Assets/Templates/Main/css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="../Assets/Templates/Main/css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="../Assets/Templates/Main/css/responsive.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <!-- Custom dropdown styles -->
  <style>
    .dropdown-menu {
      border: none;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      padding: 10px 0;
      margin-top: 5px;
    }

    .dropdown-item {
      padding: 10px 20px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .dropdown-item:hover {
      background-color: #f8f9fa;
      color: #667eea;
      transform: translateX(5px);
    }

    .dropdown-item i {
      width: 16px;
      text-align: center;
    }

    .dropdown-divider {
      margin: 8px 0;
      border-top: 1px solid #e9ecef;
    }

    .cart_link {
      position: relative;
      margin-right: 15px;
    }

    .badge {
      position: absolute;
      top: -8px;
      right: -8px;
      font-size: 0.7rem;
      padding: 3px 6px;
      border-radius: 10px;
    }

    .user_link {
      color: #333;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 50%;
      transition: all 0.3s ease;
    }

    .user_link:hover {
      background-color: #f8f9fa;
      color: #667eea;
    }

    .dropdown-menu-right {
      right: 0;
      left: auto;
    }

    @media (max-width: 768px) {
      .dropdown-menu {
        position: static;
        float: none;
        width: 100%;
        margin-top: 0;
        box-shadow: none;
        border: 1px solid #e9ecef;
        border-radius: 0;
      }

      .dropdown-item {
        padding: 12px 20px;
      }
    }
  </style>

</head>

<body>

  <div class="hero_area">
    <!-- <div class="bg-box">
      <img src="../Assets/Templates/Main/images/hero-bg.jpg" alt="">
    </div> -->
    <!-- header section strats -->
    <header class="header_section" style="background-color: black;">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="HomePage.php">
            <span>
              MalabarTales
            </span>
          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  mx-auto ">
              <li class="nav-item active">
                <a class="nav-link" href="HomePage.php">Home <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="Viewfoods.php">View Food</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="ordersDropdown" role="button" data-toggle="dropdown"
                  aria-haspopup="true" aria-expanded="false">
                  Orders
                </a>
                <div class="dropdown-menu" aria-labelledby="ordersDropdown">
                  <a class="dropdown-item" href="Myorderdetails.php">
                    <i class="fas fa-shopping-cart"></i> My Cart
                  </a>
                  <a class="dropdown-item" href="MyOrderhead.php">
                    <i class="fas fa-list-alt"></i> My Orders
                  </a>

                </div>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-toggle="dropdown"
                  aria-haspopup="true" aria-expanded="false">
                  Account
                </a>
                <div class="dropdown-menu" aria-labelledby="accountDropdown">
                  <a class="dropdown-item" href="MyProfile.php">
                    <i class="fas fa-user"></i> My Profile
                  </a>
                  <a class="dropdown-item" href="Complaint.php">
                    <i class="fas fa-exclamation-triangle"></i> My Complaints
                  </a>


                </div>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../Guest/Logout.php">Logout</a>
              </li>
            </ul>

          </div>
        </nav>
      </div>
    </header>
    <!-- end header section -->
<?php
session_start();

// If Ticket Checker is already logged in, redirect to TicketCheckerHome.php
if (isset($_SESSION['ticket_checker_logged_in']) && $_SESSION['ticket_checker_logged_in'] === true) {
    header("Location: TCHome.php");
    exit();
}

// Show error message if login fails
if (isset($_GET['Failed'])) {
    echo "<script>alert('❌ Incorrect ID or Password');</script>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $pass = trim($_POST['pass'] ?? '');

    // Secure Ticket Checker login credentials
    $checker_username = "Ticket";
    $checker_password = "Ticket"; // Consider hashing this password in a real system

    if ($name === $checker_username && $pass === $checker_password) {
        $_SESSION['ticket_checker_logged_in'] = true;
        setcookie("ticket_checker_logged_in", "true", time() + 3600, "/"); // Cookie for .htaccess validation
        header("Location: TCHome.php");
        exit();
    } else {
        header("Location: TicketChecker.php?Failed");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>QR Code-based Smart Vehicle Parking Management System</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>

body {
            background-color: #f8f9fa;
        }
        .col-md-6 {
            max-width: 500px;
           
            margin: 10px auto;
            background: #fff;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .form-control, .btn {
            border-radius: 8px;
            
        }
        .form-control:focus {
    border-color: #4a00e0;
    box-shadow: 0 0 0 0.15rem rgba(74, 0, 224, 0.25); /* subtle gradient glow */
    outline: none;
}

   
</style>

</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>


   <!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <a href="#" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <h2 class="m-0 text-primary"><i class="fas fa-parking me-3"></i>Car Reservation System</h2>
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="index.php" class="nav-item nav-link"><i class="fas fa-home me-1"></i>Home</a>
            <a href="Administrator.php" class="nav-item nav-link"><i class="fas fa-user-shield me-1"></i>Administrator</a>
            <a href="TicketChecker.php" class="nav-item nav-link active"><i class="fas fa-qrcode me-1"></i>Ticket Checker</a>
            <a href="Users.php" class="nav-item nav-link"><i class="fas fa-users me-1"></i>Users</a>
        </div>
    </div>
</nav>
<!-- Navbar End --> 

    <!-- Page Header Start 
    <div class="container-fluid page-header mb-5 p-0">
        <div class="container-fluid page-header-inner py-5">
            <div class="container text-center">
                <nav aria-label="breadcrumb">
                </nav>
            </div>
        </div>
    </div>
     -->

    <!-- Contact Start -->
    <div class="container-xxl py-5">
        
        <div class="container">
           
            <div class="row g-4">
                <center>
                    <div class="col-md-6">
                    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                
                <h1 class="mb-3">Sign In</h1>
            </div>
                        <div class="wow fadeInUp" data-wow-delay="0.3s">
                            <form action="" method="post">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="subject" required="" name="name" placeholder="Name">
                                            <label for="subject">Name</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
    <div class="form-floating position-relative">
        <input type="password" class="form-control" id="ticketCheckerPass" required name="pass" placeholder="Password">
        <label for="ticketCheckerPass">Password</label>
        <i class="fas fa-eye position-absolute" id="toggleTicketCheckerPassword"
           style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>
    </div>
</div>

                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3" type="submit">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </center>
            </div>
            
        </div>
    </div>
    <!-- Contact End -->


    <script>
document.getElementById("toggleTicketCheckerPassword").addEventListener("click", function () {
    const passInput = document.getElementById("ticketCheckerPass");
    const type = passInput.getAttribute("type") === "password" ? "text" : "password";
    passInput.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
});
</script>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
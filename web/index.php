<?php




// Check for URL parameters and handle corresponding alerts
if (isset($_GET['Failed'])) {
    echo "<script>alert('Incorrect id and password');</script>";
}
if (isset($_GET['AlreadyUsed'])) {
    echo "<script>alert('Ticket Already Used');</script>";
}
if (isset($_GET['Invalid'])) {
    echo "<script>alert('Invalid Ticket');</script>";
}
if (isset($_GET['Success'])) {
    echo "<script>alert('Login Success');</script>";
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
    
  
 
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-secondary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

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
            <a href="index.php" class="nav-item nav-link active "><i class="fas fa-home me-1"></i>Home</a>
            <a href="Administrator.php" class="nav-item nav-link"><i class="fas fa-user-shield me-1"></i>Administrator</a>
            <a href="TicketChecker.php" class="nav-item nav-link"><i class="fas fa-qrcode me-1"></i>Ticket Checker</a>
            <a href="Users.php" class="nav-item nav-link"><i class="fas fa-users me-1 "></i>Users</a>
        </div>
    </div>
</nav>
<!-- Navbar End -->

<!-- Support Info Ribbon Start -->
<div class="support-ribbon-wrapper bg-white border-bottom py-2 shadow-sm overflow-hidden">
    <div class="support-ribbon-text text-muted d-flex align-items-center">
        <i class="fas fa-headset me-2 text-muted"></i>
        <span>Support Hours: Monday – Saturday, 8:00 AM – 10:00 PM |  <i class="fas fa-envelope me-1"></i> support@smartparking.com &nbsp; | &nbsp;
        <i class="fas fa-phone me-1"></i> +90 538 081 4062</span>
    </div>
</div>
<!-- Support Info Ribbon End -->

 <!-- Welcoming Section with Animated Text -->
<div class="text-center " style="padding-left: 0; padding-right: 0">
    <div class="welcome-card shadow-lg p-3 rounded" style="background: white;">
        <h2 class="display-3 mb-4 animated fadeInUp" style="animation-delay: 0.3s;">Smart Parking</h2>
        <p class="lead animated fadeInUp" style="animation-delay: 0.5s;">Effortless parking is just a click away. Reserve your spot and experience stress-free parking today.</p>
        <p class="mb-4 animated fadeInUp" style="animation-delay: 0.7s;">Our system guarantees smooth and quick parking with just a few easy steps!</p>
        
       <!-- Available Parking Spaces Section -->

       <h3 class="display-4 animated fadeInUp" style="animation-delay: 1s;">Available Parking Spaces</h3>
<div class="counter display-2 text-primary" id="available-spots">Loading...</div>
<p class="mt-3">Reserve your spot now before they're all taken!</p>
<button class="btn btn-primary mt-2" id="refresh-count">Refresh</button>

</div></div>
<script>
function animateCountUp(element, target) {
    let current = 0;
    const increment = Math.ceil(target / 20); // speed based on value

    const counterInterval = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(counterInterval);
        } else {
            element.textContent = current;
        }
    }, 60); // speed of animation
}

function fetchAvailableSlots() {
    fetch('get_available_slots.php')
        .then(res => res.json())
        .then(data => {
            if (data.available !== undefined) {
                animateCountUp(document.getElementById('available-spots'), data.available);
            } else {
                document.getElementById('available-spots').textContent = "Error";
            }
        })
        .catch(() => {
            document.getElementById('available-spots').textContent = "Error";
        });
}

document.addEventListener('DOMContentLoaded', fetchAvailableSlots);
document.getElementById('refresh-count').addEventListener('click', fetchAvailableSlots);
</script>

<!-- CSS for Animation and Enhanced Design -->
<style>
    /* Fade In Animation */
    .animated {
        animation-duration: 1s;
        animation-fill-mode: both;
    }

    .fadeInUp {
        animation-name: fadeInUp;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Additional styling for the welcome card */
    .welcome-card {
        background: #ffffff;  /* White background for contrast */
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.7), 0 4px 6px rgba(0, 0, 0, 0.1);  /* Soft shadow for depth */
        transition: transform 0.3s ease, box-shadow 0.3s ease;  /* Smooth transition on hover */
        width: 100%;
    max-width: 100%; /* ensures no Bootstrap limits */
    margin: 0;       /* remove default margins */
    border-radius: 0;
        
    }

    /* Hover effect */
    .welcome-card:hover {
          
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.91), 0 6px 10px rgba(0, 0, 0, 0.76);  /* Stronger shadow */
    }

    /* Optional: Add background gradient to the card for a modern feel */
    .welcome-card {
        background: linear-gradient(145deg,rgba(246, 249, 252, 0), #e2e7f1);
    }

    /* Custom Counter Styling */
    .counter {
        font-weight: bold;
        color: #007bff;  /* Primary color */
    }
</style>

<!-- Glassmorphism Features Section Start -->
<div class="container py-5">
    <div class="row g-4 justify-content-center">

        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
            <div class="glass-card text-center p-4">
                <i class="fa fa-calendar-check fa-3x text-primary mb-3"></i>
                <h5 class="card-title mb-3 text-primary">Easy Booking</h5>
                <p class="card-text">Reserve your parking spot in seconds with our easy-to-use platform.</p>
            </div>
        </div>

        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
            <div class="glass-card text-center p-4">
                <i class="fas fa-qrcode fa-3x text-primary mb-3"></i>
                <h5 class="card-title mb-3 text-primary">Smart QR Tickets</h5>
                <p class="card-text">Scan your ticket quickly on arrival for contactless and seamless entry.</p>
            </div>
        </div>

        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.5s">
            <div class="glass-card text-center p-4">
                <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>
                <h5 class="card-title mb-3 text-primary">Secure Parking</h5>
                <p class="card-text">Park with confidence knowing your vehicle is protected in a safe zone.</p>
            </div>
        </div>

    </div>
</div>
<!-- Glassmorphism Features Section End -->

<div class="container py-5">
    <h2 class="text-center mb-4">What Our Customers Say</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-muted"></i>
                    <p class="card-text mt-3">"This service saved me so much time! The booking system is so easy to use!"</p>
                    <footer class="blockquote-footer">Abdulaziz, <cite title="Source Title">Istanbul, Pendik</cite></footer>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i>
                    <p class="card-text mt-3">"Finding parking has never been easier. The real-time updates are incredibly helpful!"</p>
                    <footer class="blockquote-footer">Mohammed, <cite title="Source Title">Istanbul, Tuzla</cite></footer>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-muted"></i>
                    <p class="card-text mt-3">"I love how smooth and quick the process is. Highly recommended for busy drivers!"</p>
                    <footer class="blockquote-footer">Sara, <cite title="Source Title">Istanbul, Kurtkoy</cite></footer>
                </div>
            </div>
        </div>
        <!-- Add more testimonials here -->
    </div>
</div>

<!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">

            <!-- About -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">About Us</h5>
                <p>Our smart vehicle parking system lets you book slots easily, scan tickets on arrival, and save time and money. Simple, secure, and stress-free parking.</p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Quick Links</h5>
                <a class="btn btn-link text-light" href="index.php">Home</a><br>
                
                <a class="btn btn-link text-light" href="Users.php">User Login</a>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Contact Us</h5>
                <p><i class="fa fa-map-marker-alt me-3"></i> Istanbul, Turkey</p>
                <p><i class="fa fa-envelope me-3"></i> support@smartparking.com</p>
                <p><i class="fa fa-phone-alt me-3"></i> +90 538 081 40 62</p>
            </div>

            <!-- Newsletter / Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Stay Updated</h5>
                <p>Sign up to get the latest updates on available slots, promotions, and system upgrades.</p>
                <!-- You can add a newsletter form here if needed -->
            </div>

        </div>
    </div>

    <!-- Bottom Copyright -->
    <div class="container">
    <div class="copyright">
        <div class="row">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <small class="text-light">
                    &copy; Car Reservation System. All rights reserved.
                </small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="text-light">
                    Developed by: <strong>Abdulaziz Alnuzaili</strong> and <strong>Mohammed Fateh</strong>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
   
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

  

</body>

</html>
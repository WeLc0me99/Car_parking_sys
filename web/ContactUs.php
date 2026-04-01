<?php
session_start();
require_once 'db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['uid'])) {
    die("Access denied. Please login first.");
}

$uid = $_SESSION['uid'];

// Fetch user info (name and email)
try {
    $conn = SQLConnection::getConnection();
    $stmt = $conn->prepare("SELECT name, email FROM user_reg WHERE id = :uid");
    $stmt->bindParam(':uid', $uid, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found.");
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($subject) && !empty($message)) {
        try {
            $insert = $conn->prepare("INSERT INTO contact_messages (uid, name, email, subject, message) 
                                       VALUES (:uid, :name, :email, :subject, :message)");
            $insert->execute([
                ':uid' => $uid,
                ':name' => $user['name'],
                ':email' => $user['email'],
                ':subject' => $subject,
                ':message' => $message
            ]);

            $_SESSION['success_message'] = "Your message has been sent successfully!";
            header("Location: ContactUs.php");
            exit();
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Failed to send message. Try again.";
        }
    } else {
        $_SESSION['error_message'] = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Car Reservation System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>


body {
    background: url('img/city-5439202_1280.jpg') no-repeat center center fixed;
    background-size: cover;
    background-attachment: fixed;
   
    min-height: 100vh;
    margin: 0;
    padding: 0;
}

/* Form Card */
.booking-form {
    max-width: 500px;
    margin: 10px auto;
    background: rgba(255, 255, 255, 0.95); /* slightly transparent */
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.9);
}

/* Input and Button */
.form-control, .btn {
    border-radius: 8px;
}
.form-control:focus {
    border-color: #4a00e0;
    box-shadow: 0 0 0 0.15rem rgba(74, 0, 224, 0.25);
    outline: none;
}

/* Footer */
footer {
    color: white;
    text-align: center;
    padding: 10px 0;
    width: 100%;
    font-size: 0.9rem;
}
footer a {
    color: white;
    text-decoration: none;
}



    </style>
</head>
<body>

<div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-secondary" style="width: 3rem; height: 3rem;" role="status">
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
            <a href="UserHome.php" class="nav-item nav-link "><i class="fas fa-home me-1"></i>Home</a>
            
            <a href="ContactUs.php" class="nav-item nav-link active"><i class="fas fa-envelope me-1"></i>Contact Us</a>

            <a href="logout.php?type=user" class="nav-item nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        </div>
    </div>
</nav>
<!-- Navbar End -->

<!-- Contact Form -->
<div class="container-xxl py-3 ">
<div class=" wow fadeInUp mb-5" data-wow-delay="0.1s">
      <div class="booking-form">
        <h4 class="text-center text-primary mb-4"><i class="fas fa-envelope me-2"></i>Contact Us</h4>

        <?php if (isset($_SESSION['error_message'])): ?>
          <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="mb-3">
              <label class="form-label">Name:</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']); ?>" readonly>
          </div>
          <div class="mb-3">
              <label class="form-label">Email:</label>
              <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" readonly>
          </div>
          <div class="mb-3">
              <label class="form-label">Subject:</label>
              <select name="subject" class="form-control" required>
                  <option value="">-- Select Subject --</option>
                  <option value="Parking Slot Issue">Parking Slot Issue</option>
                  <option value="Payment Problem">Payment Problem</option>
                  <option value="Account Help">Account Help</option>
                  <option value="Other Inquiry">Other Inquiry</option>
              </select>
          </div>
          <div class="mb-3">
              <label class="form-label">Message:</label>
              <textarea name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
          </div>
          <div class="text-center">
              <button type="submit" class="btn btn-primary px-4">Send Message</button>
              
          </div>
        </form>
      </div>
    </div>
  </div>
  </div>

  <!-- Footer -->
<footer>
    <p>Copyright &copy; 
        <a href="https://www.linkedin.com/in/abdulaziz-alnuzaili-76573b310/">Abdulaziz Alnuzaili</a> - All rights reserved
        <br>
        📧 Email: <a href="mailto:azoz3211azoz@gmail.com">azoz3211azoz@gmail.com</a>
    </p>
</footer>




<?php if (isset($_SESSION['success_message'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?php echo $_SESSION['success_message']; ?>'
});
</script>
<?php unset($_SESSION['success_message']); endif; ?>

<!-- Bootstrap and SweetAlert2 scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/counterup/counterup.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
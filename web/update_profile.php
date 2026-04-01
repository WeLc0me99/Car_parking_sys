<?php
session_start();
include 'db_connect.php';
$conn = SQLConnection::getConnection();

if (!isset($_SESSION['uid'])) {
    die("Access denied");
}

$uid = $_SESSION['uid'];

// Fetch user data
$stmt = $conn->prepare("SELECT name, phone, password FROM user_reg WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];

    // Verify current password
    if (!password_verify($currentPassword, $user['password'])) {
        $_SESSION['error_message'] = "Current password is incorrect.";
        header("Location: update_profile.php");
        exit();
    }

    // Update name and phone
    $query = "UPDATE user_reg SET name = ?, phone = ?";
    $params = [$name, $phone];




    // If new password is provided, hash and update
    if (!empty($newPassword)) {
        // Validate strength of the new password
    if (!preg_match('/^(?=.[a-z])(?=.[A-Z])(?=.\d)(?=.[\W_]).{6,}$/', $newPassword)) {
        $_SESSION['error_message'] = "Password must be at least 6 characters long and include uppercase, lowercase, number, and special character.";
        header("Location: update_profile.php");
        exit();
    }
        
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $query .= ", password = ?";
        $params[] = $hashed;
    }

    $query .= " WHERE id = ?";
    $params[] = $uid;

    $stmt = $conn->prepare($query);
    $stmt->execute($params);

    $_SESSION['success_message'] = "Profile updated successfully.";
    header("Location: UserHome.php");
    exit();
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
    <link href="img/favicon.ico" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    

    <style>

body {
            background-color: none;
        }
        .container  {
            max-width: 700px;
            margin: 10px auto;
            background: #fff;
            padding: 10px;
            border-radius: 30px;
            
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

    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <a href="#" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <h2 class="m-0 text-primary"><i class="fas fa-parking me-3"></i>Car Reservation System</h2>
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    </nav>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-lg-9 wow fadeInUp" data-wow-delay="0.1s">
    <div class="card shadow-lg p-4" style="border-radius: 15px;">
        <h4 class="text-primary mb-4"><i class="fas fa-user-edit me-2"></i>Update Profile</h4>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <form method="POST">
    <div class="form-floating mb-3">
        <input name="name" type="text" class="form-control" id="name" value="<?= htmlspecialchars($user['name']) ?>" required placeholder="Name">
        <label for="name">Name</label>
    </div>

    <div class="form-floating mb-3">
        <input name="phone" type="text" class="form-control" id="phone" value="<?= htmlspecialchars($user['phone']) ?>" required placeholder="Phone">
        <label for="phone">Phone</label>
    </div>

    <div class="form-floating mb-3">
        <input name="current_password" type="password" class="form-control" id="current_password" required placeholder="Current Password">
        <label for="current_password">Current Password</label>
    </div>

    <div class="form-floating mb-3 position-relative">
        <input 
            name="new_password" 
            type="password" 
            class="form-control" 
            id="pass"
            placeholder="New Password"
            pattern="^(?=.[a-z])(?=.[A-Z])(?=.\d)(?=.[\W_]).{6,}$"
            title="Password must be at least 6 characters long and include uppercase, lowercase, a number, and a special character.">
        <label for="pass">New Password (optional)</label>
        <i class="fas fa-eye position-absolute" id="togglePassword"
           style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>
    </div>

    <button type="submit" class="btn btn-primary">Save Changes</button>
    <a href="UserHome.php" class="btn btn-secondary">Cancel</a>
</form>

    </div>
</div>

<script>
document.getElementById("togglePassword").addEventListener("click", function () {
    const passInput = document.getElementById("pass");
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
    <script src="js/main.js"></script>

</body>
</html>
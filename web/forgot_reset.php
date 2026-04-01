<?php
date_default_timezone_set('Asia/Istanbul'); // or your local timezone

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';


// DB connection
$conn = new mysqli("localhost", "root", "", "qrparking");

// ✅ Send Reset Email using Gmail SMTP
function sendResetEmail($email, $token) {
    $mail = new PHPMailer(true);
    try {
        // SMTP setup
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'studyma97@gmail.com';       // 🔴 your Gmail
        $mail->Password   = 'oxoihegqebcmqart';    // 🔴 your Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

         // Set From and To
         $mail->setFrom('studyma97@gmail.com', 'QR Parking System');
         $mail->addAddress($email);
 
         // Email content
         $mail->isHTML(true);
         $mail->Subject = ' Password Reset Request';
 
         $resetLink = "http://localhost/Projects/parking_sys/web/forgot_reset.php?token=$token";
 
         $mail->Body = "
             <h3>Password Reset</h3>
             <p>Hi there,</p>
             <p>We received a request to reset your password. Click the link below to reset it:</p>
             <p><a href='$resetLink' style='color:blue;'>Reset Password</a></p>
             <p>If you didn’t request this, you can ignore this email.</p>
             <br><small>This link will expire in 1 hour.</small>
         ";
 
         $mail->AltBody = "Hi there,\nWe received a password reset request.\nClick the link below:\n$resetLink\nIf you didn’t request this, ignore this message.";
 
        $mail->send();
        echo "✅ Reset link sent to your email!";
    } catch (Exception $e) {
        echo "❌ Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// STEP 1: Handle password reset request
if (isset($_POST['request_reset'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(32));
    $expires = date("Y-m-d H:i:s", strtotime("+24 hour"));

    $stmt = $conn->prepare("SELECT id FROM user_reg WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows == 1) {
        $stmt = $conn->prepare("UPDATE user_reg SET reset_token = ?, reset_expires = ? WHERE email = ?");
        $stmt->bind_param("sss", $token, $expires, $email);
        $stmt->execute();
        sendResetEmail($email, $token);
    } else {
        echo "❌ Email not found.";
    }
    exit;
}

// STEP 2: Handle new password submission
if (isset($_POST['reset_password'])) {
    $token = $_POST['token'];
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT id FROM user_reg WHERE reset_token = ? AND reset_expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id);
        $stmt->fetch();
        $stmt = $conn->prepare("UPDATE user_reg SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        $stmt->bind_param("si", $newpass, $id);
        $stmt->execute();
        echo "✅ Password updated successfully!";
    } else {
        echo "❌ Invalid or expired token.";
    }
    exit;
}
?>

<!-- HTML UI -->
<?php if (isset($_GET['token'])): ?>
<!-- Reset Password Form -->
<form method="POST">
  <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token']) ?>">
  <label>New Password:</label>
  <input type="password" name="new_password" required>
  <button type="submit" name="reset_password">Update Password</button>
</form>

<?php else: ?>
<!-- Email Form -->
<form method="POST">
  <label>Enter your email:</label>
  <input type="email" name="email" required>
  <button type="submit" name="request_reset">Send Reset Link</button>
</form>
<?php endif; ?>

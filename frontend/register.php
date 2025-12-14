<?php
session_start();

// Read error code from query string
$errorCode = $_GET['error'] ?? '';

$errorMessage = '';
if ($errorCode === 'missing') {
    $errorMessage = 'Please fill in all required fields.';
} elseif ($errorCode === 'password_mismatch') {
    $errorMessage = 'Passwords do not match.';
} elseif ($errorCode === 'exists') {
    $errorMessage = 'Email or username already exists.';
} elseif ($errorCode === 'db_error') {
    $errorMessage = 'A server error occurred. Please try again later.';
}

// Optional: if already logged in → redirect
if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header('Location: admin_dashboard.php');
        exit;
    } elseif (($_SESSION['role'] ?? '') === 'student') {
        header('Location: student_dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - StudiPort</title>
  <link rel="stylesheet" href="../style.css">

</head>
<body>
  <div class="index-container">
    <div class="welcome-box">
      <h1>Create an Account</h1>
      <p>Your all-in-one portal for fast, secure student document requests.</p>

      <!-- Display error messages -->
      <?php if (!empty($errorMessage)): ?>
        <p style="color:#ff6b6b; margin-top:12px; font-size:0.9rem;">
          <?= htmlspecialchars($errorMessage) ?>
        </p>
      <?php endif; ?>

      <!-- REGISTER FORM -->
      <form
        id="registerForm"
        action="../backend/register_handler.php"
        method="POST"
        style="margin-top:1.5rem; display:flex; flex-direction:column; align-items:center; gap:0.5rem;"
      >

        <div class="form-group">
          <label for="fullname">Full Name</label>
          <input type="text" id="fullname" name="fullname" required />
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" required />
        </div>

        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required />
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required />
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" required />
        </div>

        <div style="margin-top:18px;">
          <button type="submit" class="btn btn-primary">Register</button>
        </div>

      </form>

      <p style="margin-top:12px; font-size:0.9rem;">
        Already have an account? <a href="login.php">Login here</a>
      </p>

    </div>
  </div>

</body>
</html>
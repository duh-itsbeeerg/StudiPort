<?php
session_start();

// Get and clear error message from session (set in login_handler.php)
$errorMessage = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

// Optional success messages via ?success=...
$successCode = $_GET['success'] ?? '';
$successMessage = '';

if ($successCode === 'registered') {
    $successMessage = 'Registration successful. You can now log in.';
} elseif ($successCode === 'password_reset') {
    $successMessage = 'Your password has been updated. You can now log in.';
}

// If already logged in, send user to their dashboard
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
  <title>Login - StudiPort</title>
  <link rel="stylesheet" href="../style.css" />
</head>
<body>
  <div class="index-container">
    <div class="welcome-box">
      <h1>Login</h1>
      <p>Your all-in-one portal for fast, secure student document requests.</p>

      <!-- Success message -->
      <?php if (!empty($successMessage)): ?>
        <p style="color:#4caf50; margin-top:10px; font-size:0.9rem;">
          <?= htmlspecialchars($successMessage) ?>
        </p>
      <?php endif; ?>

      <!-- Error message -->
      <?php if (!empty($errorMessage)): ?>
        <p style="color:#ff6b6b; margin-top:10px; font-size:0.9rem;">
          <?= htmlspecialchars($errorMessage) ?>
        </p>
      <?php endif; ?>

      <!-- LOGIN FORM -->
      <form
        id="loginForm"
        action="../backend/login_handler.php"
        method="POST"
        style="margin-top:1.5rem;"
      >
        <div class="form-group">
          <label for="username">Username or Email</label>
          <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter username or email"
            required
          />
        </div>

        <div class="form-group">
          <label for="role">Login As</label>
          <select id="role" name="role" required>
            <option value="student" selected>Student</option>
            <option value="admin">Admin</option>
          </select>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter password"
            required
          />
        </div>

        <div style="margin-top:18px;">
          <button type="submit" class="btn btn-primary">Login</button>
        </div>
      </form>

      <p style="margin-top:18px;">
        <a href="forgot_password.php">Forgot your password?</a>
      </p>
      <p style="margin-top:12px; font-size:0.9rem;">
        Don't have an account? <a href="register.php">Register here</a>
      </p>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>
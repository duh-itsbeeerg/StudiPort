<?php
session_start();

// If user is already logged in, redirect based on role
if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header('Location: frontend/admin_dashboard.php');
        exit;
    } elseif (($_SESSION['role'] ?? '') === 'student') {
        header('Location: frontend/student_dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StudiPort</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="index-container">
    <div class="welcome-box">
      <h1>Welcome to <span class="brand-name">StudiPort</span></h1>
      <p>
        Your all-in-one portal for fast, secure student document requests.
        Manage clearances, certificates, and more with just a few clicks.
      </p>

      <div class="button-group">
        <a href="frontend/login.php" class="btn btn-primary">
          Login
        </a>
        <a href="frontend/register.php" class="btn btn-secondary">
          Register
        </a>
      </div>
    </div>
  </div>
</body>
</html>
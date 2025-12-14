<?php
session_start();
require_once __DIR__ . '/db.php';

// Only allow POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../frontend/login.php');
}

// Get form inputs
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$role     = trim($_POST['role'] ?? 'student');

// Normalize role for safety
$role = ($role === 'admin') ? 'admin' : 'student';

// Basic validation
if ($username === '' || $password === '') {
    $_SESSION['error'] = "Please enter your username/email and password.";
    redirect('../frontend/login.php');
}

try {
    // Check if user exists (username OR email)
    $stmt = $pdo->prepare("
        SELECT id, fullname, username, email, password, role
        FROM users
        WHERE username = :username OR email = :username
        LIMIT 1
    ");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION['error'] = "Account not found. Please check your username or email.";
        redirect('../frontend/login.php');
    }

    // Check role
    if ($user['role'] !== $role) {
        $_SESSION['error'] = "Incorrect role selected. Please choose the correct role.";
        redirect('../frontend/login.php');
    }

    // Verify password
    if (!password_verify($password, $user['password'])) {
        $_SESSION['error'] = "Invalid password.";
        redirect('../frontend/login.php');
    }

    // SUCCESS: Set session variables
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['role']     = $user['role'];
    $_SESSION['fullname'] = $user['fullname'];

    // Redirect by role
    if ($user['role'] === 'admin') {
        redirect('../frontend/admin_dashboard.php');
    } else {
        redirect('../frontend/student_dashboard.php');
    }

} catch (PDOException $e) {
    // Database error fallback
    $_SESSION['error'] = "A server error occurred. Please try again later.";
    redirect('../frontend/login.php');
}
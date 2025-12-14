<?php
session_start();
require_once __DIR__ . '/db.php';

// Allow POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../frontend/register.php');
}

$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

// Basic validation
if ($fullname === '' || $email === '' || $username === '' || $password === '' || $confirm === '') {
    redirect('../frontend/register.php', ['error' => 'missing']);
}

if ($password !== $confirm) {
    redirect('../frontend/register.php', ['error' => 'password_mismatch']);
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if email or username already exists
    $check = $pdo->prepare("
        SELECT id FROM users 
        WHERE email = :email OR username = :username
        LIMIT 1
    ");
    $check->execute([
        'email'    => $email,
        'username' => $username
    ]);

    if ($check->fetch()) {
        redirect('../frontend/register.php', ['error' => 'exists']);
    }

    // Insert student user
    $stmt = $pdo->prepare("
        INSERT INTO users (fullname, email, username, password, role, created_at)
        VALUES (:fullname, :email, :username, :password, 'student', NOW())
    ");

    $stmt->execute([
        'fullname' => $fullname,
        'email'    => $email,
        'username' => $username,
        'password' => $hashedPassword
    ]);

    // Redirect to login
    redirect('../frontend/login.php', ['success' => 'registered']);

} catch (PDOException $e) {
    redirect('../frontend/register.php', ['error' => 'db_error']);
}
<?php
// backend/create_admin.php
require_once __DIR__ . '/db.php';

try {
    // Admin account details
    $fullname      = 'Bergelle Bocales';
    $email         = 'duh.itsbeeerg@gmail.com';
    $username      = 'admin';
    $plainPassword = 'admin@123!A'; // password you will use to log in

    // Hash the password
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

    // INSERT a NEW admin user
    $stmt = $pdo->prepare("
        INSERT INTO users (fullname, email, username, password, role, created_at)
        VALUES (:fullname, :email, :username, :password, 'admin', NOW())
    ");

    $stmt->execute([
        'fullname' => $fullname,
        'email'    => $email,
        'username' => $username,
        'password' => $hashedPassword
    ]);

    echo "✅ Admin user CREATED successfully!<br>";
    echo "Username: <b>{$username}</b><br>";
    echo "Email: <b>{$email}</b><br>";
    echo "Password: <b>{$plainPassword}</b><br>";
    echo "You can now log in as ADMIN from the login page.";

} catch (PDOException $e) {
    echo "Database error: " . htmlspecialchars($e->getMessage());
}
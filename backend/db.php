<?php
// backend/db.php — Supabase PostgreSQL (Session Pooler, IPv4-safe)

$DB_HOST = 'aws-1-ap-south-1.pooler.supabase.com';
$DB_PORT = '5432';
$DB_NAME = 'postgres';
$DB_USER = 'postgres.tluxamodwzeccnlsvrcq';
$DB_PASS = 'StudiPort@123!A';

try {
    $pdo = new PDO(
        "pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;sslmode=require",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Redirect helper
function redirect($url, $params = []) {
    if (!empty($params)) {
        $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($params);
    }
    header("Location: $url");
    exit;
}

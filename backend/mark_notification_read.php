<?php
session_start();
require_once __DIR__ . '/db.php';

$pdo->prepare("
    UPDATE notifications
    SET is_read = true
    WHERE user_id = :user_id
")->execute(['user_id' => $_SESSION['user_id']]);

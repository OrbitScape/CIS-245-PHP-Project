<?php

require_once __DIR__ . '/../classes/connection.php';
require_once __DIR__ . '/../classes/account-session.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = strtoupper(trim($_POST['role'] ?? ''));

if ($email === '' || $password === '' || !in_array($role, ['USER', 'ADMIN'], true)) {
    exit('Please complete all login fields.');
}

$accountSession = new AccountSession();
if ($accountSession->login($email, $password, $role)) {
    header('Location: index.php?page=home');
    exit();
}

echo 'Incorrect login details or account role.';
echo '<br><br>';
echo '<a href="index.php">Try Again</a>';

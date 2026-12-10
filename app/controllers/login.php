<?php
// Primary Author: Zack Voth
// Login validation and dashboard redirection updates

require_once __DIR__ . '/../classes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = strtoupper(trim($_POST['role'] ?? ''));

if (
    $username === '' ||
    $email === '' ||
    $password === '' ||
    !in_array($role, ['USER', 'ADMIN'], true)
) {
    exit('Please complete all login fields.');
}

$auth = new Auth(
    $username,
    $email,
    $password,
    $role
);

if ($auth->login()) {
    header('Location: index.php?page=home');
    exit();
}

echo 'Incorrect login details or account role.';
echo '<br><br>';
echo '<a href="index.php">Try Again</a>';
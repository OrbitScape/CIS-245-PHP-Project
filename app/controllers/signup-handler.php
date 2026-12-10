<?php
// Primary Author: Zack Voth

require_once __DIR__ . '/../classes/connection.php';
require_once __DIR__ . '/../classes/signup.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$signup = new Signup($name, $email, $password);
if ($signup->signupUser()) {
    header('Location: index.php');
    exit();
}

echo 'Incorrect Signup details.';
echo '<br><br>';
echo '<a href="register.php">Try Again</a>';

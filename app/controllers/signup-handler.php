<?php
// Primary Author: Zack Voth

require_once __DIR__ . '/app/classes/connection.php';
require_once __DIR__ . '/app/classes/signup.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$signup = new Signup($name, $email, $password);
if ($signup->signupUser()) {
    // send user to index
}

// notify that the login info was incorrect
exit();

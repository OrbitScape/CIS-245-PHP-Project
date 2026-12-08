<?php
// Primary Author: Zack Voth

require_once 'auth.php';

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$role = trim($_POST['role']);

$auth = new Auth($username, $email, $password, $role);
if ($auth->login()) {
    // send user to dashboard
}

// notify that the login info was incorrect

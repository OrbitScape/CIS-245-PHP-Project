<?php
// Primary Author: Zack Voth

require_once 'connection.php';
require_once 'auth.php';

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$role = trim($_POST['role']);

$auth = new Auth($email, $password, $role);
if ($auth->login()) {
    // send user to dashboard
}

// notify that the login info was incorrect
exit();

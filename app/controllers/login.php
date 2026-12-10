<?php
// Primary Author: Zack Voth

require_once 'connection.php';
require_once 'account-session.php';

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$role = trim($_POST['role']);

$accountSession = new AccountSession();
if ($accountSession->login($email, $password, $role)) {
    header('location: home.php');
}

// notify that the login info was incorrect
exit();

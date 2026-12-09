<?php
// Primary Author: Zack Voth

require_once 'connection.php';
require_once 'signup.php';

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

$signup = new Signup($name, $email, $password);
if ($signup->signupUser()) {
    // send user to index
}

// notify that the login info was incorrect
exit();

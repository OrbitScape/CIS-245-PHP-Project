<?php
// Primary Author: Zack Voth
// Logout and redirection update

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];
session_destroy();

header('Location: index.php');
exit();
<?php
// Primary Author: Zack Voth

session_start();
$_SESSION['isloggedin'] = 0;
session_destroy();

header('location:index.php');

// Move to authorization.php when the coding for session control is OOP-based

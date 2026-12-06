<?php
// Primary Author: Zack Voth

require_once 'connection.php';

// What should connection.php be in the context of a more professional site?

$email = $conn->real_escape_string($_POST['email']);
$password = $conn->real_escape_string($_POST['password']);

/*
 * Fix the login section to validate the passwords since they will be hashed
 * Change the query for login to a prepared statement to prevent security risks
 * Adapt to be an OOP design (Authorization.php, where the file handles all session related stuff
 * like login and logout functions, and security with usability accross all pages of the site).
 */

$login_query = "SELECT name, student_id, email, password FROM students WHERE email = '$email' AND password = '$password'";

$result = mysqli_query($conn, $login_query);
if (mysqli_num_rows($result) == 0) {
    header('location:index.php?error=1');
    exit;
} else {
    session_start();
    while ($data = mysqli_fetch_object($result)) {
        $_SESSION['student_id'] = $data->student_id;
        $_SESSION['name'] = $data->name;
    }
    $_SESSION['isloggedin'] = 1;
    header('location:home.php');
}

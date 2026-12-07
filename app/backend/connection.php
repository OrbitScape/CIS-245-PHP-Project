<?php
$host = 'localhost';
$db = 'community_incidents';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

/*
 * - We need this to be a class "class Connection" or something
 * - Include a protected connect() function
 * - Include a function to disconnect from the database
 */

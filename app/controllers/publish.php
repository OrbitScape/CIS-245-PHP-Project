<?php

require_once __DIR__ . '/app/classes/connection.php';
require_once __DIR__ . '/app/classes/account-session.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$userId = $_SESSION['userId'];
$title = htmlentities(strip_tags(stripslashes($_POST['title'])));
$category = htmlentities(strip_tags(stripslashes($_POST['category'])));
$location = htmlentities(strip_tags(stripslashes($_POST['location'])));
$description = htmlentities(strip_tags(stripslashes($_POST['description'])));

if ($title === '' || $category === '' || $location === '' || $description === '') {
    exit('Please complete all incident report fields.');
}

$incidentParameters = array($userId, $title, $category, $location, $description);
$accountSession = new AccountSession();

if ($accountSession->publishIncident($incidentParameters)) {
    header('location:index.php?page=myreportings');
    exit();
}

echo 'Please fill in all required fields.';

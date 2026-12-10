<?php
// handler function that uses stuff from the account class

require_once 'connection.php';
require_once 'account-session.php';

$userId = $_SESSION['userId'];
$title = htmlentities(strip_tags(stripslashes($_POST['title'])));
$category = htmlentities(strip_tags(stripslashes($_POST['category'])));
$location = htmlentities(strip_tags(stripslashes($_POST['location'])));
$description = htmlentities(strip_tags(stripslashes($_POST['description'])));

$incidentParameters = array($userId, $title, $category, $location, $description);

<?php

require_once __DIR__ . '/../classes/connection.php';
require_once __DIR__ . '/../classes/account-session.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$incidentId = htmlentities(strip_tags(stripslashes($_POST['incidentId'])));
$status = htmlentities(strip_tags(stripslashes($_POST['status'])));

if ($incidentId === '' || $status === '') {
    exit('Please complete all status update fields.');
}

$accountSession = new AccountSession();

if ($accountSession->updateStatus($incidentId, $status)) {
    header('location:index.php?page=myreportings');
    exit();
}

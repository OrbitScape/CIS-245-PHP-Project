<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['isloggedin']) || ($_SESSION['role'] ?? '') !== 'user') {
    header("Location: index.php");
    exit();
}

require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die("Invalid request.");
    }

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $anonymous = isset($_POST['anonymous']) ? 1 : 0;
    $student_id = $_SESSION['student_id'];

    if ($title == "" || $category == "" || $location == "" || $description == "") {
        die("Please fill in all required fields.");
    }

    $stmt = $conn->prepare("INSERT INTO incidents (student_id, title, category, location, description, anonymous, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("isssss", $student_id, $title, $category, $location, $description, $anonymous);

    if ($stmt->execute()) {
        header("Location: index.php?page=myreportings");
        exit();
    } else {
        die("Could not publish report.");
    }
}
?>
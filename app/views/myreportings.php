
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['isloggedin'])) {
    header("Location: index.php");
    exit();
}

if (($_SESSION['role'] ?? '') !== 'user') {
    http_response_code(403);
    exit("Access denied.");
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$name = htmlspecialchars(
    $_SESSION['name'] ?? 'User',
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reports</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Community Incident Reporting</h1>
</header>

<main>

    <h2>My Incident Reports</h2>

    <p>Welcome, <?= $name ?>!</p>

    <p>
        View your submitted incidents, check their
        status, and delete your own reports.
    </p>

    <table border="1">
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td colspan="6">
                    Reports will be displayed after
                    database integration.
                </td>
            </tr>
        </tbody>
    </table>

    <br>

    <a href="index.php?page=reportings">
        Submit New Report
    </a>

    <br><br>

    <a href="index.php?page=home">
        Back to Dashboard
    </a>

</main>

<footer>
    <p>CIS 245 Group Project - Fall 2026</p>
</footer>

</body>
</html>

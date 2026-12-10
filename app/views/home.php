<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['isloggedin'])) {
    header("Location: index.php");
    exit();
}

$name = htmlspecialchars(
    $_SESSION['username'] ?? 'User',
    ENT_QUOTES,
    'UTF-8'
);

$role = strtolower($_SESSION['role'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Community Incident Reporting</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Community Incident Reporting</h1>
</header>

<main>

    <h2>Welcome, <?= $name ?>!</h2>

    <?php if ($role === 'admin'): ?>

        <h3>Administrator Dashboard</h3>

        <p>Manage community incidents and monitor reports.</p>

        <ul>
            <li>View all incidents</li>
            <li>Create new incidents</li>
            <li>Delete incidents</li>
            <li>Update incident status</li>
        </ul>

        <a href="index.php?page=sitecontrols">
            Manage Incidents
        </a>

    <?php elseif ($role === 'user'): ?>

        <h3>User Dashboard</h3>

        <p>View and submit community incident reports.</p>

        <a href="index.php?page=reportings">
            Community Reports
        </a>

        <br><br>

        <a href="index.php?page=myreportings">
            My Reports
        </a>

    <?php else: ?>

        <p>Account role is not configured.</p>

    <?php endif; ?>

    <br><br>

    <form action="index.php?action=logout" method="POST">
        <button type="submit">Logout</button>
    </form>

</main>

<footer>
    <p>CIS 245 Group Project - Fall 2026</p>
</footer>

</body>
</html>

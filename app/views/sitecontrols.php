<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['isloggedin'])) {
    header('Location: index.php');
    exit();
}

if (strtolower($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Access denied. Administrators only.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Incident Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Community Incident Reporting</h1>
</header>

<main>

    <h2>Admin Incident Management</h2>

    <p>Create and manage community incidents.</p>

    <h3>Create New Incident</h3>

    <form action="index.php?action=publish" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label for="title">Incident Title:</label>
        <br>
        <input type="text" id="title" name="title"
               maxlength="100" required>

        <br><br>

        <label for="category">Category:</label>
        <br>

        <select id="category" name="category" required>
            <option value="">Select Category</option>
            <option value="Safety">Safety</option>
            <option value="Environment">Environment</option>
            <option value="Property Damage">Property Damage</option>
            <option value="Traffic">Traffic</option>
            <option value="Other">Other</option>
        </select>

        <br><br>

        <label for="location">Location:</label>
        <br>
        <input type="text" id="location" name="location"
               maxlength="150" required>

        <br><br>

        <label for="description">Description:</label>
        <br>
        <textarea id="description" name="description"
                  rows="5" maxlength="2000" required></textarea>

        <br><br>

        <button type="submit" disabled>Create Incident</button>

        <p>Publishing will be enabled after backend integration.</p>

    </form>

    <hr>

    <h3>Manage All Incidents</h3>

    <p>Incident records and management controls will appear
       after database integration.</p>

    <br>

    <a href="index.php?page=home">Back to Dashboard</a>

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

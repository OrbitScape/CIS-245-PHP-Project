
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Reports</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Community Incident Reporting</h1>
</header>

<main>

    <h2>Report an Incident</h2>

    <p>Please submit fictional incidents only.</p>

    <form action="index.php?action=publish" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label for="title">Incident Title:</label>
        <br>
        <input type="text" id="title" name="title"
               maxlength="100" required>

        <br><br>

        <label for="category">Incident Category:</label>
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

        <label>
            <input type="checkbox" name="anonymous" value="1">
            Submit anonymously
        </label>

        <br><br>

        <button type="submit">Submit Report</button>

    </form>

    <hr>

    <h2>Community Reports</h2>

    <p>Community reports will be displayed here
       after database integration.</p>

    <a href="index.php?page=myreportings">My Reports</a>

    <br><br>

    <a href="index.php?page=home">Back to Dashboard</a>

</main>

<footer>
    <p>CIS 245 Group Project - Fall 2026</p>
</footer>

</body>
</html>

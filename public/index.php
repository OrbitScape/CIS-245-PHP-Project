<?php
session_start();
$action = $_GET['action'] ?? '';

$actions = [
    'signup' => 'signup-handler.php',
    'login' => 'login.php',
    'logout' => 'logout.php',
    'publish' => 'publish.php'
];

if (is_string($action) && isset($actions[$action])) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }

    if ($action !== 'login' && $action !== 'signup' && empty($_SESSION['isloggedin'])) {
        header('Location: index.php');
        exit();
    }

    $file = __DIR__ . '/../app/controllers/' . $actions[$action];

    if (!is_file($file)) {
        http_response_code(503);
        exit('This feature is not available yet.');
    }

    require $file;
    exit();
}

$page = $_GET['page'] ?? '';

$pages = [
    'home' => 'home.php',
    'reportings' => 'reportings.php',
    'myreportings' => 'myreportings.php',
    'sitecontrols' => 'sitecontrols.php'
];

if (is_string($page) && isset($pages[$page])) {
    if (empty($_SESSION['isloggedin'])) {
        header('Location: index.php');
        exit();
    }

    require __DIR__ . '/../app/views/' . $pages[$page];
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Incident Reporting</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Community Incident Reporting</h1>
        <p>A safer and more connected community.</p>
    </header>

    <main>

        <h2>Welcome to Our Website</h2>

        <p>
            This website allows users to report fictional
            community incidents, view reports, and track
            their status.
        </p>

        <?php if (!empty($_SESSION['isloggedin'])): ?>

            <p>
                Welcome,
                <?php echo htmlspecialchars(
                    $_SESSION['name'] ?? 'User',
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </p>

            <a href="index.php?page=home">
                Go to Dashboard
            </a>

        <?php else: ?>

            <h2>Login</h2>

           
<form action="index.php?action=login" method="POST">

    <label for="username">Username:</label><br>
    <input type="text" id="username" name="username" required>

    <br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required>

    <br><br>

    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password" required>

    <br><br>

    <label for="role">Account Role:</label><br>
    <select id="role" name="role" required>
        <option value="">Select Role</option>
        <option value="USER">User</option>
        <option value="ADMIN">Admin</option>
    </select>

    <br><br>

    <button type="submit">Login</button>

</form>


            <p>Don't have an account?</p>
            <a href="register.php">Sign Up</a>
        <?php endif; ?>

    </main>

    <footer>
        <p>CIS 245 Group Project - Fall 2026</p>
    </footer>

</body>
</html>

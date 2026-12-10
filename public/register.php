<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Community Incident Reporting</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Community Incident Reporting</h1>
        <p>Create a standard user account</p>
    </header>

    <main>
        <h2>Sign Up</h2>

        <form method="POST" action="index.php?action=signup">
            <p>
                <label for="name">Name:</label><br>
                <input type="text" id="name" name="name" required>
            </p>
            <p>
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" required>
            </p>
            <p>
                <label for="password">Password:</label><br>
                <input type="password" id="password" name="password" required>
            </p>
            <p>
                <button type="submit">Create Account</button>
            </p>
        </form>

        <p><a href="index.php">Back to Login</a></p>
    </main>

    <footer>
        <p>CIS 245 Community Incident Reporting</p>
    </footer>
</body>
</html>

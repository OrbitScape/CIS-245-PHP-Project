<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/classes/connection.php'; 
//used DIR becuase 'require once' caused a fatal error because it was expecting connection.php next to register in same folder


class RegisterUser {
    private $conn;
    private $username;
    private $email;
    private $password;
    private $role = 'user';

    public function __construct($conn, $username, $email, $password) {
        $this->conn = $conn;
        $this->username = htmlentities(strip_tags(stripslashes(trim($username))));
        $this->email = htmlentities(strip_tags(stripslashes(trim($email))));
        $this->password = $password;
    }

    public function accountExists() {
        $sql_check = "SELECT user_id FROM Users WHERE username = '" . $this->username . "' OR email = '" . $this->email . "'";
        $result = mysqli_query($this->conn, $sql_check);

        if ($result === FALSE) {
            die("Could not check existing account: " . mysqli_error($this->conn));
        }

        return mysqli_num_rows($result) > 0;
    }

    public function saveUser() {
        $passwordHash = password_hash($this->password, PASSWORD_DEFAULT);
        $signupDate = date('Y-m-d');

        $sql_insert = "INSERT INTO Users (username, email, password_hash, role, signup_date)
                       VALUES ('" . $this->username . "', '" . $this->email . "', '" . $passwordHash . "', '" . $this->role . "', '" . $signupDate . "')";

        if (mysqli_query($this->conn, $sql_insert) === FALSE) {
            die("Could not register user: " . mysqli_error($this->conn));
        }

        return true;
    }
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        isset($_POST['username']) && $_POST['username'] != "" &&
        isset($_POST['email']) && $_POST['email'] != "" &&
        isset($_POST['password']) && $_POST['password'] != ""
    ) {
        $db = new Connection();
        $register = new RegisterUser(
            $db->conn,
            $_POST['username'],
            $_POST['email'],
            $_POST['password']
        );

        if ($register->accountExists()) {
            $message = "That username or email is already registered.";
        } elseif ($register->saveUser()) {
            $message = "Account created! You can now go back and log in.";
        }

        $db->disconnect();
    } else {
        $message = "Please fill in username, email, and password.";
    }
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

        <?php if ($message != ""): ?>
            <p><strong><?php echo $message; ?></strong></p>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <p>
                <label for="username">Username:</label><br>
                <input type="text" id="username" name="username" required>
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

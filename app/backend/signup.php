<?php
// Primary Author: Zack Voth

class Signup extends Connection
{
    private $username;
    private $email;
    private $password;

    public function __construct($username, $email, $password)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
    }

    public function checkForExistingAccount($username, $email)
    {
        $query = "SELECT username, email FROM Users WHERE username = '$username' OR email = '$email'";
        $result = $this->connect()->execute_query($query);

        if (mysqli_num_rows($result) == 0) {
            return true;
            // The user is permitted to make the account
        } else {
            return false;
            // There is already an existing account
        }
    }

    public function signupUser()
    {
        // Error check #1: all parameters must be entered to sign up
        if (!isset($this->username, $this->email, $this->password)) {
            return false;
        }

        // Error check #2: the username and email must be unique
        $unique = $this->checkForExistingAccount($this->username, $this->email);
        if (!$unique) {
            return false;
        }

        // Query to add the user to the database using prepared values
        $query = "INSERT INTO Users ('username', 'email', 'password_hash', 'signup_date') VALUES (?, ?, ?, ?)";
        $entry = $this->connect()->prepare($query);

        $passwordHash = password_hash($this->password, PASSWORD_DEFAULT);
        $today = date('Y-m-d H:i:s');

        $entry->bind_param('ssss', $this->username, $this->email, $passwordHash, $today);
        if (!$entry->execute()) {
            die();
        }

        return true;
    }
}

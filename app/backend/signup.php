<?php
// Primary Author: Zack Voth

class Signup  // extends connection (needs to be implemented as the connection class)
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

    public function checkForExistingAccount($username, $email): bool
    {
        $query = "SELECT username, email FROM Users WHERE username = '$username' OR email = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 0) {
            return true;
            // The user is permitted to make the account
        } else {
            return false;
            // There is already an existing account
        }
    }

    public function checkErrors()
    {
        // Error check #1: all parameters must be entered to sign up
        if (!isset($this->username, $this->email, $this->password)) {
            echo 'Missing Inputs';
            // Send error message and empty the forms for the user to try again
            die();
        }

        // Error check #2: the username and email must be unique
        $unique = $this->checkForExistingAccount($this->username, $this->email);
        if ($unique == false) {
            echo 'Account Already Exists';
            // Send error message and empty the forms for the user to try again
            die();
        }

        // Query to add the user to the database using prepared values
        $query = "INSERT INTO Users ('username', 'email', 'password_hash', 'signup_date') VALUES (:username, :email, :password_hash, :signup_date)";

        // $entry = mysqli->prepare($query);

        $password_hash = password_hash($this->password, PASSWORD_DEFAULT);
        $today = date('Y-m-d H:i:s');

        /*
         * $entry->bind_param('ssss', $this->username, $this->email, $password_hash, $today);
         * $entry = execute();
         */
    }
}

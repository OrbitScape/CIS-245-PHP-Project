<?php

class Signup  // extends connection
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

    private function signupUser()
    {
        if (!isset($this->username, $this->email, $this->password)) {
            echo 'signup error';
            // Send error message and empty the forms for the user to try again
            die();
        }  // Error checking: all parameters must be entered to sign up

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

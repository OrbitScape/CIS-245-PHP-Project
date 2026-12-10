<?php

class Signup extends Connection
{
    private $name;
    private $email;
    private $password;

    public function __construct($name, $email, $password)
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function checkForExistingAccount($email)
    {
        $query = 'SELECT email FROM users WHERE email = ?';
        $result = $this->connect()->prepare($query);

        $result->bind_param('s', $email);
        $result->execute();

        if ($result->get_result()->num_rows === 0) {
            return true;
            // The user is permitted to make the account
        } else {
            return false;
            // There is already an existing account
        }
    }

    public function signupUser()
    {
        if ($this->name === '' || $this->email === '' || $this->password === '') {
            return false;
        }

        if (!$this->checkForExistingAccount($this->email)) {
            return false;
        }

        // Query to add the user to the database using prepared values
        $query = "INSERT INTO users ('name', 'email', 'password_hash', 'signup_date') VALUES (?, ?, ?, ?)";
        $entry = $this->connect()->prepare($query);

        $passwordHash = password_hash($this->password, PASSWORD_DEFAULT);
        $today = date('Y-m-d H:i:s');

        $entry->bind_param('ssss', $this->name, $this->email, $passwordHash, $today);
        $entry->execute();
        return true;
    }
}

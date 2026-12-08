<?php
// Primary Author: Zack Voth

class Auth extends Connection
{
    private $username;
    private $email;
    private $password;
    private $role;

    public function __construct($username, $email, $password, $role)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }

    private function setSession()
    {
        $_SESSION['username'] = $this->username;
        $_SESSION['email'] = $this->email;
        $_SESSION['role'] = $this->role;
        $_SESSION['isloggedin'] = 1;
    }

    public function login()
    {
        $query = 'SELECT user_id, username, email, password_hash, role FROM Users WHERE username = ? AND email = ?';
        $data = $this->connect()->prepare($query);

        $data->bind_param('ss', $this->username, $this->email);
        if (!$data->execute()) {
            die();
        }

        $user = $data->get_result();
        $user = $user->fetch_assoc();
        if (!password_verify($this->password, $user['password_hash'])) {
            return false;
        }

        $this->setSession();
        return true;
    }
}

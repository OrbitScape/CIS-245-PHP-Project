<?php
// Primary Author: Zack Voth

class Auth extends Connection
{
    private $name;
    private $email;
    private $password;
    private $role;

    public function __construct($email, $password, $role)
    {
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }

    private function setSession()
    {
        $_SESSION['name'] = $this->name;
        $_SESSION['email'] = $this->email;
        $_SESSION['role'] = $this->role;
        $_SESSION['isloggedin'] = 1;
    }

    public function login()
    {
        $query = 'SELECT user_id, username, email, password_hash, role FROM Users WHERE email = ?';
        $data = $this->connect()->prepare($query);

        $data->bind_param('s', $this->email);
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

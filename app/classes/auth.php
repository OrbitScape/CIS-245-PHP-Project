<?php
// Primary Author: Zack Voth
// Authentication security and session updates

require_once __DIR__ . '/connection.php';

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
        $this->role = strtoupper($role);
    }

    private function setSession($user)
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['name'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = strtolower($user['role']);
        $_SESSION['isloggedin'] = 1;
    }

    public function login()
    {
        $query = 'SELECT user_id, name, email,
                  password_hash, role
                  FROM users
                  WHERE name = ? AND email = ?';

        $conn = $this->connect();
        $data = $conn->prepare($query);

        if (!$data) {
            return false;
        }

        $data->bind_param(
            'ss',
            $this->username,
            $this->email
        );

        if (!$data->execute()) {
            return false;
        }

        $result = $data->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            return false;
        }

        if (!password_verify(
            $this->password,
            $user['password_hash']
        )) {
            return false;
        }

        if (strtoupper($user['role']) !== $this->role) {
            return false;
        }

        $this->setSession($user);

        return true;
    }
}
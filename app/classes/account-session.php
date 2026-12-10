<?php

class AccountSession extends Connection
{
    // ===== Functions for system authentication =====
    public function login($email, $password, $role)
    {
        $query = 'SELECT user_id, name, email, password_hash, role FROM users WHERE email = ?';
        $data = $this->connect()->prepare($query);
        $data->bind_param('s', $email);
        $data->execute();

        $result = $data->get_result();
        $result = $result->fetch_assoc();

        if ($result == NULL) {
            return false;
        }

        if (!password_verify($password, $result['password_hash']) || $role != $result['role']) {
            return false;
        }

        $this->setSession($result);
        $this->disconnect();
        return true;
    }

    private function setSession(array $result)
    {
        $_SESSION['userId'] = $result['user_id'];
        $_SESSION['name'] = $result['name'];
        $_SESSION['email'] = $result['email'];
        $_SESSION['role'] = $result['role'];
        $_SESSION['isloggedin'] = 1;
    }

    public function verifyRole()
    {
        // This function is used for whenever there is role-specific actions.
        // Checks if the session role value has been tampered with.

        $query = 'SELECT role FROM users WHERE user_id = ?';
        $result = $this->connect()->prepare($query);

        $userId = $_SESSION['userId'];
        $result->execute([$userId]);

        $role = $result->get_result();
        $this->disconnect();

        $role = $role->fetch_assoc();
        if ($role['role'] != $_SESSION['role']) {
            return false;
        }
        return true;
    }

    // ===== Functions for user and admin functionality =====
    public function publishIncident(array $incidentParameters)
    {
        $query = 'INSERT INTO incidents (user_id, title, description, category, location, publish_date) VALUES (?, ?, ?, ?, ?, ?)';
        $publish = $this->connect()->prepare($query);

        $publishDate = date('Y-m-d H:i:s');
        array_push($incidentParameters, $publishDate);
        $publish->bind_param('isssss', $incidentParameters[0], $incidentParameters[1], $incidentParameters[2], $incidentParameters[3], $incidentParameters[4], $publishDate);

        return $publish->execute();
    }

    public function updateStatus($incidentId, $status)
    {
        if (!$this->verifyRole() && $_SESSION['role'] == 'ADMIN') {
            // Role not allowed to use this function
            return false;
        }

        $query = 'UPDATE FROM incidents SET status = ? WHERE incident_id = ?';
        $update = $this->connect()->prepare($query);
        $update->bind_param('si', $status, $incidentId);

        $update->execute();
        $this->disconnect();
        return true;
    }

    public function deleteIncident($incidentId)
    {
        if (!$this->verifyRole() && $_SESSION['role'] == 'ADMIN') {
            // Role not allowed to use this function
            return false;
        }

        $query = 'DELETE FROM incidents WHERE incident_id = ?';
        $delete = $this->connect()->prepare($query);
        $delete->bind_param('i', $incidentId);

        $delete->execute();
        $this->disconnect();
        return true;
    }
}

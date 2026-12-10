<?php
// Primary Author: Zack Voth

class AccountSession extends Connection
{
    // ===== Functions for system authentication =====
    public function login($email, $password, $role)
    {
        $query = 'SELECT user_id, username, email, password_hash, role FROM Users WHERE email = ?';
        $data = $this->connect()->prepare($query);

        $data->bind_param('s', $email);
        if (!$data->execute()) {
            die();
        }

        $result = $data->get_result();
        $result = $result->fetch_assoc();
        if (!password_verify($password, $result['password_hash']) && $role != $result['role']) {
            return false;
        }

        $this->setSession($result);
        $this->disconnect();
        return true;
    }

    private function setSession($result)
    {
        $_SESSION['userId'] = $result['user_id'];
        $_SESSION['name'] = $result['name'];
        $_SESSION['email'] = $result['email'];
        $_SESSION['role'] = $result['role'];
    }

    public function verifyRole($userId)
    {
        // This function is used for whenever there is role-specific actions.
        // Checks if the session role value has been tampered with.

        $query = 'SELECT role FROM users WHERE user_id = ?';
        $result = $this->connect()->prepare($query);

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
        $query = "INSERT INTO incidents ('user_id', 'title', 'description', 'category', 'location', 'publish_date') VALUES (?, ?, ?, ?, ?, ?)";
        $publish = $this->connect()->prepare($query);

        $publishDate = date('Y-m-d H:i:s');
        array_push($incidentParameters, $publishDate);

        $publish->execute([$incidentParameters]);
        $this->disconnect();
    }

    public function updateStatus($incidentId, $newStatus)
    {
        $query = 'UPDATE FROM incidents SET status = ? WHERE incident_id = ?';
        $update = $this->connect()->prepare($query);

        $update->execute([$newStatus, $incidentId]);
        $this->disconnect();
    }

    public function deleteIncident($incidentId)
    {
        $query = 'DELETE FROM incidents WHERE incident_id = ?';
        $delete = $this->connect()->prepare($query);

        $delete->execute([$incidentId]);
        $this->disconnect();
    }
}

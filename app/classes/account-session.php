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

    // ===== Functions for user and admin functionality =====
    public function publishIncident(array $incidentParameters)
    {
        // publish functionality
        // (a publish-handler.php will set up an array with all the parameters)

        $query = "INSERT INTO incidents ('user_id', 'title', 'description', 'category', 'location', 'publish_date') VALUES (?, ?, ?, ?, ?, ?)";
        $publish = $this->connect()->prepare($query);

        $publishDate = date('Y-m-d H:i:s');
        array_push($incidentParameters, $publishDate);

        $publish->execute([$incidentParameters]);
    }

    public function updateStatus($incidentId)
    {
        // status updater for other user's incidents
    }

    public function deleteIncident($incidentId)
    {
        // delete functionality (from any account)
    }
}

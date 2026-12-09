<?php
// Primary Author: Zack Voth

class Account extends Connection
{
    private $userId;
    private $email;
    private $role;

    /*
     * This class will act as both user and admin, depending on
     * what is assigned.
     *
     * Most of the functions will work for all of them, but some
     * will have role detection to restrict users.
     */

    public function __construct()
    {
        $this->userId = $_SESSION['userId'];
        $this->email = $_SESSION['email'];
        $this->role = $_SESSION['role'];
    }

    public function publishIncident(array $incidentParameters)
    {
        // publish functionality
        // (a publish-handler.php will set up an array with all the parameters)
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

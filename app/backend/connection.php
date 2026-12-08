<?php
class Connection
{
    private $db_hostname = 'localhost';
    private $db_database = 'incident_reporting';
    private $db_username = 'root';
    private $db_password = '';
    private $conn;

    protected function connect()
    {
        $this->conn = mysqli_connect(
            $this->db_hostname,
            $this->db_username,
            $this->db_password,
            $this->db_database
        );

        if (!$this->conn) {
            die('Failed to connect to MySQL: ' . mysqli_connect_error());
        }

        return $this->conn;
    }

    public function disconnect()
    {
        if ($this->conn) {
            mysqli_close($this->conn);
            $this->conn = null;
        }
    }
}

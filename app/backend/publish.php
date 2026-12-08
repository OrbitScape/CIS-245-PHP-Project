<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Make sures the visitor is logged in (works for both regular users and admins)
if (!isset($_SESSION['isloggedin']) || $_SESSION['isloggedin'] != 1) {
    header('location:index.php');
    exit();
}

require_once 'connection.php';

class PublishIncident
{
    private $conn;
    private $userId;
    private $title;
    private $category;
    private $location;
    private $description;

    public function __construct($conn, $userId, $title, $category, $location, $description)
    {
        $this->conn = $conn;
        $this->userId = $userId;
        $this->title = htmlentities(strip_tags(stripslashes($title)));
        $this->category = htmlentities(strip_tags(stripslashes($category)));
        $this->location = htmlentities(strip_tags(stripslashes($location)));
        $this->description = htmlentities(strip_tags(stripslashes($description)));
    }

    public function saveIncident()
    {
        $contents = 'Location: ' . $this->location . ' - ' . $this->description;
        $publishDate = date('Y-m-d H:i:s');

        $sql_add_query = "INSERT INTO incidents (user_id, title, contents, incident_type, publish_date)
                          VALUES ('" . $this->userId . "', '" . $this->title . "', '" . $contents . "', '" . $this->category . "', '" . $publishDate . "')";

        if (mysqli_query($this->conn, $sql_add_query) === FALSE) {
            die('Could not publish the incident report: ' . mysqli_error($this->conn));
        }

        return true;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($_POST['title']) &&
        $_POST['title'] != '' &&
        isset($_POST['category']) &&
        $_POST['category'] != '' &&
        isset($_POST['location']) &&
        $_POST['location'] != '' &&
        isset($_POST['description']) &&
        $_POST['description'] != ''
    ) {
        $db = new Connection();
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

        $incident = new PublishIncident(
            $db->conn,
            $userId,
            $_POST['title'],
            $_POST['category'],
            $_POST['location'],
            $_POST['description']
        );

        if ($incident->saveIncident()) {
            $db->disconnect();
            header('location:index.php?page=myreportings');
            exit();
        }
    } else {
        echo 'Please fill in all required fields.';
    }
}
?>
<?php 

class Database {
    private $servername;
    private $username;
    private $password;
    private $database;
    private $conn;

    public function __construct($servername = 'localhost', $username = 'root', $password = '', $database = 'vitalii_levda') {
        $this->servername = $servername;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;
    }

    public function connect() {
        $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->database);
        if ($this->conn->connect_error) {
            die("Spojeni s databazi selhalo" . $this->conn->connect_error);
        }
        return $this->conn;
    }

    public function getConnection() {
        return $this->conn;
    }
}

$db  = new Database("localhost", "root", "", "vitalii_levda");

$conn = $db->connect();
?>
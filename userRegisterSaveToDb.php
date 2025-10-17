<?php

require_once 'include/dbConnection.php';

class User {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }

    public function registerUser($name, $nickname, $email, $password) {
        $query = "INSERT INTO users (name, nickname, email, password, admin) VALUES (?, ?, ?, ?, 0)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssss", $name, $nickname, $email, $password);

        return $stmt->execute();
    }
}

$user = new User($conn);

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $nickname = htmlspecialchars($_POST['nickname']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if($user->registerUser($name, $nickname, $email, $password)) {
        $registrationMessage = "Uzivatel byl uspesne registrovan";
    } else {
        $registrationMessage = "Registrace selhala";
    }
}
?>



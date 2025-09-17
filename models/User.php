<?php
class User {
    private $conn;

    public function __construct($dbConfig) {
        $this->conn = new mysqli(
            $dbConfig['host'],
            $dbConfig['user'],
            $dbConfig['pass'],
            $dbConfig['db']
        );

        if ($this->conn->connect_error) {
            die("DB Connection failed: " . $this->conn->connect_error);
        }
    }

    public function getAllUsers() {
        $result = $this->conn->query("SELECT id, name, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

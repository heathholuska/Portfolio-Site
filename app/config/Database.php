<?php
// app/config/Database.php

class Database {
    private $host = "localhost";
    private $db_name = "portfolio_db"; // The name of the database we created
    private $username = "root";        // Default XAMPP username
    private $password = "";            // Default XAMPP password (blank)
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // Create a secure PDO connection
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            // Set error mode to throw exceptions so we can catch bugs easily
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Database Connection Error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
<?php

class Database {

    private $host = "127.0.0.1";
    private $db_name = "sistem";
    private $username = "root";
    private $password = "12345";

    public $conn;

    public function connect() {

        $this->conn = null;

        try {

            $this->conn = new PDO(
                "mysql:host=127.0.0.1;port=3306;dbname=sistem",
                "root",
                "12345"
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch(PDOException $e) {

            die("Koneksi gagal: " . $e->getMessage());
        }

        return $this->conn;
    }
}
?>
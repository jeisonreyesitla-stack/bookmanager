<?php

class Database
{
    private $host = 'localhost';
    private $dbname = 'dblibreria';
    private $user = 'root';
    private $pass = '';
    private $conn;

    public function conectar()
    {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexion: " . $e->getMessage();
        }

        return $this->conn;
    }
}

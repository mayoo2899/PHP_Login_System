<?php

class Dbh {
    private $host    = 'localhost';
    private $dbUser  = 'root';
    private $dbPass  = '';
    private $dbName  = 'oop_login';
    private $charset = 'utf8mb4';

    protected function connect() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        try {
            return new PDO($dsn, $this->dbUser, $this->dbPass, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
}

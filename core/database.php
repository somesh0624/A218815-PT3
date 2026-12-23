<?php

class Database {
    private $connection;

    public function __construct() {
        try {
            $this->connection = new PDO("mysql:host=lrgs.ftsm.ukm.my;dbname=a218815", "a218815", "littlegreensheep");
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Database connection failed: " . $e->getMessage();
            exit;
        }
    }

    public function getConnection() {
        return $this->connection;
    }
}

?>
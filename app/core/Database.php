<?php


class Database {
    
    private static $instance = null;
    private $pdo;
    private $config;

    
    private function __construct() {
      
       $this->config = require __DIR__ .'/../../../config/database.php';

        try {

            $this->pdo = new PDO("mysql:host={$this->config['host']};dbname={$this->config['dbname']};charset=utf8mb4",
            $this->config['username'],$this->config['password']);

            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

 
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }
    
}


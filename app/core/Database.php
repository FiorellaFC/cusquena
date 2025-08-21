<?php
// app/core/Database.php
class Database {
    private $pdo;
    public function __construct($config){
        $dsn = "mysql:host={$config['host']};dbname={$config['name']};charset={$config['charset']}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];
        $this->pdo = new PDO($dsn, $config['user'], $config['pass'], $options);
    }
    public function pdo(){
        return $this->pdo;
    }
}

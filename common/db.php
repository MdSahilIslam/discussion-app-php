<?php

class DbConnection{
    private $host= "localhost";
    private $password = null;
    private $username = "root";
    public $conn;
    function __construct(){
        $this->conn = new PDO("mysql:host=$this->host;dbname=discussion",$this->username,$this->password);

        $this->conn->setattribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    }

}

$conn = new DbConnection();
?>
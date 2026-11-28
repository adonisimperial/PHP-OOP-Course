<?php
class Product {
    public $name;
    public $price;
    public $photo;

    public $conn;

    function __construct($db){
        $this->conn = $db;
    }

    function read() {
        $stmt = $this->conn->prepare("SELECT * from products");
        $stmt->execute();
        
        return $stmt;
    }

    function search($item) {
        $stmt = $this->conn->prepare("SELECT * from products WHERE name LIKE ?");
        $search = "%" . $item . "%";
        $stmt->bindParam(1, $search);
        $stmt->execute();

        return $stmt;
    }

    function create() {
        try {
            $stmt = $this->conn->prepare("INSERT INTO products SET name = ?, price = ?, photo = ?");
            $stmt->bindParam(1, $this->name);
            $stmt->bindParam(2, $this->price);
            $stmt->bindParam(3, $this->photo);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
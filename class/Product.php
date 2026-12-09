<?php
class Product {
    public $id;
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

    function update() {
        try {
            $stmt = $this->conn->prepare("UPDATE products SET name = ?, price = ?, photo = ? WHERE id = ?");
            $stmt->bindParam(1, $this->name);
            $stmt->bindParam(2, $this->price);
            $stmt->bindParam(3, $this->photo);
            $stmt->bindParam(4, $this->id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    function delete() {
        try {
            $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt->bindParam(1, $this->id);

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
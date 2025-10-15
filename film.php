<?php
class Film {
    private $conn;
    private $table_name = "movies";

    public $id;
    public $title;
    public $description;
    public $genre;
    public $release_year;
    public $cover_image;
    public $price;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (title, description, genre, release_year, cover_image, price, created_at)
                  VALUES (:title, :description, :genre, :release_year, :cover_image, :price, :created_at)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":genre", $this->genre);
        $stmt->bindParam(":release_year", $this->release_year);
        $stmt->bindParam(":cover_image", $this->cover_image);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":created_at", $this->created_at);
        return $stmt->execute();
    }

    // Read
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET title=:title, description=:description, genre=:genre, 
                      release_year=:release_year, cover_image=:cover_image, price=:price
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":genre", $this->genre);
        $stmt->bindParam(":release_year", $this->release_year);
        $stmt->bindParam(":cover_image", $this->cover_image);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>

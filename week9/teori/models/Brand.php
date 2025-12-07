<?php
class Brand {
    private $conn;
    private $table_name = "brands";

    public $id;
    public $name;
    public $company;
    public $description;
    public $origin;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all brands
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single brand
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->company = $row['company'];
            $this->description = $row['description'];
            $this->origin = $row['origin'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        
        return false;
    }

    // Create brand
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET name = :name, 
                      company = :company, 
                      description = :description, 
                      origin = :origin";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->company = htmlspecialchars(strip_tags($this->company));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->origin = htmlspecialchars(strip_tags($this->origin));

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":company", $this->company);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":origin", $this->origin);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update brand
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, 
                      company = :company, 
                      description = :description, 
                      origin = :origin
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->company = htmlspecialchars(strip_tags($this->company));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->origin = htmlspecialchars(strip_tags($this->origin));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":company", $this->company);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":origin", $this->origin);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete brand
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Count products by brand
    public function countProducts() {
        $query = "SELECT COUNT(*) as total FROM products WHERE brand_id = :brand_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":brand_id", $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>


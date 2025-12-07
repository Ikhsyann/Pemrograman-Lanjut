<?php
class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $brand_id;
    public $product_name;
    public $volume;
    public $price;
    public $availability;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all products with brand info
    public function readAll() {
        $query = "SELECT p.*, b.name as brand_name 
                  FROM " . $this->table_name . " p
                  LEFT JOIN brands b ON p.brand_id = b.id
                  ORDER BY b.name ASC, p.volume ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read products by brand
    public function readByBrand() {
        $query = "SELECT p.*, b.name as brand_name 
                  FROM " . $this->table_name . " p
                  LEFT JOIN brands b ON p.brand_id = b.id
                  WHERE p.brand_id = :brand_id
                  ORDER BY p.volume ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":brand_id", $this->brand_id);
        $stmt->execute();
        return $stmt;
    }

    // Read single product
    public function readOne() {
        $query = "SELECT p.*, b.name as brand_name 
                  FROM " . $this->table_name . " p
                  LEFT JOIN brands b ON p.brand_id = b.id
                  WHERE p.id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->brand_id = $row['brand_id'];
            $this->product_name = $row['product_name'];
            $this->volume = $row['volume'];
            $this->price = $row['price'];
            $this->availability = $row['availability'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        
        return false;
    }

    // Create product
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET brand_id = :brand_id,
                      product_name = :product_name, 
                      volume = :volume, 
                      price = :price, 
                      availability = :availability";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->brand_id = htmlspecialchars(strip_tags($this->brand_id));
        $this->product_name = htmlspecialchars(strip_tags($this->product_name));
        $this->volume = htmlspecialchars(strip_tags($this->volume));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->availability = htmlspecialchars(strip_tags($this->availability));

        // Bind values
        $stmt->bindParam(":brand_id", $this->brand_id);
        $stmt->bindParam(":product_name", $this->product_name);
        $stmt->bindParam(":volume", $this->volume);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":availability", $this->availability);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update product
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET brand_id = :brand_id,
                      product_name = :product_name, 
                      volume = :volume, 
                      price = :price, 
                      availability = :availability
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->brand_id = htmlspecialchars(strip_tags($this->brand_id));
        $this->product_name = htmlspecialchars(strip_tags($this->product_name));
        $this->volume = htmlspecialchars(strip_tags($this->volume));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->availability = htmlspecialchars(strip_tags($this->availability));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind values
        $stmt->bindParam(":brand_id", $this->brand_id);
        $stmt->bindParam(":product_name", $this->product_name);
        $stmt->bindParam(":volume", $this->volume);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":availability", $this->availability);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete product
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
}
?>


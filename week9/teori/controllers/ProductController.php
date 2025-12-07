<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Brand.php';

class ProductController {
    private $db;
    private $product;
    private $brand;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
        $this->brand = new Brand($this->db);
    }

    // Display all products
    public function index() {
        $stmt = $this->product->readAll();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../views/products/index.php';
    }

    // Show create form
    public function create() {
        $brands_stmt = $this->brand->readAll();
        $brands = $brands_stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../views/products/create.php';
    }

    // Store new product
    public function store() {
        if($_POST) {
            $this->product->brand_id = $_POST['brand_id'];
            $this->product->product_name = $_POST['product_name'];
            $this->product->volume = $_POST['volume'];
            $this->product->price = $_POST['price'];
            $this->product->availability = $_POST['availability'];

            if($this->product->create()) {
                header("Location: index.php?controller=product&action=index&message=created");
                exit();
            } else {
                header("Location: index.php?controller=product&action=create&error=failed");
                exit();
            }
        }
    }

    // Show edit form
    public function edit() {
        if(isset($_GET['id'])) {
            $this->product->id = $_GET['id'];
            
            if($this->product->readOne()) {
                $brands_stmt = $this->brand->readAll();
                $brands = $brands_stmt->fetchAll(PDO::FETCH_ASSOC);
                require_once __DIR__ . '/../views/products/edit.php';
            } else {
                header("Location: index.php?controller=product&action=index&error=notfound");
                exit();
            }
        }
    }

    // Update product
    public function update() {
        if($_POST) {
            $this->product->id = $_POST['id'];
            $this->product->brand_id = $_POST['brand_id'];
            $this->product->product_name = $_POST['product_name'];
            $this->product->volume = $_POST['volume'];
            $this->product->price = $_POST['price'];
            $this->product->availability = $_POST['availability'];

            if($this->product->update()) {
                header("Location: index.php?controller=product&action=index&message=updated");
                exit();
            } else {
                header("Location: index.php?controller=product&action=edit&id=" . $this->product->id . "&error=failed");
                exit();
            }
        }
    }

    // Delete product
    public function delete() {
        if(isset($_GET['id'])) {
            $this->product->id = $_GET['id'];
            
            if($this->product->delete()) {
                header("Location: index.php?controller=product&action=index&message=deleted");
                exit();
            } else {
                header("Location: index.php?controller=product&action=index&error=deletefailed");
                exit();
            }
        }
    }
}
?>


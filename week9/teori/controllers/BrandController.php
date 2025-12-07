<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Brand.php';

class BrandController {
    private $db;
    private $brand;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->brand = new Brand($this->db);
    }

    // Display all brands
    public function index() {
        $stmt = $this->brand->readAll();
        $brands = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../views/brands/index.php';
    }

    // Show create form
    public function create() {
        require_once __DIR__ . '/../views/brands/create.php';
    }

    // Store new brand
    public function store() {
        if($_POST) {
            $this->brand->name = $_POST['name'];
            $this->brand->company = $_POST['company'];
            $this->brand->description = $_POST['description'];
            $this->brand->origin = $_POST['origin'];

            if($this->brand->create()) {
                header("Location: index.php?controller=brand&action=index&message=created");
                exit();
            } else {
                header("Location: index.php?controller=brand&action=create&error=failed");
                exit();
            }
        }
    }

    // Show edit form
    public function edit() {
        if(isset($_GET['id'])) {
            $this->brand->id = $_GET['id'];
            
            if($this->brand->readOne()) {
                require_once __DIR__ . '/../views/brands/edit.php';
            } else {
                header("Location: index.php?controller=brand&action=index&error=notfound");
                exit();
            }
        }
    }

    // Update brand
    public function update() {
        if($_POST) {
            $this->brand->id = $_POST['id'];
            $this->brand->name = $_POST['name'];
            $this->brand->company = $_POST['company'];
            $this->brand->description = $_POST['description'];
            $this->brand->origin = $_POST['origin'];

            if($this->brand->update()) {
                header("Location: index.php?controller=brand&action=index&message=updated");
                exit();
            } else {
                header("Location: index.php?controller=brand&action=edit&id=" . $this->brand->id . "&error=failed");
                exit();
            }
        }
    }

    // Delete brand
    public function delete() {
        if(isset($_GET['id'])) {
            $this->brand->id = $_GET['id'];
            
            if($this->brand->delete()) {
                header("Location: index.php?controller=brand&action=index&message=deleted");
                exit();
            } else {
                header("Location: index.php?controller=brand&action=index&error=deletefailed");
                exit();
            }
        }
    }
}
?>


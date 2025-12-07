<?php
// Main index.php - Front Controller untuk routing
// Sistem MVC dengan PDO untuk Rekomendasi Mineral Water Indonesia

// Error reporting untuk development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get controller and action from URL
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Routing logic
switch($controller) {
    case 'brand':
        require_once 'controllers/BrandController.php';
        $brandController = new BrandController();
        
        switch($action) {
            case 'index':
                $brandController->index();
                break;
            case 'create':
                $brandController->create();
                break;
            case 'store':
                $brandController->store();
                break;
            case 'edit':
                $brandController->edit();
                break;
            case 'update':
                $brandController->update();
                break;
            case 'delete':
                $brandController->delete();
                break;
            default:
                $brandController->index();
                break;
        }
        break;
        
    case 'product':
        require_once 'controllers/ProductController.php';
        $productController = new ProductController();
        
        switch($action) {
            case 'index':
                $productController->index();
                break;
            case 'create':
                $productController->create();
                break;
            case 'store':
                $productController->store();
                break;
            case 'edit':
                $productController->edit();
                break;
            case 'update':
                $productController->update();
                break;
            case 'delete':
                $productController->delete();
                break;
            default:
                $productController->index();
                break;
        }
        break;
        
    case 'home':
    default:
        // Display home page
        require_once 'views/home.php';
        break;
}
?>


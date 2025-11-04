<?php
session_start();
include 'config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'login':
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Default credentials
        if ($username === 'samir' && $password === 'samir12') {
            $_SESSION['admin_logged_in'] = true;
            header('Location: admin.php');
        } else {
            $_SESSION['error'] = 'Invalid username or password';
            header('Location: admin-login.php');
        }
        break;
        
    case 'logout':
        session_destroy();
        header('Location: index.php');
        break;
        
    case 'add_product':
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: admin-login.php');
            exit();
        }
        
        $category = $_POST['category'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image_url = $_POST['image_url'];
        
        $stmt = $pdo->prepare("INSERT INTO products (category, title, description, price, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$category, $title, $description, $price, $image_url]);
        
        header('Location: admin.php');
        break;
        
    case 'delete_product':
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: admin-login.php');
            exit();
        }
        
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: admin.php');
        break;
        
    default:
        header('Location: index.php');
        break;
}
?>
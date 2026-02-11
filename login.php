<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === 'administrador' && $password === 'asd') {
    $_SESSION['user'] = 'administrador';
    $_SESSION['role'] = 'admin';
    header('Location: admin/dashboard.php');
    exit;
} 
elseif ($username === 'cliente' && $password === '123') {
    $_SESSION['user'] = 'cliente';
    $_SESSION['role'] = 'cliente';
    header('Location: cliente/productos.php');
    exit;
} 
else {
    header('Location: error.php');
    exit;
}
?>

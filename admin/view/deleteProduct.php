<?php
session_start();
if (!isset($_GET['id']) || !array_key_exists($_GET['id'], $_SESSION['products'])) {
    header('location: products.php');
}
$id = $_GET['id'];

unset($_SESSION['products'][$id]);
$_SESSION['success'][] = "Product deleted successfully.";
$_SESSION['products'] = array_values($_SESSION['products']);
header('location: products.php');
exit();




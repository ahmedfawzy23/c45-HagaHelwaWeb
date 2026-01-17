<?php
session_start();
if (!isset($_GET['id']) || !array_key_exists($_GET['id'], $_SESSION['categories'])) {
    header('location: categories.php');
}
$id = $_GET['id'];

unset($_SESSION['categories'][$id]);
$_SESSION['success'][] = "Category deleted successfully.";
$_SESSION['categories'] = array_values($_SESSION['categories']);
header('location: categories.php');
exit();

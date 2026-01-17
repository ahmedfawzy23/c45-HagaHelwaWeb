<?php
session_start();
define('Email', 'admin@shop.com');
define('PASSWORD', 'admin');


if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(empty($email) || empty($password)){
        $_SESSION['errors'][] = "all fields required.";
        header('location: ../view/login.php');
        exit();
    }

    if($email == Email && $password == PASSWORD){
        $_SESSION['loggedin-admin'] = true;
        header('location: ../view/layout.php');
    }else{
        $_SESSION['errors'][] = "invalid email or password.";
        header('location: ../view/login.php');
    }
    exit();
} else {
    header('location: ../view/login.php');
    exit();
}

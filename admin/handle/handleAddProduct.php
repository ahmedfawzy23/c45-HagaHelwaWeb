<?php
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addProduct'])){
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $cat = $_POST['cat'];
    $img = $_FILES['img'];
    // print_r($img);
    // die();
    $errors = [];
    $extnsions = ['png', 'jpeg', 'jpg'];
    $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
    if(empty($title) || empty($desc) || empty($price) || empty($quantity) || empty($cat) || empty($img['name'])){
        $errors[] = "all fields required.";
    } else if (!in_array($ext, $extnsions)) {
        $errors[] = "ext not valid";
    }




    if(!empty($errors)){
        $_SESSION['errors'] = $errors;
        $_SESSION['title'] = $title;
        $_SESSION['desc'] = $desc;
        $_SESSION['price'] = $price;
        $_SESSION['quantity'] = $quantity;
        $_SESSION['cat'] = $cat;
        $_SESSION['img'] = $img;
        header('location: ../view/addProduct.php');
        exit();
    }

    if(!isset($_SESSION['products'])){
        $_SESSION['products'] = [];
    }
    $imgNewName = uniqid() . '.' . $ext;
    $_SESSION['products'][] = [
        'title' => $title,
        'desc' => $desc,
        'price' => $price,
        'quantity' => $quantity,
        'cat' => $cat,
        'img' => $imgNewName
    ];
    move_uploaded_file($img['tmp_name'], "../upload/$imgNewName");

    $_SESSION['success'][] = "Product added successfully.";
    header('location: ../view/addProduct.php');
    exit();
} else {
    header('location: ../view/addProduct.php');
    exit();
}

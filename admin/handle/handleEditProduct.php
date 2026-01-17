<?php
session_start();
if (!isset($_GET['id']) || !array_key_exists($_GET['id'], $_SESSION['products'])) {
    header('location: products.php');
}
$id = $_GET['id'];

$product = $_SESSION['products'][$id];
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editProduct'])){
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
    if(empty($title) || empty($desc) || empty($price) || empty($quantity) || empty($cat)){
        $errors[] = "all fields required.";
    } else if (!empty($img['name']) && !in_array($ext, $extnsions)) {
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
        header('location: ../view/editProduct.php?id=' . $id);
        exit();
    }
    $imgName = $product['img'];
if(!empty($img['name'])){
    $imgName = uniqid() . '.' . $ext;
    move_uploaded_file($img['tmp_name'], "../upload/$imgName");
    unlink("../upload/{$product['img']}");
}
    $_SESSION['products'][$id] = [
        'title' => $title,
        'desc' => $desc,
        'price' => $price,
        'quantity' => $quantity,
        'cat' => $cat,
        'img' => $imgName
    ];

    $_SESSION['success'][] = "Product updated successfully.";
    header('location: ../view/editProduct.php?id=' . $id);
    exit();
} else {
    header('location: ../view/editProduct.php?id=' . $id);
    exit();
}

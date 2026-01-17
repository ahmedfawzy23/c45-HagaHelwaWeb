<?php
session_start();

if (isset($_POST['login'])) {

    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));

    $errors = [];

    if (empty($email) || empty($password)) {
        $errors[] = "all fields required.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['email'] = $email;

        header('location: ../login.php');
        exit;
    }

    if (!isset($_SESSION['users'])) {
        $_SESSION['users'] = [];
    }

    $emails = array_column($_SESSION['users'], 'email');

    if (in_array($email, $emails)) {
        $index = array_search($email, $emails);
        $hashedPassword = $_SESSION['users'][$index]['password'];
        // die($hashedPassword);
        if (password_verify($password, $hashedPassword)) {
            //login success
            $_SESSION['loggedin'] = true;
            $_SESSION['user'] = $_SESSION['users'][$index];
            header('location: ../shop.php');
            exit();
        }
    }
        $_SESSION['email'] = $email;
    $_SESSION['errors'][] = "invalid email or password.";
    header('location: ../login.php');
    exit();
} else {
    header('location: ../signup.php');
    exit();
}

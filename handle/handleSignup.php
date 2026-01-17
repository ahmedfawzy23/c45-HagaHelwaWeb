<?php
session_start();

if (isset($_POST['signup'])) {

    $username = trim(htmlspecialchars($_POST['username']));
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $address = trim(htmlspecialchars($_POST['address']));

    $errors = [];

    if(empty($username)){
        $errors[] = "Username is required";
    } else if(!preg_match('/^[0-9a-zA-Z_]+$/', $username)){
        $errors[] = "Username should contain only letters, numbers, and underscores";
    } else if(strlen($username) < 3 || strlen($username) > 20){
        $errors[] = "Username should be between 3 and 20 characters";
    }

    if(empty($email)){
        $errors[] = "email is required";
    } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "not a valid email format";
    } else if(strlen($email) < 3 ){
        $errors[] = "email should be between 3 ";
    } else if(isset($_SESSION['users'])){
            $emails = array_column($_SESSION['users'], 'email');
            if(in_array($email, $emails)){
                $errors[] = "email already exists";
            }
        }

    if(empty($password)){
        $errors[] = "password is required";
    } else if(!preg_match('/^[0-9a-zA-Z_ ]+$/', $password)){
        $errors[] = "not a valid password format should contain only letters, numbers, and underscores";
    } else if(strlen($password) < 8 || strlen($password) > 20){
        $errors[] = "password should be between 8 and 20 characters";
    }

    if(empty($phone)){
        $errors[] = "phone is required";
    } else if(!preg_match('/^[0-9 +()-]*$/', $phone)){
        $errors[] = "not a valid phone format should contain only numbers";
    } else if(strlen($phone) < 8 || strlen($phone) > 20){
        $errors[] = "phone should be between 8 and 20 characters";
    }

    if(empty($address)){
        $errors[] = "address is required";
    } else if(!preg_match('/^[0-9a-zA-Z_ ]+$/', $address)){
        $errors[] = "not a valid address format should contain only letters, numbers, and underscores";
    } else if(strlen($address) < 3 || strlen($address) > 20){
        $errors[] = "address should be between 3 and 20 characters";
    }

    if(!empty($errors)){
        $_SESSION['errors'] = $errors;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['password'] = $password;
        $_SESSION['phone'] = $phone;
        $_SESSION['address'] = $address;
        header('location: ../signup.php');
        exit();
    }
    
    if(!isset($_SESSION['users'])){
        $_SESSION['users'] = [];
    }
    $_SESSION['users'][] = [
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'phone' => $phone,
        'address' => $address
    ];

    header('location: ../login.php');
    exit();
    
} else {
    header('location: ../signup.php');
    exit();
}
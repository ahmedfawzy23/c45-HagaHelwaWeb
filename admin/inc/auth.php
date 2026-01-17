<?php
if (!isset($_SESSION['loggedin-admin']) || $_SESSION['loggedin-admin'] !== true) {
    header('location: ../view/login.php');
    exit();
}

<?php

if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Check for empty fields
    if (empty($email) || empty($password)) {
        header("Location: index.php?error=emptyfields&form=login");
        exit();
    }

    require_once __DIR__ . "/../vendor/autoload.php";

    $login = new LoginContr($email, $password);
    $login->loginUser();
}

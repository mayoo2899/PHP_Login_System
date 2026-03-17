<?php

if (isset($_POST['signup'])) {

    $name             = $_POST['name'];
    $email            = $_POST['email'];
    $password         = $_POST['password'];
    $confirmPassword  = $_POST['confirm_password'];

    // Check for empty fields
    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        header("Location: index.php?error=emptyfields&form=signup");
        exit();
    }

    require_once __DIR__ . "/../vendor/autoload.php";

    $signup = new SignupContr($name, $email, $password, $confirmPassword);
    $signup->signupUser();
}

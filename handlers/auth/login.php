<?php
session_start();

include "../../core/validations.php";
include "../../core/functions.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitizeInput($_POST['email']);
    $password = sanitizeInput($_POST['password']);

    $error = validateLogin($email, $password);

    if (empty($email) || empty($password)) {
        setMessages("danger", "Email and password are required.");
        header("Location: ../../views/auth/login.php");
        exit;
    }


    if (loginUser($email, $password)) {
        setMessages("success", "Login successful!");
        header("Location: ../../index.php");
        exit;
    } else {
        setMessages("danger", "Invalid email or password.");
        header("Location: ../../views/auth/login.php");
        exit;
    }
}
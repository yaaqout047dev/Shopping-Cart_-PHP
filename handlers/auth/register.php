<?php
session_start();


include "../../core/validations.php";
include "../../core/functions.php";


if($_SERVER['REQUEST_METHOD']=='POST'){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];


  $error = validateRegister($name, $email, $password, $confirm_password);

  if(!empty($error)){
    setMessages('danger',$error);
    header('Location: ../../views/auth/register.php');
    exit;
  }

  if(registerUser($name, $email, $password)){
    setMessages('success','User Registered Successfully');
    header('Location: ../../index.php');
    exit;
  }
}
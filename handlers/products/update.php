<?php
session_start();


include "../../core/validations.php";
include "../../core/functions.php";


if($_SERVER['REQUEST_METHOD']=='POST'){
  $id = $_POST['id'];
  $name = $_POST['name'];
  $old_price = $_POST['old_price'];
  $new_price = $_POST['new_price'];
  $description = $_POST['description'];
  $type = $_POST['type'];


  $error = validateProduct($name, $old_price ,$new_price, $description, $type);

  if(!empty($error)){

    setMessages('danger',$error);
    header('Location: ../../views/products/create.php');
    exit;
  }

  if(updateProduct($id, $name, $old_price ,$new_price, $description, $type)){
    setMessages('success','Product Updated Successfully');
    header('Location: ../../index.php');
    exit;
  }
    setMessages('danger','Failed To Create Product');
    header('Location: ../../views/products/create.php');
    exit;
}

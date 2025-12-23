<?php
session_start();


include "../../core/validations.php";
include "../../core/functions.php";


if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['id'])  && !empty($_POST['id']) ){
  $id = (int) $_POST['id'];

  if(deleteProducts($id)){
  setMessages('success','Product Deleted Successfully');
    header('Location: ../../index.php');
    exit;
  }else{
    setMessages('danger','Failed To Delete Product');
    header('Location: ../../index.php');
    exit;
  }

}else{
  setMessages('danger','Invalid Request');
  header('Location: ../../index.php');
  exit;
}

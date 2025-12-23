<?php
session_start();

include '../../core/functions.php';

if (!isset($_POST['index']) || !isset($_POST['quantity'])) {
  setMessages('danger', 'Missing data');
    header('Location: ../../cart.php');
    exit;
}

$index = (int)$_POST['index'];
$quantity = (int)$_POST['quantity'];


if ($quantity < 1 || $quantity > 99) {
    setMessages('danger', 'Invalid quantity');
    header('Location: ../../cart.php');
    exit;
}


if (isset($_SESSION['cart'][$index])) {
    $_SESSION['cart'][$index]['quantity'] = $quantity;

  
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}


header('Location: ../../cart.php');
exit;
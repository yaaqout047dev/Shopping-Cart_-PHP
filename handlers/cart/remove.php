<?php
session_start();

include '../../core/functions.php';

if (!isset($_GET['index']) || !is_numeric($_GET['index'])) {
  setMessages('danger', 'Invalid index provided.');
    header('Location: ../../cart.php');
    exit;
}

$index = (int)$_GET['index'];

if (isset($_SESSION['cart']) && array_key_exists($index, $_SESSION['cart'])) {
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); 
}

header('Location: ../../cart.php');
exit;
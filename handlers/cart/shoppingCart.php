<?php
session_start();


include  '../../core/functions.php'; 


if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
  setMessages('danger',"Invalid product ID");
    header('Location: ../../index.php');
    exit;
}

$product_id = (int)$_POST['id'];



$product = getOneProduct($product_id); 

if (!$product) {
  setMessages('danger',"Product not found");
    header('Location: ../../index.php');
    exit;
}


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product_id) {
        $item['quantity']++;
        $found = true;
        break;
    }
}
unset($item); 

if (!$found) {
    $_SESSION['cart'][] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['new_price'],
        'quantity' => 1
    ];
}


header('Location: ../../index.php');
exit;
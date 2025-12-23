<?php
session_start();

include '../../core/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setMessages("danger" , "invalid request");
    header('Location: ../../checkout.php');
    exit;
}



if (empty($_SESSION['cart'])) {
    setMessages("danger" , "your cart is empty");
    header('Location: ../../checkout.php');
    exit;
}



$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$notes = trim($_POST['notes'] ?? '');



if (empty($name) || empty($email) || empty($address) || empty($phone)) {
    setMessages("danger" , "please fill all the required fields");
    header('Location: ../../checkout.php');
    exit;
}



$order = [
    'id' => time() . rand(100, 999),
    'customer' => [
        'name' => $name,
        'email' => $email,
        'address' => $address,
        'phone' => $phone,
        'notes' => $notes
    ],
    'items' => $_SESSION['cart'],
    'total' => 0,
    'date' => date('Y-m-d H:i:s')
];


foreach ($_SESSION['cart'] as $item) {
    $order['total'] += $item['price'] * $item['quantity'];
}

$ordersFile = realpath('../../data/orders.json');

$orders = [];

if (file_exists($ordersFile)) {
    $orders = json_decode(file_get_contents($ordersFile), true) ?: [];
}

$orders[] = $order;

file_put_contents($ordersFile, json_encode($orders, JSON_PRETTY_PRINT));


unset($_SESSION['cart']);

setMessages("success" , "your order has been successfully added");
header('Location: ../../orderSuccess.php?order_id=' . $order['id']);
exit;
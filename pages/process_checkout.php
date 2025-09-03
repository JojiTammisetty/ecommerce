<?php
session_start();

// Check cart
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: cart.php");
    exit();
}

// Collect user input
$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];
$payment = $_POST['payment_method'];

// Example: Save to database (pseudo-code)
// require 'db_connect.php';
// $stmt = $pdo->prepare("INSERT INTO orders (name, email, address, payment_method, total) VALUES (?, ?, ?, ?, ?)");
// $stmt->execute([$name, $email, $address, $payment, $grandTotal]);

// Clear cart after checkout
unset($_SESSION['cart']);

echo "<h1>Thank you, $name! Your order has been placed.</h1>";
echo "<a href='index.php'>Continue Shopping</a>";

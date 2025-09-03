<?php
session_start();

// If cart is empty, redirect back
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css"> <!-- your CSS -->
</head>
<body>
    <h1>Checkout</h1>

    <h2>Order Summary</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
        <?php
        $grandTotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $grandTotal += $itemTotal;
            echo "<tr>
                    <td>{$item['name']}</td>
                    <td>{$item['quantity']}</td>
                    <td>\${$item['price']}</td>
                    <td>\${$itemTotal}</td>
                  </tr>";
        }
        ?>
        <tr>
            <td colspan="3" align="right"><strong>Grand Total:</strong></td>
            <td><strong>$<?= $grandTotal; ?></strong></td>
        </tr>
    </table>

    <h2>Shipping & Payment</h2>
    <form method="POST" action="process_checkout.php">
        <label>Full Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Address:</label><br>
        <textarea name="address" required></textarea><br><br>

        <label>Payment Method:</label><br>
        <select name="payment_method" required>
            <option value="cod">Cash on Delivery</option>
            <option value="card">Credit/Debit Card</option>
        </select><br><br>

        <button type="submit">Place Order</button>
    </form>
</body>
</html>

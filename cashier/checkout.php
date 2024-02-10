<?php
session_start();

// Check if the user is logged in and is a cashier
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "cashier") {
    header("Location: login.php");
    exit;
}

// Retrieve cart data from the session
$cart_products = isset($_SESSION['cart_data']) ? $_SESSION['cart_data'] : array();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h1>Checkout</h1>
        <?php if (!empty($cart_products)) : ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_price = 0;
                    foreach ($cart_products as $product) :
                        $total = $product['price'] * $product['quantity'];
                        $total_price += $total;
                    ?>
                        <tr>
                            <td><?php echo $product['name']; ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['quantity']; ?></td>
                            <td>$<?php echo number_format($total, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" class="text-right">Total:</td>
                        <td>$<?php echo number_format($total_price, 2); ?></td>
                    </tr>
                </tbody>
            </table>
            <!-- Add form for customer information -->
            <form action="order.php" method="post">
                <div class="form-group">
                    <label for="customer_name">Customer Name:</label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="customer_address">Customer Address:</label>
                    <input type="text" name="customer_address" id="customer_address" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="customer_phone">Customer Phone Number:</label>
                    <input type="text" name="customer_phone" id="customer_phone" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Place Order</button>
            </form>
        <?php else : ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>
</body>
</html>

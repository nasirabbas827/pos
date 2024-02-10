<?php
session_start();

// Check if the user is logged in and is a cashier
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "cashier") {
    header("Location: login.php");
    exit;
}

// Include database connection
include('config.php');

// Reset the entire cart
if (isset($_POST['reset_cart'])) {
    $_SESSION['cart'] = array();
    header("Location: cashier_home.php");
    exit;
}

// Handle product removal from the cart
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit;
}

// Initialize the cart session variable if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Check if a product ID is provided and increase the quantity if necessary
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Check if the product is already in the cart
    if (array_key_exists($product_id, $_SESSION['cart'])) {
        // Increment the quantity if the product is already in the cart
        $_SESSION['cart'][$product_id]++;
    } else {
        // Add the product to the cart with a quantity of 1
        $_SESSION['cart'][$product_id] = 1;
    }
}

// Handle updating product quantities in the cart
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        // Ensure the quantity is a positive integer
        $quantity = intval($quantity);
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            // Remove the product from the cart if the quantity is zero or negative
            unset($_SESSION['cart'][$product_id]);
        }
    }
}

// Fetch the products in the cart from the database
if (!empty($_SESSION['cart'])) {
    $product_ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT product_id, name, price FROM products WHERE product_id IN ($product_ids)";
    $result = mysqli_query($conn, $sql);
    $cart_products = array();

    // Fetch the products and their quantities from the database
    while ($row = mysqli_fetch_assoc($result)) {
        $product_id = $row['product_id'];
        $row['quantity'] = $_SESSION['cart'][$product_id];
        $cart_products[$product_id] = $row;
    }
}

// Store the cart data in a session variable to pass it to the checkout page
$_SESSION['cart_data'] = $cart_products;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h1>Cart</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <?php if (!empty($cart_products)) : ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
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
                                <td>
                                    <input type="number" name="quantity[<?php echo $product['product_id']; ?>]" value="<?php echo $product['quantity']; ?>" min="1" class="form-control" style="width: 80px;">
                                </td>
                                <td>$<?php echo number_format($total, 2); ?></td>
                                <td>
                                    <a href="?remove=<?php echo $product['product_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="4" class="text-right">Total:</td>
                            <td>$<?php echo number_format($total_price, 2); ?></td>
                        </tr>
                    </tbody>
                </table>
                <button type="submit" class="btn btn-primary">Update Cart</button>
                <a href="checkout.php" class="btn btn-success ml-2">Checkout</a>
                <button type="submit" name="reset_cart" class="btn btn-danger ml-2">Reset Cart</button>
            <?php else : ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>

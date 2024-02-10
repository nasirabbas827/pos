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


// Retrieve cart data from the session
$cart_products = isset($_SESSION['cart_data']) ? $_SESSION['cart_data'] : array();

// Check if the cart is empty
if (empty($cart_products)) {
    $_SESSION['message'] = "Error: Your cart is empty.";
    header("Location: cart.php");
    exit;
}

// Retrieve customer information from the form
$customer_name = $_POST['customer_name'];
$customer_address = $_POST['customer_address'];
$customer_phone = $_POST['customer_phone'];

// Calculate the total order amount
$total_amount = 0;
foreach ($cart_products as $product) {
    $total_amount += $product['price'] * $product['quantity'];
}

// Start a database transaction
mysqli_autocommit($conn, false);
$success = true;

// Insert order into the database
$order_date = date('Y-m-d H:i:s');
$insert_order_query = "INSERT INTO orders (customer_name, customer_address, customer_phone, total_amount, order_date) 
                       VALUES ('$customer_name', '$customer_address', '$customer_phone', '$total_amount', '$order_date')";
if (mysqli_query($conn, $insert_order_query)) {
    $order_id = mysqli_insert_id($conn);
    // Insert order details into the database and update product quantities
    foreach ($cart_products as $product) {
        $product_id = $product['product_id'];
        $quantity = $product['quantity'];
        $insert_order_details_query = "INSERT INTO order_details (order_id, product_id, quantity) 
                                       VALUES ('$order_id', '$product_id', '$quantity')";
        if (mysqli_query($conn, $insert_order_details_query)) {
            // Decrement product quantity
            $update_product_quantity_query = "UPDATE products SET quantity = quantity - $quantity WHERE product_id = $product_id";
            if (!mysqli_query($conn, $update_product_quantity_query)) {
                $success = false;
                break;
            }
        } else {
            $success = false;
            break;
        }
    }
    
    if ($success) {
        // Commit the transaction if all queries succeeded
        mysqli_commit($conn);
        unset($_SESSION['cart_data']); // Clear the cart after the order is placed
        $_SESSION['message'] = "Order placed successfully. Order ID: $order_id";
    } else {
        // Rollback the transaction if any query failed
        mysqli_rollback($conn);
        $_SESSION['message'] = "Error: Unable to place order. Please try again.";
        header("Location: cart.php");
        exit;
    }

} else {
    $_SESSION['message'] = "Error: Unable to place order. Please try again.";
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="alert alert-success" role="alert">
            <?php echo $_SESSION['message']; ?>
        </div>
        <a href="generate_receipt.php?order_id=<?php echo $order_id; ?>" class="btn btn-primary">Generate Receipt</a>
        <a href="empty_cart.php" class="btn btn-danger ml-2">Empty Cart</a> <!-- Button to empty the cart -->
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <button type="submit" name="reset_cart" class="btn btn-danger ml-2">Reset Cart</button>
        </form>
    </div>
</body>
</html>

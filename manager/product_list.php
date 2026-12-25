<?php
session_start();
include('config.php');
// Check if the user is logged in and is a manager
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "manager") {
    header("Location: login.php");
    exit;
}

// Set low stock alerts
$sql = "UPDATE products SET low_stock_alert = CASE 
            WHEN quantity = 0 THEN 1
            WHEN quantity <= 10 THEN 1
            ELSE 0
        END";
mysqli_query($conn, $sql);

// Define variables for messages
$success_message = $error_message = "";

// Delete product
if (isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'];
    
    // Prepare a delete statement
    $sql = "DELETE FROM products WHERE product_id = ?";
    
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "i", $product_id);
        
        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Product deleted successfully.";
        } else {
            $error_message = "Error deleting product.";
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    }
}

// Query to fetch products
$sql = "SELECT p.product_id, p.name, p.description, p.price, p.quantity, p.category_id, c.name AS category_name, p.low_stock_alert, p.picture
        FROM products p
        JOIN categories c ON p.category_id = c.category_id";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include('navbar.php'); ?>
    <div class="wrapper mt-5">
        <h2>Product List</h2>
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <table class="table table-bordered table-pos">
            <a href="add_product.php" class="btn btn-outline-dark m-3 float-right">Add Product</a>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th> 
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Category</th>
                    <th>Low Stock Alert</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['product_id']; ?></td>
                        <td><?php
                            $img_path = '../admin/product_images/' . $row['picture'];
                            if (!empty($row['picture']) && file_exists($img_path)) {
                                echo '<img src="../admin/product_images/' . htmlspecialchars($row['picture']) . '" alt="' . htmlspecialchars($row['name']) . '" class="product-img">';
                            } else {
                                echo '<div class="product-img-fallback thumb">' . htmlspecialchars(strtoupper(substr($row['name'], 0, 1))) . '</div>';
                            }
                        ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['description']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['category_name']; ?></td>
                        <td><?php echo ($row['low_stock_alert'] == 1) ? '<span class="badge-lowstock">Low Stock</span>' : 'No'; ?></td>
                        <td>
                            <a href="edit_product.php?product_id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" style="display: inline-block;">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <button type="submit" name="delete_product" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

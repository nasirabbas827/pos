<?php
session_start();

// Check if the user is logged in and is a cashier
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "cashier") {
    header("Location: login.php");
    exit;
}

// Include database connection
include('config.php');

// Fetch all categories
$category_query = "SELECT category_id, name FROM categories";
$category_result = mysqli_query($conn, $category_query);

// Initialize variables
$search_category_id = "";
$search_category_name = "";
$search_condition = "";
$no_product_message = "";

// Handle category search
if(isset($_GET['category']) && !empty($_GET['category'])) {
    $search_category_id = $_GET['category'];
    $search_category_name_query = "SELECT name FROM categories WHERE category_id = $search_category_id";
    $search_category_name_result = mysqli_query($conn, $search_category_name_query);
    $search_category_name_row = mysqli_fetch_assoc($search_category_name_result);
    $search_category_name = $search_category_name_row['name'];
    $search_condition = " WHERE p.category_id = $search_category_id";
}

// Fetch products based on search criteria
$sql = "SELECT p.product_id, p.name AS product_name, p.description, p.price, p.quantity, c.name AS category_name, p.picture
        FROM products p
        JOIN categories c ON p.category_id = c.category_id
        $search_condition";
$result = mysqli_query($conn, $sql);

// Check if there are any products matching the search criteria
if(mysqli_num_rows($result) == 0) {
    $no_product_message = "No products available in the selected category.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cashier Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .product-card {
            width: 18rem;
            height: 30rem; /* Fixed height for consistent card size */
            margin-bottom: 20px;
        }
        .product-card .card-img-top {
            width: 100%;
            height: 12rem; /* Fixed height for consistent image size */
            object-fit: cover; /* Ensure images retain their aspect ratio */
        }
        .product-card .card-body {
            height: 100%; /* Fill entire card body */
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h1>Welcome, Cashier!</h1>
        <p>This is the cashier dashboard.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="GET">
            <div class="form-group">
                <label for="category">Search by Category:</label>
                <select name="category" id="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php
                    // Display categories
                    while ($category_row = mysqli_fetch_assoc($category_result)) {
                        if($search_category_id == $category_row['category_id']) {
                            echo '<option value="' . $category_row['category_id'] . '" selected>' . $category_row['name'] . '</option>';
                        } else {
                            echo '<option value="' . $category_row['category_id'] . '">' . $category_row['name'] . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
        <div class="row mt-3">
            <?php
            // Display products or no product message
            if(empty($no_product_message)) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Check if product is in stock
                    $add_to_cart_button = '';
                    if ($row['quantity'] > 0) {
                        $add_to_cart_button = '<a href="cart.php?product_id=' . $row['product_id'] . '" class="btn btn-primary">Add to Cart</a>';
                    } else {
                        $add_to_cart_button = '<button class="btn btn-primary" disabled>Out of Stock</button>';
                    }

                    echo '<div class="col-md-4">
                            <div class="card product-card">
                                <img src="../admin/product_images/' . $row['picture'] . '" class="card-img-top product-img" alt="' . $row['product_name'] . '">
                                <div class="card-body">
                                    <h5 class="card-title">' . $row['product_name'] . '</h5>
                                    <p class="card-text">' . $row['description'] . '</p>
                                    <p class="card-text">Price: $' . $row['price'] . '</p>
                                    <p class="card-text">Category: ' . $row['category_name'] . '</p>
                                    <p class="card-text">Quantity: ' . $row['quantity'] . '</p>
                                    ' . $add_to_cart_button . '
                                </div>
                            </div>
                        </div>';
                }
            } else {
                echo '<div class="col-md-12">' . $no_product_message . '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>

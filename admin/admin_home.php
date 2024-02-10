<?php
session_start();
include('config.php');

// Check if the user is logged in as an admin
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: admin_login.php");
    exit;
}

// Fetch data for dashboard
$totalUsers = 0;
$totalManagers = 0;
$totalCashiers = 0;
$totalCategories = 0;
$totalProducts = 0;
$totalLowQuantityProducts = 0;
$totalOrders = 0;

// Fetch total users
$totalUsersQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$totalUsers = mysqli_fetch_assoc($totalUsersQuery)['total'];

// Fetch total managers
$totalManagersQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE usertype = 'manager'");
$totalManagers = mysqli_fetch_assoc($totalManagersQuery)['total'];

// Fetch total cashiers
$totalCashiersQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE usertype = 'cashier'");
$totalCashiers = mysqli_fetch_assoc($totalCashiersQuery)['total'];

// Fetch total categories
$totalCategoriesQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
$totalCategories = mysqli_fetch_assoc($totalCategoriesQuery)['total'];

// Fetch total products
$totalProductsQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$totalProducts = mysqli_fetch_assoc($totalProductsQuery)['total'];

// Fetch total products with quantity less than 10
$totalLowQuantityProductsQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE quantity < 10");
$totalLowQuantityProducts = mysqli_fetch_assoc($totalLowQuantityProductsQuery)['total'];

// Fetch total orders
$totalOrdersQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$totalOrders = mysqli_fetch_assoc($totalOrdersQuery)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .card{
            margin-top: 20px;
        }
    </style>
</head>
<body>

<?php
include('admin_navbar.php');
?>
<div class="container mt-5">
    <h2 class="text-center">Admin Dashboard</h2>
    <div class="row mt-4">
        <!-- Total Users Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text"><?php echo $totalUsers; ?></p>
                </div>
            </div>
        </div>
        <!-- Total Managers Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Managers</h5>
                    <p class="card-text"><?php echo $totalManagers; ?></p>
                </div>
            </div>
        </div>
        <!-- Total Cashiers Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Cashiers</h5>
                    <p class="card-text"><?php echo $totalCashiers; ?></p>
                </div>
            </div>
        </div>
        <!-- Total Categories Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Categories</h5>
                    <p class="card-text"><?php echo $totalCategories; ?></p>
                </div>
            </div>
        </div>
        <!-- Total Products Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Products</h5>
                    <p class="card-text"><?php echo $totalProducts; ?></p>
                </div>
            </div>
        </div>
        <!-- Total Low Quantity Products Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Low Stock Products</h5>
                    <p class="card-text"><?php echo $totalLowQuantityProducts; ?></p>
                </div>
            </div>
        </div>
        <!-- Total Orders Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text"><?php echo $totalOrders; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

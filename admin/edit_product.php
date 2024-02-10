<?php
session_start();
include('config.php');

// Check if the user is logged in as an admin
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: admin_login.php");
    exit;
}

// Define variables and initialize with empty values
$name = $description = $price = $quantity = $category_id = "";
$name_err = $description_err = $price_err = $quantity_err = $category_id_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter a name.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Validate description
    if (empty(trim($_POST["description"]))) {
        $description_err = "Please enter a description.";
    } else {
        $description = trim($_POST["description"]);
    }

    // Validate price
    if (empty(trim($_POST["price"]))) {
        $price_err = "Please enter a price.";
    } else {
        $price = trim($_POST["price"]);
    }

    // Validate quantity
    if (empty(trim($_POST["quantity"]))) {
        $quantity_err = "Please enter a quantity.";
    } else {
        $quantity = trim($_POST["quantity"]);
    }

    // Validate category
    if (empty(trim($_POST["category_id"]))) {
        $category_id_err = "Please select a category.";
    } else {
        $category_id = trim($_POST["category_id"]);
    }

    // Check input errors before updating the database
    if (empty($name_err) && empty($description_err) && empty($price_err) && empty($quantity_err) && empty($category_id_err)) {
        // Prepare an update statement
        $sql = "UPDATE products SET name = ?, description = ?, price = ?, quantity = ?, category_id = ? WHERE product_id = ?";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssdiii", $param_name, $param_description, $param_price, $param_quantity, $param_category_id, $param_product_id);

            // Set parameters
            $param_name = $name;
            $param_description = $description;
            $param_price = $price;
            $param_quantity = $quantity;
            $param_category_id = $category_id;
            $param_product_id = $_GET["product_id"];

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Redirect to product list page
                header("location: product_list.php");
                exit;
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }

    // Close connection
    mysqli_close($conn);
} else {
    // Retrieve product information from database
    $sql = "SELECT name, description, price, quantity, category_id FROM products WHERE product_id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind product_id parameter to prepared statement
        mysqli_stmt_bind_param($stmt, "i", $param_product_id);
        // Set product_id parameter
        $param_product_id = $_GET["product_id"];
        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Store result
            mysqli_stmt_store_result($stmt);
            // Check if product_id exists, if yes then retrieve its details
            if (mysqli_stmt_num_rows($stmt) == 1) {
                // Bind result variables
                mysqli_stmt_bind_result($stmt, $name, $description, $price, $quantity, $category_id);
                // Fetch result
                mysqli_stmt_fetch($stmt);
            } else {
                // Product_id doesn't exist, redirect to error page
                header("location: error.php");
                exit;
            }
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include('admin_navbar.php'); ?>
    <div class="container mt-5">
    <h2>Edit Product</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?product_id=' . $_GET["product_id"]; ?>" method="post">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $name; ?>">
                    <span class="invalid-feedback"><?php echo $name_err; ?></span>
                </div>
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" class="form-control <?php echo (!empty($price_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $price; ?>">
                    <span class="invalid-feedback"><?php echo $price_err; ?></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control <?php echo (!empty($description_err)) ? 'is-invalid' : ''; ?>"><?php echo $description; ?></textarea>
                    <span class="invalid-feedback"><?php echo $description_err; ?></span>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control <?php echo (!empty($quantity_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $quantity; ?>">
                    <span class="invalid-feedback"><?php echo $quantity_err; ?></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" class="form-control <?php echo (!empty($category_id_err)) ? 'is-invalid' : ''; ?>">
                        <?php
                        // Query to fetch categories
                        $category_query = "SELECT category_id, name FROM categories";
                        $category_result = mysqli_query($conn, $category_query);
                        // Display categories in dropdown
                        while ($category_row = mysqli_fetch_assoc($category_result)) {
                            if ($category_row['category_id'] == $category_id) {
                                echo '<option value="' . $category_row['category_id'] . '" selected>' . $category_row['name'] . '</option>';
                            } else {
                                echo '<option value="' . $category_row['category_id'] . '">' . $category_row['name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                    <span class="invalid-feedback"><?php echo $category_id_err; ?></span>
                </div>
            </div>
        </div>
        <div class="form-group">
            <input type="submit" class="btn btn-primary" value="Submit">
            <a href="product_list.php" class="btn btn-secondary ml-2">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>

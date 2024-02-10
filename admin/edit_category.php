<?php
session_start();
include('config.php');

// Check if the user is logged in as an admin
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: admin_login.php");
    exit;
}

// Define variables and initialize with empty values
$category_id = $name = "";
$name_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate category name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter a category name.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Check input errors before updating the database
    if (empty($name_err)) {
        // Prepare an update statement
        $sql = "UPDATE categories SET name=? WHERE category_id=?";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "si", $param_name, $param_category_id);
            
            // Set parameters
            $param_name = $name;
            $param_category_id = $_GET["category_id"];
            
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Redirect to category list page
                header("location: category_list.php");
                exit();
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
    // Retrieve category data from database
    if (isset($_GET["category_id"]) && !empty(trim($_GET["category_id"]))) {
        // Prepare a select statement
        $sql = "SELECT name FROM categories WHERE category_id = ?";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "i", $param_category_id);
            
            // Set parameters
            $param_category_id = trim($_GET["category_id"]);
            
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Store result
                mysqli_stmt_store_result($stmt);
                
                // Check if category exists, if yes then populate the inputs
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    // Bind result variables
                    mysqli_stmt_bind_result($stmt, $name);
                    
                    // Fetch values
                    mysqli_stmt_fetch($stmt);
                } else {
                    // Category ID not found, redirect to error page
                    header("location: error.php");
                    exit();
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    } else {
        // Category ID parameter is missing, redirect to error page
        echo'Category ID is Missing';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">

    <style>
        .wrapper {
            width: 500px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <?php include('admin_navbar.php'); ?>
    <div class="wrapper mt-5">
        <h2>Edit Category</h2>
        <p>Please edit the category name.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?category_id=' . $_GET["category_id"]; ?>" method="post">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $name; ?>">
                <span class="invalid-feedback"><?php echo $name_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Submit">
                <a href="category_list.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>

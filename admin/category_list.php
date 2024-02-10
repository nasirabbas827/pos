<?php
session_start();
include('config.php');

// Check if the user is logged in as an admin
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: admin_login.php");
    exit;
}

// Define variables for messages
$success_message = $error_message = "";

// Delete category
if (isset($_POST['delete_category'])) {
    $category_id = $_POST['category_id'];
    
    // Prepare a delete statement
    $sql = "DELETE FROM categories WHERE category_id = ?";
    
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        
        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Category deleted successfully.";
        } else {
            $error_message = "Error deleting category.";
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    }
}

// Query to fetch categories
$sql = "SELECT category_id, name FROM categories";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category List</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">

    <style>
        .wrapper {
            width: 80%;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <?php include('admin_navbar.php'); ?>
    <div class="wrapper mt-5">
        <h2>Category List</h2>
    <a href="add_category.php" class="btn btn-outline-dark m-3 float-right">Add Category</a>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['category_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>
                            <a href="edit_category.php?category_id=<?php echo $row['category_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" style="display: inline-block;">
                                <input type="hidden" name="category_id" value="<?php echo $row['category_id']; ?>">
                                <button type="submit" name="delete_category" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

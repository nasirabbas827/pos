<?php
session_start();
include('config.php');
// Check if the user is logged in and is a manager
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "manager") {
    header("Location: login.php");
    exit;
}

// Define variables and initialize with empty values
$name = $description = $price = $quantity = $category_id = "";
$name_err = $description_err = $price_err = $quantity_err = $category_id_err = $picture_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate product name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter a product name.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Validate product description
    if (empty(trim($_POST["description"]))) {
        $description_err = "Please enter a product description.";
    } else {
        $description = trim($_POST["description"]);
    }

    // Validate product price
    if (empty(trim($_POST["price"]))) {
        $price_err = "Please enter a product price.";
    } else {
        $price = trim($_POST["price"]);
    }

    // Validate product quantity
    if (empty(trim($_POST["quantity"]))) {
        $quantity_err = "Please enter a product quantity.";
    } else {
        $quantity = trim($_POST["quantity"]);
    }

    // Validate product category
    if (empty(trim($_POST["category_id"]))) {
        $category_id_err = "Please select a product category.";
    } else {
        $category_id = trim($_POST["category_id"]);
    }

    // Validate product image
    if (empty($_FILES['picture']['name'])) {
        $picture_err = "Please select a product image.";
    } else {
        $target_dir = "../admin/product_images/";
        $target_file = $target_dir . basename($_FILES["picture"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["picture"]["tmp_name"]);
        if ($check === false) {
            $picture_err = "File is not an image.";
        }
        
        // Check file size
        if ($_FILES["picture"]["size"] > 500000) {
            $picture_err = "Sorry, your file is too large.";
        }
        
        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $picture_err = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

    // Check input errors before inserting into database
    if (empty($name_err) && empty($description_err) && empty($price_err) && empty($quantity_err) && empty($category_id_err) && empty($picture_err)) {
        // Prepare an insert statement
        $sql = "INSERT INTO products (name, description, price, quantity, category_id, picture) VALUES (?, ?, ?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssdiss", $param_name, $param_description, $param_price, $param_quantity, $param_category_id, $param_picture);
            
            // Set parameters
            $param_name = $name;
            $param_description = $description;
            $param_price = $price;
            $param_quantity = $quantity;
            $param_category_id = $category_id;
            $param_picture = basename($_FILES["picture"]["name"]);

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Move uploaded file to product_images folder
                move_uploaded_file($_FILES["picture"]["tmp_name"], $target_file);
                header("location: product_list.php");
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
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include('navbar.php'); ?>
    <div class="container">
    <h2>Add Product</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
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
                        <option value="">Select Category</option>
                        <?php
                        // Fetch categories from database
                        $sql = "SELECT category_id, name FROM categories";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['category_id'] . '">' . $row['name'] . '</option>';
                        }
                        ?>
                    </select>
                    <span class="invalid-feedback"><?php echo $category_id_err; ?></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Picture</label>
                    <input type="file" name="picture" class="form-control <?php echo (!empty($picture_err)) ? 'is-invalid' : ''; ?>">
                    <span class="invalid-feedback"><?php echo $picture_err; ?></span>
                </div>
            </div>
        </div>
        <div class="form-group">
            <input type="submit" class="btn btn-primary" value="Submit">
            <a href="product_list.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>

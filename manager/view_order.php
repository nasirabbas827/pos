<?php
session_start();
include('config.php');
// Check if the user is logged in and is a manager
if (!isset($_SESSION["usertype"]) || $_SESSION["usertype"] !== "manager") {
    header("Location: login.php");
    exit;
}

// Fetch all orders with their order items
$sql = "SELECT * FROM orders";
$result = mysqli_query($conn, $sql);
$orders = array();

while ($row = mysqli_fetch_assoc($result)) {
    // Fetch order items for each order
    $order_id = $row['order_id'];
    $order_items_sql = "SELECT products.name AS product_name, products.price AS unit_price, order_details.quantity, products.picture 
                        FROM order_details 
                        INNER JOIN products ON order_details.product_id = products.product_id 
                        WHERE order_details.order_id = $order_id";
    $order_items_result = mysqli_query($conn, $order_items_sql);
    $order_items = array();

    while ($item_row = mysqli_fetch_assoc($order_items_result)) {
        $order_items[] = $item_row;
    }

    // Add order data along with order items to the orders array
    $row['order_items'] = $order_items;
    $orders[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5 mb-5">
        <h1>View Orders</h1>
        <?php if (!empty($orders)) : ?>
            <table class="table" id="ordersTable">
            <button class="m-3 btn btn-outline-dark float-right"  onclick="generateExcel()" class="btn btn-primary float-right">Generate Report</button>

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Total Amount</th>
                        <th>Order Date</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Product Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) : ?>
                        <?php foreach ($order['order_items'] as $item) : ?>
                            <tr>
                                <td><?php echo $order['order_id']; ?></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><?php echo $order['order_date']; ?></td>
                                <td><?php echo $item['product_name']; ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                                <td><img src="../admin/product_images/<?php echo $item['picture']; ?>" alt="<?php echo $item['product_name']; ?>" style="max-width: 100px; max-height: 100px;"></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>

    <!-- Online JavaScript link for SheetJS library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
    <script>
        function generateExcel() {
            const table = document.getElementById('ordersTable');
            const wb = XLSX.utils.table_to_book(table, {sheet: "Orders"});
            XLSX.writeFile(wb, 'orders_report.xlsx');
        }
    </script>
</body>
</html>

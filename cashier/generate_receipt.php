<?php
require('fpdf/fpdf.php');
session_start();

// Include database connection
include('config.php');

// Retrieve order ID from the URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

// Fetch order details from the database
$order_query = "SELECT * FROM orders WHERE order_id = $order_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

// Fetch order items from the database
$order_items_query = "SELECT p.name AS product_name, od.quantity, p.price FROM order_details od
                      JOIN products p ON od.product_id = p.product_id
                      WHERE od.order_id = $order_id";
$order_items_result = mysqli_query($conn, $order_items_query);
$order_items = mysqli_fetch_all($order_items_result, MYSQLI_ASSOC);

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

// Title
$pdf->Cell(0,10,'Receipt',0,1,'C');
$pdf->Ln(10);

// Order Information
$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Order ID:');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,$order['order_id'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Order Date:');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,$order['order_date'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Customer Name:');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,$order['customer_name'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Customer Address:');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,$order['customer_address'],0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Customer Phone:');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,$order['customer_phone'],0,1);
$pdf->Ln(10);

// Order Items
$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Product Name',1);
$pdf->Cell(40,10,'Quantity',1);
$pdf->Cell(40,10,'Price',1);
$pdf->Cell(40,10,'Total',1);
$pdf->Ln();

$total_amount = 0;
foreach ($order_items as $item) {
    $total = $item['quantity'] * $item['price'];
    $total_amount += $total;
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(40,10,$item['product_name'],1);
    $pdf->Cell(40,10,$item['quantity'],1);
    $pdf->Cell(40,10,'Rs '.$item['price'],1);
    $pdf->Cell(40,10,'Rs '.$total,1);
    $pdf->Ln();
}

// Total Amount
$pdf->SetFont('Arial','B',12);
$pdf->Cell(120,10,'Total Amount',1);
$pdf->SetFont('Arial','',12);
$pdf->Cell(40,10,'Rs '.$total_amount,1);
$pdf->Output();
?>

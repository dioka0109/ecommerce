<?php

session_start();

include 'config/db.php';

require 'fpdf/fpdf.php';

if(!isset($_SESSION['customer_id'])){

die("Login Required");
}

if(!isset($_GET['id'])){

die("Invalid Order");
}

$order_id = $_GET['id'];

$user_id =
$_SESSION['customer_id'];

/* GET ORDER */

$order_query = mysqli_query($conn,

"SELECT * FROM orders

WHERE id='$order_id'

AND user_id='$user_id'");

if(mysqli_num_rows($order_query) <= 0){

die("Order Not Found");
}

$order =
mysqli_fetch_assoc($order_query);

/* PDF */

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',20);

$pdf->Cell(190,10,
'PTech Direct Invoice',
0,1,'C');

$pdf->Ln(10);

/* CUSTOMER DETAILS */

$pdf->SetFont('Arial','',12);

$pdf->Cell(100,10,
'Order ID: #'.$order['id'],
0,1);

$pdf->Cell(100,10,
'Customer: '.$order['fullname'],
0,1);

$pdf->Cell(100,10,
'Email: '.$order['email'],
0,1);

$pdf->Cell(100,10,
'Phone: '.$order['phone'],
0,1);

$pdf->Cell(100,10,
'Delivery: '.$order['delivery_method'],
0,1);

$pdf->Cell(100,10,
'Payment Status: '.$order['payment_status'],
0,1);

$pdf->Ln(10);

/* TABLE HEADER */

$pdf->SetFont('Arial','B',12);

$pdf->Cell(80,10,'Product',1);
$pdf->Cell(30,10,'Qty',1);
$pdf->Cell(40,10,'Price',1);
$pdf->Cell(40,10,'Total',1);

$pdf->Ln();

/* ORDER ITEMS */

$items_query = mysqli_query($conn,

"SELECT order_items.*,
products.product_name

FROM order_items

JOIN products

ON order_items.product_id = products.id

WHERE order_items.order_id='$order_id'");

$pdf->SetFont('Arial','',12);

while($item =
mysqli_fetch_assoc($items_query)){

$total =
$item['price']
*
$item['quantity'];

$pdf->Cell(80,10,
$item['product_name'],1);

$pdf->Cell(30,10,
$item['quantity'],1);

$pdf->Cell(40,10,
'NGN '.number_format(
$item['price'],2
),1);

$pdf->Cell(40,10,
'NGN '.number_format(
$total,2
),1);

$pdf->Ln();
}

/* TOTAL */

$pdf->Ln(10);

$pdf->SetFont('Arial','B',14);

$pdf->Cell(150,10,
'Grand Total',
1);

$pdf->Cell(40,10,
'NGN '.number_format(
$order['total_amount'],2
),1);

$pdf->Output(
'Invoice_'.$order_id.'.pdf',
'I'
);
?>
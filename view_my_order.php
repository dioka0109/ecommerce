<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';
include 'includes/header.php';

if(!isset($_SESSION['customer_id'])){

    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){

    header("Location: my_orders.php");
    exit();
}

$order_id = $_GET['id'];

$customer_id = $_SESSION['customer_id'];

$order_query = mysqli_query($conn,

"SELECT * FROM orders
WHERE id='$order_id'
AND user_id='$customer_id'");

if(mysqli_num_rows($order_query) == 0){

    header("Location: my_orders.php");
    exit();
}

$order = mysqli_fetch_assoc($order_query);

?>

<style>
.tracking-wrapper{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:30px;
}

.tracking-step{
    width:70px;
    height:70px;
    border-radius:50%;
    background:#ddd;
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    font-weight:bold;
    position:relative;
    text-align:center;
    font-size:14px;
}

.tracking-step p{
    margin-top:10px;
    color:#333;
    font-size:13px;
}

.tracking-step.active{
    background:#00a651;
}
.page-title{
    font-size:35px;
    font-weight:bold;
    color:#012b24;
}

.box{
    background:white;
    padding:30px;
    border-radius:15px;
}

.product-image{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
}

.badge-pending{
    background:orange;
    color:white;
    padding:8px 15px;
    border-radius:30px;
}

.badge-processing{
    background:#007bff;
    color:white;
    padding:8px 15px;
    border-radius:30px;
}

.badge-delivered{
    background:#00a651;
    color:white;
    padding:8px 15px;
    border-radius:30px;
}

</style>

<div class="container mt-5">

<h1 class="page-title mb-4">

Order #<?php echo $order['id']; ?>

</h1>

<div class="row">

<div class="col-md-4">

<div class="box shadow-sm">

<h4>Order Info</h4>
<?php

$status = $order['order_status'];

?>

<div class="tracking-wrapper mt-4 mb-4">

<div class="tracking-step
<?php if(
$status == 'Pending' ||
$status == 'Processing' ||
$status == 'Shipped' ||
$status == 'Delivered'
){ echo 'active'; } ?>">

1

<p>Order Placed</p>

</div>

<div class="tracking-step
<?php if(
$status == 'Processing' ||
$status == 'Shipped' ||
$status == 'Delivered'
){ echo 'active'; } ?>">

2

<p>Processing</p>

</div>

<div class="tracking-step
<?php if(
$status == 'Shipped' ||
$status == 'Delivered'
){ echo 'active'; } ?>">

3

<p>Shipped</p>

</div>

<div class="tracking-step
<?php if(
$status == 'Delivered'
){ echo 'active'; } ?>">

4

<p>Delivered</p>

</div>

</div>
<hr>

<p>

<b>Status:</b>

<?php

$status = $order['order_status'];

if($status == 'Pending'){

    echo "<span class='badge-pending'>Pending</span>";

}elseif($status == 'Processing'){

    echo "<span class='badge-processing'>Processing</span>";

}else{

    echo "<span class='badge-delivered'>Delivered</span>";
}

?>

</p>

<p>

<b>Total:</b>

<span class="text-success">

$<?php echo number_format($order['total_amount'],2); ?>

</span>

</p>

<p>

<b>Date:</b>

<?php echo $order['created_at']; ?>

</p>

<hr>

<h5>Shipping Address</h5>

<p>

<?php echo $order['address']; ?>

</p>

</div>

</div>

<div class="col-md-8">

<div class="box shadow-sm">

<h4>Ordered Products</h4>

<hr>

<table class="table table-bordered">

<tr>

<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>

</tr>

<?php

$items = mysqli_query($conn,

"SELECT *
FROM order_items
WHERE order_id='$order_id'");

while($item = mysqli_fetch_assoc($items)){

$product_id = $item['product_id'];

$product_query = mysqli_query($conn,

"SELECT * FROM products
WHERE id='$product_id'");

$product = mysqli_fetch_assoc($product_query);

?>

<tr>

<td>

<img src="uploads/products/<?php echo $product['product_image']; ?>"
class="product-image">

</td>

<td>

<?php echo $product['product_name']; ?>

</td>

<td>

$<?php echo $item['price']; ?>

</td>

<td>

<?php echo $item['quantity']; ?>

</td>

<td>

$<?php

echo number_format(
$item['price'] * $item['quantity'],
2
);

?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>
<a href="download_invoice.php?id=<?php echo $order['id']; ?>"
class="btn btn-dark">

Download Invoice

</a>
<?php include 'includes/footer.php'; ?>
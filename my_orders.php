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

$customer_id = $_SESSION['customer_id'];

?>

<style>

.page-title{
    font-size:35px;
    font-weight:bold;
    color:#012b24;
}

.orders-box{
    background:white;
    padding:30px;
    border-radius:15px;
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

My Orders

</h1>

<div class="orders-box shadow-sm">

<table class="table table-bordered table-hover">

<tr>

<th>Order ID</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

<?php

$query = mysqli_query($conn,

"SELECT * FROM orders
WHERE user_id='$customer_id'
ORDER BY id DESC");

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

<td>

#<?php echo $row['id']; ?>

</td>

<td>

$<?php echo number_format($row['total_amount'],2); ?>

</td>

<td>

<?php

$status = $row['order_status'];

if($status == 'Pending'){

    echo "<span class='badge-pending'>Pending</span>";

}elseif($status == 'Processing'){

    echo "<span class='badge-processing'>Processing</span>";

}else{

    echo "<span class='badge-delivered'>Delivered</span>";
}

?>

</td>

<td>

<?php echo $row['created_at']; ?>

</td>

<td>

<a href="view_my_order.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">

View

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center">

No Orders Found

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</table>





</button>

<a href="shop.php"
class="btn btn-success btn-lg">

Add More Products

</a>

</div>


</div>
<?php include 'includes/footer.php'; ?>
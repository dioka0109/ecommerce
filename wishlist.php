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

.product-card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
}

.product-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.product-card img{
    height:250px;
    object-fit:cover;
}

.price{
    color:#00a651;
    font-size:22px;
    font-weight:bold;
}

.old-price{
    text-decoration:line-through;
    color:#999;
    margin-left:10px;
}

</style>

<div class="container mt-5">

<h1 class="page-title mb-5">

My Wishlist

</h1>

<div class="row">

<?php

$query = mysqli_query($conn,

"SELECT *
FROM wishlist
WHERE user_id='$customer_id'
ORDER BY id DESC");

if(mysqli_num_rows($query) > 0){

while($wish = mysqli_fetch_assoc($query)){

$product_id = $wish['product_id'];

$product_query = mysqli_query($conn,

"SELECT * FROM products
WHERE id='$product_id'");

$product = mysqli_fetch_assoc($product_query);

?>

<div class="col-md-3 mb-4">

<div class="card product-card shadow-sm">

<img src="uploads/products/<?php echo $product['product_image']; ?>"
class="card-img-top">

<div class="card-body text-center">

<h5>

<?php echo $product['product_name']; ?>

</h5>

<div class="mt-3">

<span class="price">

$<?php echo $product['price']; ?>

</span>

<?php if($product['old_price'] != ''){ ?>

<span class="old-price">

$<?php echo $product['old_price']; ?>

</span>

<?php } ?>

</div>

<div class="mt-4">

<a href="product.php?id=<?php echo $product['id']; ?>"
class="btn btn-success btn-block">

View Product

</a>

<a href="remove_wishlist.php?id=<?php echo $wish['id']; ?>"
class="btn btn-danger btn-block mt-2">

Remove

</a>

</div>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-md-12">

<div class="alert alert-warning">

Wishlist Is Empty

</div>

</div>

<?php } ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>
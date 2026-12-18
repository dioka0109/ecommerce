<?php

include 'config/db.php';
include 'includes/header.php';

if(!isset($_GET['id'])){

    header("Location: shop.php");
    exit();
}

$category_id = $_GET['id'];

$category_query = mysqli_query($conn,

"SELECT * FROM categories
WHERE id='$category_id'");

$category = mysqli_fetch_assoc($category_query);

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

.category-banner{
    background:#eef7f2;
    padding:50px;
    border-radius:15px;
    margin-bottom:40px;
}

</style>

<div class="container mt-5">

<div class="category-banner text-center">

<h1 class="page-title">

<?php echo $category['category_name']; ?>

</h1>

<p class="mt-3">

Browse products in this category

</p>

</div>

<div class="row">

<?php

$query = mysqli_query($conn,

"SELECT * FROM products
WHERE category_id='$category_id'
ORDER BY id DESC");

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

?>

<div class="col-md-3 mb-4">

<div class="card product-card shadow-sm">

<img src="uploads/products/<?php echo $row['product_image']; ?>"
class="card-img-top">

<div class="card-body text-center">

<h5>

<?php echo $row['product_name']; ?>

</h5>

<div class="mt-3">

<span class="price">

$<?php echo $row['price']; ?>

</span>

<?php if($row['old_price'] != ''){ ?>

<span class="old-price">

$<?php echo $row['old_price']; ?>

</span>

<?php } ?>

</div>

<a href="product.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-block mt-4">

View Product

</a>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-md-12">

<div class="alert alert-warning">

No products found in this category

</div>

</div>

<?php } ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>
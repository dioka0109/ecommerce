<?php

include 'config/db.php';
include 'includes/header.php';

$search = "";

/* GET SEARCH VALUE */

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string(

        $conn,

        trim($_GET['search'])
    );
}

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

.search-box{
    background:white;
    padding:30px;
    border-radius:15px;
}

</style>

<div class="container mt-5">

<!-- SEARCH FORM -->

<div class="search-box shadow-sm mb-5">

<form method="GET"
action="search.php">

<div class="row">

<div class="col-md-10">

<input type="text"

name="search"

class="form-control form-control-lg"

placeholder="Search products..."

value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-2">

<button class="btn btn-success btn-lg btn-block">

Search

</button>

</div>

</div>

</form>

</div>

<!-- TITLE -->

<h2 class="page-title mb-4">

<?php if($search != ''){ ?>

Search Results For:
"<?php echo htmlspecialchars($search); ?>"

<?php }else{ ?>

All Products

<?php } ?>

</h2>

<div class="row">

<?php

/* SEARCH QUERY */

$query = mysqli_query($conn,

"SELECT * FROM products

WHERE product_name LIKE '%$search%'

OR description LIKE '%$search%'

ORDER BY id DESC");

/* CHECK QUERY */

if($query && mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

?>

<div class="col-md-3 mb-4">

<div class="card product-card shadow-sm h-100">

<img
src="uploads/products/<?php echo $row['product_image']; ?>"
class="card-img-top">

<div class="card-body text-center">

<h5>

<?php echo $row['product_name']; ?>

</h5>

<div class="mt-3">

<span class="price">

₦<?php echo number_format(
$row['price'],
2
); ?>

</span>

<?php if(!empty($row['old_price'])){ ?>

<span class="old-price">

₦<?php echo number_format(
$row['old_price'],
2
); ?>

</span>

<?php } ?>

</div>

<?php if(isset($row['stock']) && $row['stock'] > 0){ ?>

<p class="text-success mt-2">

In Stock

</p>

<?php }else{ ?>

<p class="text-danger mt-2">

Out Of Stock

</p>

<?php } ?>

<a href="product.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-block mt-3">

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

No products found

</div>

</div>

<?php } ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>
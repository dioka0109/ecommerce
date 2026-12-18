<?php

include 'config/db.php';
include 'includes/header.php';

/* FILTERS */

$where = "1";

/* CATEGORY FILTER */

if(isset($_GET['category']) &&
$_GET['category'] != ''){

    $category =
    mysqli_real_escape_string(
        $conn,
        $_GET['category']
    );

    $where .= "
    AND category_id='$category'
    ";
}

/* STOCK FILTER */

if(isset($_GET['stock']) &&
$_GET['stock'] == 'instock'){

    $where .= "
    AND stock > 0
    ";
}

/* MIN PRICE */

if(isset($_GET['min_price']) &&
$_GET['min_price'] != ''){

    $min_price =
    mysqli_real_escape_string(
        $conn,
        $_GET['min_price']
    );

    $where .= "
    AND price >= '$min_price'
    ";
}

/* MAX PRICE */

if(isset($_GET['max_price']) &&
$_GET['max_price'] != ''){

    $max_price =
    mysqli_real_escape_string(
        $conn,
        $_GET['max_price']
    );

    $where .= "
    AND price <= '$max_price'
    ";
}

/* PAGINATION */

$limit = 6;

$page = 1;

if(isset($_GET['page']) &&
$_GET['page'] > 0){

    $page = (int)$_GET['page'];
}

$offset = ($page - 1) * $limit;

/* TOTAL PRODUCTS */

$total_query = mysqli_query($conn,

"SELECT COUNT(*) AS total

FROM products

WHERE $where");

$total_row =
$total_query
? mysqli_fetch_assoc($total_query)
: ['total' => 0];

$total_products =
$total_row['total'];

$total_pages = ceil(
$total_products / $limit
);

/* PRODUCTS QUERY */

$query = mysqli_query($conn,

"SELECT * FROM products

WHERE $where

ORDER BY id DESC

LIMIT $offset,$limit");

?>

<style>

.page-title{
    font-size:35px;
    font-weight:bold;
    color:#012b24;
}

.filter-box{
    background:white;
    padding:25px;
    border-radius:15px;
}

.product-card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
    height:100%;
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

.stock-badge{
    font-size:13px;
}

</style>

<div class="container mt-5">

<h1 class="page-title mb-5">

Shop Products

</h1>

<div class="row">

<!-- FILTERS -->

<div class="col-md-3">

<div class="filter-box shadow-sm">

<h4 class="mb-4">

Filters

</h4>

<form method="GET">

<div class="form-group">

<label>Category</label>

<select name="category"
class="form-control">

<option value="">
All Categories
</option>

<?php

$cat_query = mysqli_query($conn,

"SELECT * FROM categories");

if($cat_query){

while($cat =
mysqli_fetch_assoc($cat_query)){

?>

<option
value="<?php echo $cat['id']; ?>"

<?php

if(isset($_GET['category']) &&
$_GET['category'] == $cat['id']){

echo 'selected';
}

?>>

<?php echo $cat['category_name']; ?>

</option>

<?php

}

}

?>

</select>

</div>

<div class="form-group">

<label>Min Price</label>

<input type="number"
name="min_price"
class="form-control"
value="<?php echo $_GET['min_price'] ?? ''; ?>">

</div>

<div class="form-group">

<label>Max Price</label>

<input type="number"
name="max_price"
class="form-control"
value="<?php echo $_GET['max_price'] ?? ''; ?>">

</div>

<div class="form-group">

<label>Availability</label>

<select name="stock"
class="form-control">

<option value="">
All
</option>

<option value="instock"

<?php

if(isset($_GET['stock']) &&
$_GET['stock'] == 'instock'){

echo 'selected';
}

?>>

In Stock

</option>

</select>

</div>

<button class="btn btn-success btn-block">

Apply Filters

</button>

</form>

</div>

</div>

<!-- PRODUCTS -->

<div class="col-md-9">

<div class="row">

<?php

if($query && mysqli_num_rows($query) > 0){

while($row =
mysqli_fetch_assoc($query)){

?>

<div class="col-md-4 mb-4">

<div class="card product-card shadow-sm">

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

<div class="mt-2">

<?php if($row['stock'] > 0){ ?>

<span class="badge badge-success stock-badge">

In Stock

</span>

<?php }else{ ?>

<span class="badge badge-danger stock-badge">

Out Of Stock

</span>

<?php } ?>

</div>

<div class="mt-4">

<a href="product.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-block">

View Product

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

No products found

</div>

</div>

<?php } ?>

</div>

<!-- PAGINATION -->

<?php if($total_pages > 1){ ?>

<nav class="mt-4">

<ul class="pagination">

<?php for($i=1; $i<=$total_pages; $i++){ ?>

<li class="page-item
<?php if($page == $i){
echo 'active';
} ?>">

<a class="page-link"

href="?page=<?php echo $i; ?>

<?php

if(isset($_GET['category'])){
echo '&category='.$_GET['category'];
}

if(isset($_GET['stock'])){
echo '&stock='.$_GET['stock'];
}

if(isset($_GET['min_price'])){
echo '&min_price='.$_GET['min_price'];
}

if(isset($_GET['max_price'])){
echo '&max_price='.$_GET['max_price'];
}

?>">

<?php echo $i; ?>

</a>

</li>

<?php } ?>

</ul>

</nav>

<?php } ?>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
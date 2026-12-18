<?php include 'includes/header.php'; ?>
<?php include 'config/db.php'; ?>

<?php

if(!isset($_GET['id'])){

    header("Location: shop.php");
    exit();
}

$product_id = $_GET['id'];

$query = mysqli_query($conn,

"SELECT * FROM products

WHERE id='$product_id'");

if(mysqli_num_rows($query) <= 0){

    header("Location: shop.php");
    exit();
}

$product = mysqli_fetch_assoc($query);

/* PRODUCT GALLERY */

$image_query = mysqli_query($conn,

"SELECT * FROM product_images

WHERE product_id='$product_id'");

?>

<style>

body{
    background:#f5f5f5;
}

.product-box{
    background:white;
    padding:40px;
    border-radius:20px;
}

.main-product-image{
    width:100%;
    height:500px;
    object-fit:cover;
    border-radius:20px;
    transition:0.3s;
}

.main-product-image:hover{
    transform:scale(1.02);
}

.thumbnail-image{
    width:100%;
    height:100px;
    object-fit:cover;
    border-radius:12px;
    cursor:pointer;
    border:2px solid #eee;
    transition:0.3s;
}

.thumbnail-image:hover{
    border-color:#00a651;
    transform:scale(1.05);
}

.product-title{
    font-size:42px;
    font-weight:bold;
    color:#012b24;
}

.product-price{
    font-size:36px;
    color:#00a651;
    font-weight:bold;
}

.old-price{
    text-decoration:line-through;
    color:#999;
    margin-left:10px;
    font-size:22px;
}

.qty-input{
    width:120px;
}

.related-card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
    background:white;
}

.related-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.related-card img{
    height:230px;
    object-fit:cover;
}

.section-title{
    font-size:35px;
    font-weight:bold;
    color:#012b24;
}

.review-box{
    background:white;
    padding:30px;
    border-radius:20px;
}

@media(max-width:768px){

.product-title{
    font-size:30px;
}

.main-product-image{
    height:320px;
}

.thumbnail-image{
    height:70px;
}

}

</style>

<div class="container mt-5 mb-5">

<div class="product-box shadow-sm">

<div class="row">

<!-- PRODUCT IMAGES -->

<div class="col-md-6">

<img
id="main_product_image"
src="uploads/products/<?php echo $product['product_image']; ?>"
class="img-fluid main-product-image">

<!-- THUMBNAILS -->

<div class="row mt-3">

<!-- MAIN IMAGE -->

<div class="col-3 mb-3">

<img
src="uploads/products/<?php echo $product['product_image']; ?>"
class="img-fluid thumbnail-image"
onclick="changeImage(this.src)">

</div>

<!-- EXTRA IMAGES -->

<?php

while($img =
mysqli_fetch_assoc($image_query)){

?>

<div class="col-3 mb-3">

<img
src="uploads/product_images/<?php echo $img['image']; ?>"
class="img-fluid thumbnail-image"
onclick="changeImage(this.src)">

</div>

<?php } ?>

</div>

</div>

<!-- PRODUCT DETAILS -->

<div class="col-md-6">

<h1 class="product-title">

<?php echo $product['product_name']; ?>

</h1>

<div class="mt-4">

<span class="product-price">

₦<?php echo number_format(
$product['price'],
2
); ?>

</span>

<?php if($product['old_price'] != ''){ ?>

<span class="old-price">

₦<?php echo number_format(
$product['old_price'],
2
); ?>

</span>

<?php } ?>

</div>

<p class="mt-4 text-muted"
style="line-height:2; font-size:17px;">

<?php echo nl2br(
$product['description']
); ?>

</p>

<!-- STOCK -->

<?php if($product['stock'] > 0){ ?>

<div class="alert alert-success mt-4">

<i class="fa fa-check-circle"></i>

In Stock
(<?php echo $product['stock']; ?> Available)

</div>

<?php }else{ ?>

<div class="alert alert-danger mt-4">

<i class="fa fa-times-circle"></i>

Out Of Stock

</div>

<?php } ?>

<!-- CART FORM -->

<?php if($product['stock'] > 0){ ?>

<form method="POST"
action="cart.php">

<input type="hidden"
name="product_id"
value="<?php echo $product['id']; ?>">

<div class="form-group mt-4">

<label>

Quantity

</label>

<input type="number"
name="quantity"
value="1"
min="1"
max="<?php echo $product['stock']; ?>"
class="form-control qty-input">

</div>

<button
type="submit"
name="add_to_cart"
class="btn btn-success btn-lg mt-3">

<i class="fa fa-shopping-cart"></i>

Add To Cart

</button>

<a href="add_to_wishlist.php?id=<?php echo $product['id']; ?>"
class="btn btn-outline-danger btn-lg mt-3 ml-2">

❤ Save Favorite

</a>

</form>

<!-- WHATSAPP -->

<a href="https://wa.me/2348140000000?text=<?php echo urlencode(

'Hello, I am interested in '

.$product['product_name']

); ?>"

target="_blank"

class="btn btn-success btn-lg btn-block mt-4">

<i class="fab fa-whatsapp"></i>

Chat On WhatsApp

</a>

<?php } ?>

</div>

</div>

</div>

<!-- RELATED PRODUCTS -->

<div class="mt-5">

<h2 class="section-title mb-4">

You May Also Like

</h2>

<div class="row">

<?php

$related = mysqli_query($conn,

"SELECT * FROM products

WHERE category_id='".$product['category_id']."'

AND id != '".$product['id']."'

ORDER BY RAND()

LIMIT 4");

while($row =
mysqli_fetch_assoc($related)){

?>

<div class="col-lg-3 col-md-4 col-6 mb-4">

<div class="card related-card shadow-sm">

<img
src="uploads/products/<?php echo $row['product_image']; ?>"
class="card-img-top">

<div class="card-body text-center">

<h6>

<?php echo $row['product_name']; ?>

</h6>

<h5 class="text-success">

₦<?php echo number_format(
$row['price'],
2
); ?>

</h5>

<a href="product.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-block">

View Product

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- REVIEWS -->

<div class="row mt-5">

<!-- REVIEW LIST -->

<div class="col-md-8">

<div class="review-box shadow-sm">

<h3 class="mb-4">

Customer Reviews

</h3>

<?php

$review_query = mysqli_query($conn,

"SELECT reviews.*,
users.fullname

FROM reviews

JOIN users

ON reviews.user_id = users.id

WHERE product_id='".$product['id']."'

ORDER BY reviews.id DESC");

if(mysqli_num_rows($review_query) > 0){

while($review =
mysqli_fetch_assoc($review_query)){

?>

<div class="border-bottom mb-4 pb-3">

<h5>

<?php echo $review['fullname']; ?>

</h5>

<p class="text-warning">

<?php

for($i = 1; $i <= 5; $i++){

if($i <= $review['rating']){

echo "★";

}else{

echo "☆";
}
}

?>

</p>

<p>

<?php echo $review['review']; ?>

</p>

</div>

<?php

}

}else{

?>

<p>

No reviews yet

</p>

<?php } ?>

</div>

</div>

<!-- REVIEW FORM -->

<div class="col-md-4">

<div class="review-box shadow-sm">

<h4 class="mb-4">

Write A Review

</h4>

<?php if(isset($_SESSION['customer_id'])){ ?>

<form method="POST"
action="submit_review.php">

<input type="hidden"
name="product_id"
value="<?php echo $product['id']; ?>">

<div class="form-group">

<label>

Rating

</label>

<select name="rating"
class="form-control">

<option value="5">5 Stars</option>
<option value="4">4 Stars</option>
<option value="3">3 Stars</option>
<option value="2">2 Stars</option>
<option value="1">1 Star</option>

</select>

</div>

<div class="form-group">

<label>

Review

</label>

<textarea
name="review"
class="form-control"
required></textarea>

</div>

<button type="submit"
class="btn btn-success btn-block">

Submit Review

</button>

</form>

<?php }else{ ?>

<div class="alert alert-warning">

Please login to write a review

</div>

<?php } ?>

</div>

</div>

</div>

</div>

<script>

function changeImage(src){

document.getElementById(
'main_product_image'
).src = src;
}

</script>

<?php include 'includes/footer.php'; ?>
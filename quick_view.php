<?php

include 'config/db.php';

if(isset($_POST['product_id'])){

$id = $_POST['product_id'];

$query = mysqli_query($conn,

"SELECT * FROM products

WHERE id='$id'");

$product =
mysqli_fetch_assoc($query);

?>

<div class="row">

<div class="col-md-6">

<img
src="uploads/products/<?php echo $product['product_image']; ?>"

style="width:100%;
height:450px;
object-fit:cover;">

</div>

<div class="col-md-6 p-4">

<h2>

<?php echo $product['product_name']; ?>

</h2>

<h3 class="text-danger mt-3">

₦<?php echo number_format($product['price'],2); ?>

</h3>

<p class="mt-4">

<?php echo nl2br($product['description']); ?>

</p>

<a href="product.php?id=<?php echo $product['id']; ?>"
class="btn btn-danger btn-lg btn-block mt-4">

View Full Product

</a>

<a href="add_to_cart.php?id=<?php echo $product['id']; ?>"
class="btn btn-dark btn-lg btn-block">

Add To Cart

</a>

</div>

</div>

<?php } ?>
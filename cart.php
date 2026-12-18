<style>

.login-alert{

margin-top:100px;

margin-bottom:100px;

}

</style>

<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';
include 'includes/header.php';

/* USER LOGIN CHECK */

/* USER LOGIN CHECK */

if(!isset($_SESSION['customer_id'])){

    echo "

    <div class='container login-page'>

        <div class='alert alert-warning login-alert text-center'>

            <h4>

            Login Required

            </h4>

            <p>

            Please login to use cart

            </p>

            <a href='login.php'

            class='btn btn-success'>

            Login

            </a>

        </div>

    </div>

    ";

    ?>

    <style>

    .login-page{

        min-height:60vh;

        padding-top:120px;

        padding-bottom:120px;

        display:flex;

        align-items:center;

        justify-content:center;

    }

    .login-alert{

        width:100%;

        max-width:600px;

        margin:auto;

        padding:25px;

        border-radius:12px;

    }

    @media(max-width:768px){

        .login-page{

            padding-top:150px;

            padding-bottom:150px;

        }

    }

    </style>

    <?php

    include 'includes/footer.php';
    exit();

}

$user_id = $_SESSION['customer_id'];

/* ADD TO CART */

if(isset($_POST['add_to_cart'])){

    $product_id = $_POST['product_id'];

    $quantity = (int)$_POST['quantity'];

    if($quantity < 1){
        $quantity = 1;
    }

    /* CHECK PRODUCT */

    $product_query = mysqli_query($conn,

    "SELECT * FROM products
    WHERE id='$product_id'");

    $product =
    mysqli_fetch_assoc($product_query);

    if($product){

        /* CHECK EXISTING CART */

        $check = mysqli_query($conn,

        "SELECT * FROM cart

        WHERE user_id='$user_id'

        AND product_id='$product_id'");

        if(mysqli_num_rows($check) > 0){

            mysqli_query($conn,

            "UPDATE cart

            SET quantity = quantity + $quantity

            WHERE user_id='$user_id'

            AND product_id='$product_id'");

        }else{

            mysqli_query($conn,

            "INSERT INTO cart(

            user_id,
            product_id,
            quantity

            )

            VALUES(

            '$user_id',
            '$product_id',
            '$quantity'

            )");
        }

        echo "

        <div class='container mt-3'>

            <div class='alert alert-success'>

                Product Added To Cart

            </div>

        </div>

        ";
    }
}

/* UPDATE CART */

if(isset($_POST['update_cart'])){

    foreach($_POST['qty']
    as $cart_id => $qty){

        $qty = (int)$qty;

        if($qty <= 0){

            mysqli_query($conn,

            "DELETE FROM cart
            WHERE id='$cart_id'");

        }else{

            mysqli_query($conn,

            "UPDATE cart

            SET quantity='$qty'

            WHERE id='$cart_id'");
        }
    }

    echo "

    <div class='container mt-3'>

        <div class='alert alert-info'>

            Cart Updated Successfully

        </div>

    </div>

    ";
}

/* REMOVE PRODUCT */

if(isset($_GET['remove'])){

    $remove_id = $_GET['remove'];

    mysqli_query($conn,

    "DELETE FROM cart
    WHERE id='$remove_id'");

    header("Location: cart.php");
    exit();
}

?>

<style>

.cart-table img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:12px;
}

.cart-title{
    font-size:40px;
    font-weight:bold;
    color:#012b24;
}

.total-box{
    background:white;
    padding:35px;
    border-radius:20px;
}

.qty-input{
    width:90px;
}

.remove-btn{
    color:red;
    text-decoration:none;
    font-weight:bold;
    font-size:18px;
}

.remove-btn:hover{
    color:darkred;
    text-decoration:none;
}

.cart-table{
    border-radius:15px;
    overflow:hidden;
}

.cart-table th{
    background:#012b24;
    color:white;
}

.checkout-btn{
    font-size:18px;
    font-weight:bold;
}

</style>

<div class="container mt-5 mb-5">

<h1 class="cart-title mb-5">

Shopping Cart

</h1>

<form method="POST">

<div class="row">

<!-- CART TABLE -->

<div class="col-md-8">

<table class="table table-bordered cart-table bg-white">

<tr>

<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Remove</th>

</tr>

<?php




/* PRODUCT RECOMMENDATION */

$recommended_products = [];

$first_product_tags = '';

$cart_tag_query = mysqli_query($conn,

"SELECT products.recommendation_tags

FROM cart

JOIN products

ON cart.product_id = products.id

WHERE cart.user_id='$user_id'

LIMIT 1");

if(mysqli_num_rows($cart_tag_query) > 0){

$tag_data =
mysqli_fetch_assoc(
$cart_tag_query
);

$first_product_tags =
$tag_data['recommendation_tags'];

}
$grand_total = 0;

$item_count = 0;

$cart_query = mysqli_query($conn,

"SELECT

cart.id AS cart_id,
cart.quantity,

products.*

FROM cart

JOIN products

ON cart.product_id = products.id

WHERE cart.user_id='$user_id'

ORDER BY cart.id DESC");

if($cart_query &&
mysqli_num_rows($cart_query) > 0){

while($product =
mysqli_fetch_assoc($cart_query)){

$total =
$product['price']
* $product['quantity'];

$grand_total += $total;

$item_count +=
$product['quantity'];

?>

<tr>

<td>

<img
src="uploads/products/<?php echo $product['product_image']; ?>">

</td>

<td>

<h5>

<?php echo $product['product_name']; ?>

</h5>

<?php if($product['stock'] > 0){ ?>

<span class="badge badge-success">

In Stock

</span>

<?php }else{ ?>

<span class="badge badge-danger">

Out Of Stock

</span>

<?php } ?>

</td>

<td>

₦<?php echo number_format(
$product['price'],
2
); ?>

</td>

<td>

<input type="number"

name="qty[<?php echo $product['cart_id']; ?>]"

value="<?php echo $product['quantity']; ?>"

min="1"

class="form-control qty-input">

</td>

<td>

₦<?php echo number_format(
$total,
2
); ?>

</td>

<td>

<a href="cart.php?remove=<?php echo $product['cart_id']; ?>"
class="remove-btn"
onclick="return confirm('Remove Product?')">

✖

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6"
class="text-center p-5">

<h4>

Your Cart Is Empty

</h4>

<a href="shop.php"
class="btn btn-success mt-3">

Continue Shopping

</a>

</td>

</tr>

<?php } ?>

</table>

<?php if($item_count > 0){ ?>

<div class="d-flex mt-3">

<button type="submit"
name="update_cart"
class="btn btn-primary btn-lg mr-3">

Update Cart

</button>

<a href="shop.php"
class="btn btn-success btn-lg">

Add More Products

</a>

</div>

<?php } ?>

</div>

<!-- TOTAL BOX -->

<div class="col-md-4">

<div class="total-box shadow-sm">

<h3 class="mb-4">

Cart Total

</h3>

<hr>

<div class="d-flex
justify-content-between">

<h5>

Items:

</h5>

<h5>

<?php echo $item_count; ?>

</h5>

</div>

<hr>

<div class="d-flex
justify-content-between">

<h4>

Grand Total:

</h4>

<h4 class="text-success">

₦<?php echo number_format(
$grand_total,
2
); ?>

</h4>

</div>

<?php if($item_count > 0){ ?>

<a href="checkout.php"

class="btn btn-success
btn-block
mt-4
btn-lg
checkout-btn">

Proceed To Checkout

</a>

<?php } ?>

</div>

</div>

</div>

</form>

</div>
<?php

if(!empty($first_product_tags)){

$first_tag =
explode(',', $first_product_tags)[0];

$recommend_query = mysqli_query($conn,

"SELECT *

FROM products

WHERE recommendation_tags LIKE '%$first_tag%'

AND id NOT IN (

SELECT product_id

FROM cart

WHERE user_id='$user_id'

)

LIMIT 4");

if(mysqli_num_rows($recommend_query) > 0){

?>

<div class="container mb-5">

<h3 class="mb-4">

Recommended Products For You

</h3>

<div class="row">

<?php

while($recommend =
mysqli_fetch_assoc(
$recommend_query
)){

?>

<div class="col-md-3">

<div class="card shadow-sm mb-4">

<img
src="uploads/products/<?php echo $recommend['product_image']; ?>"
class="card-img-top"
style="height:220px;object-fit:cover;">

<div class="card-body">

<h6>

<?php echo $recommend['product_name']; ?>

</h6>

<p class="text-success font-weight-bold">

₦<?php echo number_format(
$recommend['price'],
2
); ?>

</p>

<div class="alert alert-info p-2">

<?php echo $recommend['recommendation_reason']; ?>

</div>

<a href="product.php?id=<?php echo $recommend['id']; ?>"
class="btn btn-success btn-sm btn-block">

View Product

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php

}

}

?>
<?php include 'includes/footer.php'; ?>
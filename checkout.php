


<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';




$setting_query = mysqli_query($conn,

"SELECT * FROM settings LIMIT 1");

$setting = mysqli_fetch_assoc(
$setting_query
);


/* LOGIN CHECK */

if(!isset($_SESSION['customer_id'])){

    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['customer_id'];

/* GET USER */

$user_query = mysqli_query($conn,

"SELECT * FROM users
WHERE id='$user_id'");

$customer =
mysqli_fetch_assoc($user_query);


/* CHECK CART */

$cart_check = mysqli_query($conn,

"SELECT * FROM cart
WHERE user_id='$user_id'");

if(mysqli_num_rows($cart_check) <= 0){

    header("Location: cart.php");
    exit();
}

/* TOTALS */

$total = 0;
$discount = 0;
$delivery_fee = 0;

/* CALCULATE TOTAL */

$cart_query = mysqli_query($conn,

"SELECT cart.*,
products.*

FROM cart

JOIN products

ON cart.product_id = products.id

WHERE cart.user_id='$user_id'");

while($product =
mysqli_fetch_assoc($cart_query)){

$item_total =
$product['price']
* $product['quantity'];

$total += $item_total;
}

/* APPLY COUPON */

if(isset($_POST['apply_coupon'])){

$coupon_code =
mysqli_real_escape_string(
$conn,
$_POST['coupon_code']
);

$coupon_query = mysqli_query($conn,

"SELECT * FROM coupons

WHERE coupon_code='$coupon_code'

AND status='1'

AND expiry_date >= CURDATE()");

if(mysqli_num_rows($coupon_query) > 0){

$coupon =
mysqli_fetch_assoc($coupon_query);

$discount =
($total *
$coupon['discount_percent']) / 100;

$_SESSION['coupon'] = [

'code' => $coupon_code,

'discount' => $discount
];

}
}

/* RESTORE COUPON */

if(isset($_SESSION['coupon'])){

$discount =
$_SESSION['coupon']['discount'];
}

$final_total =
$total - $discount;
include 'includes/header.php';
?>

<style>

.checkout-title{
font-size:38px;
font-weight:bold;
color:#012b24;
}

.checkout-box{
background:white;
padding:40px;
border-radius:20px;
}

.summary-item{
padding:12px 0;
border-bottom:1px solid #eee;
}

</style>

<div class="container mt-5 mb-5">

<h1 class="checkout-title mb-5">

Checkout

</h1>

<div class="row">

<!-- CUSTOMER DETAILS -->

<div class="col-md-8">

<div class="checkout-box shadow-sm">

<form>

<div class="form-group">

<label>

Full Name

</label>

<input type="text"
id="fullname"
class="form-control"
value="<?php echo $customer['fullname']; ?>"
required>

</div>

<div class="form-group">

<label>

Email

</label>

<input type="email"
id="customer_email"
class="form-control"
value="<?php echo $customer['email']; ?>"
required>

</div>

<div class="form-group">

<label>

Phone

</label>

<input type="text"
id="phone"
class="form-control"
value="<?php echo $customer['phone']; ?>"
required>

</div>

<div class="form-group">

<label>

Address

</label>

<textarea
id="address"
class="form-control"
required><?php echo $customer['address']; ?></textarea>

</div>

<!-- DELIVERY -->

<div class="form-group">

<label>

Delivery Method

</label>

<select
id="delivery_method"
class="form-control"
onchange="updateDeliveryFee()"
required>

<option value="">

Select Delivery Location

</option>

<?php

$shipping_query = mysqli_query($conn,

"SELECT * FROM shipping_locations

WHERE status='1'

ORDER BY state_name ASC");

while($shipping =
mysqli_fetch_assoc($shipping_query)){

?>

<option
value="<?php echo $shipping['delivery_fee']; ?>">

<?php echo $shipping['state_name']; ?>

- ₦<?php echo number_format(
$shipping['delivery_fee'],
2
); ?>

</option>

<?php } ?>

</select>

</div>

<input type="hidden"
id="base_total"
value="<?php echo $final_total; ?>">

<input type="hidden"
id="total_amount"
value="<?php echo $final_total * 100; ?>">

<button type="button"
onclick="payWithPaystack()"
class="btn btn-success btn-lg btn-block mt-4">

Proceed To Payment

</button>

</form>

</div>

</div>

<!-- ORDER SUMMARY -->

<div class="col-md-4">

<div class="checkout-box shadow-sm">

<h4 class="mb-4">

Order Summary

</h4>

<hr>

<?php

$summary_query = mysqli_query($conn,

"SELECT cart.*,
products.*

FROM cart

JOIN products

ON cart.product_id = products.id

WHERE cart.user_id='$user_id'");

while($product =
mysqli_fetch_assoc($summary_query)){

$item_total =
$product['price']
* $product['quantity'];

?>

<div class="summary-item">

<?php echo $product['product_name']; ?>

x <?php echo $product['quantity']; ?>

<span class="float-right">

₦<?php echo number_format(
$item_total,
2
); ?>

</span>

</div>

<?php } ?>

<!-- COUPON -->

<form method="POST"
class="mt-4">

<div class="input-group">

<input type="text"
name="coupon_code"
class="form-control"
placeholder="Enter Coupon Code">

<div class="input-group-append">

<button
name="apply_coupon"
class="btn btn-dark">

Apply

</button>

</div>

</div>

</form>

<?php if(isset($_SESSION['coupon'])){ ?>

<div class="alert alert-success mt-3">

Coupon Applied:
<b>

<?php echo $_SESSION['coupon']['code']; ?>

</b>

</div>

<?php } ?>

<hr>

<p>

Subtotal

<span class="float-right">

₦<?php echo number_format(
$total,
2
); ?>

</span>

</p>

<?php if($discount > 0){ ?>

<p>

Discount

<span class="float-right text-danger">

- ₦<?php echo number_format(
$discount,
2
); ?>

</span>

</p>

<?php } ?>

<p>

Delivery Fee

<span class="float-right"
id="delivery_fee_text">

₦0

</span>

</p>

<hr>

<h4 class="text-success">

Total:
<span id="final_total_text">

₦<?php echo number_format(
$final_total,
2
); ?>

</span>

</h4>

</div>

</div>

</div>

</div>

<!-- PAYSTACK -->

<script src="https://js.paystack.co/v1/inline.js"></script>

<script>

function updateDeliveryFee(){

let deliveryFee =
parseFloat(
document.getElementById(
'delivery_method'
).value
);

let baseTotal =
parseFloat(
document.getElementById(
'base_total'
).value
);

let finalTotal =
baseTotal + deliveryFee;

document.getElementById(
'delivery_fee_text'
).innerHTML =
'₦' + deliveryFee.toLocaleString();

document.getElementById(
'final_total_text'
).innerHTML =
'₦' + finalTotal.toLocaleString();

document.getElementById(
'total_amount'
).value =
finalTotal * 100;
}

function payWithPaystack(){

let email =
document.getElementById(
'customer_email'
).value;

let amount =
document.getElementById(
'total_amount'
).value;

let delivery_fee =
document.getElementById(
'delivery_method'
).value;

let delivery_method_text =
document.getElementById(
'delivery_method'
).options[
document.getElementById(
'delivery_method'
).selectedIndex
].text;

var handler = PaystackPop.setup({

key: '<?php echo trim($setting["paystack_public_key"]); ?>',

email: email,

amount: amount,

currency: 'NGN',

callback: function(response){

window.location =
'payment_success.php?reference='
+ response.reference

+ '&amount='
+ document.getElementById(
'total_amount'
).value

+ '&shipping='
+ document.getElementById(
'delivery_method'
).value;

},

onClose: function(){

alert('Payment Cancelled');
}
});

handler.openIframe();
}

</script>

<?php include 'includes/footer.php'; ?>
<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';
require_once 'config/mail.php';

$setting_query = mysqli_query($conn,

"SELECT * FROM settings LIMIT 1");

$setting =
mysqli_fetch_assoc(
$setting_query
);

$secret_key =
$setting['paystack_secret_key'];


/* LOGIN CHECK */

if(!isset($_SESSION['customer_id'])){

    header("Location: login.php");
    exit();
}

/* PAYMENT CHECK */

if(!isset($_GET['reference'])){

    die("Invalid Payment");
}

$customer_id =
$_SESSION['customer_id'];

$reference =
mysqli_real_escape_string(
$conn,
$_GET['reference']
);

$expected_amount =
isset($_GET['amount'])

?

(float)$_GET['amount'] / 100

:

0;
$shipping_fee =
isset($_GET['shipping'])

?

(float)$_GET['shipping']

:

0;

/* VERIFY PAYMENT */

$url =

"https://api.paystack.co/transaction/verify/"

. $reference;

$ch = curl_init();

curl_setopt(
$ch,
CURLOPT_URL,
$url
);

curl_setopt(
$ch,
CURLOPT_RETURNTRANSFER,
true
);

curl_setopt(
$ch,
CURLOPT_HTTPHEADER,

array(

"Authorization: Bearer ".$secret_key,

"Cache-Control: no-cache"

)

);

$response =
curl_exec($ch);

curl_close($ch);

$result =
json_decode(
$response,
true
);
if(

!isset($result['status'])

||

$result['status'] != true

||

$result['data']['status'] != 'success'

){

die(

'Payment verification failed.'

);

}

/* GET CUSTOMER DETAILS */

$user_query = mysqli_query($conn,

"SELECT *

FROM users

WHERE id='$customer_id'

LIMIT 1");

$user =
mysqli_fetch_assoc(
$user_query
);

$fullname =
$user['fullname'];

$email =
$user['email'];

$phone =
$user['phone'];

$address =
$user['address'];

/* UPDATE USER */

mysqli_query($conn,

"UPDATE users SET

fullname='$fullname',
phone='$phone',
address='$address'

WHERE id='$customer_id'");

/* GET CART ITEMS */

$cart_query = mysqli_query($conn,

"SELECT

cart.quantity,

products.id,
products.price,
products.stock

FROM cart

JOIN products

ON cart.product_id = products.id

WHERE cart.user_id='$customer_id'");

/* EMPTY CART CHECK */

if(mysqli_num_rows($cart_query) <= 0){

    die("Cart Is Empty");
}

/* CALCULATE TOTAL */

$total_amount = 0;

while($item =
mysqli_fetch_assoc($cart_query)){

    $total_amount +=

    $item['price']
    *
    $item['quantity'];
    
}
$total_amount =
$total_amount
+
$shipping_fee;

/* VERIFY PAID AMOUNT */

$paid_amount =

$result['data']['amount'] / 100;

if(

round($paid_amount,2)

!=

round($expected_amount,2)

){

die(

'Amount verification failed.'

);

}
$existing_order = mysqli_query($conn,

"SELECT id

FROM orders

WHERE transaction_reference='$reference'

LIMIT 1");

if(

mysqli_num_rows(
$existing_order
) > 0

){

$order =
mysqli_fetch_assoc(
$existing_order
);

header(

"Location: my_orders.php"

);

exit();

}

/* CREATE ORDER */

mysqli_query($conn,

"INSERT INTO orders(

user_id,
fullname,
email,
phone,
address,
total_amount,
payment_status,
payment_method,
transaction_reference,
order_status

)

VALUES(

'$customer_id',
'$fullname',
'$email',
'$phone',
'$address',
'$total_amount',
'Paid',
'Paystack',
'$reference',
'Processing'

)");

$order_id =
mysqli_insert_id($conn);

/* SEND EMAIL */

sendAdminOrderEmail(

$order_id,
$fullname,
$email,
$phone,
$address,
$total_amount

);

/* GET CART AGAIN */

$cart_items = mysqli_query($conn,

"SELECT

cart.quantity,

products.id,
products.price,
products.stock

FROM cart

JOIN products

ON cart.product_id = products.id

WHERE cart.user_id='$customer_id'");

/* SAVE ORDER ITEMS */

while($product =
mysqli_fetch_assoc($cart_items)){

$product_id =
$product['id'];

$qty =
$product['quantity'];

/* INSERT ORDER ITEM */

mysqli_query($conn,

"INSERT INTO order_items(

order_id,
product_id,
quantity,
price

)

VALUES(

'$order_id',
'$product_id',
'$qty',
'".$product['price']."'

)");

/* UPDATE STOCK */

$new_stock =
$product['stock'] - $qty;

mysqli_query($conn,

"UPDATE products

SET stock='$new_stock'

WHERE id='$product_id'");
}

/* CLEAR CART */

mysqli_query($conn,

"DELETE FROM cart

WHERE user_id='$customer_id'");

/* REMOVE COUPON */

if(isset($_SESSION['coupon'])){

    unset($_SESSION['coupon']);
}

?>

<!DOCTYPE html>
<html>
<head>

<title>

Payment Successful

</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>

body{
    background:#f5f5f5;
}

.success-box{
    background:white;
    padding:60px;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="success-box shadow-sm text-center">

<h2 class="text-success mb-4">

Payment Successful

</h2>

<p class="mb-4">

Your order has been placed successfully.

</p>

<p>

Order ID:

<b>

#<?php echo $order_id; ?>

</b>

</p>

<p>

Transaction Reference:

<b>

<?php echo $reference; ?>

</b>

</p>

<a href="my_orders.php"
class="btn btn-success btn-lg mt-4">

View My Orders

</a>

</div>

</div>

</div>

</div>

</body>
</html>
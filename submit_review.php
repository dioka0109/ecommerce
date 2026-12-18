<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';

if(!isset($_SESSION['customer_id'])){

    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['customer_id'];

$product_id = $_POST['product_id'];

$rating = $_POST['rating'];

$review = mysqli_real_escape_string(
    $conn,
    $_POST['review']
);

$check = mysqli_query($conn,

"SELECT * FROM reviews

WHERE user_id='$user_id'
AND product_id='$product_id'");

if(mysqli_num_rows($check) == 0){

    mysqli_query($conn,

    "INSERT INTO reviews(

    user_id,
    product_id,
    rating,
    review

    )

    VALUES(

    '$user_id',
    '$product_id',
    '$rating',
    '$review'

    )");
}

header("Location: product.php?id=".$product_id);
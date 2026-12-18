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

$product_id = $_GET['id'];

$check = mysqli_query($conn,

"SELECT * FROM wishlist

WHERE user_id='$user_id'
AND product_id='$product_id'");

if(mysqli_num_rows($check) == 0){

    mysqli_query($conn,

    "INSERT INTO wishlist(

    user_id,
    product_id

    )

    VALUES(

    '$user_id',
    '$product_id'

    )");
}

header("Location: wishlist.php");
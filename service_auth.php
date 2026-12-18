<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';

if(!isset($_SESSION['pending_service_request'])){

    header("Location: request_service.php");

    exit();
}

$message = "";

/* EXISTING USER LOGIN */

if(isset($_POST['login'])){

    $email =
    mysqli_real_escape_string(
    $conn,
    $_POST['email']);

    $password =
    $_POST['password'];

    $query = mysqli_query($conn,

    "SELECT * FROM users

    WHERE email='$email'

    AND role='customer'");

    if($query &&
    mysqli_num_rows($query) > 0){

        $user =
        mysqli_fetch_assoc($query);

        if(password_verify(
        $password,
        $user['password'])){

            $_SESSION['customer_id']
            = $user['id'];

            $_SESSION['customer_name']
            = $user['fullname'];

            $_SESSION['customer_email']
            = $user['email'];

            $request =
            $_SESSION['pending_service_request'];

            mysqli_query($conn,

            "INSERT INTO service_requests(

            customer_id,
            full_name,
            email,
            phone,
            location,
            service_needed,
            message

            )

            VALUES(

            '".$user['id']."',

            '".$request['full_name']."',

            '".$request['email']."',

            '".$request['phone']."',

            '".$request['location']."',

            '".$request['service_needed']."',

            '".$request['message']."'

            )");

            unset($_SESSION['pending_service_request']);

            header("Location: my_service_requests.php");

            exit();

        }else{

            $message = "

            <div class='alert alert-danger'>

            Wrong Password

            </div>

            ";
        }

    }else{

        $message = "

        <div class='alert alert-danger'>

        User Not Found

        </div>

        ";
    }
}

/* CREATE ACCOUNT */

if(isset($_POST['register'])){

    $fullname =
    mysqli_real_escape_string(
    $conn,
    $_POST['fullname']);

    $email =
    mysqli_real_escape_string(
    $conn,
    $_POST['email']);

    $phone =
    mysqli_real_escape_string(
    $conn,
    $_POST['phone']);

    $password =
    password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT);

    $check =
    mysqli_query($conn,

    "SELECT * FROM users

    WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $message = "

        <div class='alert alert-danger'>

        Email already exists

        </div>

        ";

    }else{

        mysqli_query($conn,

        "INSERT INTO users(

        fullname,
        email,
        phone,
        password,
        role

        )

        VALUES(

        '$fullname',
        '$email',
        '$phone',
        '$password',
        'customer'

        )");

        $user_id =
        mysqli_insert_id($conn);

        $_SESSION['customer_id']
        = $user_id;

        $_SESSION['customer_name']
        = $fullname;

        $_SESSION['customer_email']
        = $email;

        $request =
        $_SESSION['pending_service_request'];

        mysqli_query($conn,

        "INSERT INTO service_requests(

        customer_id,
        full_name,
        email,
        phone,
        location,
        service_needed,
        message

        )

        VALUES(

        '$user_id',

        '".$request['full_name']."',

        '".$request['email']."',

        '".$request['phone']."',

        '".$request['location']."',

        '".$request['service_needed']."',

        '".$request['message']."'

        )");

        unset($_SESSION['pending_service_request']);

        header("Location: my_service_requests.php");

        exit();
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>

Service Authentication

</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>

body{
background:#f8f9fa;
}

.auth-page{
padding:80px 0;
}

.auth-box{
background:white;
padding:40px;
border-radius:20px;
}

.page-title{
font-size:40px;
font-weight:900;
margin-bottom:20px;
}

.form-control{
height:55px;
border-radius:12px;
}

.submit-btn{
background:#ff1e1e;
color:white;
padding:14px;
border:none;
border-radius:50px;
font-weight:700;
width:100%;
}

.submit-btn:hover{
background:#111;
}

</style>

</head>

<body>

<section class="auth-page">

<div class="container">

<div class="text-center mb-5">

<h1 class="page-title">

Authenticate Service Request

</h1>

<p class="text-muted">

Login with existing account
or create account to track your request.

</p>

</div>

<?php echo $message; ?>

<div class="row">

<!-- LOGIN -->

<div class="col-md-6 mb-4">

<div class="auth-box shadow-sm">

<h3 class="mb-4">

Existing Customer

</h3>

<form method="POST">

<div class="form-group">

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="form-group">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button
name="login"
class="submit-btn">

Login & Continue

</button>

</form>

</div>

</div>

<!-- REGISTER -->

<div class="col-md-6 mb-4">

<div class="auth-box shadow-sm">

<h3 class="mb-4">

Create Service Account

</h3>

<form method="POST">

<div class="form-group">

<label>Full Name</label>

<input type="text"
name="fullname"
class="form-control"
required>

</div>

<div class="form-group">

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="form-group">

<label>Phone</label>

<input type="text"
name="phone"
class="form-control"
required>

</div>

<div class="form-group">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button
name="register"
class="submit-btn">

Create Account & Continue

</button>

</form>

</div>

</div>

</div>

</div>

</section>

</body>
</html>
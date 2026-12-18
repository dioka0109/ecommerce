<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';

$message = "";

/* LOGIN */

if(isset($_POST['login'])){

    $email =
    mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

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

        /* VERIFY PASSWORD */

        if(password_verify(
            $password,
            $user['password']
        )){

            /* CREATE SESSION */

            $_SESSION['customer_id']
            = $user['id'];

            $_SESSION['customer_name']
            = $user['fullname'];

            $_SESSION['customer_email']
            = $user['email'];

            /* SERVICE DASHBOARD REDIRECT */

            if(isset($_SESSION['redirect_service_dashboard'])){

                unset($_SESSION['redirect_service_dashboard']);

                header("Location: my_service_requests.php");

                exit();
            }

            /* CHECKOUT REDIRECT */

            elseif(isset($_SESSION['redirect_checkout'])){

                unset($_SESSION['redirect_checkout']);

                header("Location: checkout.php");

                exit();
            }

            /* NORMAL LOGIN */

            else{

                header("Location: my_orders.php");

                exit();
            }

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

?>

<?php include 'includes/header.php'; ?>

<style>

.auth-box{
    background:white;
    padding:40px;
    border-radius:20px;
}

.auth-title{
    font-size:35px;
    font-weight:bold;
    color:#012b24;
}

body{
    background:#f5f5f5;
}

</style>

<div class="container mt-5 mb-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="auth-box shadow-sm">

<h2 class="auth-title mb-4">

Customer Login

</h2>

<?php echo $message; ?>

<form method="POST">

<div class="form-group">

<label>

Email

</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="form-group">

<label>

Password

</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button type="submit"
name="login"
class="btn btn-success btn-block btn-lg">

Login

</button>

</form>

<div class="text-center mt-4">

No account?

<a href="register.php">

Register

</a>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
<?php
include 'config/db.php';
include 'includes/header.php';

$message = "";

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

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
        password,
        role

        )

        VALUES(

        '$fullname',
        '$email',
        '$password',
        'customer'

        )");

        $message = "

        <div class='alert alert-success'>

            Registration Successful

        </div>

        ";
    }
}
?>

<style>

.auth-box{
    background:white;
    padding:40px;
    border-radius:15px;
}

.auth-title{
    font-size:35px;
    font-weight:bold;
    color:#012b24;
}

</style>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="auth-box shadow-sm">

<h2 class="auth-title mb-4">
Register
</h2>

<?php echo $message; ?>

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

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button type="submit"
name="register"
class="btn btn-success btn-block">

Create Account

</button>

</form>

<div class="text-center mt-3">

Already have account?

<a href="login.php">
Login
</a>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
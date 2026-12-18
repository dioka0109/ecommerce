<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';

/* SUBMIT REQUEST */

if(isset($_POST['submit_request'])){

    $_SESSION['pending_service_request'] = [

        'full_name' =>
        mysqli_real_escape_string(
        $conn,
        $_POST['full_name']),

        'email' =>
        mysqli_real_escape_string(
        $conn,
        $_POST['email']),

        'phone' =>
        mysqli_real_escape_string(
        $conn,
        $_POST['phone']),

        'location' =>
        mysqli_real_escape_string(
        $conn,
        $_POST['location']),

        'service_needed' =>
        mysqli_real_escape_string(
        $conn,
        $_POST['service_needed']),

        'message' =>
        mysqli_real_escape_string(
        $conn,
        $_POST['message'])

    ];

    /* USER ALREADY LOGGED IN */

    if(isset($_SESSION['customer_id'])){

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

        '".$_SESSION['customer_id']."',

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

    /* USER NOT LOGGED IN */

    else{

        header("Location: service_auth.php");

        exit();
    }
}

include 'includes/header.php';

?>

<style>

.request-page{

padding:120px 0 80px;

background:#f8f9fa;
}

.request-box{

background:white;

padding:50px;

border-radius:20px;
}

.request-title{

font-size:42px;

font-weight:900;

margin-bottom:20px;
}

.form-control{

height:55px;

border-radius:12px;
}

textarea.form-control{

height:auto;
}

.submit-btn{

background:#ff1e1e;

color:white;

padding:15px 40px;

border:none;

border-radius:50px;

font-weight:700;
}

.submit-btn:hover{

background:#111;
}

</style>

<section class="request-page">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="request-box shadow-sm">

<h1 class="request-title">

Request Fire Safety Service

</h1>

<p class="text-muted mb-5">

Need installation, inspection,
maintenance or consultation?
Send your request and our team will contact you.

</p>

<form method="POST">

<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>

Full Name

</label>

<input type="text"
name="full_name"
class="form-control"

value="<?php
echo isset($_SESSION['customer_name'])
? $_SESSION['customer_name']
: '';
?>"

required>

</div>

</div>

<div class="col-md-6">

<div class="form-group">

<label>

Phone Number

</label>

<input type="text"
name="phone"
class="form-control"
required>

</div>

</div>

</div>

<div class="form-group">

<label>

Email Address

</label>

<input type="email"
name="email"
class="form-control"

value="<?php
echo isset($_SESSION['customer_email'])
? $_SESSION['customer_email']
: '';
?>"

required>

</div>

</div>

<div class="form-group">

<label>

Location

</label>

<input type="text"
name="location"
class="form-control"
required>

</div>

<div class="form-group">

<label>

Service Needed

</label>

<select
name="service_needed"
class="form-control"
required>

<option value="">

Select Service

</option>

<option>

Fire Alarm Installation

</option>

<option>

Fire Extinguisher Maintenance

</option>

<option>

Fire Safety Inspection

</option>

<option>

Emergency Fire Support

</option>

<option>

Staff Fire Training

</option>

<option>

General Consultation

</option>

</select>

</div>

<div class="form-group">

<label>

Message

</label>

<textarea
name="message"
class="form-control"
rows="6"
required></textarea>

</div>

<button
name="submit_request"
class="submit-btn">

Continue

</button>

</form>

</div>

</div>

</div>

</div>

</section>

<?php include 'includes/footer.php'; ?>
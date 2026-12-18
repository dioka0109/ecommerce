<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';

/* USER NOT LOGGED IN */

if(!isset($_SESSION['customer_id'])){

    $_SESSION['redirect_service_dashboard'] = true;

    header("Location: login.php");

    exit();
}

unset($_SESSION['redirect_service_dashboard']);

include 'includes/header.php';

$customer_id =
$_SESSION['customer_id'];

?>

<style>

.request-page{

padding:120px 0 80px;

background:#f8f9fa;

min-height:100vh;
}

.page-title{

font-size:42px;

font-weight:900;

margin-bottom:40px;

color:#012b24;
}

.request-card{

background:white;

padding:35px;

border-radius:20px;

margin-bottom:30px;

transition:0.3s;
}

.request-card:hover{

transform:translateY(-5px);
}

.status-badge{

display:inline-block;

padding:8px 18px;

border-radius:50px;

font-size:13px;

font-weight:700;
}

.pending{

background:#fff3cd;

color:#856404;
}

.processing{

background:#cce5ff;

color:#004085;
}

.delivered{

background:#d4edda;

color:#155724;
}

.service-title{

font-size:24px;

font-weight:800;

margin-bottom:10px;
}

.meta-text{

color:#777;

margin-bottom:20px;
}

.message-box{

background:#f8f9fa;

padding:20px;

border-radius:12px;

margin-top:20px;
}

.empty-box{

background:white;

padding:60px;

border-radius:20px;

text-align:center;
}

.empty-box h3{

font-weight:800;

margin-bottom:20px;
}

.track-btn{

background:#ff1e1e;

color:white;

padding:12px 30px;

border-radius:50px;

font-weight:700;

display:inline-block;

text-decoration:none;

border:none;
}

.track-btn:hover{

background:#111;

color:white;

text-decoration:none;
}

.request-meta{

font-size:14px;

color:#666;
}

</style>

<section class="request-page">

<div class="container">

<h1 class="page-title">

My Service Requests

</h1>

<?php

$query = mysqli_query($conn,

"SELECT * FROM service_requests

WHERE customer_id='$customer_id'

ORDER BY id DESC");

if($query && mysqli_num_rows($query) > 0){

while($row =
mysqli_fetch_assoc($query)){

$status_class = 'pending';

if($row['status'] == 'Processing'){

    $status_class = 'processing';

}elseif($row['status'] == 'Delivered'){

    $status_class = 'delivered';
}

?>

<div class="request-card shadow-sm">

<div class="d-flex justify-content-between align-items-center flex-wrap">

<div>

<h3 class="service-title">

<?php echo $row['service_needed']; ?>

</h3>

<p class="request-meta">

📍 <?php echo $row['location']; ?>

</p>

</div>

<div>

<span class="status-badge <?php echo strtolower($status_class); ?>">

<?php echo $row['status']; ?>

</span>

</div>

</div>

<div class="message-box">

<strong>

Original Request:

</strong>

<p class="mt-3 mb-0">

<?php echo nl2br($row['message']); ?>

</p>

</div>

<div class="mt-4 d-flex justify-content-between align-items-center flex-wrap">

<div class="request-meta">

Submitted On:

<?php

echo date(
"F d, Y h:i A",
strtotime($row['created_at'])
);

?>

</div>

<div class="mt-3 mt-md-0">

<a href="view_service_request.php?id=<?php echo $row['id']; ?>"
class="track-btn">

Open Conversation

</a>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="empty-box shadow-sm">

<h3>

No Service Requests Yet

</h3>

<p class="text-muted mb-4">

You have not submitted any service request yet.

</p>

<a href="request_service.php"
class="track-btn">

Request Service

</a>

</div>

<?php } ?>

</div>

</section>

<?php include 'includes/footer.php'; ?>
<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'config/db.php';
include 'config/mail.php';
if(!isset($_SESSION['customer_id'])){

    header("Location: login.php");
    exit();
}

$request_id =
$_GET['id'];

$customer_id =
$_SESSION['customer_id'];

/* VERIFY OWNER */

$request_query = mysqli_query($conn,

"SELECT * FROM service_requests

WHERE id='$request_id'

AND customer_id='$customer_id'");

if(mysqli_num_rows($request_query) == 0){

    die("Invalid Request");
}

$request =
mysqli_fetch_assoc($request_query);

/* GET ASSIGNED TECHNICIAN */

$technician = null;

if(!empty($request['technician_id'])){

    $tech_query = mysqli_query($conn,

    "SELECT * FROM technicians

    WHERE id='".$request['technician_id']."'");

    if(mysqli_num_rows($tech_query) > 0){

        $technician =
        mysqli_fetch_assoc($tech_query);
    }
}
/* MARK ADMIN MESSAGES AS READ */

mysqli_query($conn,

"UPDATE service_messages SET

is_read='1'

WHERE request_id='$request_id'

AND sender_type='admin'");
/* SEND MESSAGE */

if(isset($_POST['send_message'])){

    $message =
    mysqli_real_escape_string(
    $conn,
    $_POST['message']);

    $attachment = '';

    if(!empty($_FILES['attachment']['name'])){

        $attachment =
        time().'_'.
        $_FILES['attachment']['name'];

        move_uploaded_file(

        $_FILES['attachment']['tmp_name'],

        'uploads/service_chat/'.
        $attachment
        );
    }

    mysqli_query($conn,

    "INSERT INTO service_messages(

    request_id,
    sender_type,
    message,
    attachment

    )

    VALUES(

    '$request_id',
    'customer',
    '$message',
    '$attachment'

    )");
    /* EMAIL ADMIN */

sendAdminServiceEmail(

$_SESSION['customer_name']

);
}

include 'includes/header.php';

?>

<style>

.chat-page{

padding:120px 0 80px;

background:#f5f5f5;

min-height:100vh;
}

.chat-box{

background:white;

padding:35px;

border-radius:20px;
}

.page-title{

font-size:35px;

font-weight:900;

margin-bottom:20px;
}

.status-badge{

display:inline-block;

padding:8px 20px;

border-radius:50px;

font-weight:700;

background:#eaf6ff;

color:#007bff;
}

.message-area{

margin-top:40px;
}

.message{

padding:18px;

border-radius:15px;

margin-bottom:20px;

max-width:75%;
}

.customer-message{

background:#ffeded;

margin-left:auto;

text-align:right;
}

.admin-message{

background:#f1f1f1;
}

.message-meta{

font-size:12px;

margin-top:8px;

opacity:0.7;
}

.send-box{

margin-top:40px;
}

.send-box textarea{

border-radius:15px;

resize:none;
}

.send-btn{

background:#ff1e1e;

color:white;

padding:12px 35px;

border:none;

border-radius:50px;

font-weight:700;
}

</style>

<section class="chat-page">

<div class="container">

<div class="chat-box shadow-sm">

<h1 class="page-title">

<?php echo $request['service_needed']; ?>

</h1>

<p>

<span class="status-badge">

<?php echo $request['status']; ?>

</span>

</p>

<hr>

<?php if($technician){ ?>

<div class="alert alert-info mb-4">

<h5 class="mb-3">

Assigned Technician

</h5>

<p>

<strong>

Name:

</strong>

<?php echo $technician['full_name']; ?>

</p>

<p>

<strong>

Phone:

</strong>

<?php echo $technician['phone']; ?>

</p>

<p>

<strong>

Specialization:

</strong>

<?php echo $technician['specialization']; ?>

</p>

</div>

<?php } ?>
<div class="message-area">
<div class="message-area"
id="message-area">
<!-- ORIGINAL REQUEST -->

<div class="message customer-message">

<div>

<?php echo nl2br($request['message']); ?>

</div>

<div class="message-meta">

You •
<?php echo $request['created_at']; ?>

</div>

</div>

<?php

$msg_query = mysqli_query($conn,

"SELECT * FROM service_messages

WHERE request_id='$request_id'

ORDER BY id ASC");

while($msg =
mysqli_fetch_assoc($msg_query)){

$class =
$msg['sender_type'] == 'customer'
? 'customer-message'
: 'admin-message';

$name =
$msg['sender_type'] == 'customer'
? 'You'
: 'Admin';

?>

<div class="message <?php echo $class; ?>">

<div>

<?php echo nl2br($msg['message']); ?>
<?php if(!empty($msg['attachment'])){ ?>

<div class="mt-3">

<a href="uploads/service_chat/<?php echo $msg['attachment']; ?>"
target="_blank">

View Attachment

</a>

</div>

<?php } ?>
</div>

<div class="message-meta">

<?php echo $name; ?> •

<?php echo $msg['created_at']; ?>

</div>

</div>

<?php } ?>

</div>

<div class="send-box">

<form method="POST"
enctype="multipart/form-data">

<div class="form-group">

<textarea
name="message"
class="form-control"
rows="4"
placeholder="Type your reply..."
required></textarea>

</div>
<div class="form-group">

<label>

Attach Image/File (Optional)

</label>

<input type="file"
name="attachment"
class="form-control">

</div>
<button
name="send_message"
class="send-btn">

Send Message

</button>

</form>

</div>

</div>

</div>

</section>
<script>

function loadMessages(){

$("#message-area").load(

"fetch_service_messages.php?request_id=<?php echo $request_id; ?>"

);

}

/* LOAD EVERY 3 SECONDS */

setInterval(function(){

loadMessages();

},3000);

</script>
<?php include 'includes/footer.php'; ?>
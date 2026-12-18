<?php

session_start();

include 'config/db.php';

$request_id =
$_GET['request_id'];

$query = mysqli_query($conn,

"SELECT * FROM service_messages

WHERE request_id='$request_id'

ORDER BY id ASC");

while($msg =
mysqli_fetch_assoc($query)){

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

</div>

<?php if(!empty($msg['attachment'])){ ?>

<div class="mt-3">

<a href="uploads/service_chat/<?php echo $msg['attachment']; ?>"
target="_blank">

View Attachment

</a>

</div>

<?php } ?>

<div class="message-meta">

<?php echo $name; ?> •

<?php echo $msg['created_at']; ?>

</div>

</div>

<?php } ?>
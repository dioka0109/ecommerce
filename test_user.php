<?php

include 'config/db.php';

$query = mysqli_query($conn, "SELECT * FROM users");

if(mysqli_num_rows($query) > 0){

    while($row = mysqli_fetch_assoc($query)){

        echo $row['email']."<br>";

    }

}else{

    echo "No users found";

}

?>
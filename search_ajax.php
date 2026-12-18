<?php

include 'config/db.php';

if(isset($_POST['keyword'])){

    $keyword = mysqli_real_escape_string(

        $conn,

        trim($_POST['keyword'])
    );

    $query = mysqli_query($conn,

    "SELECT * FROM products

    WHERE product_name
    LIKE '%$keyword%'

    ORDER BY id DESC

    LIMIT 8");

    /* CHECK QUERY */

    if($query && mysqli_num_rows($query) > 0){

        while($row = mysqli_fetch_assoc($query)){

?>

<a href="product.php?id=<?php echo $row['id']; ?>"
class="search-item">

<img
src="uploads/products/<?php echo $row['product_image']; ?>">

<div>

<h6>

<?php echo $row['product_name']; ?>

</h6>

<p>

₦<?php echo number_format(
$row['price'],
2
); ?>

</p>

</div>

</a>

<?php

        }

    }else{

?>

<div class="p-3 text-center">

No products found

</div>

<?php

    }
}
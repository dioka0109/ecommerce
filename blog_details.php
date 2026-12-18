<?php

include 'config/db.php';

include 'includes/header.php';

if(!isset($_GET['slug'])){

header("Location: blog.php");
exit();
}

$slug = $_GET['slug'];

$query = mysqli_query($conn,

"SELECT * FROM blog_posts

WHERE slug='$slug'");

$post =
mysqli_fetch_assoc($query);

if(!$post){

header("Location: blog.php");
exit();
}

?>

<style>

.blog-details-page{

padding:120px 0 80px;

background:#f8f9fa;
}

.blog-main{

background:white;

padding:40px;

border-radius:20px;
}

.blog-featured-image{

width:100%;

height:450px;

object-fit:cover;

border-radius:20px;

margin-bottom:30px;
}

.blog-category{

display:inline-block;

background:#ff1e1e;

color:white;

padding:8px 18px;

border-radius:50px;

font-size:13px;

font-weight:700;

margin-bottom:20px;
}

.blog-title{

font-size:42px;

font-weight:900;

margin-bottom:20px;

line-height:1.3;
}

.blog-meta{

font-size:15px;

color:#888;

margin-bottom:30px;
}

.blog-content{

font-size:17px;

line-height:2;

color:#444;
}

.blog-sidebar{

background:white;

padding:30px;

border-radius:20px;
}

.sidebar-title{

font-size:24px;

font-weight:800;

margin-bottom:25px;
}

.recent-post{

display:flex;

margin-bottom:20px;
}

.recent-post img{

width:90px;

height:70px;

object-fit:cover;

border-radius:10px;

margin-right:15px;
}

.recent-post a{

font-weight:700;

color:#111;

text-decoration:none;
}

.recent-post a:hover{

color:#ff1e1e;
}

</style>

<section class="blog-details-page">

<div class="container">

<div class="row">

<!-- MAIN ARTICLE -->

<div class="col-lg-8 mb-4">

<div class="blog-main">

<img
src="uploads/blog/<?php echo $post['featured_image']; ?>"

class="blog-featured-image">

<span class="blog-category">

<?php echo $post['category']; ?>

</span>

<h1 class="blog-title">

<?php echo $post['title']; ?>

</h1>

<div class="blog-meta">

<i class="fa fa-calendar"></i>

<?php echo date(
"F d, Y",
strtotime($post['created_at'])
); ?>

</div>

<div class="blog-content">

<?php echo nl2br($post['content']); ?>

</div>

</div>

</div>

<!-- SIDEBAR -->

<div class="col-lg-4">

<div class="blog-sidebar">

<h3 class="sidebar-title">

Recent Articles

</h3>

<?php

$recent_query = mysqli_query($conn,

"SELECT * FROM blog_posts

ORDER BY id DESC

LIMIT 5");

while($recent =
mysqli_fetch_assoc($recent_query)){

?>

<div class="recent-post">

<img
src="uploads/blog/<?php echo $recent['featured_image']; ?>">

<div>

<a href="blog_details.php?slug=<?php echo $recent['slug']; ?>">

<?php echo $recent['title']; ?>

</a>

<div class="text-muted small mt-1">

<?php echo date(
"F d, Y",
strtotime($recent['created_at'])
); ?>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

</div>

</section>

<?php include 'includes/footer.php'; ?>
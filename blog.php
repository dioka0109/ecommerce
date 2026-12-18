<?php

include 'config/db.php';

include 'includes/header.php';

?>

<style>

.blog-page{

padding:120px 0 80px;

background:#f8f9fa;
}

.blog-card{

background:white;

border-radius:20px;

overflow:hidden;

transition:0.3s;

height:100%;
}

.blog-card:hover{

transform:translateY(-8px);

box-shadow:0 15px 35px rgba(0,0,0,0.08);
}

.blog-image{

width:100%;

height:250px;

object-fit:cover;
}

.blog-content{

padding:25px;
}

.blog-category{

display:inline-block;

background:#ff1e1e;

color:white;

padding:6px 15px;

border-radius:50px;

font-size:13px;

font-weight:700;

margin-bottom:15px;
}

.blog-title{

font-size:24px;

font-weight:800;

margin-bottom:15px;
}

.blog-title a{

color:#111;

text-decoration:none;
}

.blog-title a:hover{

color:#ff1e1e;
}

.blog-meta{

font-size:14px;

color:#888;

margin-bottom:15px;
}

.read-more-btn{

display:inline-block;

padding:12px 25px;

background:#111;

color:white;

border-radius:50px;

font-weight:700;

text-decoration:none;

transition:0.3s;
}

.read-more-btn:hover{

background:#ff1e1e;

color:white;

text-decoration:none;
}

</style>

<section class="blog-page">

<div class="container">

<div class="text-center mb-5">

<h1 class="section-title">

Fire Safety Articles

</h1>

<p class="text-muted">

Latest fire protection tips,
safety updates and educational guides.

</p>

</div>

<div class="row">

<?php

$query = mysqli_query($conn,

"SELECT * FROM blog_posts

ORDER BY id DESC");

while($row =
mysqli_fetch_assoc($query)){

?>

<div class="col-md-4 mb-4">

<div class="blog-card">

<img
src="uploads/blog/<?php echo $row['featured_image']; ?>"

class="blog-image">

<div class="blog-content">

<span class="blog-category">

<?php echo $row['category']; ?>

</span>

<h3 class="blog-title">

<a href="blog_details.php?slug=<?php echo $row['slug']; ?>">

<?php echo $row['title']; ?>

</a>

</h3>

<div class="blog-meta">

<i class="fa fa-calendar"></i>

<?php echo date(
"F d, Y",
strtotime($row['created_at'])
); ?>

</div>

<p>

<?php echo substr(
strip_tags($row['content']),
0,
120
); ?>

...

</p>

<a href="blog_details.php?slug=<?php echo $row['slug']; ?>"

class="read-more-btn">

Read Article

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<?php include 'includes/footer.php'; ?>
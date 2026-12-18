<?php include 'includes/header.php'; ?>
<?php include 'config/db.php'; ?>

<?php

$settings_query = mysqli_query($conn,

"SELECT * FROM settings LIMIT 1");

$settings = mysqli_fetch_assoc($settings_query);

?>

<style>

body{
    background:#f4f4f4;
    overflow-x:hidden;
    font-family:'Segoe UI',sans-serif;
}

/* HERO */

.hero-section{
    background:linear-gradient(
    rgba(0,0,0,0.85),
    rgba(0,0,0,0.85)
    ),
    url('uploads/settings/fire-bg.jpg');

    background-size:cover;
    background-position:center;

    padding:120px 0;
}

.hero-title{
    font-size:58px;
    font-weight:900;
    color:white;
    line-height:1.2;
    text-transform:uppercase;
}

.hero-text{
    font-size:18px;
    color:#ddd;
    line-height:1.9;
    margin-top:25px;
    margin-bottom:35px;
}

.shop-btn{

    background:#ff1e1e;

    color:white;

    padding:16px 40px;

    border-radius:50px;

    font-weight:bold;

    text-decoration:none;

    transition:0.3s;

    display:inline-block;
}

.shop-btn:hover{

    background:white;

    color:#ff1e1e;

    text-decoration:none;

    transform:translateY(-3px);
}

.slider-image{

    width:100%;

    max-height:450px;

    object-fit:contain;

    filter:drop-shadow(
    0 10px 25px rgba(0,0,0,0.5)
    );
}

/* SECTION */

.section-title{

    font-size:42px;

    font-weight:900;

    color:#111;

    text-transform:uppercase;

    position:relative;

    margin-bottom:50px;
}

.section-title:after{

    content:'';

    width:80px;
    height:4px;

    background:#ff1e1e;

    position:absolute;

    left:0;
    bottom:-15px;
}

/* SERVICES */

.service-card{

    background:white;

    padding:25px 20px;

    border-radius:20px;

    text-align:center;

    transition:0.3s;

    border-bottom:5px solid transparent;
}

.service-card:hover{

    transform:translateY(-8px);

    border-color:#ff1e1e;

    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}

.service-icon{

    width:70px;
    height:70px;

    background:#fff1f1;

    border-radius:50%;

    display:flex;

    align-items:center;
    justify-content:center;

    margin:auto;
    margin-bottom:25px;
}

.service-icon i{

    font-size:40px;

    color:#ff1e1e;
}
.service-card h4{

color:#111;

font-weight:800;

margin-top:15px;

}
.service-card p{

color:#666;
font-size:15px;

line-height:1.8;

}

/* PRODUCT */

.product-card{

    border:none;

    border-radius:20px;

    overflow:hidden;

    background:white;

    transition:0.3s;
}

.product-card:hover{

    transform:translateY(-8px);

    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

.product-card img{

    width:100%;

    height:280px;

    object-fit:cover;
}

.price{

    color:#ff1e1e;

    font-size:24px;

    font-weight:bold;
}

.old-price{

    text-decoration:line-through;

    color:#999;

    margin-left:10px;
}

/* ABOUT */

.about-section{

    background:#111;

    border-radius:25px;

    padding:60px;

    color:white;
}

.about-image{

    width:100%;

    height:500px;

    object-fit:cover;

    border-radius:20px;
}

.about-title{

    font-size:48px;

    font-weight:900;

    text-transform:uppercase;
}

.about-text{

    font-size:18px;

    line-height:2;

    color:#ddd;
}

/* CATEGORY */

.category-sidebar{

    background:white;

    padding:30px;

    border-radius:20px;
}

.category-link{

    display:block;

    padding:16px;

    margin-bottom:12px;

    border-radius:12px;

    background:#f8f8f8;

    color:#333;

    text-decoration:none;

    font-weight:600;

    transition:0.3s;
}

.category-link:hover{

    background:#ff1e1e;

    color:white;

    text-decoration:none;

    transform:translateX(5px);
}

/* STATS */

.stats-section{

    background:#ff1e1e;

    padding:40px 0;

    color:white;
}

.stat-box{

    text-align:center;
}

.stat-box h2{

    font-size:34px;

    font-weight:800;

    margin-bottom:5px;
}
.stat-box p{

    font-size:15px;

    margin:0;

    font-weight:500;
}
.stat-box{

transition:0.3s;
}

.stat-box:hover{

transform:translateY(-5px);

}
.mini-stat-box{

background:#ff1e1e;

color:white;

padding:12px 18px;

border-radius:12px;

margin-left:10px;

min-width:120px;

text-align:center;

transition:0.3s;
}

.mini-stat-box:hover{

transform:translateY(-3px);

}

.mini-stat-box h5{

font-size:20px;

font-weight:800;

margin:0;
}

.mini-stat-box span{

font-size:12px;

display:block;

margin-top:3px;
}

@media(max-width:768px){

.mini-stat-box{

margin-top:10px;

margin-left:0;

margin-right:10px;
}

}

/* NEWSLETTER */

.newsletter-box{

    background:#111;

    color:white;

    border-radius:25px;

    padding:70px;
}

/* FOOTER */

.footer-section{

    background:#000;

    color:white;

    padding:80px 0 40px;
}

.footer-link{

    color:#ddd;

    text-decoration:none;
}

.footer-link:hover{

    color:#ff1e1e;

    text-decoration:none;
}
@media (max-width:768px){

.navbar-nav{

    display:grid;

    grid-template-columns:
    repeat(2,1fr);

    width:100%;

    gap:5px;

}
@media(max-width:768px){

.dropdown-menu{

    position:absolute !important;

    z-index:99999 !important;

}

}

.navbar-nav .nav-item{

    text-align:center;

}

}

/* MOBILE */

@media(max-width:768px){

.hero-title{

    font-size:34px !important;

    text-align:center;
}

.hero-text{

    text-align:center;
}

.shop-btn{

    display:block;

    width:100%;

    text-align:center;
}

.slider-image{

    margin-top:40px;

    max-height:250px;
}

.section-title{

    font-size:30px !important;

    text-align:center;
}

.about-title{

    font-size:32px !important;

    text-align:center;
}

.about-text{

    text-align:center;
}

.product-card img{

    height:220px;
}

.category-sidebar{

    margin-top:30px;
}

.newsletter-box{

    padding:40px 20px;
}

}
/* EMERGENCY CTA */

.emergency-section{

background:
linear-gradient(
135deg,
#ff1e1e,
#b30000
);

padding:70px 0;

color:white;

position:relative;

overflow:hidden;
}

.emergency-section:before{

content:'';

position:absolute;

top:-50px;
right:-50px;

width:220px;
height:220px;

background:rgba(255,255,255,0.08);

border-radius:50%;
}

.emergency-section h2{

font-size:42px;

font-weight:900;

margin-bottom:20px;
}

.emergency-section p{

font-size:18px;

color:#f1f1f1;

line-height:1.8;

margin:0;
}

.emergency-btn,
.whatsapp-emergency-btn{

display:inline-block;

padding:16px 35px;

border-radius:50px;

font-weight:700;

text-decoration:none;

margin:10px 8px 0 0;

transition:0.3s;
}

.emergency-btn{

background:white;

color:#ff1e1e;
}

.whatsapp-emergency-btn{

background:#25D366;

color:white;
}

.emergency-btn:hover,
.whatsapp-emergency-btn:hover{

transform:translateY(-5px);

text-decoration:none;

color:white;
}

.emergency-btn:hover{

background:#111;
}

.whatsapp-emergency-btn:hover{

background:#128C7E;
}

@media(max-width:768px){

.emergency-section{

text-align:center;
}

.emergency-section h2{

font-size:30px;
}

.emergency-btn,
.whatsapp-emergency-btn{

width:100%;
}

}
/* EMERGENCY SIDEBAR */

.emergency-side-box{

background:
linear-gradient(
135deg,
#ff1e1e,
#b30000
);

padding:30px 25px;

border-radius:20px;

color:white;

text-align:center;

position:relative;

overflow:hidden;
}

.emergency-side-box:before{

content:'';

position:absolute;

top:-40px;
right:-40px;

width:140px;
height:140px;

background:rgba(255,255,255,0.08);

border-radius:50%;
}

.emergency-side-box h4{

font-size:28px;

font-weight:900;

margin-bottom:15px;
}

.emergency-side-box p{

font-size:15px;

line-height:1.7;

margin-bottom:25px;

color:#f1f1f1;
}

.emergency-call-btn,
.emergency-whatsapp-btn{

display:block;

width:100%;

padding:14px;

border-radius:50px;

font-weight:700;

text-decoration:none;

margin-bottom:12px;

transition:0.3s;
}

.emergency-call-btn{

background:white;

color:#ff1e1e;
}

.emergency-whatsapp-btn{

background:#25D366;

color:white;
}

.emergency-call-btn:hover,
.emergency-whatsapp-btn:hover{

transform:translateY(-4px);

text-decoration:none;
}

.emergency-call-btn:hover{

background:#111;

color:white;
}

.emergency-whatsapp-btn:hover{

background:#128C7E;

color:white;
}
/* CLIENT LOGOS */

.client-logo-section{

padding:70px 0;

background:#fff;
}

.logo-slider{

display:flex;

flex-wrap:wrap;

justify-content:center;

align-items:center;

gap:50px;
}

.logo-box{

width:180px;

text-align:center;

transition:0.3s;
}

.logo-box img{

width:100%;

height:80px;

object-fit:contain;

filter:grayscale(100%);

opacity:0.7;

transition:0.3s;
}

.logo-box:hover img{

filter:grayscale(0);

opacity:1;

transform:scale(1.08);
}

.logo-box h6{

margin-top:15px;

font-size:15px;

font-weight:700;

color:#111;
}

@media(max-width:768px){

.logo-slider{

gap:25px;
}

.logo-box{

width:130px;
}

.logo-box img{

height:60px;
}

}
/* PROJECT GALLERY */

.project-gallery-section{

padding:80px 0;

background:#f8f9fa;
}

.project-card{

position:relative;

overflow:hidden;

border-radius:18px;

cursor:pointer;
}

.project-image{

width:100%;

height:320px;

object-fit:cover;

transition:0.5s;
}

.project-overlay{

position:absolute;

bottom:0;
left:0;

width:100%;

padding:25px;

background:
linear-gradient(
transparent,
rgba(0,0,0,0.9)
);

color:white;

transition:0.3s;
}

.project-overlay h4{

font-size:24px;

font-weight:800;

margin-bottom:5px;
}

.project-overlay p{

margin:0;

font-size:15px;
}

.project-card:hover .project-image{

transform:scale(1.1);
}
/* PROJECT MODAL */

.project-close-btn{

position:absolute;

top:15px;
right:20px;

z-index:10;

background:white;

width:45px;
height:45px;

border-radius:50%;

border:none;

font-size:28px;

line-height:1;
}

.project-close-btn:focus{

outline:none;
}

.modal-content{

border-radius:20px;

overflow:hidden;
}
</style>


<!-- PREMIUM HERO SLIDER -->

<div id="mainSlider"
class="carousel slide"
data-ride="carousel">

<div class="carousel-inner">

<?php

$slider_query = mysqli_query($conn,

"SELECT * FROM sliders

WHERE status='1'

ORDER BY id DESC");

$count = 0;

while($slider =
mysqli_fetch_assoc($slider_query)){

?>

<div class="carousel-item <?php if($count == 0){ echo 'active'; } ?>">

<section class="hero-section"

style="background:

linear-gradient(

rgba(0,0,0,0.75),

rgba(0,0,0,0.75)

),

url('uploads/sliders/<?php echo $slider['image']; ?>');

background-size:cover;

background-position:center;">

<div class="container">

<div class="row align-items-center">

<div class="col-md-8">

<h1 class="hero-title">

<?php echo $slider['title']; ?>

</h1>

<p class="hero-text">

<?php echo $slider['subtitle']; ?>

</p>

<div class="mt-4">

<a href="<?php echo $slider['button_link']; ?>"
class="shop-btn">

<?php echo $slider['button_text']; ?>

</a>

<a href="contact.php"
class="shop-btn ml-3"

style="background:white;
color:#ff1e1e;">

Contact Us

</a>

</div>

</div>



</div>

</div>

</section>

</div>

<?php

$count++;

}

?>

</div>

<!-- CONTROLS -->

<a class="carousel-control-prev"
href="#mainSlider"
role="button"
data-slide="prev">

<span class="carousel-control-prev-icon"></span>

</a>

<a class="carousel-control-next"
href="#mainSlider"
role="button"
data-slide="next">

<span class="carousel-control-next-icon"></span>

</a>

</div>
<!-- FIRE SAFETY SERVICES -->

<!-- DYNAMIC FIRE SAFETY SERVICES -->

<section class="py-5 bg-white">

<div class="container">

<div class="d-flex
justify-content-between
align-items-center
flex-wrap mb-5">

<div>

<h2 class="section-title mb-2">

Fire Protection Services

</h2>

<p class="text-muted">

Professional fire safety solutions
for homes, offices and industries.

</p>

</div>

<!-- SMALL STATS -->

<div class="d-flex flex-wrap">

<?php

$stats_query = mysqli_query($conn,

"SELECT * FROM stats

WHERE status='1'

ORDER BY id DESC

LIMIT 2");

while($stat =
mysqli_fetch_assoc($stats_query)){

?>

<div class="mini-stat-box">

<h5>

<?php echo $stat['stat_number']; ?>

</h5>

<span>

<?php echo $stat['stat_title']; ?>

</span>

</div>

<?php } ?>

</div>

</div>

<div class="row">

<?php

$service_query = mysqli_query($conn,

"SELECT * FROM services

WHERE status='1'

ORDER BY id DESC

LIMIT 6");

while($service =
mysqli_fetch_assoc($service_query)){

?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="service-card h-100">

<!-- IMAGE -->

<img
src="uploads/services/<?php echo $service['service_image']; ?>"

style="width:100%;
height:160px;
object-fit:cover;
border-radius:15px;">
<!-- ICON -->

<div class="service-icon mt-4">

<i class="fa <?php echo $service['service_icon']; ?>"></i>

</div>

<!-- TITLE -->

<h4 class="mt-3">

<?php echo $service['service_name']; ?>

</h4>

<!-- DESCRIPTION -->

<p class="service-description mt-3">

<?php echo nl2br(

substr(
$service['service_description'],
0,
70
)

); ?>

...

</p>

<!-- BUTTON -->

<a href="shop.php?category=<?php echo $service['category_id']; ?>"
class="shop-btn mt-3">

Explore Service

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<!-- MAIN -->

<div class="container-fluid mt-5">

<div class="row">

<!-- LEFT -->

<div class="col-md-9">

<!-- ABOUT -->

<section class="about-section shadow-sm mb-5">

<div class="row align-items-center">

<div class="col-md-6 mb-4">

<img
src="uploads/settings/<?php echo $settings['about_image']; ?>"
class="about-image">

</div>

<div class="col-md-6">

<h2 class="about-title mb-4">

About Our Store

</h2>

<p class="about-text">

<?php echo nl2br($settings['about_text']); ?>

</p>

<a href="shop.php"
class="shop-btn mt-3">

Explore Products

</a>

</div>

</div>

</section>

<!-- FEATURED -->

<section class="mb-5">

<h2 class="section-title mb-5">

Featured Products

</h2>

<div class="row">

<?php

$query = mysqli_query($conn,

"SELECT * FROM products

ORDER BY RAND()

LIMIT 8");

while($row =
mysqli_fetch_assoc($query)){

?>
<div class="col-lg-3 col-md-4 col-6 mb-4">


<div class="card product-card shadow-sm">

<img
src="uploads/products/<?php echo $row['product_image']; ?>">

<div class="card-body text-center">

<h5>

<?php echo $row['product_name']; ?>

</h5>

<div class="mt-3">

<span class="price">

₦<?php echo number_format($row['price'],2); ?>

</span>

<?php if($row['old_price'] != ''){ ?>

<span class="old-price">

₦<?php echo number_format($row['old_price'],2); ?>

</span>

<?php } ?>

</div>
<button
class="btn btn-dark btn-block mb-2 quick-view-btn"

data-id="<?php echo $row['id']; ?>"

data-toggle="modal"

data-target="#quickViewModal">

Quick View

</button>
<a href="product.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-block mt-4">

View Product

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</section>

<!-- RECENT -->

<section class="mb-5">

<h2 class="section-title mb-5">

Recently Added

</h2>

<div class="row">

<?php

$recent_query = mysqli_query($conn,

"SELECT * FROM products

ORDER BY id DESC

LIMIT 4");

while($recent =
mysqli_fetch_assoc($recent_query)){

?>

<div class="col-lg-3 col-md-4 col-6 mb-4">

<div class="card product-card shadow-sm">

<img
src="uploads/products/<?php echo $recent['product_image']; ?>">

<div class="card-body text-center">

<h5>

<?php echo $recent['product_name']; ?>

</h5>

<div class="mt-3">

<span class="price">

₦<?php echo number_format($recent['price'],2); ?>

</span>

</div>

<a href="product.php?id=<?php echo $recent['id']; ?>"
class="btn btn-success btn-block mt-4">

View Product

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</section>

</div>

<!-- RIGHT SIDEBAR -->

<div class="col-md-3">

<div class="category-sidebar shadow-sm">

<h4 class="mb-4">

Shop By Categories

</h4>

<?php

$cat_query = mysqli_query($conn,

"SELECT * FROM categories");

while($cat =
mysqli_fetch_assoc($cat_query)){

?>

<a href="category.php?id=<?php echo $cat['id']; ?>"
class="category-link">

<?php echo $cat['category_name']; ?>

</a>

<?php } ?>

</div>
<!-- EMERGENCY SIDEBAR BOX -->

<div class="emergency-side-box shadow-sm mt-4">

<h4>

<?php echo $settings['emergency_title']; ?>

</h4>

<p>

<?php echo $settings['emergency_description']; ?>

</p>

<a href="tel:<?php echo $settings['site_phone']; ?>"
class="emergency-call-btn">

<i class="fa fa-phone"></i>

Call Now

</a>

<a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>"
target="_blank"

class="emergency-whatsapp-btn">

<i class="fab fa-whatsapp"></i>

WhatsApp

</a>

</div>
</div>

</div>

</div>

<!-- NEWSLETTER -->

<section class="mb-5">

<div class="container">

<div class="newsletter-box shadow-sm text-center">

<h2 class="section-title">

Subscribe To Newsletter

</h2>

<p class="mt-3 mb-4">

Get updates about new arrivals,
special discounts and offers.

</p>

<form method="POST"
action="subscribe.php">

<div class="row justify-content-center">

<div class="col-md-5">

<input type="email"
name="email"
class="form-control form-control-lg"
placeholder="Enter your email"
required>

</div>

<div class="col-md-2">

<button class="btn btn-success btn-lg btn-block">

Subscribe

</button>

</div>

</div>

</form>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="footer-section">

<div class="container">

<div class="row">

<div class="col-md-4">

<h4>

DynamicStore

</h4>

<p class="mt-4">

Premium ecommerce website
for quality products and accessories.

</p>

</div>

<div class="col-md-4">

<h5>

Quick Links

</h5>

<ul class="list-unstyled mt-4">

<li><a href="index.php" class="footer-link">Home</a></li>

<li><a href="shop.php" class="footer-link">Shop</a></li>

<li><a href="cart.php" class="footer-link">Cart</a></li>

<li><a href="contact.php" class="footer-link">Contact</a></li>

</ul>

</div>

<div class="col-md-4">

<h5>

Contact Us

</h5>

<p class="mt-4">

<?php echo $settings['site_address']; ?>

</p>

<p>

<?php echo $settings['site_email']; ?>

</p>

<p>

<?php echo $settings['site_phone']; ?>

</p>

</div>

</div>

<hr style="background:white;">

<div class="text-center">

© <?php echo date('Y'); ?>

Dioka Prince O.
All Rights Reserved.

</div>

</div>

</footer>
<!-- QUICK VIEW MODAL -->

<div class="modal fade"
id="quickViewModal"
tabindex="-1">

<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content">

<div class="modal-body p-0">

<div id="quickViewContent">

<div class="text-center p-5">

Loading...

</div>

</div>

</div>

</div>

</div>

</div>
<script>

$(document).ready(function(){

$('.quick-view-btn').click(function(){

var product_id =
$(this).data('id');

$.ajax({

url:'quick_view.php',

method:'POST',

data:{
product_id:product_id
},

success:function(data){

$('#quickViewContent')
.html(data);

}

});

});

});

</script>
<!-- CLIENT LOGOS -->

<section class="client-logo-section">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">

Trusted By Organizations

</h2>

<p class="text-muted">

Companies and institutions
that trust our fire safety solutions.

</p>

</div>

<div class="logo-slider">

<?php

$logo_query = mysqli_query($conn,

"SELECT * FROM client_logos
ORDER BY id DESC");

while($logo =
mysqli_fetch_assoc($logo_query)){

?>

<div class="logo-box">

<img
src="uploads/client_logos/<?php echo $logo['logo']; ?>">

</div>

<?php } ?>

</div>

</div>

</section>
<!-- PROJECT GALLERY -->

<section class="project-gallery-section">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">

Completed Installations

</h2>

<p class="text-muted">

Some of our recent fire safety projects and installations.

</p>

</div>

<div class="row">

<?php

$project_query = mysqli_query($conn,

"SELECT * FROM projects

ORDER BY id DESC

LIMIT 6");

while($project =
mysqli_fetch_assoc($project_query)){

?>

<div class="col-md-4 mb-4">

<!-- PROJECT CARD -->

<div class="project-card"

data-toggle="modal"

data-target="#projectModal<?php echo $project['id']; ?>">

<img
src="uploads/projects/<?php echo $project['project_image']; ?>"

class="project-image">

<div class="project-overlay">

<h4>

<?php echo $project['project_title']; ?>

</h4>

<p>

<?php echo $project['project_category']; ?>

</p>

</div>

</div>

</div>

<!-- PROJECT MODAL -->

<div class="modal fade"
id="projectModal<?php echo $project['id']; ?>"

tabindex="-1">

<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content border-0">

<div class="modal-body p-0 position-relative">

<button type="button"
class="close project-close-btn"

data-dismiss="modal">

&times;

</button>

<img
src="uploads/projects/<?php echo $project['project_image']; ?>"

style="width:100%;
max-height:650px;
object-fit:cover;">

<div class="p-4">

<h3>

<?php echo $project['project_title']; ?>

</h3>

<h6 class="text-danger">

<?php echo $project['project_category']; ?>

</h6>

<p class="mt-3">

<?php echo nl2br(
$project['project_description']
); ?>

</p>

</div>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</section>
<?php include 'includes/footer.php'; ?>
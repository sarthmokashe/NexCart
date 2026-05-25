<?php
include 'config.php';

$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NextCart</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#f3f3f3;
    color:#111;
    overflow-x:hidden;
}

/* NAVBAR */

nav{
    width:100%;
    background:#131921;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:18px 7%;

    position:sticky;
    top:0;
    z-index:1000;

    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.logo{
    font-size:34px;
    font-weight:700;
    color:#ff9900;
}

nav ul{
    display:flex;
    list-style:none;
    gap:30px;
}

nav ul li a{
    text-decoration:none;
    color:white;
    font-weight:500;
    transition:0.3s;
}

nav ul li a:hover{
    color:#ff9900;
}

/* LOGOUT BUTTON */

.logout-btn{

    background:#ff4d6d;

    padding:10px 18px;

    border-radius:10px;

    transition:0.3s;
}

.logout-btn:hover{

    background:#ff3157;

    color:white !important;
}

/* HERO */

.hero{
    width:100%;
    min-height:65vh;

    background:
    linear-gradient(
        rgba(0,0,0,0.45),
        rgba(0,0,0,0.45)
    ),

    url('https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1600&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;

    text-align:center;

    padding:50px 20px;

    color:white;
}

.hero h1{
    font-size:78px;
    margin-bottom:20px;
    font-weight:700;
}

.hero p{
    max-width:750px;
    line-height:1.8;
    font-size:20px;
    margin-bottom:35px;
    color:#f3f3f3;
}

.hero-btn{
    padding:16px 34px;

    background:#ff9900;

    color:white;

    text-decoration:none;

    border-radius:10px;

    font-weight:600;

    transition:0.3s;
}

.hero-btn:hover{
    background:#e68a00;
    transform:translateY(-4px);
}

/* SECTION TITLE */

.section-title{
    text-align:center;
    padding:70px 20px 40px;
}

.section-title h2{
    font-size:52px;
    margin-bottom:10px;
}

.section-title p{
    color:#666;
    font-size:18px;
}

/* PRODUCTS */

.products{
    width:92%;
    margin:auto;

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:30px;

    padding-bottom:100px;
}

/* PRODUCT CARD */

.card{
    background:white;

    border-radius:18px;

    overflow:hidden;

    transition:0.4s;

    position:relative;

    box-shadow:
    0 8px 20px rgba(0,0,0,0.08);
}

.card:hover{
    transform:translateY(-8px);

    box-shadow:
    0 20px 40px rgba(0,0,0,0.15);
}

.card img{
    width:100%;
    height:280px;
    object-fit:cover;
}

.card-content{
    padding:22px;
}

.category{
    display:inline-block;

    padding:7px 14px;

    background:#fff3e0;

    color:#ff9900;

    border-radius:40px;

    font-size:13px;

    font-weight:600;

    margin-bottom:16px;
}

.card h3{
    font-size:28px;
    margin-bottom:12px;
}

.desc{
    color:#666;
    line-height:1.7;
    font-size:15px;
    margin-bottom:22px;
}

.bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.price{
    font-size:30px;
    font-weight:700;
    color:#131921;
}

.card-btn{
    padding:12px 22px;

    background:#ff9900;

    color:white;

    border-radius:10px;

    text-decoration:none;

    font-weight:600;

    transition:0.3s;
}

.card-btn:hover{
    background:#e68a00;
}

/* FOOTER */

footer{
    background:#131921;
    color:#ccc;

    text-align:center;

    padding:40px;
}

/* MOBILE */

@media(max-width:768px){

    .hero h1{
        font-size:50px;
    }

    .hero p{
        font-size:16px;
    }

    nav{
        flex-direction:column;
        gap:20px;
    }

    nav ul{
        gap:18px;
    }

}

</style>

</head>
<body>

<div class="bg1"></div>
<div class="bg2"></div>

<nav>

<div class="logo">
NextCart
</div>

<ul>
<li><a href="#">Home</a></li>
<li><a href="categories.php">Categories</a></li>
<li><a href="cart.php">Cart</a></li>
<li>
<a href="logout.php" class="logout-btn">
Logout
</a>
</li>
</ul>

</nav>

<section class="hero">

<div class="hero-badge">
🚀 Next Generation Ecommerce Experience
</div>

<h1>
Future Of <span>Shopping</span>
</h1>

<p>
Luxury ecommerce UI with futuristic aesthetics,
glassmorphism effects and premium shopping experience.
</p>

<div class="hero-buttons">

<a href="#products" class="btn btn-primary">
Explore Products
</a>

<a href="categories.php" class="btn btn-secondary">
Browse Categories
</a>

</div>

</section>

<section id="products">

<div class="section-title">
<h2>Trending Products</h2>
<p>Curated premium collection for modern lifestyle.</p>
</div>

<div class="products">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card">

<img src="<?php echo $row['product_image']; ?>">

<div class="card-content">

<div class="category">
<?php echo $row['category']; ?>
</div>

<h3>
<?php echo $row['product_name']; ?>
</h3>

<p class="desc">
<?php echo $row['product_description']; ?>
</p>

<div class="bottom">

<div class="price">
₹<?php echo $row['product_price']; ?>
</div>

<a class="card-btn"
href="add_to_cart.php?id=<?php echo $row['id']; ?>">
Add To Cart
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</section>

<footer>
© 2026 NextCart • Premium Ecommerce Experience
</footer>

</body>
</html>
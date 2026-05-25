<?php

session_start();
include 'config.php';

$query = mysqli_query($conn, "SELECT * FROM products");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Categories | NexCart</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#131921;
    color:white;
}

/* NAVBAR */

nav{
    width:100%;
    padding:22px 7%;
    background:#0F1111;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:38px;
    font-weight:800;
    color:#ff9900;
}

nav ul{
    display:flex;
    list-style:none;
    gap:30px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    transition:0.3s;
}

nav ul li a:hover{
    color:#ff9900;
}

/* HERO */

.hero{
    text-align:center;
    padding:70px 20px;
}

.hero h1{
    font-size:70px;
    margin-bottom:10px;
}

.hero p{
    color:#b8b8b8;
}

/* PRODUCTS */

.container{
    width:92%;
    margin:auto;
    padding-bottom:80px;
}

.product-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:25px;
    overflow:hidden;
    transition:0.4s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

.card img{
    width:100%;
    height:260px;
    object-fit:cover;
    background:white;
}

.content{
    padding:25px;
}

.content h2{
    font-size:28px;
    margin-bottom:10px;
}

.price{
    color:#ff9900;
    font-size:24px;
    font-weight:700;
    margin-bottom:10px;
}

.category{
    color:#c7c7c7;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:14px 24px;
    background:#ff9900;
    color:black;
    text-decoration:none;
    border-radius:12px;
    font-weight:700;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-3px);
}

/* MOBILE */

@media(max-width:700px){

    .hero h1{
        font-size:45px;
    }

    nav{
        flex-direction:column;
        gap:20px;
    }
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav>

<div class="logo">
NexCart
</div>

<ul>

<li><a href="index.php">Home</a></li>
<li><a href="categories.php">Categories</a></li>
<li><a href="cart.php">Cart</a></li>

</ul>

</nav>

<!-- HERO -->

<div class="hero">

<h1>Categories</h1>

<p>
Explore premium collections from NexCart
</p>

</div>

<!-- PRODUCTS -->

<div class="container">

<div class="product-grid">

<?php

while($product = mysqli_fetch_assoc($query)){

?>

<div class="card">

<img src="<?php echo $product['product_image']; ?>">

<div class="content">

<h2>
<?php echo $product['product_name']; ?>
</h2>

<div class="price">
₹<?php echo $product['product_price']; ?>
</div>

<div class="category">
<?php echo $product['category']; ?>
</div>

<a
href="add_to_cart.php?id=<?php echo $product['id']; ?>"
class="btn">

Add To Cart

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>
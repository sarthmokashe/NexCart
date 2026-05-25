<?php
session_start();
include 'config.php';

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NextCart Cart</title>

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

    overflow-x:hidden;
}

/* BACKGROUND */

.bg-blur{

    position:fixed;

    width:500px;
    height:500px;

    border-radius:50%;

    background:rgba(255,153,0,0.12);

    filter:blur(120px);

    z-index:-1;
}

.bg1{
    top:-120px;
    left:-120px;
}

.bg2{
    bottom:-150px;
    right:-150px;
}

/* NAVBAR */

nav{

    width:100%;

    background:#0F1111;

    padding:24px 7%;

    display:flex;

    justify-content:space-between;

    align-items:center;

    position:sticky;
    top:0;

    z-index:1000;

    border-bottom:1px solid rgba(255,255,255,0.06);
}

.logo{

    font-size:42px;

    font-weight:800;

    color:#ff9900;
}

nav ul{

    display:flex;

    list-style:none;

    gap:40px;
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

/* HERO */

.hero{

    padding:90px 20px 60px;

    text-align:center;
}

.hero h1{

    font-size:82px;

    font-weight:800;

    margin-bottom:20px;
}

.hero p{

    font-size:20px;

    color:#c7c7c7;
}

/* CONTAINER */

.container{

    width:92%;

    margin:auto;

    padding-bottom:100px;
}

/* CART GRID */

.cart-grid{

    display:grid;

    gap:35px;
}

/* CARD */

.cart-card{

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border-radius:30px;

    padding:28px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    transition:0.4s;
}

.cart-card:hover{

    transform:translateY(-6px);

    box-shadow:
    0 20px 40px rgba(0,0,0,0.45);
}

/* LEFT */

.left{

    display:flex;

    align-items:center;

    gap:30px;
}

/* IMAGE */

.left img{

    width:180px;
    height:180px;

    object-fit:cover;

    border-radius:24px;

    background:white;
}

/* INFO */

.info h2{

    font-size:34px;

    margin-bottom:12px;
}

.price{

    color:#ff9900;

    font-size:30px;

    font-weight:700;

    margin-bottom:10px;
}

.category{

    color:#c7c7c7;

    margin-bottom:10px;
}

.quantity{

    color:#8f8f8f;
}

/* RIGHT */

.right{

    text-align:right;
}

.right h2{

    font-size:42px;

    margin-bottom:24px;
}

/* BUTTON */

.remove-btn{

    padding:15px 28px;

    background:#ff4d6d;

    color:white;

    text-decoration:none;

    border-radius:14px;

    font-weight:600;

    transition:0.3s;
}

.remove-btn:hover{

    background:#ff3157;

    transform:translateY(-2px);
}

/* SUMMARY */

.summary{

    margin-top:60px;

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border-radius:35px;

    padding:60px;

    text-align:center;
}

.summary h1{

    font-size:60px;

    margin-bottom:30px;
}

/* CHECKOUT */

.checkout-btn{

    display:inline-block;

    padding:18px 42px;

    background:#ff9900;

    color:black;

    text-decoration:none;

    font-weight:700;

    border-radius:16px;

    transition:0.3s;
}

.checkout-btn:hover{

    transform:translateY(-5px);

    box-shadow:
    0 15px 35px rgba(255,153,0,0.4);
}

/* EMPTY */

.empty{

    text-align:center;

    padding:120px 20px;
}

.empty h1{

    font-size:70px;

    margin-bottom:20px;
}

.empty p{

    color:#b8b8b8;
}

/* MOBILE */

@media(max-width:900px){

    .hero h1{
        font-size:55px;
    }

    .cart-card{

        flex-direction:column;

        text-align:center;

        gap:35px;
    }

    .left{

        flex-direction:column;
    }

    .right{
        text-align:center;
    }

    .summary h1{
        font-size:42px;
    }
}

</style>

</head>

<body>

<!-- BACKGROUND -->

<div class="bg-blur bg1"></div>
<div class="bg-blur bg2"></div>

<!-- NAVBAR -->

<nav>

<div class="logo">
NextCart
</div>

<ul>

<li><a href="index.php">Home</a></li>

<li><a href="categories.php">Categories</a></li>

<li><a href="cart.php">Cart</a></li>

</ul>

</nav>

<!-- HERO -->

<div class="hero">

<h1>Your Cart</h1>

<p>
Review your premium shopping collection.
</p>

</div>

<!-- CONTAINER -->

<div class="container">

<?php if(count($_SESSION['cart']) > 0){ ?>

<div class="cart-grid">

<?php

foreach($_SESSION['cart'] as $id){

$query = mysqli_query(
$conn,
"SELECT * FROM products WHERE id='$id'"
);

$product = mysqli_fetch_assoc($query);

if(!$product){
    continue;
}

$total += $product['product_price'];

?>

<!-- CARD -->

<div class="cart-card">

<div class="left">

<img src="<?php echo $product['product_image']; ?>">

<div class="info">

<h2>
<?php echo $product['product_name']; ?>
</h2>

<div class="price">
₹<?php echo $product['product_price']; ?>
</div>

<div class="category">
<?php echo $product['category']; ?>
</div>

<div class="quantity">
Quantity : 1
</div>

</div>

</div>

<div class="right">

<h2>
₹<?php echo $product['product_price']; ?>
</h2>

<a
class="remove-btn"
href="remove_cart.php?id=<?php echo $product['id']; ?>"
>
Remove
</a>

</div>

</div>

<?php } ?>

</div>

<!-- SUMMARY -->

<div class="summary">

<h1>
Grand Total : ₹<?php echo $total; ?>
</h1>

<a href="checkout.php" class="checkout-btn">
Proceed To Checkout
</a>

</div>

<?php } else { ?>

<div class="empty">

<h1>Your Cart Is Empty</h1>

<p>
Add premium products from homepage.
</p>

</div>

<?php } ?>

</div>

</body>
</html>

<?php
include 'config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$product_query = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");

if(mysqli_num_rows($product_query) == 0){
    die("Product not found");
}

$product = mysqli_fetch_assoc($product_query);

if(isset($_POST['add_to_cart'])){

    $product_id = $product['id'];
    $product_name = $product['product_name'];
    $product_price = $product['product_price'];
    $product_image = $product['product_image'];
    $quantity = 1;

    $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE product_name='$product_name'");

    if(mysqli_num_rows($check_cart) > 0){

        mysqli_query($conn, "UPDATE cart 
        SET quantity = quantity + 1 
        WHERE product_name='$product_name'");

    } else {

        mysqli_query($conn, "INSERT INTO cart(product_name, product_price, product_image, quantity)
        VALUES('$product_name','$product_price','$product_image','$quantity')");
    }

    header('location:cart.php');
}

$related_products = mysqli_query($conn, "
SELECT * FROM products 
WHERE category='{$product['category']}' 
AND id != {$product['id']}
LIMIT 4
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $product['product_name']; ?> | NextCart</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    text-decoration:none;
    list-style:none;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f6f9;
    color:#111827;
}

/* NAVBAR */

.navbar{
    width:100%;
    padding:22px 8%;
    background:#0f172a;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
}

.logo{
    font-size:2rem;
    font-weight:800;
    color:#f59e0b;
}

.nav-links{
    display:flex;
    gap:35px;
}

.nav-links a{
    color:white;
    font-weight:500;
    transition:.3s;
}

.nav-links a:hover{
    color:#f59e0b;
}

/* PRODUCT SECTION */

.product-section{
    width:100%;
    padding:70px 8%;
}

.product-container{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:center;
}

/* IMAGE */

.product-image{
    background:white;
    border-radius:25px;
    overflow:hidden;
    padding:40px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.product-image img{
    width:100%;
    height:500px;
    object-fit:cover;
    border-radius:20px;
}

/* DETAILS */

.product-details{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.category-tag{
    display:inline-block;
    width:max-content;
    background:#f59e0b;
    color:white;
    padding:8px 18px;
    border-radius:50px;
    font-size:.9rem;
    font-weight:600;
}

.product-title{
    font-size:4rem;
    line-height:1.1;
    font-weight:800;
}

.price{
    font-size:2.7rem;
    color:#f59e0b;
    font-weight:700;
}

.description{
    font-size:1rem;
    color:#6b7280;
    line-height:1.8;
}

.stock{
    font-size:1rem;
    font-weight:600;
}

.stock span{
    color:green;
}

/* BUTTONS */

.buttons{
    display:flex;
    gap:20px;
    margin-top:10px;
}

.cart-btn{
    padding:16px 40px;
    border:none;
    background:#0f172a;
    color:white;
    font-size:1rem;
    font-weight:600;
    border-radius:12px;
    cursor:pointer;
    transition:.3s;
}

.cart-btn:hover{
    background:#f59e0b;
    transform:translateY(-3px);
}

.back-btn{
    padding:16px 40px;
    border:2px solid #0f172a;
    color:#0f172a;
    font-size:1rem;
    font-weight:600;
    border-radius:12px;
    transition:.3s;
}

.back-btn:hover{
    background:#0f172a;
    color:white;
}

/* FEATURES */

.features{
    margin-top:35px;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.feature-box{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.feature-box h4{
    margin-bottom:10px;
    font-size:1rem;
}

.feature-box p{
    font-size:.9rem;
    color:#6b7280;
}

/* RELATED */

.related-section{
    padding:20px 8% 80px;
}

.related-title{
    font-size:2.5rem;
    margin-bottom:40px;
    font-weight:800;
}

.related-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.related-card{
    background:white;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    transition:.4s;
}

.related-card:hover{
    transform:translateY(-10px);
}

.related-card img{
    width:100%;
    height:260px;
    object-fit:cover;
}

.related-content{
    padding:22px;
}

.related-content h3{
    font-size:1.2rem;
    margin-bottom:10px;
}

.related-content p{
    color:#f59e0b;
    font-size:1.3rem;
    font-weight:700;
    margin-bottom:20px;
}

.view-btn{
    display:inline-block;
    padding:12px 22px;
    background:#0f172a;
    color:white;
    border-radius:10px;
    transition:.3s;
}

.view-btn:hover{
    background:#f59e0b;
}

/* MOBILE */

@media(max-width:950px){

    .product-container{
        grid-template-columns:1fr;
    }

    .product-title{
        font-size:2.8rem;
    }

    .features{
        grid-template-columns:1fr;
    }

}

@media(max-width:600px){

    .navbar{
        padding:18px 5%;
    }

    .nav-links{
        gap:18px;
    }

    .product-section{
        padding:50px 5%;
    }

    .related-section{
        padding:20px 5% 60px;
    }

    .product-title{
        font-size:2.2rem;
    }

    .buttons{
        flex-direction:column;
    }

}

</style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <a href="index.php" class="logo">NextCart</a>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="categories.php">Categories</a>
        <a href="cart.php">Cart</a>
    </div>

</nav>

<!-- PRODUCT -->

<section class="product-section">

    <div class="product-container">

        <!-- IMAGE -->

        <div class="product-image">
            <img src="<?php echo $product['product_image']; ?>" alt="">
        </div>

        <!-- DETAILS -->

        <div class="product-details">

            <div class="category-tag">
                <?php echo $product['category']; ?>
            </div>

            <h1 class="product-title">
                <?php echo $product['product_name']; ?>
            </h1>

            <div class="price">
                ₹<?php echo $product['product_price']; ?>
            </div>

            <p class="description">
                <?php echo $product['product_description']; ?>
            </p>

            <div class="stock">
                Availability :
                <span>
                    <?php echo $product['stock']; ?> In Stock
                </span>
            </div>

            <div class="buttons">

                <form method="POST">

                    <button type="submit" name="add_to_cart" class="cart-btn">
                        Add To Cart
                    </button>

                </form>

                <a href="index.php" class="back-btn">
                    Continue Shopping
                </a>

            </div>

            <!-- FEATURES -->

            <div class="features">

                <div class="feature-box">
                    <h4>🚚 Fast Delivery</h4>
                    <p>Premium shipping experience with secure packaging.</p>
                </div>

                <div class="feature-box">
                    <h4>🔒 Secure Payment</h4>
                    <p>100% safe and encrypted checkout process.</p>
                </div>

                <div class="feature-box">
                    <h4>⭐ Premium Quality</h4>
                    <p>Curated high-quality products for modern lifestyle.</p>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- RELATED PRODUCTS -->

<section class="related-section">

    <h2 class="related-title">Related Products</h2>

    <div class="related-grid">

        <?php while($related = mysqli_fetch_assoc($related_products)){ ?>

        <div class="related-card">

            <img src="<?php echo $related['product_image']; ?>">

            <div class="related-content">

                <h3>
                    <?php echo $related['product_name']; ?>
                </h3>

                <p>
                    ₹<?php echo $related['product_price']; ?>
                </p>

                <a href="product.php?id=<?php echo $related['id']; ?>" class="view-btn">
                    View Product
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</section>

</body>
</html>
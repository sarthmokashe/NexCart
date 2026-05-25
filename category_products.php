<?php

session_start();

include 'includes/db.php';

if(!isset($_GET['category']))
{
    header("Location: categories.php");
    exit();
}

$category = $_GET['category'];

$query = "SELECT * FROM products WHERE category='$category'";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>

<?php echo $category; ?>

</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

body{

    background:#070b1d;
    color:white;
    font-family:'Poppins',sans-serif;
    padding:50px;

}

.title{

    text-align:center;
    font-size:60px;
    margin-bottom:60px;

}

.grid{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;

}

.card{

    background:rgba(255,255,255,0.06);

    border-radius:25px;

    overflow:hidden;

}

.card img{

    width:100%;
    height:250px;

    object-fit:cover;

}

.content{

    padding:25px;

}

.price{

    color:#00e5ff;

    font-size:30px;

    font-weight:700;

    margin-top:15px;

}

</style>

</head>

<body>

<h1 class="title">

    <?php echo $category; ?>

</h1>

<div class="grid">

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<div class="card">

    <img src="<?php echo $row['product_image']; ?>">

    <div class="content">

        <h2>

            <?php echo $row['product_name']; ?>

        </h2>

        <div class="price">

            ₹<?php echo $row['product_price']; ?>

        </div>

    </div>

</div>

<?php

}

?>

</div>

</body>
</html>
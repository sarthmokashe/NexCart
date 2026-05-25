<?php

session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_GET['id'])){

    $product_id = (int)$_GET['id'];

    // ADD PRODUCT TO CART

    $_SESSION['cart'][] = $product_id;
}

header("Location: cart.php");
exit();

?>
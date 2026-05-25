<?php

if(session_status() === PHP_SESSION_NONE)
{
    session_start();
}

function getProducts($conn)
{
    $query = "SELECT * FROM products ORDER BY id DESC";

    return mysqli_query($conn, $query);
}

function getProduct($conn, $id)
{
    $id = intval($id);

    $query = "SELECT * FROM products WHERE id = $id";

    $result = mysqli_query($conn, $query);

    return mysqli_fetch_assoc($result);
}

function addToCart($product)
{
    if(!isset($_SESSION['cart']))
    {
        $_SESSION['cart'] = [];
    }

    $id = $product['id'];

    if(isset($_SESSION['cart'][$id]))
    {
        $_SESSION['cart'][$id]['quantity'] += 1;
    }
    else
    {
        $_SESSION['cart'][$id] = [
            'id' => $product['id'],
            'name' => $product['product_name'],
            'price' => $product['product_price'],
            'image' => $product['product_image'],
            'quantity' => 1
        ];
    }
}

function removeCartItem($id)
{
    if(isset($_SESSION['cart'][$id]))
    {
        unset($_SESSION['cart'][$id]);
    }
}

function updateQuantity($id, $quantity)
{
    if(isset($_SESSION['cart'][$id]))
    {
        $_SESSION['cart'][$id]['quantity'] = $quantity;

        if($_SESSION['cart'][$id]['quantity'] <= 0)
        {
            unset($_SESSION['cart'][$id]);
        }
    }
}

function getCartTotal()
{
    $total = 0;

    if(isset($_SESSION['cart']))
    {
        foreach($_SESSION['cart'] as $item)
        {
            $total += $item['price'] * $item['quantity'];
        }
    }

    return $total;
}

?>
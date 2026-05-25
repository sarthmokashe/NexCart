<?php
include '../includes/db.php';

$message = "";

if(isset($_POST['add_product']))
{
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];
    $stock = $_POST['stock'];

    $image_name = $_FILES['product_image']['name'];
    $image_tmp = $_FILES['product_image']['tmp_name'];

    move_uploaded_file($image_tmp, "../uploads/".$image_name);

    $insert = "INSERT INTO products 
    (product_name, product_price, product_image, product_description, stock)
    
    VALUES
    ('$product_name','$product_price','$image_name','$product_description','$stock')";

    if(mysqli_query($conn, $insert))
    {
        $message = "Product Added Successfully!";
    }
    else
    {
        $message = "Failed to Add Product";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>

<div class="form-container">

    <form method="POST" enctype="multipart/form-data">

        <h2>Add Product</h2>

        <?php
        if($message != "")
        {
            echo "<p>$message</p>";
        }
        ?>

        <input type="text" name="product_name" placeholder="Product Name" required>

        <input type="number" name="product_price" placeholder="Product Price" required>

        <textarea name="product_description" placeholder="Description"></textarea>

        <input type="number" name="stock" placeholder="Stock" required>

        <input type="file" name="product_image" required>

        <button type="submit" name="add_product">
            Add Product
        </button>

    </form>

</div>

</body>
</html>
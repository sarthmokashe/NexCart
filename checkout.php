<?php

session_start();
include 'config.php';

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0)
{
    header("Location: cart.php");
    exit();
}

$total = 0;

/*
CALCULATE TOTAL
*/

foreach($_SESSION['cart'] as $id)
{
    $query = mysqli_query(
        $conn,
        "SELECT * FROM products WHERE id='$id'"
    );

    $product = mysqli_fetch_assoc($query);

    if($product)
    {
        $total += $product['product_price'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NexCart Checkout</title>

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

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:40px;

    overflow:hidden;
}

/* BACKGROUND */

.bg{

    position:fixed;

    width:500px;
    height:500px;

    border-radius:50%;

    background:rgba(255,153,0,0.10);

    filter:blur(120px);

    z-index:-1;
}

.bg1{
    top:-150px;
    left:-150px;
}

.bg2{
    bottom:-150px;
    right:-150px;
}

/* BOX */

.checkout-box{

    width:100%;
    max-width:750px;

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:35px;

    padding:45px;

    backdrop-filter:blur(18px);

    box-shadow:0 20px 60px rgba(0,0,0,0.5);

}

.checkout-box h1{

    text-align:center;

    margin-bottom:40px;

    font-size:55px;

    font-weight:800;
}

/* INPUT */

.input-box{

    margin-bottom:22px;
}

.input-box input,
.input-box textarea{

    width:100%;

    padding:18px;

    border:none;
    outline:none;

    border-radius:16px;

    background:rgba(255,255,255,0.08);

    color:white;

    font-size:16px;

    border:1px solid transparent;

    transition:0.3s;
}

.input-box input:focus,
.input-box textarea:focus{

    border:1px solid #ff9900;

    box-shadow:0 0 20px rgba(255,153,0,0.25);
}

.input-box textarea{

    resize:none;
    height:130px;
}

/* TOTAL */

.total{

    text-align:center;

    margin:35px 0;

    font-size:38px;

    font-weight:800;

    color:#ff9900;
}

/* BUTTON */

.checkout-btn{

    width:100%;

    padding:18px;

    border:none;

    border-radius:16px;

    background:#ff9900;

    color:black;

    font-size:18px;
    font-weight:700;

    cursor:pointer;

    transition:0.3s;
}

.checkout-btn:hover{

    transform:translateY(-4px);

    box-shadow:0 15px 35px rgba(255,153,0,0.3);
}

@media(max-width:700px){

    .checkout-box{

        padding:30px 20px;
    }

    .checkout-box h1{

        font-size:40px;
    }

    .total{

        font-size:28px;
    }
}

</style>

</head>

<body>

<div class="bg bg1"></div>
<div class="bg bg2"></div>

<div class="checkout-box">

<h1>Secure Checkout</h1>

<form id="payment-form">

<div class="input-box">

<input
type="text"
id="name"
placeholder="Full Name"
required>

</div>

<div class="input-box">

<input
type="email"
id="email"
placeholder="Email Address"
required>

</div>

<div class="input-box">

<input
type="text"
id="phone"
placeholder="Phone Number"
required>

</div>

<div class="input-box">

<textarea
id="address"
placeholder="Shipping Address"
required></textarea>

</div>

<div class="total">

Total : ₹<?php echo $total; ?>

</div>

<button
type="button"
id="rzp-button1"
class="checkout-btn">

Pay Securely

</button>

</form>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>

var options = {

    "key": "rzp_test_StfPj7gc2Yz9yT",

    "amount": "<?php echo $total * 100; ?>",

    "currency": "INR",

    "name": "NexCart",

    "description": "Premium Shopping Checkout",

    "handler": function (response){

        alert("Payment Successful!");

        window.location.href =
        "success.php?payment_id=" +
        response.razorpay_payment_id;

    },

    "theme": {

        "color": "#ff9900"

    }

};

var rzp1 = new Razorpay(options);

document.getElementById('rzp-button1').onclick = function(e){

    var name =
    document.getElementById("name").value;

    var email =
    document.getElementById("email").value;

    var phone =
    document.getElementById("phone").value;

    var address =
    document.getElementById("address").value;

    if(
        name == "" ||
        email == "" ||
        phone == "" ||
        address == ""
    )
    {
        alert("Please Fill All Details");
        return;
    }

    rzp1.open();

    e.preventDefault();
}

</script>

</body>
</html>
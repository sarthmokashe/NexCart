<?php

session_start();

$payment_id = "";

if(isset($_GET['payment_id']))
{
    $payment_id = $_GET['payment_id'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Payment Success | NexCart</title>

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

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    overflow:hidden;

    color:white;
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

/* SUCCESS BOX */

.success-box{

    width:100%;
    max-width:700px;

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:35px;

    padding:60px 40px;

    text-align:center;

    backdrop-filter:blur(18px);

    box-shadow:
    0 20px 60px rgba(0,0,0,0.45);
}

/* ICON */

.icon{

    width:120px;
    height:120px;

    background:#ff9900;

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    margin:auto;

    font-size:60px;

    color:black;

    font-weight:800;

    margin-bottom:30px;

    box-shadow:
    0 15px 35px rgba(255,153,0,0.35);
}

/* TITLE */

.success-box h1{

    font-size:60px;

    margin-bottom:15px;

    font-weight:800;
}

/* TEXT */

.success-box p{

    color:#c7c7c7;

    font-size:18px;

    margin-bottom:15px;

    line-height:1.7;
}

/* PAYMENT ID */

.payment-id{

    margin-top:20px;

    color:#ff9900;

    font-size:18px;

    font-weight:600;
}

/* BUTTON */

.home-btn{

    display:inline-block;

    margin-top:35px;

    padding:18px 40px;

    background:#ff9900;

    color:black;

    text-decoration:none;

    border-radius:18px;

    font-weight:700;

    transition:0.3s;
}

.home-btn:hover{

    transform:translateY(-4px);

    box-shadow:
    0 15px 35px rgba(255,153,0,0.35);
}

/* MOBILE */

@media(max-width:700px){

    .success-box{

        width:92%;

        padding:40px 25px;
    }

    .success-box h1{

        font-size:42px;
    }

    .icon{

        width:90px;
        height:90px;

        font-size:45px;
    }
}

</style>

</head>

<body>

<!-- BACKGROUND -->

<div class="bg bg1"></div>
<div class="bg bg2"></div>

<!-- SUCCESS -->

<div class="success-box">

<div class="icon">

✓

</div>

<h1>Payment Successful</h1>

<p>

Thank you for shopping with NexCart.

Your premium order has been placed successfully.

</p>

<p>

Your products will be delivered soon.

</p>

<?php

if($payment_id != "")
{
    echo "
    <div class='payment-id'>
    Payment ID : $payment_id
    </div>
    ";
}

?>

<a href="index.php" class="home-btn">

Continue Shopping

</a>

</div>

</body>
</html>
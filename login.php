<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

$message = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    // CHECK USER

    $select_users = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($select_users) > 0){

        $row = mysqli_fetch_assoc($select_users);

        // VERIFY HASHED PASSWORD

        if(password_verify($password, $row['password'])){

            $_SESSION['user_id'] = $row['id'];

            // FIXED COLUMN NAME
            $_SESSION['user_name'] = $row['username'];

            header("Location: index.php");
            exit();

        }else{

            $message = "Invalid Email or Password";
        }

    }else{

        $message = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NexCart Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    width:100%;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(7,17,31,0.88),rgba(7,17,31,0.92)),
    url('https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1600');
    background-size:cover;
    background-position:center;
    overflow:hidden;
}

.login-box{
    width:430px;
    padding:55px 45px;
    background:rgba(10,18,32,0.82);
    backdrop-filter:blur(18px);
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.08);
    box-shadow:0 20px 60px rgba(0,0,0,0.5);
    text-align:center;
}

.logo{
    font-size:4rem;
    font-weight:800;
    color:#ff9f1c;
    margin-bottom:10px;
}

.subtitle{
    color:#d1d5db;
    margin-bottom:35px;
}

.alert{
    width:100%;
    padding:14px;
    margin-bottom:20px;
    border-radius:14px;
    background:rgba(255,77,109,0.12);
    color:#ff8fa3;
    border:1px solid rgba(255,77,109,0.2);
}

.input-box{
    margin-bottom:20px;
}

.input-box input{
    width:100%;
    padding:18px;
    border:none;
    outline:none;
    border-radius:16px;
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
    font-size:1rem;
}

.input-box input::placeholder{
    color:#94a3b8;
}

.input-box input:focus{
    border:1px solid #ff9f1c;
    box-shadow:0 0 20px rgba(255,159,28,0.2);
}

.login-btn{
    width:100%;
    padding:18px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#ff9f1c,#ff6b00);
    color:white;
    font-size:1rem;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    transform:translateY(-3px);
}

.footer{
    margin-top:25px;
    color:#d1d5db;
}

.footer a{
    color:#ff9f1c;
    text-decoration:none;
    font-weight:600;
}

@media(max-width:500px){

    .login-box{
        width:92%;
        padding:40px 25px;
    }

    .logo{
        font-size:3rem;
    }
}

</style>

</head>

<body>

<div class="login-box">

    <h1 class="logo">NexCart</h1>

    <p class="subtitle">
        Welcome back to premium shopping
    </p>

    <?php
    if(!empty($message)){
        echo "<div class='alert'>$message</div>";
    }
    ?>

    <form method="POST">

        <div class="input-box">

            <input
            type="email"
            name="email"
            placeholder="Enter Email"
            required>

        </div>

        <div class="input-box">

            <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required>

        </div>

        <button
        type="submit"
        name="login"
        class="login-btn">

        Login

        </button>

    </form>

    <div class="footer">

        Don’t have an account?

        <a href="register.php">
            Register
        </a>

    </div>

</div>

</body>
</html>
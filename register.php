<?php

session_start();
include 'config.php';

$message = "";

if(isset($_POST['register'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $checkEmail = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($checkEmail) > 0){

        $message = "Email already exists!";

    }else{

        $insert = mysqli_query(
            $conn,
            "INSERT INTO users(username,email,password,role)
            VALUES('$username','$email','$hashedPassword','user')"
        );

        if($insert){

            $_SESSION['user'] = $username;

            header("Location: login.php");
            exit();

        }else{

            $message = "Registration Failed";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NexCart Register</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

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

    overflow:hidden;

    background:
    linear-gradient(rgba(6,15,28,0.82),rgba(6,15,28,0.88)),
    url('https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1600');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    position:relative;
}

/* =========================
OVERLAY
========================= */

body::before{

    content:'';

    position:absolute;

    width:100%;
    height:100%;

    background:
    radial-gradient(circle at top left,
    rgba(255,159,28,0.18),
    transparent 28%),

    radial-gradient(circle at bottom right,
    rgba(255,140,0,0.10),
    transparent 30%);

    z-index:1;
}

/* =========================
REGISTER CARD
========================= */

.container{

    position:relative;

    z-index:10;

    width:430px;

    padding:55px 45px;

    background:rgba(8,18,35,0.88);

    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.06);

    border-radius:32px;

    box-shadow:
    0 25px 60px rgba(0,0,0,0.55);

    color:white;

    animation:fadeIn 1s ease;
}

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(40px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* =========================
LOGO
========================= */

.logo{

    text-align:center;

    margin-bottom:35px;
}

.logo h1{

    font-size:4rem;

    font-weight:800;

    color:#ff9f1c;

    letter-spacing:1px;
}

.logo p{

    margin-top:10px;

    color:#d1d5db;

    font-size:1rem;

    line-height:1.6;
}

/* =========================
INPUTS
========================= */

.input-box{

    margin-bottom:22px;
}

.input-box input{

    width:100%;

    padding:18px 20px;

    border:none;

    outline:none;

    border-radius:18px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);

    color:white;

    font-size:1rem;

    transition:0.3s;
}

.input-box input::placeholder{

    color:#94a3b8;
}

.input-box input:focus{

    border:1px solid #ff9f1c;

    box-shadow:
    0 0 20px rgba(255,159,28,0.25);
}

/* =========================
BUTTON
========================= */

button{

    width:100%;

    padding:18px;

    margin-top:10px;

    border:none;

    border-radius:18px;

    background:linear-gradient(135deg,#ff9f1c,#ff6b00);

    color:white;

    font-size:1.05rem;

    font-weight:700;

    cursor:pointer;

    transition:0.4s;
}

button:hover{

    transform:translateY(-4px);

    box-shadow:
    0 20px 40px rgba(255,159,28,0.35);
}

/* =========================
MESSAGE
========================= */

.message{

    text-align:center;

    margin-top:20px;

    color:#ff8fa3;

    font-size:0.95rem;
}

/* =========================
LOGIN LINK
========================= */

.login-link{

    margin-top:28px;

    text-align:center;

    color:#d1d5db;

    font-size:0.95rem;
}

.login-link a{

    color:#ff9f1c;

    text-decoration:none;

    font-weight:600;

    transition:0.3s;
}

.login-link a:hover{

    color:white;
}

/* =========================
MOBILE
========================= */

@media(max-width:500px){

    .container{

        width:92%;

        padding:40px 25px;
    }

    .logo h1{

        font-size:3rem;
    }
}
</style>

</head>
<body>

<div class="container">

    <div class="logo">

        <h1>NexCart</h1>

        <p>
            Create your premium shopping account
        </p>

    </div>

    <form method="POST">

        <div class="input-box">

            <input
            type="text"
            name="username"
            placeholder="Enter Username"
            required>

        </div>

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

        <button type="submit" name="register">

            Create Account

        </button>

    </form>

    <div class="message">

        <?php echo $message; ?>

    </div>

    <div class="login-link">

        Already have an account?

        <a href="login.php">
            Login
        </a>

    </div>

</div>

</body>
</html>
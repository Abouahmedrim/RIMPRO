<?php

if (!isset($_SESSION)) {
    ini_set('session.save_path', '/tmp');
    session_start(); }


if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "luxewatch" && $password == "1234"){

        $_SESSION['login'] = true;

        header("Location: storerim.php");
        exit();

    }else{
        $error = "Wrong Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LuxeWatch</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#0b0b0b;
height:100vh;
overflow:hidden;
color:white;
}

body::before{
content:"";
position:absolute;
width:600px;
height:600px;
background:#87a49a;
filter:blur(180px);
top:-200px;
right:-200px;
opacity:0.2;
animation:move 8s infinite alternate;
}

@keyframes move{
from{
transform:translateY(0);
}
to{
transform:translateY(80px);
}
}

.container{
display:flex;
height:100vh;
}

.left{
width:55%;
display:flex;
flex-direction:column;
justify-content:center;
padding:80px;
animation:leftSlide 1s ease;
}

@keyframes leftSlide{
from{
opacity:0;
transform:translateX(-100px);
}
to{
opacity:1;
transform:translateX(0);
}
}

.left h1{
font-size:80px;
margin-bottom:20px;
}

.left span{
color:#87a49a;
}

.left p{
font-size:20px;
color:#aaa;
max-width:500px;
line-height:1.7;
}

.right{
width:45%;
display:flex;
justify-content:center;
align-items:center;
animation:rightSlide 1s ease;
}

@keyframes rightSlide{
from{
opacity:0;
transform:translateX(100px);
}
to{
opacity:1;
transform:translateX(0);
}
}

.login-box{
width:400px;
background:#141414;
padding:50px;
border-radius:30px;
border:1px solid #222;
box-shadow:0 0 40px rgba(135,164,154,0.15);
}

.login-box h2{
font-size:40px;
margin-bottom:30px;
text-align:center;
}

.input-box{
margin-bottom:20px;
}

.input-box input{
width:100%;
padding:16px;
border:none;
outline:none;
background:#1e1e1e;
border-radius:15px;
color:white;
font-size:16px;
}

.input-box input:focus{
border:1px solid #87a49a;
}

button{
width:100%;
padding:16px;
border:none;
border-radius:15px;
background:#87a49a;
font-size:17px;
font-weight:bold;
cursor:pointer;
transition:0.4s;
}

button:hover{
transform:translateY(-5px);
background:white;
}

.error{
margin-top:20px;
text-align:center;
color:red;
}

@media(max-width:900px){

.container{
flex-direction:column;
}

.left,
.right{
width:100%;
height:50%;
padding:40px;
text-align:center;
}

.left h1{
font-size:50px;
}

.login-box{
width:100%;
max-width:400px;
}

}

</style>
</head>

<body>

<div class="container">

<div class="left">

<h1>Luxe<span>Watch</span></h1>

<p>
Discover exclusive luxury watches with modern style,
premium quality and timeless elegance.
</p>

</div>

<div class="right">

<div class="login-box">

<h2>Login</h2>

<form method="POST">

<div class="input-box">
<input type="text" name="username" placeholder="Username">
</div>

<div class="input-box">
<input type="password" name="password" placeholder="Password">
</div>

<button type="submit" name="login">
Enter Store
</button>

</form>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

</div>

</div>

</div>

</body>
</html>
<?php
session_start();

if(!isset($_SESSION['login'])){
header("Location:index.php");
exit();
}

if(isset($_GET['clear'])){
unset($_SESSION['cart']);
header("Location: panier.php");
exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cart</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#0b0b0b;
color:white;
}

header{
display:flex;
justify-content:space-between;
align-items:center;
padding:25px 60px;
background:#111;
}

.logo{
font-size:30px;
font-weight:bold;
color:#87a49a;
}

nav a{
color:white;
text-decoration:none;
margin-left:30px;
}

.container{
width:90%;
margin:50px auto;
}

.title{
font-size:55px;
margin-bottom:40px;
text-align:center;
color:#87a49a;
animation:show 1s ease;
}

@keyframes show{
from{
opacity:0;
transform:scale(0.8);
}
to{
opacity:1;
transform:scale(1);
}
}

.cart-grid{
display:grid;
grid-template-columns:2fr 1fr;
gap:30px;
}

.items{
background:#151515;
padding:30px;
border-radius:25px;
}

.item{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 0;
border-bottom:1px solid #222;
}

.left{
display:flex;
align-items:center;
gap:20px;
}

.icon{
width:80px;
height:80px;
border-radius:20px;
background:#1f1f1f;
display:flex;
justify-content:center;
align-items:center;
font-size:35px;
}

.price{
font-size:22px;
color:#87a49a;
font-weight:bold;
}

.summary{
background:#151515;
padding:30px;
border-radius:25px;
height:fit-content;
}

.summary h2{
margin-bottom:30px;
font-size:35px;
}

.total{
font-size:30px;
color:#87a49a;
margin-bottom:30px;
}

.btn{
display:block;
width:100%;
padding:15px;
margin-bottom:15px;
text-align:center;
background:#87a49a;
color:black;
text-decoration:none;
border-radius:12px;
font-weight:bold;
transition:0.3s;
}

.btn:hover{
background:white;
transform:translateY(-5px);
}

.empty{
text-align:center;
font-size:35px;
padding:100px;
color:#777;
}

@media(max-width:900px){

.cart-grid{
grid-template-columns:1fr;
}

}

</style>
</head>

<body>

<header>

<div class="logo">
⌚ LuxeWatch
</div>

<nav>
<a href="storerim.php">Store</a>
<a href="panier.php">Cart</a>
</nav>

</header>

<div class="container">

<h1 class="title">
Your Cart
</h1>

<?php if(!empty($_SESSION['cart'])){ ?>

<div class="cart-grid">

<div class="items">

<?php foreach($_SESSION['cart'] as $item){

$total += $item['price'];

?>

<div class="item">

<div class="left">

<div class="icon">
⌚
</div>

<div>
<h2><?php echo $item['name']; ?></h2>
</div>

</div>

<div class="price">
$<?php echo $item['price']; ?>
</div>

</div>

<?php } ?>

</div>

<div class="summary">

<h2>Summary</h2>

<div class="total">
Total: $<?php echo $total; ?>
</div>

<a class="btn" href="storerim.php">
Continue Shopping
</a>

<a class="btn" href="panier.php?clear=true">
Clear Cart
</a>

</div>

</div>

<?php } else { ?>

<div class="empty">
Your cart is empty ⌚
</div>

<?php } ?>

</div>

</body>
</html>
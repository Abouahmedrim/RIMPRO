<?php

if (!isset($_SESSION)) {
    ini_set('session.save_path', '/tmp');
    session_start();
}

if(!isset($_SESSION['login'])){
header("Location:index.php");
exit();
}

$products = [

["name"=>"ROLEX Watch","price"=>15000,"image"=>"../public/rolex.jpg"],

["name"=>"OMEGA Watch","price"=>8500,"image"=>"../public/omega.jpg"],

["name"=>"PATEK PHILIPPE","price"=>27000,"image"=>"../public/patek.jpg"],

["name"=>"RICHARD MILLE","price"=>45000,"image"=>"../public/richad.jpg"],

["name"=>"AUDEMARS PIGUET","price"=>32000,"image"=>"../public/piguet.jpg"],

["name"=>"TAG HEUER","price"=>5000,"image"=>"../public/taghuer.jpg"],

["name"=>"HUBLOT Watch","price"=>12000,"image"=>"../public/hublot.jpg"],

["name"=>"CARTIER Watch","price"=>9800,"image"=>"../public/cartier.jpg"]

];

if(isset($_POST['add'])){

$_SESSION['cart'][] = [

"name"=>$_POST['name'],
"price"=>$_POST['price'],
"image"=>$_POST['image']

];

header("Location: panier.php");
exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Store</title>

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
position:sticky;
top:0;
z-index:1000;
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
transition:0.3s;
}

nav a:hover{
color:#87a49a;
}

.hero{
height:300px;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
text-align:center;
}

.hero h1{
font-size:70px;
margin-bottom:10px;
animation:fadeDown 1s ease;
}

.hero p{
color:#999;
font-size:18px;
animation:fadeUp 1s ease;
}

@keyframes fadeDown{
from{
opacity:0;
transform:translateY(-50px);
}
to{
opacity:1;
transform:translateY(0);
}
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(50px);
}
to{
opacity:1;
transform:translateY(0);
}
}

.products{
padding:50px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:30px;
}

.card{
background:#151515;
padding:20px;
border-radius:25px;
text-align:center;
transition:0.4s;
overflow:hidden;
}

.card:hover{
transform:translateY(-15px);
}

.watch{
width:100%;
height:250px;
background:#1a1a1a;
border-radius:20px;
overflow:hidden;
margin-bottom:20px;
}

.watch img{
width:100%;
height:100%;
object-fit:cover;
}

.card h2{
margin-bottom:15px;
font-size:24px;
}

.price{
font-size:28px;
color:#87a49a;
margin-bottom:20px;
font-weight:bold;
}

button{
width:100%;
padding:15px;
border:none;
border-radius:12px;
background:#87a49a;
font-size:16px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:white;
transform:scale(1.04);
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

<div class="hero">

<h1>Luxury Collection</h1>

<p>Choose your perfect premium watch</p>

</div>

<div class="products">

<?php foreach($products as $product){ ?>

<div class="card">

<div class="watch">
<img src="<?php echo $product['image']; ?>" alt="">
</div>

<h2><?php echo $product['name']; ?></h2>

<div class="price">
$<?php echo $product['price']; ?>
</div>

<form method="POST">

<input type="hidden" name="name" value="<?php echo $product['name']; ?>">

<input type="hidden" name="price" value="<?php echo $product['price']; ?>">

<input type="hidden" name="image" value="<?php echo $product['image']; ?>">

<button type="submit" name="add">
Add To Cart
</button>

</form>

</div>

<?php } ?>

</div>

</body>
</html>
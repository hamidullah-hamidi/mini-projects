<?php 

// 1)  echo "<h1>Hello World</h1>";

$customerName = "hamid";
define( "TAX_RATE" ,0.15);
$price = 1.5;
$quantity = 10;
define( "DISCOUNT_RATE",  0.6);
define( "STANDARD_SHIPPING" , 1.4);
$discountApplied = true;

$subTotal = $price * $quantity;
$total = $subTotal - ($subTotal * TAX_RATE);

// echo $subTotal . "<br>" . $total

if($total > 100 && $total < 1000){
  echo "<p>Your order: " . $total . "qualifies for shipping</p>";
} else if($total >= 1000){
  echo  "<p>Your order: " . $total - $discountApplied . "qualifies for shipping</p>";
  $discountApplied = false;
}else if($total > 50 && $total < 100){
  echo  "<p>Your order: " . $total  . "qualifies for shipping</p>";
}


function calculateSubTotal($price, $quantity){
  return $quantity  * $price;
}
function calculateTax($subTotal, $total){
  return $subTotal - ($subTotal * TAX_RATE);
}


echo calculateSubTotal(12, 4);




?>






<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

  <style>

  </style>
  
</head>
<body>
  
</body>
</html>
<?php
session_start();
include("../config/db.php");

$id = $_GET['id'];

// get product
$sql = "SELECT * FROM products WHERE id=$id";

$result = mysqli_query($conn,$sql);

$product = mysqli_fetch_assoc($result);

// create cart if not exists
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// CHECK IF PRODUCT ALREADY EXISTS

$found = false;

foreach($_SESSION['cart'] as $key => $item){

    if($item['id'] == $id){

        $_SESSION['cart'][$key]['qty'] += 1;

        $found = true;

        break;
    }
}

// ADD NEW PRODUCT

if(!$found){

    $_SESSION['cart'][] = [

        "id" => $product['id'],
        "name" => $product['name'],
        "price" => $product['price'],
        "qty" => 1
    ];
}

header("Location: cart.php");
exit();
?>
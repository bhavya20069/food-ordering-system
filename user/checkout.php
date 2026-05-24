<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){

    echo "<script>alert('Cart is Empty!')</script>";

    header("Location: home.php");
    exit();
}

$total = 0;

// calculate total

foreach($_SESSION['cart'] as $item){

    $total += $item['price'] * $item['qty'];
}

// insert order

$user_id = $_SESSION['user_id'];

mysqli_query($conn,
"INSERT INTO orders(user_id,total_amount,status)
VALUES('$user_id','$total','pending')");

// clear cart

unset($_SESSION['cart']);

?>

<!DOCTYPE html>
<html>

<head>

<title>Order Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.success-box{
    background:white;
    padding:50px;
    border-radius:20px;
    text-align:center;
    box-shadow:0px 5px 20px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="success-box">

<h1 class="text-success">
✅ Order Placed Successfully!
</h1>

<h3 class="mt-3">
Total Paid: ₹<?php echo $total; ?>
</h3>

<br>

<a href="home.php" class="btn btn-dark">
Continue Shopping
</a>

</div>

</body>
</html>
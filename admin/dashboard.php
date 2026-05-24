<?php
session_start();
include("../config/db.php");

// admin check
if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// total users
$users = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$user_count = mysqli_fetch_assoc($users)['total'];

// total orders
$orders = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
$order_count = mysqli_fetch_assoc($orders)['total'];

// revenue
$revenue = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders");
$total_revenue = mysqli_fetch_assoc($revenue)['total'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.sidebar{
    height:100vh;
    background:#212529;
    padding-top:20px;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#343a40;
}

.card{
    border:none;
    border-radius:15px;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- Sidebar -->

<div class="col-md-2 sidebar">

<h3 class="text-white text-center">
Admin
</h3>

<a href="dashboard.php">📊 Dashboard</a>

<a href="products.php">🍔 Products</a>

<a href="orders.php">🛒 Orders</a>

<a href="users.php">👤 Users</a>

<a href="../auth/logout.php">🚪 Logout</a>

</div>

<!-- Main Content -->

<div class="col-md-10 p-4">

<h2 class="mb-4">
Dashboard Statistics 📈
</h2>

<div class="row">

<!-- Users -->

<div class="col-md-4">

<div class="card shadow-lg p-4 bg-primary text-white">

<h4>Total Users</h4>

<h2><?php echo $user_count; ?></h2>

</div>

</div>

<!-- Orders -->

<div class="col-md-4">

<div class="card shadow-lg p-4 bg-success text-white">

<h4>Total Orders</h4>

<h2><?php echo $order_count; ?></h2>

</div>

</div>

<!-- Revenue -->

<div class="col-md-4">

<div class="card shadow-lg p-4 bg-dark text-white">

<h4>Total Revenue</h4>

<h2>₹<?php echo $total_revenue; ?></h2>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
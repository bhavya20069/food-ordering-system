<?php
session_start();
include("../config/db.php");
?>

<!DOCTYPE html>
<html>
<head>

<title>Food Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f5f5;
}

.card:hover{
    transform:scale(1.03);
    transition:0.3s;
}
</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand">
            🍔 Food Ordering App
        </a>

        <div>
            <a href="cart.php" class="btn btn-warning">
                Cart 🛒
            </a>

            <a href="../auth/logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container mt-4">

    <!-- Search Form -->

    <form method="GET" class="mb-4">

        <input type="text"
               name="search"
               placeholder="Search food..."
               class="form-control">

        <br>

        <button class="btn btn-dark">
            Search
        </button>

    </form>

    <div class="row">

<?php

// Search Logic

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $sql = "SELECT * FROM products
            WHERE name LIKE '%$search%'
            OR category LIKE '%$search%'";

} else {

    $sql = "SELECT * FROM products";
}

$result = mysqli_query($conn, $sql);

// Display Products

while($row = mysqli_fetch_assoc($result)){
?>

<div class="col-md-4 mb-4">

    <div class="card shadow-lg border-0 h-100">

        <img src="../uploads/<?php echo $row['image']; ?>"
             class="card-img-top"
             style="height:250px; object-fit:cover;">

        <div class="card-body text-center">

            <h4 class="fw-bold">
                <?php echo $row['name']; ?>
            </h4>

            <p class="text-muted">
                <?php echo $row['category']; ?>
            </p>

            <h5 class="text-success">
                ₹<?php echo $row['price']; ?>
            </h5>

            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
               class="btn btn-success w-100">

               Add to Cart 🛒

            </a>

        </div>

    </div>

</div>

<?php } ?>

    </div>

</div>

</body>
</html>
<?php
session_start();
include("../config/db.php");

// admin check
if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// ADD PRODUCT

if(isset($_POST['add'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image = time() . "_" . $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];

$path = "../uploads/" . $image;

move_uploaded_file($tmp, $path);

mysqli_query($conn,
"INSERT INTO products(name,price,category,image)
VALUES('$name','$price','$category','$image')");
    header("Location: products.php");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.card{
    border:none;
    border-radius:15px;
}

table{
    background:white;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">
🍔 Manage Products
</h2>

<!-- ADD PRODUCT FORM -->

<div class="card shadow-lg p-4 mb-5">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-3">
<input type="text"
       name="name"
       class="form-control"
       placeholder="Food Name"
       required>
</div>

<div class="col-md-2">
<input type="number"
       name="price"
       class="form-control"
       placeholder="Price"
       required>
</div>

<div class="col-md-3">
<input type="text"
       name="category"
       class="form-control"
       placeholder="Category"
       required>
</div>

<div class="col-md-2">
<input type="file"
       name="image"
       class="form-control"
       required>
</div>

<div class="col-md-2">
<button class="btn btn-success w-100"
        name="add">

Add Product

</button>
</div>

</div>

</form>

</div>

<!-- PRODUCTS TABLE -->

<div class="card shadow-lg p-4">

<table class="table table-bordered table-hover">

<tr class="table-dark">

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Category</th>
<th>Action</th>

</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM products");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../uploads/<?php echo $row['image']; ?>"
     width="80"
     height="60"
     style="object-fit:cover;">
</td>

<td><?php echo $row['name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>

<a href="delete_product.php?id=<?php echo $row['id']; ?>"
   class="btn btn-danger btn-sm">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<br>

<a href="dashboard.php" class="btn btn-dark">
← Back to Dashboard
</a>

</div>

</body>
</html>
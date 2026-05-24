<?php
session_start();
include("../config/db.php");

// admin check
if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.card{
    border:none;
    border-radius:15px;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">
🛒 Manage Orders
</h2>

<div class="card shadow-lg p-4">

<table class="table table-bordered table-hover">

<tr class="table-dark">

<th>Order ID</th>
<th>User ID</th>
<th>Total Amount</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_id']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td>

<?php
if($row['status'] == 'pending'){
    echo "<span class='badge bg-warning'>Pending</span>";
} else {
    echo "<span class='badge bg-success'>Delivered</span>";
}
?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="update_status.php?id=<?php echo $row['id']; ?>&status=delivered"
   class="btn btn-success btn-sm">

Mark Delivered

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
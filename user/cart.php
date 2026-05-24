<?php
session_start();

$total = 0;

// UPDATE QUANTITY

if(isset($_POST['update']) && isset($_POST['qty'])){

    foreach($_POST['qty'] as $key => $value){

        $qty = (int)$value;

        if($qty < 1){
            $qty = 1;
        }

        $_SESSION['cart'][$key]['qty'] = $qty;
    }

    // refresh page
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Shopping Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.card{
    border:none;
    border-radius:15px;
}

.table img{
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4 text-center">
🛒 Shopping Cart
</h2>

<div class="card shadow-lg p-4">

<form method="POST">

<table class="table table-bordered table-hover align-middle">

<tr class="table-dark text-center">

<th>Food</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>

</tr>

<?php

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

foreach($_SESSION['cart'] as $key => $item){

$item_total = $item['price'] * $item['qty'];

$total += $item_total;
?>

<tr class="text-center">

<td class="fw-bold">
<?php echo $item['name']; ?>
</td>

<td>
₹<?php echo $item['price']; ?>
</td>

<td width="150">

<input type="number"
       name="qty[<?php echo $key; ?>]"
       value="<?php echo $item['qty']; ?>"
       min="1"
       class="form-control">

</td>

<td class="text-success fw-bold">
₹<?php echo $item_total; ?>
</td>

<td>

<a href="remove.php?key=<?php echo $key; ?>"
   class="btn btn-danger btn-sm">

Remove

</a>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>

<td colspan="5" class="text-center text-danger">

Your cart is empty!

</td>

</tr>

<?php } ?>

</table>

<div class="d-flex justify-content-between align-items-center mt-4">

<h3>
Grand Total:
<span class="text-success">
₹<?php echo $total; ?>
</span>
</h3>

<div>

<button name="update"
        class="btn btn-primary">

Update Cart

</button>

<a href="checkout.php"
   class="btn btn-success">

Checkout

</a>

</div>

</div>

</form>

</div>

<br>

<a href="home.php" class="btn btn-dark">
← Continue Shopping
</a>

</div>

</body>
</html>
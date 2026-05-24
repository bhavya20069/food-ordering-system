<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND role='admin'";

    $result = mysqli_query($conn,$sql);

    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password,$user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../admin/dashboard.php");

    } else {

        echo "<script>alert('Invalid Admin Credentials')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(to right,#141e30,#243b55);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    background:white;
    padding:40px;
    border-radius:20px;
    width:400px;
    box-shadow:0px 5px 20px rgba(0,0,0,0.3);
}

.form-control{
    margin-bottom:20px;
    height:50px;
}

</style>

</head>

<body>

<div class="login-box">

<h2 class="text-center mb-4">
🧑‍💼 Admin Login
</h2>

<form method="POST">

<input type="email"
       name="email"
       placeholder="Admin Email"
       class="form-control"
       required>

<input type="password"
       name="password"
       placeholder="Admin Password"
       class="form-control"
       required>

<button name="login"
        class="btn btn-dark w-100">

Admin Login

</button>

</form>

</div>

</body>
</html>
<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn,$sql);

    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password,$user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // redirect based on role

        if($user['role'] == 'admin'){

            header("Location: ../admin/dashboard.php");

        } else {

            header("Location: ../user/home.php");
        }

    } else {

        echo "<script>alert('Invalid Email or Password')</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(to right,#36d1dc,#5b86e5);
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

.btn-login{
    background:#5b86e5;
    color:white;
    font-weight:bold;
    height:50px;
}

.btn-login:hover{
    background:#4a75d1;
    color:white;
}

h2{
    text-align:center;
    margin-bottom:30px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="login-box">

<h2>🍔 User Login</h2>

<form method="POST">

<input type="email"
       name="email"
       placeholder="Enter Email"
       class="form-control"
       required>

<input type="password"
       name="password"
       placeholder="Enter Password"
       class="form-control"
       required>

<button name="login"
        class="btn btn-login w-100">

Login

</button>

</form>

<br>

<p class="text-center">

Don't have an account?

<a href="register.php">
Register
</a>

</p>

</div>

</body>
</html>
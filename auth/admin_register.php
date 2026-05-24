<?php
include("../config/db.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        echo "<script>alert('Email already exists')</script>";

    } else {

        mysqli_query($conn,
        "INSERT INTO users(name,email,password,role)
        VALUES('$name','$email','$password','admin')");

        echo "<script>alert('Admin Registered Successfully')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(to right,#000428,#004e92);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.register-box{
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

<div class="register-box">

<h2 class="text-center mb-4">
🧑‍💼 Admin Registration
</h2>

<form method="POST">

<input type="text"
       name="name"
       placeholder="Admin Name"
       class="form-control"
       required>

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

<button name="register"
        class="btn btn-dark w-100">

Register Admin

</button>

</form>
<br>

<p class="text-center">

Already have an account?

<a href="admin_login.php">
Login
</a>

</p>
</div>
</body>
</html>
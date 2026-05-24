<?php
include("../config/db.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // CHECK EMAIL EXISTS

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        echo "<script>alert('Email already exists!')</script>";

    } else {

        $sql = "INSERT INTO users(name,email,password)
                VALUES('$name','$email','$password')";

        mysqli_query($conn,$sql);

        echo "<script>alert('Registered Successfully!')</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(to right,#ff9966,#ff5e62);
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

.btn-register{
    background:#ff5e62;
    color:white;
    font-weight:bold;
    height:50px;
}

.btn-register:hover{
    background:#e14b50;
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

<div class="register-box">

<h2>🍔 User Registration</h2>

<form method="POST">

<input type="text"
       name="name"
       placeholder="Enter Name"
       class="form-control"
       required>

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

<button name="register"
        class="btn btn-register w-100">

Register

</button>

</form>

<br>

<p class="text-center">

Already have an account?

<a href="login.php">
Login
</a>

</p>

</div>

</body>
</html>
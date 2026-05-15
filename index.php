<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $check = mysqli_query($conn,
    "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($check) == 1){
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
    } else {
        echo "<script>alert('Invalid Login')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reporter Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow p-4">

<h3 class="text-center text-primary">Reporter Admin Login</h3>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-primary w-100" name="login">Login</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>
<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
}

/* INSERT STUDENT */
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $course = $_POST['course'];

    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];

    move_uploaded_file($tmp,"uploads/".$photo);

    mysqli_query($conn,
    "INSERT INTO reporters(name,contact,course,photo)
    VALUES('$name','$contact','$course','$photo')");

    echo "<script>alert('Student Registered')</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3 class="text-primary">Student Registration</h3>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" class="form-control mb-3" placeholder="Name" required>

<input type="text" name="contact" class="form-control mb-3" placeholder="Contact Number" required>

<input type="text" name="course" class="form-control mb-3" placeholder="Course" required>

<input type="file" name="photo" class="form-control mb-3" required>

<button class="btn btn-success" name="submit">Register</button>

</form>

</div>

</div>

</body>
</html>
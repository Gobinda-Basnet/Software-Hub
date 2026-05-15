<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
}

$result = mysqli_query($conn,"SELECT * FROM reporters ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{background:#f1f3f6;}

.photo{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-4">

<h3 class="text-primary">Reporter Admin Panel</h3>

<div>
<a href="register.php" class="btn btn-success">Add Reporter</a>
<a href="dashboard.php" class="btn btn-info">Dashboard</a>
</div>

</div>

<div class="card shadow p-4">

<table class="table table-bordered">

<tr class="table-dark">

<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Contact</th>
<th>Course</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="uploads/<?php echo $row['photo']; ?>" class="photo">
</td>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['course']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>


</body>
</html>
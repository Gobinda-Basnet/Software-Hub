<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Portal Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f3f6;
}

.portal-card{
    border-radius:15px;
    transition:0.3s;
    color:white;
    text-decoration:none;
}

.portal-card:hover{
    transform:scale(1.05);
}

.icon{
    font-size:40px;
}

</style>

</head>

<body>

<div class="container mt-5">

<!-- TITLE -->
<div class="text-center mb-5">

<h2 class="text-primary">
🎓 Education Portal Dashboard
</h2>

<p class="text-muted">
Select Student or Teacher Portal
</p>

</div>

<!-- PORTAL BLOCKS -->
<div class="row g-4 justify-content-center">

<!-- PROFESSOR PORTAL -->
<div class="col-md-5">

<a href="professor/dashboard.php"
class="card portal-card bg-primary p-5 text-center shadow">

<div class="icon mb-3">👨‍🏫</div>

<h3>Professor Portal</h3>

<p>Manage professor, research, attendance</p>

</a>

</div>

<!-- STUDENT PORTAL -->
<div class="col-md-5">

<a href="student/dashboard.php"
class="card portal-card bg-success p-5 text-center shadow">

<div class="icon mb-3">🎓</div>

<h3>Learners Portal</h3>

<p>Manage classes, schedule, reports</p>

</a>

</div>

</div>

<!-- SECOND ROW -->
<div class="row g-4 justify-content-center mt-3">

<!-- REPORTS -->
<div class="col-md-5">

<a href="admin.php"
class="card portal-card bg-warning p-5 text-center shadow text-dark">

<div class="icon mb-3">🚪</div>

<h3>Log out</h3>

<p>Exit system securely</p>
</a>

</div>


</a>

</div>

</div>

</div>

</body>
</html>
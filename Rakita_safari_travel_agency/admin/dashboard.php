<?php
session_start();
include '../config/db.php';

if($_SESSION['role']!='admin'){
header("Location: ../login.php");
}

$users=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$safaris=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM safaris"));
$bookings=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM bookings"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body style="background:url('../assets/images/Amboseli.jpg.jpg');background-size:cover">

<div class="container mt-5">

<h2>Admin Dashboard</h2>

<div class="row">

<div class="col-md-4">
<div class="card p-3">
<h4>Total Users</h4>
<h2><?php echo $users; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Total Safaris</h4>
<h2><?php echo $safaris; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Total Bookings</h4>
<h2><?php echo $bookings; ?></h2>
</div>
</div>

</div>

<hr>

<a href="safaris.php" class="btn btn-primary">Manage Safaris</a>
<a href="bookings.php" class="btn btn-success">View Bookings</a>
<a href="users.php" class="btn btn-warning">Users</a>
<a href="messages.php" class="btn btn-info">Messages</a>
<a href="vehicles.php" class="btn btn-dark">Vehicles</a>
<a href="guides.php" class="btn btn-primary">Manage Guides</a>
<a href="../logout.php" class="btn btn-danger">Logout</a>


</div>
</body>
</html>
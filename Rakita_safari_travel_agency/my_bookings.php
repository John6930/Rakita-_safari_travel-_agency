<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

$bookings = mysqli_query($conn,"
SELECT 
b.id,
b.booking_date,
b.number_of_people,
b.approval_status,
s.title AS safari_name,
g.name AS guide_name,
v.name AS vehicle_name
FROM bookings b
JOIN safaris s ON s.id=b.safari_id
LEFT JOIN users g ON g.id=b.guide_id
LEFT JOIN vehicles v ON v.id=b.vehicle_id
WHERE b.user_id='$user_id'
ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>My Bookings</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body style="background:url('assets/images/background.jpg');background-size:cover;">

<div class="container mt-5">

<h2 class="text-center text-white mb-4">My Safari Bookings</h2>

<div class="card p-4">

<table class="table table-bordered table-striped">

<tr>
<th>Safari</th>
<th>Date</th>
<th>People</th>
<th>Status</th>
<th>Guide</th>
<th>Vehicle</th>
<th>Payment</th>
</tr>

<?php while($b=mysqli_fetch_assoc($bookings)){ ?>

<tr>

<td><?php echo $b['safari_name']; ?></td>

<td><?php echo $b['booking_date']; ?></td>

<td><?php echo $b['number_of_people']; ?></td>

<td>

<?php

if($b['approval_status']=="Pending"){
echo "<span class='badge bg-warning'>Pending</span>";
}

elseif($b['approval_status']=="Approved"){
echo "<span class='badge bg-success'>Approved</span>";
}

else{
echo "<span class='badge bg-danger'>Rejected</span>";
}

?>

</td>

<td>
<?php
echo $b['guide_name'] ? $b['guide_name'] : "Not Assigned";
?>
</td>

<td>
<?php
echo $b['vehicle_name'] ? $b['vehicle_name'] : "Not Assigned";
?>
</td>

<td>

<?php if($b['approval_status']=="Approved"){ ?>

<a href="payments.php?booking_id=<?php echo $b['id']; ?>" 
class="btn btn-success btn-sm">

Pay Now

</a>

<a href="invoices.php?booking_id=<?php echo $b['id']; ?>" 
class="btn btn-primary btn-sm">

Invoice

</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="safaris.php" class="btn btn-primary">
View Safaris
</a>

<a href="index.php" class="btn btn-secondary">
⬅ Back Home
</a>

</div>

</div>

</body>

</html>
<?php
session_start();
include 'config/db.php';

$booking_id=$_GET['booking_id'];

$invoice=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT b.*,s.title,u.name
FROM bookings b
JOIN safaris s ON s.id=b.safari_id
JOIN users u ON u.id=b.user_id
WHERE b.id='$booking_id'
"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Invoice</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="p-4">

<h2>Safari Invoice</h2>

<div class="card p-4">

<p><b>Customer:</b> <?php echo $invoice['name']; ?></p>

<p><b>Safari:</b> <?php echo $invoice['title']; ?></p>

<p><b>Date:</b> <?php echo $invoice['booking_date']; ?></p>

<p><b>People:</b> <?php echo $invoice['number_of_people']; ?></p>

<?php
$total=$invoice['number_of_people']*100;
?>

<p><b>Total Paid:</b> $<?php echo $total; ?></p>

<hr>

<h4>Payment Status: PAID</h4>

<button onclick="window.print()" class="btn btn-success">
Print Invoice
</button>

<a href="index.php" class="btn btn-primary">
Home
</a>

</div>

</body>
</html>
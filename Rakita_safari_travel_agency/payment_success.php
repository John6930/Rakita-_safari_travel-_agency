<?php
$booking_id=$_GET['booking_id'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Payment Successful</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="p-5">

<div class="container">

<div class="alert alert-success">

<h3>Payment Successful</h3>

<p>Your safari payment has been received.</p>

<p>The admin will now approve your booking.</p>

</div>

<a href="my_bookings.php" class="btn btn-primary">

View My Bookings

</a>

<a href="invoices.php?booking_id=<?php echo $booking_id; ?>"
class="btn btn-success">

Download Invoice

</a>

</div>

</body>
</html>
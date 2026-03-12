<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php?error=Please login to pay");
    exit();
}

$user_id = $_SESSION['id'];

$msg = "";

if(isset($_GET['booking_id'])){
    $booking_id = intval($_GET['booking_id']);

    // Check if booking belongs to user
    $res = mysqli_query($conn, "SELECT b.*, s.title, s.price 
        FROM bookings b 
        JOIN safaris s ON s.id=b.safari_id 
        WHERE b.id='$booking_id' AND b.user_id='$user_id'
    ");
    $booking = mysqli_fetch_assoc($res);

    if(!$booking){
        die("Invalid booking");
    }

    // Check if already paid
    $check = mysqli_query($conn, "SELECT * FROM payments WHERE booking_id='$booking_id'");
    if(mysqli_num_rows($check) == 0){
        // Insert payment record (Paid)
        $total = $booking['price'] * $booking['number_of_people'];
        mysqli_query($conn, "INSERT INTO payments(booking_id, amount, status, paid_at) 
            VALUES('$booking_id','$total','Paid',NOW())");
        $msg = "Payment successful! Thank you.";
    } else {
        $msg = "Booking already paid.";
    }

} else {
    die("Booking ID missing");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:url('assets/images/background.jpg');background-size:cover;">

<div class="container mt-5">
<div class="card p-4">

<h3>Payment Status</h3>

<?php if($msg){ ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php } ?>

<p>Booking: <b><?= htmlspecialchars($booking['title']) ?></b></p>
<p>Date: <?= $booking['booking_date'] ?></p>
<p>People: <?= $booking['number_of_people'] ?></p>
<p>Total Amount: $<?= number_format($booking['price'] * $booking['number_of_people'],2) ?></p>

<a href="booking.php" class="btn btn-primary">⬅ Back to My Bookings</a>

</div>
</div>
</body>
</html>
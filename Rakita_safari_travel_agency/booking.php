<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php?error=Please login to book a safari");
    exit();
}

$user_id = $_SESSION['id'];
$msg = "";

// Fetch all safaris
$safaris = mysqli_query($conn, "SELECT * FROM safaris ORDER BY id ASC");

// Handle booking form submission
if(isset($_POST['book'])){
    $safari_id = $_POST['safari_id'];
    $date = $_POST['booking_date'];
    $people = $_POST['people'];

    // Fetch safari price
    $safari_res = mysqli_query($conn, "SELECT price FROM safaris WHERE id='$safari_id'");
    $safari = mysqli_fetch_assoc($safari_res);
    $price = $safari['price'] * $people; // total amount

    // Insert booking
    mysqli_query($conn, "
        INSERT INTO bookings(user_id, safari_id, booking_date, number_of_people, approval_status)
        VALUES('$user_id', '$safari_id', '$date', '$people', 'Pending')
    ");
    $booking_id = mysqli_insert_id($conn);

    // Simulate payment (Completed)
    mysqli_query($conn, "
        INSERT INTO payments(booking_id, amount, status, paid_at)
        VALUES('$booking_id', '$price', 'Completed', NOW())
    ");

    $msg = "Safari booked successfully! Payment Completed. Await admin approval.";
}

// Fetch user bookings with payment info
$user_bookings = mysqli_query($conn, "
    SELECT b.*, s.title AS safari_name, p.status AS payment_status
    FROM bookings b
    JOIN safaris s ON s.id=b.safari_id
    LEFT JOIN payments p ON p.booking_id=b.id
    WHERE b.user_id='$user_id'
    ORDER BY b.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Safari</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body style="background:url('assets/images/safari.jpg');background-size:cover;">

<div class="container mt-5">
<div class="card p-4">

<h2>Book Your Safari</h2>

<?php if($msg){ ?>
<div class="alert alert-success"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">
    <label>Select Safari</label>
    <select name="safari_id" class="form-control mb-3" required>
        <option value="">Choose Safari</option>
        <?php while($row = mysqli_fetch_assoc($safaris)){ ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?> - $<?= number_format($row['price'],2) ?></option>
        <?php } ?>
    </select>

    <label>Booking Date</label>
    <input type="date" name="booking_date" class="form-control mb-3" required>

    <label>Number of People</label>
    <input type="number" name="people" class="form-control mb-3" required>

    <button name="book" class="btn btn-success">Book Safari</button>
</form>

<br>

<h4>Your Bookings</h4>
<table class="table table-bordered">
<tr>
<th>Safari</th>
<th>Date</th>
<th>People</th>
<th>Payment</th>
<th>Status</th>
</tr>
<?php while($b = mysqli_fetch_assoc($user_bookings)){ ?>
<tr>
<td><?= htmlspecialchars($b['safari_name']) ?></td>
<td><?= $b['booking_date'] ?></td>
<td><?= $b['number_of_people'] ?></td>
<td>
<?php
if($b['payment_status']=="Completed"){
    echo "<span class='badge bg-success'>Paid</span>";
} elseif($b['payment_status']=="Pending"){
    echo "<span class='badge bg-warning'>Pending</span>";
} else {
    echo "<span class='badge bg-danger'>Failed</span>";
}
?>
</td>
<td>
<?php
if($b['approval_status']=='Pending'){
    echo "<span class='badge bg-warning'>Pending</span>";
} elseif($b['approval_status']=='Approved'){
    echo "<span class='badge bg-success'>Approved</span>";
} else {
    echo "<span class='badge bg-danger'>Rejected</span>";
}
?>
</td>
</tr>
<?php } ?>
</table>

<br>
<a href="safaris.php" class="btn btn-primary">View Safaris</a>
<a href="index.php" class="btn btn-secondary">⬅ Back Home</a>

</div>
</div>
</body>
</html>
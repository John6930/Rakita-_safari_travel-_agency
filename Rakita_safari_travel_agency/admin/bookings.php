<?php
session_start();
include '../config/db.php';

// Approve / Reject Booking
if(isset($_POST['update_status'])){
    $booking_id = $_POST['booking_id'];
    $status = $_POST['approval_status'];
    mysqli_query($conn, "UPDATE bookings SET approval_status='$status' WHERE id='$booking_id'");
}

// Assign Guide & Vehicle
if(isset($_POST['assign'])){
    $booking_id = $_POST['booking_id'];
    $guide_id = $_POST['guide_id'];
    $vehicle_id = $_POST['vehicle_id'];

    mysqli_query($conn, "
        UPDATE bookings 
        SET guide_id='$guide_id', vehicle_id='$vehicle_id' 
        WHERE id='$booking_id'
    ");
}

// Fetch bookings with payment info, guide and vehicle
$bookings = mysqli_query($conn, "
SELECT 
    b.*, 
    u.name AS customer_name, 
    s.title AS safari_name,
    COALESCE(p.status,'Pending') AS payment_status,
    g.name AS guide_name,
    v.name AS vehicle_name
FROM bookings b
JOIN users u ON u.id=b.user_id
JOIN safaris s ON s.id=b.safari_id
LEFT JOIN payments p ON p.booking_id=b.id
LEFT JOIN users g ON g.id=b.guide_id
LEFT JOIN vehicles v ON v.id=b.vehicle_id
ORDER BY b.created_at DESC
");

// Fetch all guides
$guides = mysqli_query($conn, "SELECT id,name FROM users WHERE role='guide'");

// Fetch all vehicles
$vehicles = mysqli_query($conn, "SELECT id,name FROM vehicles");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:url('../assets/images/background.jpg');background-size:cover;" class="p-4">

<div class="container">
<h2>Manage Bookings</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<table class="table table-bordered table-striped bg-light">
<tr>
<th>Customer</th>
<th>Safari</th>
<th>Date</th>
<th>People</th>
<th>Payment</th>
<th>Approval</th>
<th>Assign Guide / Vehicle</th>
<th>Guide</th>
<th>Vehicle</th>
</tr>

<?php while($b = mysqli_fetch_assoc($bookings)){ ?>
<tr>
<td><?= htmlspecialchars($b['customer_name']) ?></td>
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
<form method="POST">
<input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
<select name="approval_status" class="form-select mb-1">
<option value="Pending" <?= $b['approval_status']=='Pending'?'selected':'' ?>>Pending</option>
<option value="Approved" <?= $b['approval_status']=='Approved'?'selected':'' ?>>Approved</option>
<option value="Rejected" <?= $b['approval_status']=='Rejected'?'selected':'' ?>>Rejected</option>
</select>
<button name="update_status" class="btn btn-primary btn-sm">Update</button>
</form>
</td>

<td>
<form method="POST">
<input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
<select name="guide_id" class="form-select mb-1">
<option value="">-- Select Guide --</option>
<?php while($g = mysqli_fetch_assoc($guides)){ ?>
<option value="<?= $g['id'] ?>" <?= $b['guide_id']==$g['id']?'selected':'' ?>><?= htmlspecialchars($g['name']) ?></option>
<?php } mysqli_data_seek($guides,0); ?>
</select>

<select name="vehicle_id" class="form-select mb-1">
<option value="">-- Select Vehicle --</option>
<?php while($v = mysqli_fetch_assoc($vehicles)){ ?>
<option value="<?= $v['id'] ?>" <?= $b['vehicle_id']==$v['id']?'selected':'' ?>><?= htmlspecialchars($v['name']) ?></option>
<?php } mysqli_data_seek($vehicles,0); ?>
</select>

<button name="assign" class="btn btn-success btn-sm">Assign</button>
</form>
</td>

<td><?= htmlspecialchars($b['guide_name']??'') ?></td>
<td><?= htmlspecialchars($b['vehicle_name']??'') ?></td>

</tr>
<?php } ?>
</table>

</div>
</body>
</html>
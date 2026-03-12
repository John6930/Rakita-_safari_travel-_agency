<?php
include '../config/db.php';
$msg = "";

// Fetch pending bookings
$bookings = mysqli_query($conn, "SELECT b.id, u.name AS user_name, s.title AS safari_name 
                                 FROM bookings b
                                 JOIN users u ON b.user_id = u.id
                                 JOIN safaris s ON b.safari_id = s.id
                                 WHERE b.approval_status='Pending'");

// Fetch guides
$guides = mysqli_query($conn, "SELECT * FROM users WHERE role='guide'");

// Fetch vehicles
$vehicles = mysqli_query($conn, "SELECT * FROM vehicles ORDER BY id ASC");

// Handle assignment
if(isset($_POST['assign'])){
    $booking_id = $_POST['booking_id'];
    $guide_id = $_POST['guide_id'];
    $vehicle_id = $_POST['vehicle_id'];

    mysqli_query($conn, "UPDATE bookings 
                         SET guide_id='$guide_id', vehicle_id='$vehicle_id', approval_status='Approved'
                         WHERE id='$booking_id'");
    $msg = "Guide and vehicle assigned successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Assign Guide & Vehicle</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-mini { padding:10px; background:#f8f9fa; border-radius:8px; margin-bottom:10px; }
</style>
</head>
<body class="p-4">

<h2>Assign Guide & Vehicle</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<?php if($msg): ?>
<div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card-mini">
<form method="POST" class="row g-3 align-items-center">

    <div class="col-md-4">
        <label>Pending Booking</label>
        <select name="booking_id" class="form-control" required>
            <option value="">Select Booking</option>
            <?php while($b = mysqli_fetch_assoc($bookings)): ?>
                <option value="<?= $b['id'] ?>">
                    <?= htmlspecialchars($b['user_name'] . " - " . $b['safari_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label>Select Guide</label>
        <select name="guide_id" class="form-control" required>
            <option value="">Select Guide</option>
            <?php while($g = mysqli_fetch_assoc($guides)): ?>
                <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label>Select Vehicle</label>
        <select name="vehicle_id" class="form-control" required>
            <option value="">Select Vehicle</option>
            <?php while($v = mysqli_fetch_assoc($vehicles)): ?>
                <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['name'] . " - " . $v['type'] . " (" . $v['seats'] . " seats)") ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-12 text-end">
        <button type="submit" name="assign" class="btn btn-success">Assign</button>
    </div>

</form>
</div>

</body>
</html>
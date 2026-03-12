<?php
include '../config/db.php';

$msg = "";

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $seats = $_POST['seats'];

    mysqli_query($conn, "INSERT INTO vehicles(name,type,seats) VALUES('$name','$type','$seats')");
    $msg = "Vehicle added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Vehicle</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Add New Vehicle</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<?php if($msg): ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<form method="POST" class="row g-3">
    <div class="col-md-4">
        <input type="text" name="name" class="form-control" placeholder="Vehicle Name" required>
    </div>
    <div class="col-md-4">
        <input type="text" name="type" class="form-control" placeholder="Type" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="seats" class="form-control" placeholder="Seats" required>
    </div>
    <div class="col-md-2 text-end">
        <button name="add" class="btn btn-success">Add Vehicle</button>
    </div>
</form>

</body>
</html>
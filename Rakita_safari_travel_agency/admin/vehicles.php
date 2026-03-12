<?php
include '../config/db.php';

// Fetch all vehicles
$vehicles = mysqli_query($conn, "SELECT * FROM vehicles ORDER BY id ASC");

// Handle form submission
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $type = $_POST['type'];
    $seats = $_POST['seats'];

    mysqli_query($conn, "UPDATE vehicles SET name='$name', type='$type', seats='$seats' WHERE id='$id'");
    header("Location: vehicles.php");
}

// Handle deletion
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM vehicles WHERE id='$id'");
    header("Location: vehicles.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Vehicles</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-mini {
    padding: 10px;
    margin-bottom: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}
.card-mini .form-control {
    height: 30px;
    font-size: 14px;
    margin-bottom: 0px;
}
.card-mini .btn {
    font-size: 13px;
    padding: 3px 6px;
}
</style>
</head>
<body class="p-4">

<h2>Manage Vehicles (Compact)</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>
<a href="add_vehicle.php" class="btn btn-success mb-3">Add New Vehicle</a>

<?php while($v = mysqli_fetch_assoc($vehicles)): ?>
<div class="card-mini">
    <form method="POST" class="row g-2 align-items-center">
        <input type="hidden" name="id" value="<?= $v['id'] ?>">

        <div class="col-md-4">
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($v['name'] ?? '') ?>" placeholder="Vehicle Name" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="type" class="form-control" value="<?= htmlspecialchars($v['type'] ?? '') ?>" placeholder="Type" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="seats" class="form-control" value="<?= $v['seats'] ?? 0 ?>" placeholder="Seats" required>
        </div>
        <div class="col-md-2 text-end">
            <button name="update" class="btn btn-primary">Update</button>
            <a href="vehicles.php?delete=<?= $v['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this vehicle?')">Delete</a>
        </div>
    </form>
</div>
<?php endwhile; ?>

</body>
</html>
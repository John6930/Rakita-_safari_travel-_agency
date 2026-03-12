<?php
include '../config/db.php';

// Fetch all safaris
$safaris = mysqli_query($conn, "SELECT * FROM safaris ORDER BY id ASC");

// Handle form submission for editing
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $location = $_POST['location'];
    $days = $_POST['days'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query($conn, "UPDATE safaris SET title='$title', location='$location', days='$days', price='$price', description='$description' WHERE id='$id'");
    header("Location: safaris.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Safaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-mini {
    padding: 15px;
    margin-bottom: 15px;
    background: #f8f9fa;
    border-radius: 8px;
}
.card-mini form .form-control {
    height: 32px;
    font-size: 14px;
    margin-bottom: 5px;
}
.card-mini .btn {
    font-size: 13px;
    padding: 3px 8px;
}
</style>
</head>
<body class="p-4">

<h2>Manage Safaris (Compact)</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>
<a href="add_safari.php" class="btn btn-success mb-3">Add New Safari</a>

<?php while($s = mysqli_fetch_assoc($safaris)): ?>
<div class="card-mini">
    <form method="POST" class="row g-2 align-items-center">
        <input type="hidden" name="id" value="<?= $s['id'] ?>">

        <div class="col-md-2">
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($s['title']) ?>" placeholder="Title" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($s['location']) ?>" placeholder="Location" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="days" class="form-control" value="<?= $s['days'] ?>" placeholder="Days" required>
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $s['price'] ?>" placeholder="Price" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="description" class="form-control" value="<?= htmlspecialchars($s['description']) ?>" placeholder="Description" required>
        </div>
        <div class="col-md-2 text-end">
            <button name="update" class="btn btn-primary">Update</button>
            <a href="safaris.php?delete=<?= $s['id'] ?>" class="btn btn-danger">Delete</a>
        </div>
    </form>
</div>
<?php endwhile; ?>

</body>
</html>
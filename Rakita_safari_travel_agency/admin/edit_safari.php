<?php
include '../config/db.php';

if(!isset($_GET['id'])){ header("Location: safaris.php"); exit(); }

$id = $_GET['id'];
$safari = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM safaris WHERE id='$id'"));
$msg = "";

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $location = $_POST['location'];
    $days = $_POST['days'];
    $price = $_POST['price'];

    // Handle image upload
    $image = $safari['image'];
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image);
    }

    mysqli_query($conn, "UPDATE safaris SET title='$title', location='$location', days='$days', price='$price', image='$image' WHERE id='$id'");
    $msg = "Safari updated successfully!";
    $safari = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM safaris WHERE id='$id'")); // refresh
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Safari</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Edit Safari</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<?php if($msg): ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($safari['title']) ?>" required>
    </div>
    <div class="col-md-6">
        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($safari['location']) ?>" required>
    </div>
    <div class="col-md-4">
        <input type="number" name="days" class="form-control" value="<?= $safari['days'] ?>" required>
    </div>
    <div class="col-md-4">
        <input type="number" step="0.01" name="price" class="form-control" value="<?= $safari['price'] ?>" required>
    </div>
    <div class="col-md-4">
        <input type="file" name="image" class="form-control">
        <small>Current: <?= htmlspecialchars($safari['image']) ?></small>
    </div>
    <div class="col-md-12 text-end">
        <button name="update" class="btn btn-primary">Update Safari</button>
    </div>
</form>

</body>
</html>
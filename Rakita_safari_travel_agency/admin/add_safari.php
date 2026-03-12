<?php
include '../config/db.php';
$msg = "";

if(isset($_POST['add'])){
    $title = $_POST['title'];
    $location = $_POST['location'];
    $days = $_POST['days'];
    $price = $_POST['price'];

    // Handle image upload
    $image = "default.jpg"; // fallback
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image);
    }

    mysqli_query($conn, "INSERT INTO safaris(title,location,days,price,image) VALUES('$title','$location','$days','$price','$image')");
    $msg = "Safari added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Safari</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Add New Safari</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<?php if($msg): ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <input type="text" name="title" class="form-control" placeholder="Safari Title" required>
    </div>
    <div class="col-md-6">
        <input type="text" name="location" class="form-control" placeholder="Location" required>
    </div>
    <div class="col-md-4">
        <input type="number" name="days" class="form-control" placeholder="Days" required>
    </div>
    <div class="col-md-4">
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
    </div>
    <div class="col-md-4">
        <input type="file" name="image" class="form-control">
    </div>
    <div class="col-md-12 text-end">
        <button name="add" class="btn btn-success">Add Safari</button>
    </div>
</form>

</body>
</html>
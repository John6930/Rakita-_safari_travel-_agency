<?php
include '../config/db.php';

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    mysqli_query($conn, "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id='$id'");
    header("Location: users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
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

<h2>Manage Users (Compact)
</h2><a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<?php while($u = mysqli_fetch_assoc($users)): ?>
<div class="card-mini">
    <form method="POST" class="row g-2 align-items-center">
        <input type="hidden" name="id" value="<?= $u['id'] ?>">
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($u['name']) ?>" placeholder="Name">
        </div>
        <div class="col-md-4">
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" placeholder="Email">
        </div>
        <div class="col-md-3">
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($u['phone']) ?>" placeholder="Phone">
        </div>
        <div class="col-md-2 text-end">
            <button name="update" class="btn btn-primary">Update</button>
            <a href="users.php?delete=<?= $u['id'] ?>" class="btn btn-danger">Delete</a>
        </div>
    </form>
</div>
<?php endwhile; ?>

</body>
</html>
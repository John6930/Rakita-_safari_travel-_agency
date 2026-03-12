<?php
session_start();
include '../config/db.php';

$msg="";

// ADD GUIDE
if(isset($_POST['add_guide'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn,"
INSERT INTO users(name,email,password,phone,role)
VALUES('$name','$email','$password','$phone','guide')
");

$msg="Guide added successfully!";
}

// DELETE GUIDE
if(isset($_GET['delete'])){

$id=$_GET['delete'];

mysqli_query($conn,"
DELETE FROM users 
WHERE id='$id' AND role='guide'
");

header("Location: guides.php");
}

// FETCH GUIDES
$guides=mysqli_query($conn,"
SELECT * FROM users WHERE role='guide'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>Guide Management</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body style="background:url('../assets/images/background.jpg');background-size:cover;" class="p-4">

<div class="container">

<h2>Safari Guides Management</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
⬅ Back to Dashboard
</a>

<?php if($msg){ ?>

<div class="alert alert-success">
<?php echo $msg; ?>
</div>

<?php } ?>

<div class="row">

<!-- ADD GUIDE FORM -->

<div class="col-md-4">

<div class="card p-3">

<h4>Add New Guide</h4>

<form method="POST">

<input type="text"
name="name"
class="form-control mb-2"
placeholder="Guide Name"
required>

<input type="email"
name="email"
class="form-control mb-2"
placeholder="Guide Email"
required>

<input type="text"
name="phone"
class="form-control mb-2"
placeholder="Phone Number"
required>

<input type="password"
name="password"
class="form-control mb-2"
placeholder="Password"
required>

<button name="add_guide" class="btn btn-success">
Add Guide
</button>

</form>

</div>

</div>

<!-- GUIDE LIST -->

<div class="col-md-8">

<div class="card p-3">

<h4>Available Guides</h4>

<table class="table table-bordered">

<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php while($g=mysqli_fetch_assoc($guides)){ ?>

<tr>

<td><?php echo $g['name']; ?></td>

<td><?php echo $g['email']; ?></td>

<td><?php echo $g['phone']; ?></td>

<td>

<a href="guides.php?delete=<?php echo $g['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this guide?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>

</body>

</html>
<?php
include 'config/db.php';

$msg="";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,password,phone,role)
VALUES('$name','$email','$password','$phone','customer')";

if(mysqli_query($conn,$sql)){
$msg="Registration successful. You can login now.";
}else{
$msg="Error: email may already exist.";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body style="background:url('assets/images/background.jpg'); background-size:cover;">

<div class="container mt-5">
<div class="card p-4 mx-auto" style="max-width:450px">

<h3>Create Account</h3>

<?php if($msg){ ?>
<div class="alert alert-info"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="text" name="phone" class="form-control mb-2" placeholder="Phone">

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<button name="register" class="btn btn-success w-100">Register</button>

</form>

<a href="login.php" class="btn btn-secondary mt-2">⬅ Back</a>

</div>
</div>

</body>
</html>
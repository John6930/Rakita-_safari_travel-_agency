<?php
session_start();
include 'config/db.php';

$error="";

if(isset($_POST['login'])){

$email = trim($_POST['email']);
$password = trim($_POST['password']);

$query = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1){

$user = mysqli_fetch_assoc($result);

if(password_verify($password,$user['password'])){

$_SESSION['id']=$user['id'];
$_SESSION['role']=$user['role'];

if($user['role']=="admin"){

header("Location: admin/dashboard.php");

}else{

header("Location: safaris.php");

}

exit;

}else{

$error="Invalid email or password";

}

}else{

$error="Invalid email or password";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body style="background:url('assets/images/kenya-tour.jpg');background-size:cover;">

<div class="container mt-5">

<div class="card p-4 mx-auto" style="max-width:400px">

<h3>Login</h3>

<?php if($error){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<input
type="email"
name="email"
class="form-control mb-2"
placeholder="Email"
required>

<input
type="password"
name="password"
class="form-control mb-2"
placeholder="Password"
required>

<button
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

<br>

<a href="index.php" class="btn btn-secondary w-100">

⬅ Back Home

</a>

</div>

</div>

</body>
</html>
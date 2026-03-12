<?php
session_start();
include 'config/db.php';

// Fetch featured safaris
$safaris = mysqli_query($conn, "SELECT * FROM safaris LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rakita Safari Travel Agency</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body style="background:url('assets/images/maasai_mara.jpg.jpg');background-size:cover;background-attachment:fixed;">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="#">Rakita Safari</a>
<div>
<a href="index.php" class="btn btn-outline-light">Home</a>
<a href="safaris.php" class="btn btn-outline-light">Safaris</a>
<a href="my_bookings.php" class="btn btn-info">My Bookings</a>
<a href="contact.php" class="btn btn-outline-light">Contact</a>

<?php if(!isset($_SESSION['id'])): ?>
    <a href="login.php" class="btn btn-success">Login</a>
    <a href="register.php" class="btn btn-warning">Register</a>
<?php else: ?>
    <a href="logout.php" class="btn btn-secondary">Logout</a>
<?php endif; ?>

</div>
</div>
</nav>

<!-- HERO SECTION -->
<div class="container text-center text-white mt-5">
<h1>Welcome to Rakita Safari Travel Agency</h1>
<p class="lead">
Explore Kenya's most beautiful national parks and wildlife safaris
</p>

<?php if(isset($_SESSION['id'])): ?>
    <a href="safaris.php" class="btn btn-lg btn-success">View Safari Packages</a>
<?php else: ?>
    <button class="btn btn-lg btn-success" onclick="notLoggedIn()">View Safari Packages</button>
<?php endif; ?>
</div>

<br><br>

<!-- FEATURED SAFARIS -->
<div class="container">
<div class="card p-4">
<h2 class="text-center">Featured Safari Packages</h2>
<div class="row mt-4">

<?php while($row = mysqli_fetch_assoc($safaris)) { ?>
<div class="col-md-4">
<div class="card mb-3">
<img src="assets/images/<?php echo !empty($row['image']) ? $row['image'] : 'safari1.jpg'; ?>" class="card-img-top">
<div class="card-body">
<h5><?php echo $row['title']; ?></h5>
<p>Location: <?php echo $row['location']; ?></p>
<p>Duration: <?php echo $row['days']; ?> days</p>
<p>Price: $<?php echo $row['price']; ?></p>

<?php if(isset($_SESSION['id'])): ?>
    <a href="booking.php?safari_id=<?php echo $row['id']; ?>" class="btn btn-primary">Book Now</a>
<?php else: ?>
    <button class="btn btn-warning" onclick="notLoggedIn()">Book Now</button>
<?php endif; ?>

</div>
</div>
</div>
<?php } ?>

</div>
</div>
</div>

<br>

<!-- ABOUT SECTION -->
<div class="container">
<div class="card p-4">
<h3>About Rakita Safari Travel Agency</h3>
<p>
Rakita Safari Travel Agency provides unforgettable safari experiences
across Kenya’s famous parks including Maasai Mara, Amboseli and Tsavo.
Our professional guides and comfortable safari vehicles ensure you
experience wildlife adventures safely and comfortably.
</p>
</div>
</div>

<br>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3">
<p>© <?php echo date("Y"); ?> Rakita Safari Travel Agency | All Rights Reserved</p>
</footer>

<script>
// SweetAlert for not logged-in users
function notLoggedIn(){
    Swal.fire({
        icon: 'info',
        title: 'Login Required',
        text: 'You must register or login to book a safari.',
        confirmButtonText: 'OK'
    });
}
</script>

</body>
</html>
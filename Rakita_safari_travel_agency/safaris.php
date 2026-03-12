<?php
session_start();
include 'config/db.php';

// Fetch all safaris
$safaris = mysqli_query($conn, "SELECT * FROM safaris ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Safaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.card-background {
    position: relative;
    height: 250px;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    align-items: flex-end;
    color: white;
    cursor: pointer;
    transition: transform 0.3s;
}
.card-background:hover {
    transform: scale(1.03);
}
.card-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 15px;
    background: rgba(216, 204, 204, 0.5);
}
.card-title, .card-text, .card-price { margin: 0; }
.btn-book { margin-top: 10px; width: 100%; }
</style>
</head>
<body style="background:url('assets/images/axis-africa-safaris.jpg');background-size:cover;">

<div class="container mt-5">
<h2 class="mb-4 text-center text-white">Available Safaris</h2>
<div class="row g-4">

<?php while($s = mysqli_fetch_assoc($safaris)):
    $image = !empty($s['image']) ? $s['image'] : 'default.jpg';
?>
<div class="col-md-4">
    <div class="card-background" style="background: url('assets/images/<?= $image ?>') no-repeat center center; background-size: cover;">
        <div class="card-overlay">
            <h5 class="card-title"><?= htmlspecialchars($s['title']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($s['description']) ?></p>
            <p class="card-price"><strong>Price:</strong> $<?= number_format($s['price'], 2) ?></p>

            <?php if(isset($_SESSION['id'])): ?>
                <!-- Logged-in users -->
                <a href="booking.php?safari_id=<?= $s['id'] ?>" class="btn btn-success btn-book">Book Now</a>
            <?php else: ?>
                <!-- Not logged-in users -->
                <button class="btn btn-warning btn-book" onclick="notLoggedIn()">Book Now</button>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endwhile; ?>

</div>

<div class="text-center mt-4">
    <a href="index.php" class="btn btn-secondary">⬅ Back Home</a>
</div>
</div>

<script>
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
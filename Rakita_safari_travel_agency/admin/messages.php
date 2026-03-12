<?php
include '../config/db.php';

// Fetch all contact messages
$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");

// Handle delete message
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id='$id'");
    header("Location: messages.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Messages</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-mini {
    padding: 10px;
    margin-bottom: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}
.card-mini .btn {
    font-size: 13px;
    padding: 3px 6px;
}
</style>
</head>
<body class="p-4">

<h2>Contact Messages (Compact)</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<?php while($m = mysqli_fetch_assoc($messages)): ?>
<div class="card-mini row align-items-center">
    <div class="col-md-3"><strong><?= htmlspecialchars($m['name']) ?></strong></div>
    <div class="col-md-3"><?= htmlspecialchars($m['email']) ?></div>
    <div class="col-md-4"><?= htmlspecialchars($m['message']) ?></div>
    <div class="col-md-2 text-end">
        <a href="messages.php?delete=<?= $m['id'] ?>" class="btn btn-danger">Delete</a>
    </div>
</div>
<?php endwhile; ?>

</body>
</html>
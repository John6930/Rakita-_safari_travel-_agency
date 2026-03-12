<?php
session_start();
include 'config/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - Rakita Safari Travel Agency</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body {
    background: url('assets/images/background.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
}
.card {
    background: rgba(247, 242, 242, 0.97);
    border-radius: 12px;
    padding: 30px;
    margin-top: 30px;
}
.contact-icons a {
    font-size: 24px;
    margin-right: 15px;
    color: #fff;
    transition: transform 0.2s;
}
.contact-icons a:hover {
    transform: scale(1.2);
    color: #00ffcc;
}
.stars, .average-stars {
    font-size: 30px;
    color: gray;
    cursor: pointer;
}
.stars .selected, .average-stars .selected {
    color: gold;
}
.average-stars {
    cursor: default;
}
iframe {
    border: 0;
    width: 100%;
    height: 300px;
    border-radius: 12px;
}
</style>
</head>
<body>

<div class="container">

    <!-- About Us -->
    <div class="card text-center">
        <h2>About Rakita Safari Travel Agency</h2>
        <p>
            Rakita Safari Travel Agency offers unforgettable safari experiences across Kenya’s most famous parks, 
            including Maasai Mara, Amboseli, and Tsavo. Our professional guides and comfortable vehicles ensure you 
            explore wildlife safely and comfortably.
        </p>
    </div>

    <!-- Contact Info -->
    <div class="card mt-4 text-center">
        <h3>Contact Us</h3>
        <p>Email: <a href="mailto:info@rakita.com" style="color:#00ffcc;">info@rakita.com</a></p>
        <p>WhatsApp: <a href="https://wa.me/254706476131" target="_blank" style="color:#00ffcc;">+254706476131</a></p>
        <p>TikTok: <a href="https://www.tiktok.com/@rakita_safari" target="_blank" style="color:#00ffcc;">@rakita_safari</a></p>

        <div class="contact-icons mt-3">
            <a href="mailto:info@rakita.com"><i class="fas fa-envelope"></i></a>
            <a href="https://wa.me/254706476131" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="https://www.tiktok.com/@rakita_safari" target="_blank"><i class="fab fa-tiktok"></i></a>
        </div>
    </div>

    <!-- Google Map -->
    <div class="card mt-4">
        <h3>Find Us on the Map</h3>
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3978.123456789012!2d36.8219!3d-1.2921!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f0a1234567890%3A0xabcdef1234567890!2sNairobi%2C%20Kenya!5e0!3m2!1sen!2sus!4v1234567890123" 
            allowfullscreen="" loading="lazy">
        </iframe>
    </div>

    <!-- Rating System -->
    <div class="card mt-4 text-center">
        <h3>Rate Our Service</h3>
        <p>Click to rate from 1 to 5 stars:</p>

        <!-- Stars for user -->
        <div class="stars">
            <span class="star" data-value="1">&#9733;</span>
            <span class="star" data-value="2">&#9733;</span>
            <span class="star" data-value="3">&#9733;</span>
            <span class="star" data-value="4">&#9733;</span>
            <span class="star" data-value="5">&#9733;</span>
        </div>

        <button id="submitRating" class="btn btn-success mt-2">Submit Rating</button>
        <div id="ratingMessage" class="mt-2"></div>

        <!-- Visual Average Stars -->
        <h5 class="mt-3">Average Rating:</h5>
        <div class="average-stars">
            <?php
            $avg_query = mysqli_query($conn,"SELECT AVG(rating) as avg_rating, COUNT(*) as total_votes FROM ratings");
            $avg_result = mysqli_fetch_assoc($avg_query);
            $avg_value = round($avg_result['avg_rating'],1);
            $total_votes = $avg_result['total_votes'];
            $full_stars = floor($avg_value);
            $half_star = ($avg_value - $full_stars >= 0.5) ? true : false;
            for($i=1;$i<=5;$i++){
                if($i <= $full_stars){
                    echo '<span class="selected">&#9733;</span>';
                } elseif($i == $full_stars+1 && $half_star){
                    echo '<span class="selected">&#9733;</span>'; // half star display as full for simplicity
                } else {
                    echo '<span>&#9733;</span>';
                }
            }
            echo " ($avg_value / 5 from $total_votes votes)";
            ?>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">⬅ Back Home</a>
    </div>

</div>

<script>
// Star rating logic
let selectedRating = 0;
const stars = document.querySelectorAll('.star');

stars.forEach(star => {
    star.addEventListener('mouseover', () => highlightStars(star.dataset.value));
    star.addEventListener('mouseout', () => highlightStars(selectedRating));
    star.addEventListener('click', () => {
        selectedRating = star.dataset.value;
        highlightStars(selectedRating);
    });
});

function highlightStars(rating) {
    stars.forEach(star => {
        if(star.dataset.value <= rating){
            star.classList.add('selected');
        } else {
            star.classList.remove('selected');
        }
    });
}

// Submit rating with AJAX
document.getElementById('submitRating').addEventListener('click', () => {
    if(selectedRating == 0){
        Swal.fire('Please select a rating first!');
        return;
    }

    fetch('submit_rating.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `rating=${selectedRating}`
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById('ratingMessage').innerText = data;
        location.reload(); // reload to update average stars visually
    });
});
</script>

</body>
</html>
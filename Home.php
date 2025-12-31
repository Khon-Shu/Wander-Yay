<?php
session_start();
include('config.php'); 

// Check if user is logged in
if(strlen($_SESSION["login"]) == 0){
    header("location:index.php");
} else {
    // Fetch the last 3 packages
    $sql = "SELECT * FROM package ORDER BY id DESC LIMIT 3";
    $query = $db->prepare($sql);
    $query->execute();
    $packages = $query->fetchAll(PDO::FETCH_OBJ);

    // Fetch welcome message
    $sql1 = "SELECT * FROM Welcomemsg where id=1";
    $query1 = $db->prepare($sql1);
    $query1->execute();
    $msg = $query1->fetchAll(PDO::FETCH_OBJ);

    // Fetch about us message
    $sql2 = "SELECT * FROM aboutus where id=1";
    $query2 = $db->prepare($sql2);
    $query2->execute();
    $msg2 = $query2->fetchAll(PDO::FETCH_OBJ);

    // Fetch review message
    $sql3 = "SELECT * FROM review";
    $query3 = $db->prepare($sql3);
    $query3->execute();
    $reviews = $query3->fetchAll(PDO::FETCH_OBJ);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Home.css">
    <title>Home</title>
</head>

<body>

    <video autoplay loop muted id="bg-video">
        <source src="Bg-video.mp4" type="video/mp4">
        Background video
    </video>

    <header>
        <div class="logo"><a href="Home.php"><img src="images/logo.png" alt="logo"></a></div>
        <a href="Home.php" class="brand">WanderYay</a>
        <div class="navigation">
            <div class="navigation-items">
                <a href="Home.php">Home</a>
                <a href="about.php">About</a>
                <a href="package.php">Package</a>
                <a href="Book.php">Book</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div id="welcome-message" class="welcome">
            <?php echo $msg[0]->Name ?>
        </div>
    </div>

    <button class="logout" onclick="window.location.href='logout.php'">Logout</button>

    <div class="nav-height"></div>

    <!-- About Us Section -->
    <div id="about-us" class="about-us-section">
        <div class="about-image">
            <img src="images/show.jpg" alt="About Us">
        </div>
        <div class="about-text">
            <h2>About Us</h2>
            <p><?php echo $msg2[0]->Introduction ?></p>
            <a href="about.php" class="read-more">Read More</a> 
        </div>
    </div>

    <!-- Book Section -->
    <div id="book-section" class="book-section">
        <?php foreach ($packages as $package): ?>
            <div class="book-box">
                <img src="<?php echo $package->image ?>" alt="Package Image">
                <h3><?php echo $package->package ?></h3>
                <p><?php echo $package->description ?></p>
                <a href="Book.php?id=<?php echo $package->id; ?>" class="book-now">Book Now</a> <!-- Pass the package ID here -->
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Review Section -->
    <div id="review-section" class="review-section">
        <div class="review-header">
            <h2>Customer Reviews</h2>
        </div>
        <div class="review-container" style="overflow-y: scroll; height: 200px;">
            <?php foreach ($reviews as $review): ?>
                <div class="review-box">
                    <p class="review-text"><?php echo $review->review ?></p>
                    <span class="review-author"><?php echo $review->name ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="review-form">
            <h3>Leave a Review</h3>
            <form action="review.php" method="POST">
                <textarea name="review" placeholder="Write your review here..." required></textarea>
                <button type="submit" class="submit-review">Submit Review</button>
            </form>
        </div>
    </div>

    <!-- JavaScript to highlight active navigation link -->
    <script>
        const currentLocation = window.location.pathname;
        const navLinks = document.querySelectorAll('.navigation-items a');

        navLinks.forEach(link => {
            if (currentLocation.includes(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });
    </script>

</body>

</html>

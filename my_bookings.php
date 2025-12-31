<?php


// Include the configuration file
include('config.php');

// Replace with the user's actual email
$userEmail = 'ankit@gmail.com';

// Handle cancellation request
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];

    // Prepare the SQL query to delete the booking
    $deleteSql = "DELETE FROM bookings WHERE id = :cancel_id AND email = :userEmail";
    $deleteQuery = $db->prepare($deleteSql);
    
    // Bind the parameters to the query
    $deleteQuery->bindParam(':cancel_id', $cancel_id, PDO::PARAM_INT);
    $deleteQuery->bindParam(':userEmail', $userEmail);

    // Execute the query to cancel the booking
    if ($deleteQuery->execute()) {
        echo "<script>alert('Booking canceled successfully!'); window.location.href = 'my_bookings.php';</script>";
    } else {
        echo "<script>alert('Error while canceling the booking.'); window.location.href = 'my_bookings.php';</script>";
    }
}

// Prepare SQL query to fetch bookings for the user
$sql = "SELECT b.package_id, b.name, b.arrival, b.leaving, p.package, p.price 
        FROM bookings b 
        JOIN package p ON b.package_id = p.id
        WHERE b.email = :userEmail";

        


$query = $db->prepare($sql);

// Bind the user's email to the query
$query->bindParam(':userEmail', $userEmail);

// Execute the query
$query->execute();

// Fetch all results
$bookings = $query->fetchAll(PDO::FETCH_OBJ);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="stylesheet" href="css/package.css">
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
                <a href="my_bookings.php" class="active">My Bookings</a>
            </div>
        </div>
        <button class="logout" onclick="window.location.href='logout.php'">Logout</button>
    </header>

    <div class="heading">
        <h1>My Bookings</h1>
    </div>

    <div class="book-section">
        <?php if (count($bookings) > 0): ?>
            <?php foreach ($bookings as $booking): ?>
                <div class="book-box">
                    <div class="image">
                        <!-- Display package image -->
                        <img src="images/<?php echo $booking->image; ?>" alt="Package Image">
                    </div>
                    <div class="content">
                        <h3><?php echo $booking->package; ?></h3>
                        <p><strong>Arrival:</strong> <?php echo $booking->arrival; ?> <br> <strong>Leaving:</strong> <?php echo $booking->leaving; ?></p>
                        <p><strong>Price:</strong> <?php echo $booking->price; ?></p>
                        <!-- Cancel booking link -->
                        <a href="my_bookings.php?cancel_id=<?php echo $booking->id; ?>" class="cancel-booking">Cancel Booking</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No bookings found.</p>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function(){
            $(".scroll-top").click(function() {
                $("html, body").animate({ 
                    scrollTop: 0 
                }, "slow");
                return false;
            });
        });
    </script>

</body>
</html>

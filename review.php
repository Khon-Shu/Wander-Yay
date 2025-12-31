<?php
session_start();  

include('config.php');

// Check if the user is logged in
if (!isset($_SESSION['login'])) {
    echo "You must be logged in to submit a review.";
    exit;
}

// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $review = $_POST['review'];
    $name = $_SESSION['login']; 

    // To insert review into database
    $sql = "INSERT INTO review (review, name) VALUES (:review, :name)";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':review', $review);
    $stmt->bindParam(':name', $name);

    if ($stmt->execute()) {
            
        echo "<script>alert('Your review has been submitted successfully!'); window.location.href='Home.php';</script>";
    } else {
        echo "<script>alert('There was an error submitting your review. Please try again.');</script>";
    }
}
?>

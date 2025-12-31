<?php
session_start();
include('config.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = $_POST['email'];
    $message = $_POST['message'];
    $name = $_SESSION['login'];

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format. Please enter a valid email address.'); window.location.href='about.php';</script>";
        exit;
    }

    // Prepare the SQL query to insert the query into the database
    $sql = "INSERT INTO queries (email, message, name) VALUES (:email, :message, :name)";
    $stmt = $db->prepare($sql);

    // Bind the parameters
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':message', $message);
    $stmt->bindParam(':name', $name);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Your query has been submitted successfully!'); window.location.href='about.php';</script>";
    } else {
        echo "<script>alert('There was an error submitting your query. Please try again.');</script>";
    }
}
?>

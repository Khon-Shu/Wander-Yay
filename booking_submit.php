<?php
session_start();
include('config.php');

if(isset($_POST['book'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $package_id = $_POST['package_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $message = $_POST['message'];

    // Insert booking data into the database
    $sql = "INSERT INTO bookings (user_email, package_id, full_name, start_date, end_date, message) 
            VALUES (:email, :package_id, :full_name, :start_date, :end_date, :message)";
    
    $stmt = $db->prepare($sql);
    $stmt->bindParam(":email", $email, PDO::PARAM_STR);
    $stmt->bindParam(":package_id", $package_id, PDO::PARAM_INT);
    $stmt->bindParam(":full_name", $full_name, PDO::PARAM_STR);
    $stmt->bindParam(":start_date", $start_date, PDO::PARAM_STR);
    $stmt->bindParam(":end_date", $end_date, PDO::PARAM_STR);
    $stmt->bindParam(":message", $message, PDO::PARAM_STR);

    if($stmt->execute()){
        echo "<script>alert('Booking successful! We will contact you shortly.'); window.location.href='Home.php';</script>";
    } else {
        echo "<script>alert('Failed to book the package. Please try again.');</script>";
    }
}
?>

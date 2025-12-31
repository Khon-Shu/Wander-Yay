<?php
session_start();
include('config.php');

if (isset($_POST['send'])) {
    $name = $_POST['name'];  
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $package_id = $_POST['package_id'];
    $arrival = $_POST['arrival'];
    $leaving = $_POST['leaving'];
    $guests = $_POST['guests'];

    // Handle features (if any)
    $features = isset($_POST['features']) ? $_POST['features'] : []; 

    $errors = [];

    // Validate Name
    if (empty($name) || !preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Invalid name (only letters and spaces allowed).";
    }

    // Validate Email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // Validate Phone Number
    if (empty($phone) || !is_numeric($phone) || strlen($phone) < 10) {
        $errors[] = "Invalid phone number (minimum 10 digits).";
    }

    // Validate Address
    if (empty($address)) {
        $errors[] = "Address cannot be empty.";
    }

    // Validate Number of Guests
    if (empty($guests) || !is_numeric($guests) || $guests < 1) {
        $errors[] = "Invalid number of guests (at least 1).";
    }

    // Validate Arrival and Leaving Dates
    if (empty($arrival) || empty($leaving) || $arrival >= $leaving) {
        $errors[] = "Leaving date should be after arrival date.";
    }

    // If there are errors, don't insert the data
    if (count($errors) > 0) {
        foreach ($errors as $error) {
            echo "<script>alert('$error');</script>";
        }
        exit; 
    } else {
        // Proceed with booking logic if no errors
        $sql = "INSERT INTO bookings (email, package_id, name, address, phone, arrival, leaving, guests) 
                VALUES (:email, :package_id, :name, :address, :phone, :arrival, :leaving, :guests)";
        
        $stmt = $db->prepare($sql);

        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $stmt->bindParam(":package_id", $package_id, PDO::PARAM_INT);
        $stmt->bindParam(":name", $name, PDO::PARAM_STR); 
        $stmt->bindParam(":address", $address, PDO::PARAM_STR); 
        $stmt->bindParam(":phone", $phone, PDO::PARAM_STR);  
        $stmt->bindParam(":arrival", $arrival, PDO::PARAM_STR);
        $stmt->bindParam(":leaving", $leaving, PDO::PARAM_STR);
        $stmt->bindParam(":guests", $guests, PDO::PARAM_INT); 

        if ($stmt->execute()) {
            // Get the last inserted booking ID
            $booking_id = $db->lastInsertId();

            // Insert selected features into the booking_features table
            if (!empty($features)) {
                $insert_features_sql = "INSERT INTO booking_features (booking_id, feature_id) VALUES (:booking_id, :feature_id)";
                $feature_stmt = $db->prepare($insert_features_sql);

                foreach ($features as $feature_id) {
                    $feature_stmt->bindParam(":booking_id", $booking_id, PDO::PARAM_INT);
                    $feature_stmt->bindParam(":feature_id", $feature_id, PDO::PARAM_INT);
                    $feature_stmt->execute();
                }
            }

            echo "<script>alert('Booking successful! We will contact you shortly.'); window.location.href='Home.php';</script>";
        } else {
            echo "<script>alert('Failed to book the package. Please try again.');</script>";
        }
    }
}

?>

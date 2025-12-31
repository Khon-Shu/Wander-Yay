<?php
    session_start();
    include('config.php'); 
    if(strlen($_SESSION["login"]) == 0){
        header("location:index.php");
    }
    else 

    $sql = "SELECT * FROM aboutus where id=1";
    $query = $db->prepare($sql);
    $query->execute();
    $msg=$query->fetchAll(PDO::FETCH_OBJ);

    $sql2 = "SELECT * FROM contactus where id=1";
    $query2 = $db->prepare($sql2);
    $query2->execute();
    $msg2=$query2->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/About.css">
    <title>About Us | WanderYay</title>
</head>
<body>

    <!-- Background Video -->
    <video autoplay loop muted id="bg-video">
        <source src="Bg-video.mp4" type="video/mp4">
        Background video not supported.
    </video>

    <!-- Header -->
    <header>
        <div class="logo"><a href="Home.php"><img src="images/logo.png" alt="logo"></a></div>
        <a href="Home.php" class="brand">WanderYay</a>
        <div class="navigation">
            <div class="navigation-items">
                <a href="Home.php">Home</a>
                <a href="about.php" id="about-link">About</a> <!-- Active link will be here -->
                <a href="package.php">Package</a>
                <a href="Book.php">Book</a>
            </div>
        </div>
        <button class="logout" onclick="window.location.href='logout.php'">Logout</button>
    </header>

    <!-- About Us Section with Blur Background Box -->
    <div class="about-container">
        <div class="blur-box">
            <h1>Welcome to WanderYay!</h1>
            <p>
            <?php echo $msg[0]->Introduction ?>
            </p>

            <h3>Our Mission</h3>
            <p> <?php echo $msg[0]->OurMission ?></p>

            <h3>Why Choose WanderYay?</h3>
            <?php echo $msg[0]->Whychoose ?>
            <!-- Contact Information Section -->
            <div class="contact-info">
                <h3>Contact Us</h3>
                <div class="contact-details">
                    <div class="contact-number">
                        <img src="images/Phone.png" alt="Phone-img">
                        <strong><?php echo $msg2[0]->number?></strong>
                    </div>
                    <div class="contact-item">
                        <img src="images/Email.png" alt="Email">
                        <strong><a href="mailto:wanderyay@gmail.com" target="_blank"><?php echo $msg2[0]->email ?></a></strong>
                    </div>
                    <div class="contact-item">
                        <img src="images/Address.png" alt="Address">
                        <strong><span><?php echo $msg2[0]->address?></span></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Query Box Section -->
<div class="query-container">
    <div class="query-box">
        <h2>Have a Question?</h2>
        <p>If you have any questions or concerns, feel free to ask. We will get back to you as soon as possible!</p>
        
        <!-- Query Form -->
        <form action="queriessubmission.php" method="POST">
            
            <div class="form-group">
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea id="message" name="message" rows="4" placeholder="Write your question or feedback here" required></textarea>
            </div>
            <button type="submit" class="submit-btn">Submit Query</button>
        </form>
    </div>
</div>


    <!-- JavaScript to know which nav item we're in -->
    <script>
        const currentLocation = window.location.pathname;
        const navLinks = document.querySelectorAll('.navigation-items a');

        navLinks.forEach(link => {
            if (currentLocation.includes(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });

        
    function validateEmail() {
        const email = document.getElementById("email").value;
        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; 

        if (!email.match(emailPattern)) {
            alert("Please enter a valid email address.");
            return false;  
        }

        return true;  
    }
    </script>
</body>
</html>

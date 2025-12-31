<?php
session_start();
include('config.php'); 

// Check if user is logged in
if (strlen($_SESSION["login"]) == 0) {
    header("location:index.php");
    exit;
} else {
    if(isset($_GET['id'])) {
        $package_id = $_GET['id'];
    
        // Prepare the SQL query to fetch the specific package based on the ID
        $sql = "SELECT * FROM package WHERE id = :package_id";
        $query = $db->prepare($sql);
        $query->bindParam(':package_id', $package_id, PDO::PARAM_INT);
        $query->execute();
        
        // Fetch the package data
        $package = $query->fetch(PDO::FETCH_OBJ);
        
        // Check if the package exists
        if (!$package) {
            echo "Package not found.";
            exit;
        }
    } else {
        echo "No package choosen.";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Book.css">
    
    
    <title>Book</title>
</head>
<body>

    <video autoplay loop muted id="bg-video">
        <source src="Bg-video.mp4" type="video/mp4">
        Background video
    </video>
    <header>

         <!-- Nav -->

         <div class="logo"><a href="Home.php"><img src="images/logo.png" alt="logo"></a></div>
         <a href="Home.php" class="brand">WanderYay</a>
         <div class="navigation">
             
             <div class="navigation-items">
                <div class="navigation-items">
                    <a href="Home.php">Home</a>
                    <a href="about.php">About</a>
                    <a href="package.php">Package</a> 
                    <a href="Book.php">Book</a>  
             </div>
         </div>

         <button class="logout" onclick="window.location.href='logout.php'">Logout</button>

           <!-- JavaScript to know which nav item we're in -->
    <script>
        const currentLocation = window.location.pathname;
        const navLinks = document.querySelectorAll('.navigation-items a');

        navLinks.forEach(link => {
            if (currentLocation.includes(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });

    </script>

    </header>

     
    
    <div class="heading">
        <h1>Book now</h1>
    </div>
    <h1 class="heading-title">Book your trip!!</h1>
    <div class="package-details">
    <div class="package-details-box">
        <?php if ($package): ?>
            <div class="image">
                <img src="<?php echo htmlspecialchars($package->image); ?>" alt="Package Image">
            </div>

            <div class="package-details-box">
                <h3><?php echo htmlspecialchars($package->package); ?></h3>
                <p class="description"><?php echo htmlspecialchars($package->description); ?></p>

                <p class="features"><?php echo htmlspecialchars($package->features); ?></p>

                <div class="price-value">Price: <?php echo htmlspecialchars($package->price); ?></div>
            </div>
        <?php else: ?>
            <p>Package not available.</p>
        <?php endif; ?>
    </div>
</div>    
    
    <section class="booking">
    
        <form action="booking.php" method="post" class="book-form">
            <div class="flex">
                <input type="hidden" name="package_id" value="<?php echo $package->id; ?>">

                <div class="inputBox">
                    <span>Name:</span>
                    <input type="text" placeholder="enter your name" name="name">
                </div>
                <div class="inputBox">
                    <span>Email:</span>
                    <input type="email" placeholder="enter your email" name="email">
                </div>
                <div class="inputBox">
                    <span>Number:</span>
                    <input type="number" placeholder="enter your number" name="phone">
                </div>
                <div class="inputBox">
                    <span>Address:</span>
                    <input type="text" placeholder="enter your address" name="address">
                </div>
                <div class="inputBox">
                    <span>How many :</span>
                    <input type="number" placeholder="number of guests" name="guests">
                </div>
                <div class="inputBox">
                    <span>Arrivals:</span>
                    <input type="date" name="arrival">
                </div>
                <div class="inputBox">
                    <span>Leaving:</span>
                    <input type="date" name="leaving">
                </div>
            </div>
            <input type="submit" value="submit" class="submit-btn" name="send">
        </form> 
    </section>
    <!--book section ends--> 
    <!--client side validation-->
    <script>
    document.querySelector("form").addEventListener("submit", function(event) {
        let valid = true;
        let errorMessage = '';

        const name = document.querySelector("input[name='name']").value;
        if (!name || !/^[a-zA-Z\s]+$/.test(name)) {
            valid = false;
            errorMessage += "Please enter a valid name (only letters and spaces allowed).\n";
        }

        const email = document.querySelector("input[name='email']").value;
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        if (!email || !emailPattern.test(email)) {
            valid = false;
            errorMessage += "Please enter a valid email address.\n";
        }

        const phone = document.querySelector("input[name='phone']").value;
        if (!phone || isNaN(phone) || phone.length < 10) {
            valid = false;
            errorMessage += "Please enter a valid phone number (minimum 10 digits).\n";
        }

        const address = document.querySelector("input[name='address']").value;
        if (!address) {
            valid = false;
            errorMessage += "Address cannot be empty.\n";
        }

        const guests = document.querySelector("input[name='guests']").value;
        if (!guests || isNaN(guests) || guests < 1) {
            valid = false;
            errorMessage += "Please enter a valid number of guests (at least 1).\n";
        }

        const arrival = new Date(document.querySelector("input[name='arrival']").value);
        const leaving = new Date(document.querySelector("input[name='leaving']").value);
        if (arrival >= leaving) {
            valid = false;
            errorMessage += "Leaving date should be after the arrival date.\n";
        }

        if (!valid) {
            alert(errorMessage);
            event.preventDefault();  
        }
    });
    </script>

</body>
</html>

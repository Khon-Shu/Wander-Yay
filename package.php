<?php
    session_start();
    include('config.php'); 
    if(strlen($_SESSION["login"]) == 0){
        header("location:index.php");
    }
    else

    // Fetch all packages at once
    $sql = "SELECT * FROM package";
    $query = $db->prepare($sql);
    $query->execute();
    $packages = $query->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <link rel="shortcut icon" type="x-icon" href="images/logo.png">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Package</title>
   <link rel="stylesheet" href="css/package.css">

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
                <a href="my_bookings.php">My Bookings</a>
            </div>
        </div>

        <button class="logout" onclick="window.location.href='logout.php'">Logout</button>

    </header>
<!-- header section ends -->

<!--packages section starts-->

<div class="heading">
   <h1>packages</h1>
</div>

<h1 class="heading">Top Destinations</h1>
<div class="book-section">
    <?php foreach ($packages as $package): ?>
        <div class="book-box">
            <div class="image">
                <img src="<?php echo $package->image ?>" alt="">
            </div>
            <div class="content">
                <h3><?php echo $package->package?></h3>
                <p><?php echo $package->description ?></p>
                <a href="book.php?id=<?php echo $package->id; ?>" class="book-now">Book now</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!--packages section ends--> 

<!-- swiper js link  -->
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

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

</body>
</html>

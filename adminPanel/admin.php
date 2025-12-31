<?php
session_start();
include('../config.php');
if(strlen($_SESSION["admin"]) == 0){
    header("location:../index.php");
   
}

// Fetch the data for dashboard
$sql = "SELECT COUNT(*) AS total_rows FROM package;";
$query = $db->prepare($sql);
$query->execute();
$packages = $query->fetchAll(PDO::FETCH_OBJ);

$sql1 = "SELECT COUNT(*) AS total_rows FROM queries;";
$query1 = $db->prepare($sql1);
$query1->execute();
$queries = $query1->fetchAll(PDO::FETCH_OBJ);

$sql4 = "SELECT COUNT(*) AS total_rows FROM bookings;"; 
$query4 = $db->prepare($sql4);
$query4->execute();
$bookings = $query4->fetchAll(PDO::FETCH_OBJ);


$sql2 = "SELECT COUNT(*) AS total_rows FROM login WHERE admin=1;";
$query2 = $db->prepare($sql2);
$query2->execute();
$admin = $query2->fetchAll(PDO::FETCH_OBJ);

$sql3 = "SELECT COUNT(*) AS total_rows FROM login WHERE admin=0;";
$query3 = $db->prepare($sql3);
$query3->execute();
$user = $query3->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-panel">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="admin.php" class="nav-link">Dashboard</a></li>
                    <li><a href="Aboutus.php" class="nav-link">About us</a></li>
                    <li><a href="packageedit.php" class="nav-link">Package</a></li>
                    <li><a href="bookings.php" class="nav-link">Booking</a></li>
                    <li><a href="see-review.php" class="nav-link">Reviews</a></li>
                    <li><a href="queries.php" class="nav-link">Queries</a></li>
                    <li><a href="../logout.php" class="nav-link">Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header>
                <h1>Welcome to the Admin Panel</h1>
            </header>
            <section id="dashboard">
                <h2>Dashboard</h2>
                <div class="flex-container">
                    <div class="flex-item">Total Packages: <?= isset($packages[0]->total_rows) ? $packages[0]->total_rows : 0 ?></div>
                    <div class="flex-item">Total Queries: <?= isset($queries[0]->total_rows) ? $queries[0]->total_rows : 0 ?></div>
                    <div class="flex-item">Total Bookings: <?= isset($bookings[0]->total_rows) ? $bookings[0]->total_rows : 0 ?></div>
                </div>
            </section>
            <section id="users">
                <h2>Users</h2>
                <div class="flex-container">
                    <div class="flex-item">Total Admin: <?= isset($admin[0]->total_rows) ? $admin[0]->total_rows : 0 ?></div>
                    <div class="flex-item">Total Users: <?= isset($user[0]->total_rows) ? $user[0]->total_rows : 0 ?></div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Highlight the current link
        document.addEventListener('DOMContentLoaded', () => {
            const currentLocation = window.location.pathname.split('/').pop(); // Get the current file name
            const navLinks = document.querySelectorAll('.nav-link');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentLocation) {
                    link.classList.add('active'); // Add 'active' class to the current link
                }
            });
        });
    </script>
</body>
</html>

<?php
session_start();
include('../config.php');

// Fetch all packages
$query = "SELECT * FROM package";
$result = $db->query($query);

// Add new package functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_package'])) {
    $package = $_POST['package'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $features = $_POST['features'];
    $image = 'images/'.$_FILES['image']['name'];
    $target = "../images/" . basename($image);

    // Insert into the database
    $sql = "INSERT INTO package (package, description, price, features, image) VALUES (:package, :description, :price, :features, :image)";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':package', $package);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':features', $features);
    $stmt->bindParam(':image', $image);
    

    if ($stmt->execute()) {
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        header('Location: packageedit.php');
    } else {
        echo "Error: Could not add package.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/adminPackage.css">
</head>
<body>

<div class="admin-panel">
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

    <main class="main-content">
        <header>
            <h1>Manage Packages</h1>
        </header>

        <!-- Form for Adding a New Package -->
        <section id="add-package-form">
            <h2>Add New Package</h2>
            <form method="POST" enctype="multipart/form-data">
                <label for="package">Package Title:</label>
                <input type="text" name="package" id="package" required><br><br>

                <label for="description">Description:</label>
                <textarea name="description" id="description" required></textarea><br><br>

                <label for="price">Price:</label>
                <input type="number" name="price" id="price" required><br><br>

                <label for="features">Features</label>
                <input type="text" name="features" id="features" required><br><br>
                    

                <label for="image">Image:</label>
                <input type="file" name="image" id="image" required><br><br>

                <button type="submit" name="add_package">Add Package</button>
            </form>
        </section>

    </main>
</div>

<script>
        // Highlight the current link
        document.addEventListener('DOMContentLoaded', () => {
            const currentLocation = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-link');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentLocation) {
                    link.classList.add('active'); 
                }
            });
        });
    </script>

</body>
</html>
<?php
session_start();
include('../config.php');

// Fetch all packages
$query = "SELECT * FROM package";
$result = $db->query($query);



// Edit existing package functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_package'])) {
    $id = $_POST['id'];
    $packageName = $_POST['package'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $features = $_POST['features'];
    $image = $_FILES['image']['name'] ? 'images/'.$_FILES['image']['name'] : $_POST['existing_image'];

    $target = "../images/" . basename($image);

    // Update the package
    $sql = "UPDATE package SET package = :package, description = :description, price = :price, features = :features, image = :image WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':package', $packageName);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':features', $features);
    $stmt->bindParam(':image', $image);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        if ($_FILES['image']['name']) {
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }
        header('Location: packageedit.php');
    } else {
        echo "Error: Could not update package.";
    }
}

// Delete package functionality
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql = "DELETE FROM package WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        header('Location: packageedit.php');
    } else {
        echo "Error: Could not delete package.";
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

            <a href="packageadd.php"><button>Add Package</button></a>
        </header>

        <!-- View and Edit Existing Packages -->
        <section id="manage-packages">
            <h2>Existing Packages</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Features</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Loop through each package and display them
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row['package']) . "</td>
                                <td>" . htmlspecialchars($row['description']) . "</td>
                                <td>" . htmlspecialchars($row['price']) . "</td>
                                <td>" . htmlspecialchars($row['features']) . "</td>
                                <td>" . htmlspecialchars($row['image']) . "</td>
                                
                                <td>
                                    <a href='packageedit.php?edit_id=" . $row['id'] . "'>Edit</a>
                                    <a href='packageedit.php?delete_id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete?\")'>Delete</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <!-- Edit Package Form (If Edit is Selected) -->
        <?php
        if (isset($_GET['edit_id'])) {
            $id = $_GET['edit_id'];
            $query = "SELECT * FROM package WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $package = $stmt->fetch(PDO::FETCH_ASSOC);
        ?>
            <section id="edit-package-form">
                <h2>Edit Package</h2>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $package['id'] ?>">

                    <label for="package">Package Title:</label>
                    <input type="text" name="package" id="package" value="<?= htmlspecialchars($package['package']) ?>" required><br><br>

                    <label for="description">Description:</label>
                    <textarea name="description" id="description" required><?= htmlspecialchars($package['description']) ?></textarea><br><br>

                    <label for="price">Price:</label>
                    <input type="text" name="price" id="price" value="<?= htmlspecialchars($package['price']) ?>" required><br><br>

                    <label for="features">Features</label>
                    <input type="text" name="features" id="features" value="<?= htmlspecialchars($package['features']) ?>" required><br><br>
                    
                    <label for="image">Image:</label>
                    <input type="file" name="image" id="image"><br><br>
                    <img src="../<?= $package['image'] ?>" alt="Current Image" width="100"><br><br>

                    <input type="hidden" name="existing_image" value="<?= $package['image'] ?>">

                    <button type="submit" name="edit_package">Save Changes</button>
                </form>
            </section>
        <?php } ?>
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

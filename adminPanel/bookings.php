<?php
session_start();
include('../config.php');

// Check if the user is logged in as admin
if(strlen($_SESSION["admin"]) == 0){
    header("location:../index.php"); 
} else {
    // Fetch the bookings from the database
    $sql = "SELECT id, package_id, name, email, address, arrival, leaving, phone, guests, status FROM bookings";
    $query = $db->prepare($sql);
    $query->execute();
    $bookings = $query->fetchAll(PDO::FETCH_OBJ);

    // Handle delete query
    if(isset($_GET['delete_id'])){
        $delete_id = $_GET['delete_id'];

        // SQL query to delete the booking by id
        $delete_sql = "DELETE FROM bookings WHERE id = ?";
        $delete_query = $db->prepare($delete_sql);
        $delete_query->execute([$delete_id]);

        // Redirect back to the same page to reflect changes
        header("Location: bookings.php");
    }

    // Handle confirm or reject query
    if(isset($_GET['action_id']) && isset($_GET['action'])){
        $action_id = $_GET['action_id'];
        $action = $_GET['action'];

        // SQL query to update the status of the booking by id
        if ($action == 'confirm' || $action == 'reject') {
            $update_sql = "UPDATE bookings SET status = ? WHERE id = ?";
            $update_query = $db->prepare($update_sql);
            $update_query->execute([$action, $action_id]);

            // Redirect back to the same page to reflect changes
            header("Location: bookings.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Bookings</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/queries.css">
</head>
<body>
    <div class="admin-panel">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="admin.php" class="nav-link">Dashboard</a></li>
                    <li><a href="Aboutus.php" class="nav-link">About Us</a></li>
                    <li><a href="packageedit.php" class="nav-link">Package</a></li>
                    <li><a href="bookings.php" class="nav-link">Bookings</a></li>
                    <li><a href="see-review.php" class="nav-link">Reviews</a></li>
                    <li><a href="queries.php" class="nav-link">Queries</a></li>
                    <li><a href="../logout.php" class="nav-link">Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="admin-content">
            <h1>Bookings</h1>

            <!-- Table to Display Bookings -->
            <table class="query-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Package ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Arrival</th>
                        <th>Leaving</th>
                        <th>Phone</th>
                        <th>Guests</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $booking): ?>
                    <tr>
                        <td><?= $booking->id ?></td>
                        <td><?= $booking->package_id ?></td>
                        <td><?= $booking->name ?></td>
                        <td><?= $booking->email ?></td>
                        <td><?= $booking->address ?></td>
                        <td><?= $booking->arrival ?></td>
                        <td><?= $booking->leaving ?></td>
                        <td><?= $booking->phone ?></td>
                        <td><?= $booking->guests ?></td>
                        <td><?= ucfirst($booking->status) ?></td> <!-- Display status (confirm, reject, or pending) -->
                        <td>
                            <!-- Delete Button -->
                            <a href="?delete_id=<?= $booking->id ?>" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>

                            <!-- Confirm Button -->
                            <?php if ($booking->status !== 'confirmed'): ?>
                                <a href="?action_id=<?= $booking->id ?>&action=confirm" onclick="return confirm('Are you sure you want to confirm this booking?')">Confirm</a>
                            <?php endif; ?>

                            <!-- Reject Button -->
                            <?php if ($booking->status !== 'rejected'): ?>
                                <a href="?action_id=<?= $booking->id ?>&action=reject" onclick="return confirm('Are you sure you want to reject this booking?')">Reject</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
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

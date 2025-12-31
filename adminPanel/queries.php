<?php
session_start();
include('../config.php');

// Check if the user is logged in as admin
if(strlen($_SESSION["admin"]) == 0){
    header("location:../index.php"); 
}
else {
    // Fetch the queries from the database
    $sql = "SELECT * FROM queries";
    $query = $db->prepare($sql);
    $query->execute();
    $queries = $query->fetchAll(PDO::FETCH_OBJ);

    // Handle delete query
    if(isset($_GET['delete_id'])){
        $delete_id = $_GET['delete_id'];

        // SQL query to delete the query by ID
        $delete_sql = "DELETE FROM queries WHERE id = ?";
        $delete_query = $db->prepare($delete_sql);
        $delete_query->execute([$delete_id]);

        // Redirect back to the same page to reflect changes
        header("Location: queries.php");
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queries</title>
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
    <div class="admin-content">
        <h1>Queries</h1>

        <!-- Table to Display Queries -->
        <table class="query-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th> 
                    <th>Email</th>
                    <th>Message</th>
                    <th>Action</th> 
                </tr>
            </thead>
            <tbody>
                <?php foreach($queries as $query): ?>
                    <tr>
                        <td><?= $query->id ?></td>
                        <td><?= $query->name ?></td> 
                        <td><?= $query->email ?></td>
                        <td><?= $query->message ?></td>
                        <td>
                            <!-- Delete Button -->
                            <a href="?delete_id=<?= $query->id ?>" onclick="return confirm('Are you sure you want to delete this query?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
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

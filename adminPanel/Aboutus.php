<?php
session_start();
include('../config.php');
if (strlen($_SESSION["admin"]) == 0) {
    header("location:../index.php");
    exit;
} else {
    // Fetch About Us data
    $query = "SELECT * FROM aboutus WHERE id = 1";
    $result = $db->query($query);
    $aboutUs = $result->fetch(PDO::FETCH_OBJ); // Use fetch instead of fetchAll for a single row

    // Fetch Contact Us data
    $query2 = "SELECT * FROM contactus WHERE id = 1";
    $result2 = $db->query($query2);
    $contactUs = $result2->fetch(PDO::FETCH_OBJ); // Use fetch instead of fetchAll for a single row

    // Handle About Us form submission
    if (isset($_POST['edit_aboutus'])) {
        $Introduction = $_POST['Introduction'] ?? '';
        $OurMission = $_POST['OurMission'] ?? '';
        $Whychoose = $_POST['Whychoose'] ?? '';

        // Validate inputs to avoid empty fields
        if (!empty($Introduction) && !empty($OurMission) && !empty($Whychoose)) {
            $updateQuery = "UPDATE aboutus SET Introduction = ?, OurMission = ?, Whychoose = ? WHERE id = 1";
            $stmt = $db->prepare($updateQuery);
            if ($stmt->execute([$Introduction, $OurMission, $Whychoose])) {
                // Refresh the data after updating
                $query = "SELECT * FROM aboutus WHERE id = 1";
                $result = $db->query($query);
                $aboutUs = $result->fetch(PDO::FETCH_OBJ);
            }
        } else {
            echo "<script>alert('All fields are required!');</script>";
        }
    }

    // Handle Contact Us form submission
    if (isset($_POST['edit_contactus'])) {
        $Phone = $_POST['Phone'] ?? '';
        $Email = $_POST['Email'] ?? '';
        $Address = $_POST['Address'] ?? '';

        // Validate inputs to avoid empty fields
        if (!empty($Phone) && !empty($Email) && !empty($Address)) {
            $updateQuery2 = "UPDATE contactus SET number = ?, email = ?, address = ? WHERE id = 1";
            $stmt2 = $db->prepare($updateQuery2);
            $stmt2->execute([$Phone, $Email, $Address]);
        } else {
            echo "<script>alert('All fields are required!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About Us</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body style="background-color: #f4f4f4">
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
                <h1>Edit About Us</h1>
            </header>
            <section id="edit_aboutus">
                <div class="form-container">
                    <form method="POST">
                        <div class="form-inner">
                            <label for="Introduction">Introduction:</label><br>
                            <textarea id="Introduction" name="Introduction" placeholder="Please enter introduction..." required><?php 
                                echo isset($_POST['Introduction']) ? htmlspecialchars($_POST['Introduction'], ENT_QUOTES, 'UTF-8') : $aboutUs->Introduction;
                            ?></textarea><br>

                            <label for="OurMission">Our Mission:</label><br>
                            <textarea id="OurMission" name="OurMission" placeholder="Please enter mission..." required><?php 
                                echo isset($_POST['OurMission']) ? htmlspecialchars($_POST['OurMission'], ENT_QUOTES, 'UTF-8') : $aboutUs->OurMission;
                            ?></textarea><br>

                            <label for="Whychoose">Why Choose us?</label><br>
                            <textarea id="Whychoose" name="Whychoose" placeholder="Please enter message..." required><?php 
                                echo isset($_POST['Whychoose']) ? htmlspecialchars($_POST['Whychoose'], ENT_QUOTES, 'UTF-8') : $aboutUs->Whychoose;
                            ?></textarea><br>

                            <button type="submit" name="edit_aboutus">Save</button>
                        </div>
                    </form>
                </div>
            </section>

            <header style="margin-top: 50px">
                <h1>Edit Contact Us</h1>
            </header>

            <section id="edit_contactus">
                <div class="form-container">
                    <form method="POST">
                        <div class="form-inner">
                            <label for="Phone">Phone:</label><br>
                            <input id="Phone" name="Phone" value="<?php 
                                echo htmlspecialchars(isset($_POST['Phone']) ? $_POST['Phone'] : $contactUs->number, ENT_QUOTES, 'UTF-8'); 
                            ?>" required><br>

                            <label for="Email">Email:</label><br>
                            <input id="Email" name="Email" value="<?php 
                                echo htmlspecialchars(isset($_POST['Email']) ? $_POST['Email'] : $contactUs->email, ENT_QUOTES, 'UTF-8'); 
                            ?>" required><br>

                            <label for="Address">Address:</label><br>
                            <input id="Address" name="Address" value="<?php 
                                echo htmlspecialchars(isset($_POST['Address']) ? $_POST['Address'] : $contactUs->address, ENT_QUOTES, 'UTF-8'); 
                            ?>" required><br>

                            <button type="submit" name="edit_contactus">Save</button>
                        </div>
                    </form>
                </div>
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

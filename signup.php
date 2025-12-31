<?php
// Check if there are error or success messages passed from process.php
$errors = isset($_GET['errors']) ? unserialize($_GET['errors']) : [];
$success_message = isset($_GET['success']) ? $_GET['success'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up page</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <div class="loginbody">
            <form action="process.php" method="post" id="signupForm">
                <h1>Sign Up</h1>

                <!-- Error Display (SweetAlert for errors) -->
                <?php if (!empty($errors)): ?>
                    <script>
                        Swal.fire({
                            'title': 'Error!',
                            'text': '<?php echo implode('<br>', $errors); ?>',
                            'icon': 'error'
                        });
                    </script>
                <?php endif; ?>

                <div class="input_box">
                    <input type="text" name="firstname" id="firstname" placeholder="First Name" required>
                </div>
                <div class="input_box">
                    <input type="text" name="lastname" id="lastname" placeholder="Last Name" required>
                </div>
                <div class="input_box">
                    <input type="text" name="username" id="username" placeholder="Username" required>
                </div>
                <div class="input_box">
                    <input type="email" name="email" id="email" placeholder="Email" required>
                </div>
                <div class="input_box">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                </div>
                <div class="input_box">
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                </div>
                <button type="submit" id="register" name="create" class="btn">Sign Up</button>

                <div class="register_link">
                    <p>Already have an account?
                    <a href="index.php">Login</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Client-side validation
        document.getElementById("signupForm").onsubmit = function(event) {
            let errors = [];

            // Get the values of the input fields
            const firstname = document.getElementById("firstname").value;
            const lastname = document.getElementById("lastname").value;
            const username = document.getElementById("username").value;
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;

            // Check if all fields are filled out
            if (!firstname || !lastname || !username || !email || !password || !confirmPassword) {
                errors.push("All fields are required.");
            }

            // Validate email format
            const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!email.match(emailPattern)) {
                errors.push("Please enter a valid email.");
            }

            // Validate password strength
            const passwordPattern = /^(?=.*[0-9]).{6,}$/; // At least 6 characters with a number
            if (!password.match(passwordPattern)) {
                errors.push("Password must be at least 6 characters long and contain at least one number.");
            }

            // Check if password and confirm password match
            if (password !== confirmPassword) {
                errors.push("Passwords do not match.");
            }

            // If there are errors, prevent form submission and show them
            if (errors.length > 0) {
                event.preventDefault(); // Prevent form submission
                Swal.fire({
                    title: 'Error!',
                    text: errors.join('<br>'),
                    icon: 'error'
                });
            }
        };
    </script>
</body>
</html>

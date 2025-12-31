<?php
require_once('config.php');

// Initialize error array to store validation errors
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize form input data
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $username = htmlspecialchars($_POST['username']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Server-side validation
    if (empty($firstname) || empty($lastname) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = 'All fields are required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (strlen($password) < 6 || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must be at least 6 characters long and contain at least one number.';
    }

    if (empty($errors)) {
        // Check if the username or email already exists in the database
        $stmt = $db->prepare("SELECT * FROM login WHERE username = :username OR email = :email");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $errors[] = 'Username or Email already exists.';
        }
    }

    // If no validation errors, insert the user into the database
    if (empty($errors)) {
        // Hash the password before storing it in the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL query to insert data into the login table
        $sql = "INSERT INTO login (firstname, lastname, username, email, password) VALUES (?, ?, ?, ?, ?)";
        $stmtinsert = $db->prepare($sql);
        $result = $stmtinsert->execute([$firstname, $lastname, $username, $email, $hashed_password]);

        if ($result) {
            // Redirect with a success message if the registration is successful
            header("Location: signup.php?success=Registration successful! You can now log in.");
            exit();
        } else {
            $errors[] = 'There was an error while saving your data.';
        }
    }
}

// If there are errors, return them to the signup page
if (!empty($errors)) {
    header("Location: signup.php?errors=" . urlencode(serialize($errors)));
    exit();
}

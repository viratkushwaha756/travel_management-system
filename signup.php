<?php
include('db.php'); // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form inputs and sanitize them
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $userId = mysqli_real_escape_string($conn, $_POST['userid']); // Get the user ID
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email already exists
    $checkQuery = "SELECT * FROM users WHERE email='$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Email already registered.'); window.location.href='signup.php';</script>";
        exit();
    }

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $query = "INSERT INTO users (user_id, username, email, password) 
              VALUES ('$userId', '$name', '$email', '$hashedPassword')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Signup successful! Please login.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Error: Unable to register.'); window.location.href='signup.php';</script>";
    }
} else {
    echo "<script>alert('Invalid access.'); window.location.href='signup.php';</script>";
}
?>

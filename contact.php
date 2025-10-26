<?php
session_start();
include('db.php');

// Enable error reporting for debugging purposes
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check for connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data and escape
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $query = $conn->real_escape_string($_POST['query']);  // New field
    $message = $conn->real_escape_string($_POST['message']);

    // Check if required fields are empty
    if (empty($name) || empty($email) || empty($query) || empty($message)) {
        echo "<script>alert('All fields are required.'); window.location.href = 'contact.html';</script>";
        exit();
    }

    // Insert data into contact_messages table
    $sql = "INSERT INTO contact_messages (name, email, query, message, created_at)
            VALUES ('$name', '$email', '$query', '$message', NOW())";

    // Check if the query is successful
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Your message has been sent successfully!');
                window.location.href = 'contact.html';
              </script>";
    } else {
        // If the query fails, display a more detailed error message
        echo "<script>
                alert('Error: " . $conn->error . "');
                window.location.href = 'contact.html';
              </script>";
    }
}

// Close connection
$conn->close();
?>

<?php
$bookingSuccess = false;
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "travel_db";
    $port=3307;

    $conn = new mysqli($host, $username, $password, $database,$port);

    if ($conn->connect_error) {
        $errorMsg = "Connection failed: " . $conn->connect_error;
    } else {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $destination = $conn->real_escape_string($_POST['destination']);
        $travel_date = $conn->real_escape_string($_POST['travel_date']);
        $num_people = (int)$_POST['num_people'];
        $total_price = (float)$_POST['total_price'];
        $message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

        $sql = "INSERT INTO bookings (name, email, destination, travel_date, num_people, total_price, message)
                VALUES ('$name', '$email', '$destination', '$travel_date', $num_people, $total_price, '$message')";

        if ($conn->query($sql) === TRUE) {
            $bookingSuccess = true;
        } else {
            $errorMsg = "Error: " . $conn->error;
        }

        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoTrip - Home</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/f30fac2c61.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }
       
        .booking-form-popup {
            position: fixed;
            top: 20%;
            left: 35%;
            width: 30%;
            background-color: white;
            border: 2px solid #ccc;
            padding: 20px;
            box-shadow: 0 0 10px #000;
            z-index: 9999;
        }
        .booking-form input, .booking-form textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
        }
        .booking-form button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            margin-right: 10px;
        }
        .booking-form button:hover {
            background-color: #2980b9;
        }
        .success-msg, .error-msg {
            text-align: center;
            padding: 15px;
            margin: 20px auto;
            width: 60%;
        }
        .success-msg {
            background-color: #d4edda;
            color: #155724;
        }
        .error-msg {
            background-color: #f8d7da;
            color: #721c24;
        }
        .booknow-btn {
            background-color: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            font-size: 18px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            margin: 20px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .booknow-btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<nav>
    <div class="logo"><h1>Go<span>Trip</span></h1></div>
    <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="package.html">Packages</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="login.html">Login</a></li>
        <li><a href="signup.html">Signup</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
    </ul>
</nav>

<?php if ($bookingSuccess): ?>
    <div class="success-msg">🎉 Booking successful! Thank you for choosing GoTrip.</div>
<?php elseif (!empty($errorMsg)): ?>
    <div class="error-msg">❌ <?php echo $errorMsg; ?></div>
<?php endif; ?>

<button class="booknow-btn" onclick="openBookingForm()">Book Now</button>

<div id="bookingFormPopup" class="booking-form-popup" style="display:none;">
    <form action="book.php" method="POST" class="booking-form">
        <h2>Book Your Trip</h2>
        <input type="text" name="name" placeholder="Your Full Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="destination" placeholder="Destination" required>
        <input type="date" name="travel_date" required>
        <input type="number" name="num_people" placeholder="Number of People" required>
        <input type="number" name="total_price" placeholder="Total Price" required>
        <textarea name="message" placeholder="Additional message (optional)"></textarea>
        <button type="submit">Confirm Booking</button>
        <button type="button" onclick="closeBookingForm()">Cancel</button>
    </form>
</div>

<script>
    function openBookingForm() {
        document.getElementById('bookingFormPopup').style.display = 'block';
    }

    function closeBookingForm() {
        document.getElementById('bookingFormPopup').style.display = 'none';
    }
</script>

</body>


</html>

<?php
session_start();
include('db.php');

// Check if user is logged in and determine their role
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch bookings for the logged-in user
if ($role == 'user') {
    $sql = "SELECT * FROM bookings WHERE user_id = '$user_id'";
} else { // Admin can see all bookings
    $sql = "SELECT * FROM bookings";
}

$result = $conn->query($sql);

// CRUD Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add a new booking (for user)
    if (isset($_POST['add_booking'])) {
        $destination = $_POST['destination'];
        $arrival_date = $_POST['arrival_date'];
        $departure_date = $_POST['departure_date'];

        $sql = "INSERT INTO bookings (user_id, destination, arrival_date, departure_date) 
                VALUES ('$user_id', '$destination', '$arrival_date', '$departure_date')";
        $conn->query($sql);
    }
    
    // Edit booking
    if (isset($_POST['edit_booking'])) {
        $booking_id = $_POST['booking_id'];
        $status = $_POST['status'];

        $sql = "UPDATE bookings SET status = '$status' WHERE id = '$booking_id'";
        $conn->query($sql);
    }

    // Delete booking
    if (isset($_POST['delete_booking'])) {
        $booking_id = $_POST['booking_id'];

        $sql = "DELETE FROM bookings WHERE id = '$booking_id'";
        $conn->query($sql);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="dashboard">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>

        <!-- For User -->
        <?php if ($role == 'user') { ?>
            <h3>Your Bookings</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Destination</th>
                    <th>Arrival Date</th>
                    <th>Departure Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['destination']; ?></td>
                        <td><?php echo $row['arrival_date']; ?></td>
                        <td><?php echo $row['departure_date']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <form action="dashboard.php" method="POST">
                                <button type="submit" name="delete_booking" value="<?php echo $row['id']; ?>">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <h3>Add New Booking</h3>
            <form action="dashboard.php" method="POST">
                <input type="text" name="destination" placeholder="Destination" required>
                <input type="date" name="arrival_date" required>
                <input type="date" name="departure_date" required>
                <button type="submit" name="add_booking">Add Booking</button>
            </form>

        <?php } ?>

        <!-- For Admin -->
        <?php if ($role == 'admin') { ?>
            <h3>All Bookings</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Destination</th>
                    <th>Arrival Date</th>
                    <th>Departure Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo $row['destination']; ?></td>
                        <td><?php echo $row['arrival_date']; ?></td>
                        <td><?php echo $row['departure_date']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <form action="dashboard.php" method="POST">
                                <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                <select name="status">
                                    <option value="Pending" <?php echo $row['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Confirmed" <?php echo $row['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="Canceled" <?php echo $row['status'] == 'Canceled' ? 'selected' : ''; ?>>Canceled</option>
                                </select>
                                <button type="submit" name="edit_booking">Update Status</button>
                                <button type="submit" name="delete_booking" value="<?php echo $row['id']; ?>">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>

    </div>
</body>
</html>

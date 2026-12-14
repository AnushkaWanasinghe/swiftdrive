<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION["user_id"];

if (isset($_GET["vehicle_id"])) {
    $vehicle_id = (int)$_GET["vehicle_id"];
} elseif (isset($_POST["vehicle_id"])) {
    $vehicle_id = (int)$_POST["vehicle_id"];
} else {
    die("Vehicle not selected.");
}

$vehicle_sql = "SELECT * FROM vehicles WHERE vehicle_id='$vehicle_id' AND status='Available'";
$vehicle_result = $conn->query($vehicle_sql);

if ($vehicle_result->num_rows != 1) {
    die("This vehicle is not available.");
}

$vehicle = $vehicle_result->fetch_assoc();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pickup_location = trim($_POST["pickup_location"]);
    $dropoff_location = trim($_POST["dropoff_location"]);
    $pickup_date = $_POST["pickup_date"];
    $return_date = $_POST["return_date"];

    if ($pickup_location == "" || $dropoff_location == "" || $pickup_date == "" || $return_date == "") {
        $message = "Please complete all fields.";
    } elseif ($return_date <= $pickup_date) {
        $message = "Return date must be after the pickup date.";
    } else {

        $check_sql = "SELECT booking_id FROM bookings
                      WHERE vehicle_id='$vehicle_id'
                      AND booking_status IN ('Pending', 'Confirmed')
                      AND pickup_date < '$return_date'
                      AND return_date > '$pickup_date'";

        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $message = "Sorry, this vehicle is already booked for the selected dates.";
        } else {

            $start_date = new DateTime($pickup_date);
            $end_date = new DateTime($return_date);
            $days = $start_date->diff($end_date)->days;

            $total_amount = $days * $vehicle["daily_rate"];
            $booking_reference = "SD" . date("Ymd") . rand(100, 999);

            $pickup_location = $conn->real_escape_string($pickup_location);
            $dropoff_location = $conn->real_escape_string($dropoff_location);

            $insert_sql = "INSERT INTO bookings
            (booking_reference, user_id, vehicle_id, pickup_location, dropoff_location,
            pickup_date, return_date, total_amount, booking_status)
            VALUES
            ('$booking_reference', '$user_id', '$vehicle_id', '$pickup_location', '$dropoff_location',
            '$pickup_date', '$return_date', '$total_amount', 'Pending')";

            if ($conn->query($insert_sql) === TRUE) {
                $message = "success";
            } else {
                $message = "Booking error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Vehicle | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="index.php">Home</a>
            <a href="vehicles.php">Vehicles</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="booking-page">
    <div class="booking-box">

        <?php if ($message == "success") { ?>

            <p class="small-title">BOOKING SUCCESSFUL</p>
            <h1>Your booking is pending</h1>
            <p>
                Booking Reference:
                <strong><?php echo $booking_reference; ?></strong>
            </p>
            <p>
                Total Amount:
                <strong>LKR <?php echo number_format($total_amount, 2); ?></strong>
            </p>

            <a class="primary-btn" href="dashboard.php">Go to Dashboard</a>
            <a class="primary-btn" href="vehicles.php">Browse More Vehicles</a>

        <?php } else { ?>

            <p class="small-title">MAKE A BOOKING</p>
            <h1><?php echo htmlspecialchars($vehicle["brand"] . " " . $vehicle["model"]); ?></h1>

            <p class="booking-price">
                LKR <?php echo number_format($vehicle["daily_rate"], 2); ?> / day
            </p>

            <?php if ($message != "") { ?>
                <p class="booking-error"><?php echo $message; ?></p>
            <?php } ?>

            <form action="booking.php?vehicle_id=<?php echo $vehicle_id; ?>" method="post" class="auth-form">

                <input type="hidden" name="vehicle_id" value="<?php echo $vehicle_id; ?>">

                <label>Pickup Location</label>
                <input type="text" name="pickup_location" placeholder="Example: Negombo" required>

                <label>Drop-off Location</label>
                <input type="text" name="dropoff_location" placeholder="Example: Colombo" required>

                <label>Pickup Date</label>
                <input type="date" name="pickup_date" min="<?php echo date("Y-m-d"); ?>" required>

                <label>Return Date</label>
                <input type="date" name="return_date" min="<?php echo date("Y-m-d"); ?>" required>

                <button type="submit">Confirm Booking</button>
            </form>

        <?php } ?>

    </div>
</main>

</body>
</html>
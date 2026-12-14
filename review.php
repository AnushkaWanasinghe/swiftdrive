<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION["user_id"];

if (!isset($_GET["vehicle_id"])) {
    die("Vehicle not selected.");
}

$vehicle_id = (int)$_GET["vehicle_id"];

/* Check whether this customer has booked this vehicle */
$booking_sql = "SELECT booking_id FROM bookings
                WHERE user_id='$user_id'
                AND vehicle_id='$vehicle_id'";

$booking_result = $conn->query($booking_sql);

if ($booking_result->num_rows == 0) {
    die("You can review only a vehicle that you have booked.");
}

$vehicle_sql = "SELECT brand, model FROM vehicles WHERE vehicle_id='$vehicle_id'";
$vehicle_result = $conn->query($vehicle_sql);
$vehicle = $vehicle_result->fetch_assoc();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = (int)$_POST["rating"];
    $comment = $conn->real_escape_string(trim($_POST["comment"]));

    if ($rating < 1 || $rating > 5 || empty($comment)) {
        $message = "Please enter a rating and comment.";
    } else {
        $sql = "INSERT INTO reviews (user_id, vehicle_id, rating, comment)
                VALUES ('$user_id', '$vehicle_id', '$rating', '$comment')";

        if ($conn->query($sql) === TRUE) {
            $message = "success";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Review | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="booking-page">
    <div class="booking-box">

        <?php if ($message == "success") { ?>

            <p class="small-title">THANK YOU</p>
            <h1>Review Submitted</h1>
            <p>Your feedback has been saved successfully.</p>
            <a class="primary-btn" href="my_bookings.php">Back to My Bookings</a>

        <?php } else { ?>

            <p class="small-title">CUSTOMER FEEDBACK</p>
            <h1>Write a Review</h1>
            <p>Vehicle: <strong><?php echo htmlspecialchars($vehicle["brand"] . " " . $vehicle["model"]); ?></strong></p>

            <?php if ($message != "") { ?>
                <p class="form-message error-message"><?php echo $message; ?></p>
            <?php } ?>

            <form method="post" class="auth-form">

                <label>Rating</label>
                <select name="rating" required>
                    <option value="">Select rating</option>
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Good</option>
                    <option value="2">2 - Fair</option>
                    <option value="1">1 - Poor</option>
                </select>

                <label>Comment</label>
                <textarea name="comment" rows="5" placeholder="Write your experience..." required></textarea>

                <button type="submit">Submit Review</button>
            </form>

        <?php } ?>

    </div>
</main>

</body>
</html>
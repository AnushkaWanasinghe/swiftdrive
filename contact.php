<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subject = $conn->real_escape_string(trim($_POST["subject"]));
    $inquiry_message = $conn->real_escape_string(trim($_POST["message"]));

    if (empty($subject) || empty($inquiry_message)) {
        $message = "Please fill in all fields.";
    } else {

        $sql = "INSERT INTO inquiries (user_id, subject, message)
                VALUES ('$user_id', '$subject', '$inquiry_message')";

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
    <title>Contact Us | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="vehicles.php">Vehicles</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="booking-page">
    <div class="booking-box">

        <?php if ($message == "success") { ?>

            <p class="small-title">MESSAGE SENT</p>
            <h1>Thank You</h1>
            <p>Your inquiry has been sent to the SwiftDrive team.</p>
            <a class="primary-btn" href="dashboard.php">Back to Dashboard</a>

        <?php } else { ?>

            <p class="small-title">CUSTOMER SUPPORT</p>
            <h1>Contact Us</h1>
            <p>Send us your question or request.</p>

            <?php if ($message != "") { ?>
                <p class="form-message error-message"><?php echo $message; ?></p>
            <?php } ?>

            <form method="post" class="auth-form">

                <label>Subject</label>
                <input type="text" name="subject"
                       placeholder="Example: Vehicle availability" required>

                <label>Message</label>
                <textarea name="message" rows="6"
                          placeholder="Write your inquiry here..." required></textarea>

                <button type="submit">Send Inquiry</button>
            </form>

        <?php } ?>

    </div>
</main>

</body>
</html>
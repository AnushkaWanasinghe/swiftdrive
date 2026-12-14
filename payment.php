<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION["user_id"];

if (isset($_GET["booking_id"])) {
    $booking_id = (int)$_GET["booking_id"];
} elseif (isset($_POST["booking_id"])) {
    $booking_id = (int)$_POST["booking_id"];
} else {
    die("Booking not selected.");
}

$booking_sql = "SELECT bookings.*, vehicles.brand, vehicles.model
                FROM bookings
                INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id
                WHERE bookings.booking_id='$booking_id'
                AND bookings.user_id='$user_id'";

$booking_result = $conn->query($booking_sql);

if ($booking_result->num_rows != 1) {
    die("Booking not found.");
}

$booking = $booking_result->fetch_assoc();

$payment_check = $conn->query("SELECT payment_id FROM payments WHERE booking_id='$booking_id'");
$already_paid = $payment_check->num_rows > 0;

$deposit_amount = $booking["total_amount"] * 0.20;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$already_paid) {

    $payment_method = $_POST["payment_method"];
    $payment_method = $conn->real_escape_string($payment_method);

    $sql = "INSERT INTO payments
            (booking_id, amount, payment_method, payment_status, payment_date)
            VALUES
            ('$booking_id', '$deposit_amount', '$payment_method', 'Paid', CURDATE())";

    if ($conn->query($sql) === TRUE) {
        $message = "success";
    } else {
        $message = "Payment error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Payment | SwiftDrive</title>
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

            <p class="small-title">PAYMENT SUCCESSFUL</p>
            <h1>Deposit Paid</h1>
            <p>Your booking deposit has been recorded successfully.</p>
            <p><strong>Amount Paid: LKR <?php echo number_format($deposit_amount, 2); ?></strong></p>

            <a class="primary-btn" href="my_bookings.php">View My Bookings</a>

        <?php } elseif ($already_paid) { ?>

            <p class="small-title">PAYMENT STATUS</p>
            <h1>Deposit Already Paid</h1>
            <p>A payment record already exists for this booking.</p>

            <a class="primary-btn" href="my_bookings.php">View My Bookings</a>

        <?php } else { ?>

            <p class="small-title">BOOKING DEPOSIT</p>
            <h1>Pay Your Deposit</h1>

            <p>
                Vehicle:
                <strong>
                    <?php echo htmlspecialchars($booking["brand"] . " " . $booking["model"]); ?>
                </strong>
            </p>

            <p>
                Booking Reference:
                <strong><?php echo htmlspecialchars($booking["booking_reference"]); ?></strong>
            </p>

            <p class="booking-price">
                Deposit Amount: LKR <?php echo number_format($deposit_amount, 2); ?>
            </p>

            <form action="payment.php?booking_id=<?php echo $booking_id; ?>" method="post" class="auth-form">

                <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">

                <label>Payment Method</label>

                <select name="payment_method" required>
                    <option value="Card">Card</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Cash">Cash</option>
                </select>

                <button type="submit">Confirm Deposit Payment</button>
            </form>

        <?php } ?>

    </div>
</main>

</body>
</html>
<?php 
session_start(); 
require_once "db.php"; 

if (!isset($_SESSION["user_id"])) { 
    header("Location: login.html"); 
    exit(); 
} 

$user_id = $_SESSION["user_id"]; 

$sql = "SELECT bookings.*, vehicles.brand, vehicles.model, vehicles.registration_no,
        payments.payment_id
        FROM bookings 
        INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id 
        LEFT JOIN payments ON bookings.booking_id = payments.booking_id
        WHERE bookings.user_id='$user_id' 
        ORDER BY bookings.created_at DESC"; 

$result = $conn->query($sql); 
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>My Bookings | SwiftDrive</title> 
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

<main class="my-bookings-page"> 
    <div class="container"> 
        <p class="small-title">CUSTOMER AREA</p> 
        <h1>My Bookings</h1> 
        <p class="vehicles-intro">View your vehicle booking history and current booking status.</p> 

        <?php if ($result && $result->num_rows > 0) { ?> 

            <div class="bookings-table-box"> 
                <table class="bookings-table"> 
                    <tr> 
                        <th>Reference</th> 
                        <th>Vehicle</th> 
                        <th>Pickup</th> 
                        <th>Return</th> 
                        <th>Total</th> 
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Review</th>
                    </tr> 

                    <?php while ($booking = $result->fetch_assoc()) { ?> 
                        <tr> 
                            <td><?php echo htmlspecialchars($booking["booking_reference"]); ?></td> 
                            <td><?php echo htmlspecialchars($booking["brand"] . " " . $booking["model"]); ?></td> 
                            <td><?php echo htmlspecialchars($booking["pickup_date"]); ?></td> 
                            <td><?php echo htmlspecialchars($booking["return_date"]); ?></td> 
                            <td>LKR <?php echo number_format($booking["total_amount"], 2); ?></td> 

                            <td>
                                <span class="status-badge">
                                    <?php echo htmlspecialchars($booking["booking_status"]); ?>
                                </span>
                            </td>

                            <td>
                                <?php if ($booking["payment_id"] != null) { ?>
                                    <span class="status-badge">Deposit Paid</span>
                                <?php } elseif ($booking["booking_status"] == "Cancelled") { ?>
                                    <span class="status-badge">Not Available</span>
                                <?php } else { ?>
                                    <a class="primary-btn" href="payment.php?booking_id=<?php echo $booking["booking_id"]; ?>">
                                        Pay Deposit
                                    </a>
                                <?php } ?>
                            </td>

                            <td>
                                <?php if ($booking["booking_status"] == "Cancelled") { ?>
                                    <span class="status-badge">Not Available</span>
                                <?php } else { ?>
                                    <a class="secondary-btn" href="review.php?vehicle_id=<?php echo $booking["vehicle_id"]; ?>">
                                        Write Review
                                    </a>
                                <?php } ?>
                            </td>
                        </tr> 
                    <?php } ?> 

                </table> 
            </div> 

        <?php } else { ?> 

            <div class="no-bookings"> 
                <h2>No bookings yet</h2> 
                <p>You have not made a vehicle booking yet.</p> 
                <a class="primary-btn" href="vehicles.php">Browse Vehicles</a> 
            </div> 

        <?php } ?> 
    </div> 
</main> 

</body> 
</html>
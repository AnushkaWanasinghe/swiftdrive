<?php
session_start();
require_once "db.php";

$vehicle_type = "";
$transmission = "";
$max_price = "";

$sql = "SELECT * FROM vehicles WHERE status='Available'";

if (isset($_GET["vehicle_type"]) && $_GET["vehicle_type"] != "") {
    $vehicle_type = $conn->real_escape_string($_GET["vehicle_type"]);
    $sql .= " AND vehicle_type='$vehicle_type'";
}

if (isset($_GET["transmission"]) && $_GET["transmission"] != "") {
    $transmission = $conn->real_escape_string($_GET["transmission"]);
    $sql .= " AND transmission='$transmission'";
}

if (isset($_GET["max_price"]) && $_GET["max_price"] != "") {
    $max_price = (float)$_GET["max_price"];
    $sql .= " AND daily_rate <= '$max_price'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="index.php">Home</a>
            <a href="vehicles.php">Vehicles</a>

            <?php if (isset($_SESSION["user_id"])) { ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php } else { ?>
                <a href="login.html">Login</a>
            <?php } ?>
        </nav>
    </div>
</header>

<main class="vehicles-page">
    <div class="container">

        <p class="small-title">OUR FLEET</p>
        <h1>Choose Your Perfect Vehicle</h1>
        <p class="vehicles-intro">Search and filter vehicles based on your travel needs.</p>

        <form method="get" class="filter-form">

            <select name="vehicle_type">
                <option value="">All Vehicle Types</option>
                <option value="Car" <?php if ($vehicle_type == "Car") echo "selected"; ?>>Car</option>
                <option value="Van" <?php if ($vehicle_type == "Van") echo "selected"; ?>>Van</option>
                <option value="SUV" <?php if ($vehicle_type == "SUV") echo "selected"; ?>>SUV</option>
            </select>

            <select name="transmission">
                <option value="">All Transmissions</option>
                <option value="Automatic" <?php if ($transmission == "Automatic") echo "selected"; ?>>Automatic</option>
                <option value="Manual" <?php if ($transmission == "Manual") echo "selected"; ?>>Manual</option>
            </select>

            <select name="max_price">
                <option value="">Any Daily Price</option>
                <option value="7000" <?php if ($max_price == "7000") echo "selected"; ?>>Up to LKR 7,000</option>
                <option value="10000" <?php if ($max_price == "10000") echo "selected"; ?>>Up to LKR 10,000</option>
                <option value="15000" <?php if ($max_price == "15000") echo "selected"; ?>>Up to LKR 15,000</option>
            </select>

            <button class="primary-btn" type="submit">Search Vehicles</button>
            <a class="primary-btn" href="vehicles.php">Clear</a>
        </form>

        <div class="vehicle-grid">

            <?php
            if ($result && $result->num_rows > 0) {
                while ($vehicle = $result->fetch_assoc()) {
            ?>

                <div class="vehicle-card">
                    <div class="vehicle-image">🚗</div>

                    <div class="vehicle-content">
                        <span class="vehicle-category">
                            <?php echo htmlspecialchars($vehicle["vehicle_type"]); ?>
                        </span>

                        <h2>
                            <?php echo htmlspecialchars($vehicle["brand"] . " " . $vehicle["model"]); ?>
                        </h2>

                        <p>Registration: <?php echo htmlspecialchars($vehicle["registration_no"]); ?></p>
                        <p>
                            <?php echo htmlspecialchars($vehicle["transmission"]); ?>
                            |
                            <?php echo htmlspecialchars($vehicle["seats"]); ?> Seats
                        </p>

                        <h3>
                            LKR <?php echo number_format($vehicle["daily_rate"], 2); ?>
                            <small>/ day</small>
                        </h3>

                        <?php if (isset($_SESSION["user_id"])) { ?>
                            <a class="primary-btn" href="booking.php?vehicle_id=<?php echo $vehicle["vehicle_id"]; ?>">
                                Book Now
                            </a>
                        <?php } else { ?>
                            <a class="primary-btn" href="login.html">Login to Book</a>
                        <?php } ?>
                    </div>
                </div>

            <?php
                }
            } else {
                echo "<p>No vehicles found for your selected filters.</p>";
            }
            ?>

        </div>
    </div>
</main>

</body>
</html>
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied. Admin only.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $vehicle_id = (int)$_POST["vehicle_id"];
    $maintenance_date = $_POST["maintenance_date"];
    $maintenance_type = $conn->real_escape_string(trim($_POST["maintenance_type"]));
    $description = $conn->real_escape_string(trim($_POST["description"]));
    $cost = (float)$_POST["cost"];
    $maintenance_status = $conn->real_escape_string($_POST["maintenance_status"]);

    $sql = "INSERT INTO maintenance_records
            (vehicle_id, maintenance_date, maintenance_type,
             description, cost, maintenance_status)
            VALUES
            ('$vehicle_id', '$maintenance_date', '$maintenance_type',
             '$description', '$cost', '$maintenance_status')";

    if ($conn->query($sql) === TRUE) {
        $message = "Maintenance record saved successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}

$vehicles_result = $conn->query(
    "SELECT * FROM vehicles ORDER BY brand, model"
);

$records_sql = "SELECT maintenance_records.*, vehicles.brand, vehicles.model,
                vehicles.registration_no
                FROM maintenance_records
                INNER JOIN vehicles
                ON maintenance_records.vehicle_id = vehicles.vehicle_id
                ORDER BY maintenance_records.maintenance_id DESC";

$records_result = $conn->query($records_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Records | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="admin_dashboard.php">Admin Panel</a>
            <a href="admin_vehicles.php">Manage Vehicles</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="my-bookings-page">
    <div class="container">

        <p class="small-title">ADMIN AREA</p>
        <h1>Maintenance Records</h1>

        <?php if ($message != "") { ?>
            <p class="form-message success-message"><?php echo $message; ?></p>
        <?php } ?>

        <div class="booking-box">
            <h2>Add Maintenance Record</h2>

            <form method="post" class="auth-form">

                <label>Select Vehicle</label>
                <select name="vehicle_id" required>
                    <option value="">Select vehicle</option>

                    <?php while ($vehicle = $vehicles_result->fetch_assoc()) { ?>
                        <option value="<?php echo $vehicle["vehicle_id"]; ?>">
                            <?php
                            echo htmlspecialchars(
                                $vehicle["brand"] . " " .
                                $vehicle["model"] . " - " .
                                $vehicle["registration_no"]
                            );
                            ?>
                        </option>
                    <?php } ?>

                </select>

                <label>Maintenance Date</label>
                <input type="date" name="maintenance_date" required>

                <label>Maintenance Type</label>
                <input type="text" name="maintenance_type"
                       placeholder="Example: Oil Change" required>

                <label>Description</label>
                <textarea name="description" rows="4"
                          placeholder="Describe the maintenance work..."
                          required></textarea>

                <label>Cost (LKR)</label>
                <input type="number" name="cost" min="0" required>

                <label>Maintenance Status</label>
                <select name="maintenance_status" required>
                    <option value="Scheduled">Scheduled</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>

                <button type="submit">Save Maintenance Record</button>
            </form>
        </div>

        <br>

        <div class="bookings-table-box">
            <table class="bookings-table">
                <tr>
                    <th>Vehicle</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Cost</th>
                    <th>Status</th>
                </tr>

                <?php while ($record = $records_result->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <?php
                            echo htmlspecialchars(
                                $record["brand"] . " " . $record["model"]
                            );
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($record["maintenance_date"]); ?></td>
                        <td><?php echo htmlspecialchars($record["maintenance_type"]); ?></td>
                        <td><?php echo htmlspecialchars($record["description"]); ?></td>
                        <td>LKR <?php echo number_format($record["cost"], 2); ?></td>
                        <td>
                            <span class="status-badge">
                                <?php echo htmlspecialchars($record["maintenance_status"]); ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>

            </table>
        </div>

    </div>
</main>

</body>
</html>
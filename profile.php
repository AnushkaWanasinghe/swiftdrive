<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION["user_id"];
$message = "";

$user_result = $conn->query("SELECT * FROM users WHERE user_id='$user_id'");
$user = $user_result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $conn->real_escape_string(trim($_POST["full_name"]));
    $email = $conn->real_escape_string(trim($_POST["email"]));
    $phone = $conn->real_escape_string(trim($_POST["phone"]));

    if (empty($full_name) || empty($email) || empty($phone)) {
        $message = "Please fill in all fields.";
    } else {
        $sql = "UPDATE users
                SET full_name='$full_name', email='$email', phone='$phone'
                WHERE user_id='$user_id'";

        if ($conn->query($sql) === TRUE) {
            $_SESSION["full_name"] = $full_name;
            $message = "success";

            $user_result = $conn->query("SELECT * FROM users WHERE user_id='$user_id'");
            $user = $user_result->fetch_assoc();
        } else {
            $message = "Update error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | SwiftDrive</title>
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

        <p class="small-title">CUSTOMER ACCOUNT</p>
        <h1>My Profile</h1>

        <?php if ($message == "success") { ?>
            <p class="form-message success-message">Profile updated successfully.</p>
        <?php } elseif ($message != "") { ?>
            <p class="form-message error-message"><?php echo $message; ?></p>
        <?php } ?>

        <form method="post" class="auth-form">

            <label>Full Name</label>
            <input type="text" name="full_name"
                   value="<?php echo htmlspecialchars($user["full_name"]); ?>" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   value="<?php echo htmlspecialchars($user["email"]); ?>" required>

            <label>Phone Number</label>
            <input type="text" name="phone"
                   value="<?php echo htmlspecialchars($user["phone"]); ?>" required>

            <button type="submit">Update Profile</button>
        </form>

    </div>
</main>

</body>
</html>
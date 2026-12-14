<?php
session_start();
require_once "db.php";

$error_title = "";
$error_message = "";
$error_link = "";
$error_link_text = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $email = $conn->real_escape_string($email);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"];

            header("Location: dashboard.php");
            exit();

        } else {
            $error_title = "Login Unsuccessful";
            $error_message = "The password you entered is incorrect. Please try again.";
            $error_link = "login.html";
            $error_link_text = "Try Again";
        }

    } else {
        $error_title = "Account Not Found";
        $error_message = "No SwiftDrive customer account was found with this email address.";
        $error_link = "register.html";
        $error_link_text = "Create an Account";
    }

} else {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $error_title; ?> | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="message-page">
        <div class="message-box error-message-box">
            <p class="small-title">LOGIN ERROR</p>
            <h2><?php echo $error_title; ?></h2>
            <p><?php echo $error_message; ?></p>

            <a class="message-btn" href="<?php echo $error_link; ?>">
                <?php echo $error_link_text; ?>
            </a>
        </div>
    </main>

</body>
</html>
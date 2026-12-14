<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($full_name == "" || $email == "" || $phone == "" || $password == "") {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address.");
    }

    if ($password != $confirm_password) {
        die("Password and confirm password do not match.");
    }

    $full_name = $conn->real_escape_string($full_name);
    $email = $conn->real_escape_string($email);
    $phone = $conn->real_escape_string($phone);

    $check_sql = "SELECT user_id FROM users WHERE email='$email'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        die("This email address is already registered.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(full_name, email, phone, password, role)
            VALUES('$full_name', '$email', '$phone', '$hashed_password', 'customer')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <html>
        <head>
            <title>Registration Successful</title>
            <link rel='stylesheet' href='style.css'>
        </head>
        <body class='message-page'>
            <div class='message-box'>
                <h2>Registration Successful!</h2>
                <p>Your SwiftDrive customer account has been created.</p>
                <a href='login.html' class='yellow-btn'>Go to Login</a>
            </div>
        </body>
        </html>
        ";
    } else {
        echo "Error: " . $conn->error;
    }

} else {
    header("Location: register.html");
}
?>
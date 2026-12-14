<?php
$conn = new mysqli("localhost", "root", "", "swiftdrive_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
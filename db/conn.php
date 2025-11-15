<?php
$servername = "localhost";
$username = "root";    // XAMPP default username
$password = "";        // XAMPP default password
$dbname = "client";    // Your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
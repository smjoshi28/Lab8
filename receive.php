<?php 
$title = "Received";
require_once './includes/header.php';
require_once './db/conn.php';

// Validate required fields
if (
    !empty($_POST['email']) &&
    !empty($_POST['address']) &&
    !empty($_POST['city']) &&
    !empty($_POST['province']) &&
    !empty($_POST['postal_code'])
) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $province = mysqli_real_escape_string($conn, $_POST['province']);
    $postal = mysqli_real_escape_string($conn, $_POST['postal_code']);

    $sql = "INSERT INTO client_info (email, address, city, province, postal_code)
            VALUES ('$email', '$address', '$city', '$province', '$postal')";

    if (mysqli_query($conn, $sql)) {
        header("Location: viewrecords.php");
        exit;
    } else {
        echo "<h3 style='color:red;'>Error: " . mysqli_error($conn) . "</h3>";
    }
} else {
    echo "<h3 style='color:red;'>Missing required fields!</h3>";
}

require_once './includes/footer.php';
mysqli_close($conn);
?>

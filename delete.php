<?php
require_once './db/conn.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $client_id = intval($_GET['id']);

    $sql = "DELETE FROM client_info WHERE client_id = $client_id";

    if (mysqli_query($conn, $sql)) {
        header("Location: viewrecords.php");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}

mysqli_close($conn);
?>

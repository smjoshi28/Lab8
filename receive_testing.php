<?php 
$title = "Received";
require_once './includes/header.php';
?>

<h1 style="color:red;">Form Submitted!</h1>

<p>
    <?php 
    // Safely check if POST variables exist to avoid errors
    echo isset($_POST['email']) ? $_POST['email'] . " " : "";
    echo isset($_POST['address']) ? $_POST['address'] . " " : "";
    echo isset($_POST['city']) ? $_POST['city'] . " " : "";
    echo isset($_POST['province']) ? $_POST['province'] . " " : "";
    echo isset($_POST['postal_code']) ? $_POST['postal_code'] : "";
    ?>
</p>

<?php require_once './includes/footer.php'; ?>

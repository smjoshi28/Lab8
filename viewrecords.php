<?php
$title = "All Client Records";
require_once './includes/header.php';
require_once './db/conn.php';

$sql = "SELECT * FROM client_info ORDER BY client_id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
    <h1>All Client Records</h1>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Address</th>
                <th>City</th>
                <th>Province</th>
                <th>Postal Code</th>
            </tr>
        </thead>

        <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['client_id']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['city']}</td>
                            <td>{$row['province']}</td>
                            <td>{$row['postal_code']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php
mysqli_close($conn);
require_once './includes/footer.php';
?>

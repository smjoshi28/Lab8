<?php
$title = "Testing";
require_once './includes/header.php';
require_once './db/conn.php'; 
?>
<div class="container mt-5">

    <!-- FORM -->
    <form method="POST" action="receive.php">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" required>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" required>
            </div>

            <div class="col">
                <label for="province" class="form-label">Province</label>
                <select class="form-select" id="province" name="province" required>
                    <option value="">Choose...</option>
                    <option value="Alberta">Alberta</option>
                    <option value="British Columbia">British Columbia</option>
                    <option value="Manitoba">Manitoba</option>
                    <option value="New Brunswick">New Brunswick</option>
                    <option value="Newfoundland and Labrador">Newfoundland and Labrador</option>
                    <option value="Nova Scotia">Nova Scotia</option>
                    <option value="Ontario">Ontario</option>
                    <option value="Prince Edward Island">Prince Edward Island</option>
                    <option value="Quebec">Quebec</option>
                    <option value="Saskatchewan">Saskatchewan</option>
                </select>
            </div>

            <div class="col">
                <label for="postal_code" class="form-label">Postal Code</label>
                <input type="text" class="form-control" id="postal_code" name="postal_code" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mb-3">Submit</button>
    </form>

    <!-- VIEW RECORDS BUTTON -->
    <div class="row justify-content-center mb-3">
        <div class="col-8">
            <a href="viewrecords.php" class="btn btn-info w-100">View Records</a>
        </div>
    </div>

    <!-- PRIMARY KEY + DELETE BUTTON ROW -->
<div class="row justify-content-center mb-3">
    <div class="col-8">

        <form method="GET" action="delete.php" class="d-flex">

            <!-- Shorter Primary Key dropdown (30%) -->
            <select name="id"
                    class="form-select me-3"
                    style="background-color:#ccffcc; height:45px; width:30%;">
                <option value="">Primary Key</option>

                <?php
                $result = mysqli_query($conn, "SELECT client_id FROM client_info");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='{$row['client_id']}'>{$row['client_id']}</option>";
                }
                ?>
            </select>

            <!-- Longer Delete Button (70%) -->
            <button type="submit"
                    class="btn btn-danger"
                    style="height:45px; width:70%;">
                To delete a record, click this button 
            </button>

        </form>

    </div>
</div>


<?php require_once './includes/footer.php'; ?>

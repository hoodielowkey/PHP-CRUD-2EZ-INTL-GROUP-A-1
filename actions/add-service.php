<!-- HTML Modal -->
<div class="modal-content">
    <div class="wrapper-like">
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $id ?? ''; ?>">

            <table class="modal-table">
                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input
                                type="text"
                                name="service_name"
                                id="service_name"
                                value="<?php echo htmlspecialchars($service ?? ''); ?>"
                                placeholder=" "
                                required
                            >
                            <label for="service_name">Service Name</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="modern-textarea-group">
                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                placeholder=" "
                                required
                            ><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                            <label for="description">Description</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input
                                type="number"
                                name="cost"
                                id="cost"
                                step="0.01"
                                min="0"
                                value="<?php echo htmlspecialchars($cost ?? ''); ?>"
                                placeholder=" "
                                required
                            >
                            <label for="cost">Cost (₱)</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <button type="submit" name="addService" class="btn btn-primary">
                            <?php echo isset($id) && $id ? 'Update Service' : 'Add Service'; ?>
                        </button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
// Include your DB connection
include('./config/connOnly.php'); // or your actual DB connection file

if (isset($_POST['addService'])) {
    // Sanitize input
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $cost = mysqli_real_escape_string($conn, $_POST['cost']);

    // Check if username already exists
    $check_sql = "SELECT * FROM services WHERE service_name = '$service_name'";
    $check_res = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_res) > 0) {
        echo "<script>alert('Service Name already exists. Please choose another.'); window.history.back();</script>";
    } else {
        // Insert query
        $sql = "INSERT INTO services (service_name, description, cost, active) 
                VALUES ('$service_name', '$description', '$cost', 'yes')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Service added successfully.'); window.location.href='services.php';</script>";
        } else {
            echo "<script>alert('Error: Could not add service.'); window.history.back();</script>";
        }
    }
}

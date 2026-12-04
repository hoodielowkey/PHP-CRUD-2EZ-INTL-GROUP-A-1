
<div class="modal-content">
    <div class="wrapper-like">

        <?php

            if (isset($_GET['id'])) {
                $id = $_GET['id'];

                // Example query to get account info
                $query = "SELECT * FROM patients WHERE id = '$id'";
                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $patient_name = $row['$patient_name'];
                } else {
                    echo "Account not found.";
                    exit;
                }
            }

        ?>
        
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <table class="modal-table">
                <tr>
                    <td>Full Name:</td>
                    <td>
                        <input type="text" name="patient_name" value="<?php echo $patient_name?>" required>
                    </td>
                </tr>
                
                <tr>
                    <td>Date of Birth:</td>
                    <td>
                        <input type="date" name="birthdate" value="<?php echo $birthdate; ?>" required>
                  </td>
                </tr>
                
                <tr>
                    <td>Address:</td>
                    <td>
                        <input type="text" name="address" value="<?php echo $address; ?>" required>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="2">
                        <input type="submit" name="editPatientAccount" value="Edit Patient Account" class="btn-primary">
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <?php
    if (isset($_POST['editPatientAccount'])) {
        $id = $_POST['id'];
        $patient_name = $_POST['patient_name'];
        $birthdate = $_POST['birthdate'];
        $address = $_POST['address'];
        // Check for duplicate name
        $checkQuery = "SELECT * FROM patients WHERE patient_name = '$full_name'";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            echo "<script>alert('Duplicate information. Please try again.'); window.location.href='patient-account.php';</script>";
        } else {
            // No duplicates found, proceed with update
            $updateQuery = "UPDATE patients SET 
                patient_name = '$patient_name',
                birthdate = '$birthdate',
                address = '$address'
                WHERE id = '$id'";

            $result = mysqli_query($conn, $updateQuery);

            if ($result) {
                echo "<script>alert('Account updated successfully.'); window.location.href='patient-account.php';</script>";
            } else {
                echo "<script>alert('Error: Failed to edit account.'); window.location.href='patient-account.php';</script>";
            }
        }
    }

    ?>

</div>
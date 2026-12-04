
<div class="modal-content">
    <div class="wrapper-like">

        <?php
        if (isset($currentId)) {
            $id = $currentId;
        
            $query = "SELECT * FROM patients WHERE id = '$id'";
            $result = mysqli_query($conn, $query);
        
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $patient_name = $row['patient_name'];
                $birthdate = $row['birthdate'];
                $gender = $row['gender'];
                $email = $row['email'];
                $contact = $row['contact'];
                $address = $row['address'];
            } else {
                echo "Patient not found.";
                exit;
            }
        }
        ?>
        
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <table class="modal-table">
                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input 
                                type="text" 
                                name="patient_name" 
                                id="patient_name" 
                                value="<?php echo htmlspecialchars($patient_name ?? ''); ?>" 
                                placeholder=" " 
                                required
                            >
                            <label for="patient_name">Patient Name</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="modern-input-group date-group">
                            <?php
                            $birthdate_value = '';
                            if (!empty($birthdate) && $birthdate !== '0000-00-00' && $birthdate !== '0000-00-00 00:00:00') {
                                // Optional: extra safety check
                                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthdate)) {
                                    $birthdate_value = htmlspecialchars($birthdate);
                                }
                            }
                            ?>
                            <input
                                type="date"
                                name="birthdate"
                                id="birthdate"
                                value="<?php echo $birthdate_value; ?>"
                                required
                            >
                            <label for="birthdate">Birthdate (MM-DD-YYYY)</label>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <select name="gender" id="gender" required>
                                <option value="" disabled <?= empty($gender) ? 'selected' : '' ?>>Select Gender</option>
                                <option value="m" <?= ($gender == 'm') ? 'selected' : '' ?>>Male</option>
                                <option value="f" <?= ($gender == 'f') ? 'selected' : '' ?>>Female</option>
                            </select>
                            <label for="gender">Gender</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input 
                                type="email" 
                                name="email"
                                id="email_address"
                                value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                                placeholder=" " 
                                
                            >
                            <label for="email_address">Email Address</label>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input 
                                type="number" 
                                name="contact" 
                                id="contact_number" 
                                value="<?php echo htmlspecialchars($contact ?? ''); ?>" 
                                placeholder=" " 
                                
                            >
                            <label for="contact_number">Contact Number</label>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="2">  <!-- span both columns for better layout -->
                        <div class="modern-textarea-group">
                            <textarea 
                                id="address" 
                                name="address" 
                                rows="4" 
                                required
                            ><?php echo htmlspecialchars($address ?? ''); ?></textarea>
                            <label for="address">Address</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="submit" name="editProfile" value="Save Profile" class="btn btn-primary">
                    </td>
                
                    <td>
                        <input
                            type="submit"
                            name="resetPassword"
                            value="Reset Password"
                            class="btn btn-warning"
                            onclick="return confirm('Reset this patient password to 1234?');"
                        >
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <?php
    // Submit button
    if (isset($_POST['editProfile'])) {
        $id = $_POST['id'];
        $patient_name = $_POST['patient_name'];
        $birthdate = $_POST['birthdate'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];

        // Check for duplicate name + contact in another record
        $checkQuery = "SELECT * FROM patients WHERE patient_name = '$patient_name' AND contact = '$contact' AND id != '$id'";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            echo "<script>alert('Duplicate patient with the same name and contact number already exists.'); window.location.href='patients.php';</script>";
        } else {
            // No duplicates found, proceed with update
            $updateQuery = "UPDATE patients SET 
                patient_name = '$patient_name', 
                birthdate = '$birthdate',
                gender = '$gender',
                email = '$email', 
                contact = '$contact', 
                address = '$address' 
                WHERE id = '$id'";

            $result = mysqli_query($conn, $updateQuery);

            if ($result) {
                
                // save action to logs
                $db_username = $_SESSION['user_name'];

                $action = "edit patient profile";
                $affected_data = $patient_name;
                $status = "success";
                
                $log = $conn->prepare("
                    INSERT INTO logs (username, action, affected_data, status)
                    VALUES (?, ?, ?, ?)
                ");
                
                $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
                $log->execute();
                $log->close();
                echo "<script>alert('Patient updated successfully.'); window.location.href='patients.php';</script>";
            } else {
                // save action to logs
                $db_username = $_SESSION['user_name'];

                $action = "edit patient profile";
                $affected_data = $patient_name;
                $status = "failed";
                
                $log = $conn->prepare("
                    INSERT INTO logs (username, action, affected_data, status)
                    VALUES (?, ?, ?, ?)
                ");
                
                $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
                $log->execute();
                $log->close();
                echo "<script>alert('Failed to update patient.');</script>";
            }
        }
    }
    
    // Reset password to 1234
    if (isset($_POST['resetPassword'])) {

        $id = $_POST['id'];
    
        $hashedPassword = password_hash('1234', PASSWORD_DEFAULT);
    
        $sql = "UPDATE patients
                SET password = '$hashedPassword'
                WHERE id = '$id'";
    
        $result = mysqli_query($conn, $sql);
    
        if ($result) {
            
            // Get patient's name
            $getPatient = mysqli_query($conn, "SELECT patient_name FROM patients WHERE id = '$id'");
            $rowPatient = mysqli_fetch_assoc($getPatient);
            
            $db_username = $_SESSION['user_name'];
            
            $action = "reset patient password";
            $affected_data = $rowPatient['patient_name'];
            $status = "success";
            
            $log = $conn->prepare("
                INSERT INTO logs (username, action, affected_data, status)
                VALUES (?, ?, ?, ?)
            ");
            
            $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
            $log->execute();
            $log->close();
            
            echo "<script>
                    alert('Password has been reset to 1234');
                    window.location.href='patients.php';
                  </script>";
        } else {
            
            $getPatient = mysqli_query($conn, "SELECT patient_name FROM patients WHERE id = '$id'");
            $rowPatient = mysqli_fetch_assoc($getPatient);
            
            $db_username = $_SESSION['user_name'];
            
            $action = "reset patient password";
            $affected_data = $rowPatient['patient_name'] ?? "Patient ID: $id";
            $status = "failed";
            
            $log = $conn->prepare("
                INSERT INTO logs (username, action, affected_data, status)
                VALUES (?, ?, ?, ?)
            ");
            
            $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
            $log->execute();
            $log->close();
            
            echo "<script>alert('Failed to reset password.');</script>";
        }
    }
    ?>

</div>

<!-- HTML Modal -->
<div class="modal-content">
    <div class="wrapper-like">
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <table class="modal-table">
                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input 
                                type="text" 
                                name="patient_name" 
                                id="patient_name"
                                value=""
                                placeholder="" 
                                required
                            >
                            <label for="patient_name">First & Last Name</label>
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
                                type="text"
                                name="birthdate"
                                id="birthdate"
                                placeholder=""
                                autocomplete="off"
                                required
                            >
                            <label for="birthdate">Birthdate (YYYY-MM-DD)</label>
                        </div>
                    </td>
                </tr>
                <!-- Gender -->
                <tr>
                    <td colspan="2">
                        <div class="gender-group">
                            <span class="gender-label">Gender</span>
                
                            <label style="margin-bottom: -.5rem;" class="gender-option">
                                <input type="radio" name="gender" value="m" required>
                                <span>Male</span>
                            </label>
                
                            <label style="margin-bottom: -.5rem;" class="gender-option">
                                <input type="radio" name="gender" value="f">
                                <span>Female</span>
                            </label>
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
                                value="" 
                                placeholder=""
                            >
                            <label for="email_address">Email</label>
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
                                maxlength="11"
                                pattern="[0-9]{11}"
                                inputmode="numeric"
                                oninput="this.value = this.value.replace(/\D/g, '').slice(0, 11)"
                                value="" 
                                placeholder=""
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
                                
                            ></textarea>
                            <label for="address">Address</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" style="text-align: right;">
                        <input type="submit" name="addPatient" value="Add Patient" class="btn btn-primary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
include('./config/connOnly.php'); // Ensure this path is correct

if (isset($_POST['addPatient'])) {
    // Use trim() to clean inputs
    $patient_name = trim($_POST['patient_name'] ?? '');
    $birthdate    = trim($_POST['birthdate'] ?? '');
    $gender       = trim($_POST['gender'] ?? '');
    $email = trim($_POST['email'] ?? '');
        if ($email === '') {
            $email = null;
        }
        
        $contact = trim($_POST['contact'] ?? '');
        if ($contact === '') {
            $contact = null;
        }
    $contact = trim($_POST['contact'] ?? '');
        if ($contact === '') {
            $contact = null;
        }
        
        $email = trim($_POST['email'] ?? '');
        
        if ($email === '') {
            $email = null;
        }
    $address      = trim($_POST['address']  ?? '');

    // Stronger validation
    if (empty($patient_name) || empty($birthdate) || empty($gender)) {
        echo "<script>alert('Patient name, birthdate, and gender are required.'); window.history.back();</script>";
        exit;
    }

    // Validate birthdate format (extra safety)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthdate)) {
        echo "<script>alert('Invalid birthdate format.'); window.history.back();</script>";
        exit;
    }

    try {
        $stmt = $conn->prepare("
            INSERT INTO patients
            (patient_name, birthdate, gender, email, contact, address, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        // If birthdate can be NULL in DB → use null when empty
        // But since required → keep as string
        $stmt->bind_param(
            "ssssss",
            $patient_name,
            $birthdate,
            $gender,
            $email,
            $contact,
            $address
        );

        if ($stmt->execute()) {

            $db_username = $_SESSION['user_name'];
        
            $log = $conn->prepare("
                INSERT INTO logs (username, action, affected_data, status)
                VALUES (?, ?, ?, ?)
            ");
        
            $action = "add patient";
            $affected_data = $patient_name;
            $status = "success";
        
            $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
            $log->execute();
            $log->close();
        
            echo "<script>
                alert('Patient added successfully.');
                window.history.back();
            </script>";
        } else {

            $db_username = $_SESSION['user_name'];
        
            $log = $conn->prepare("
                INSERT INTO logs (username, action, affected_data, status)
                VALUES (?, ?, ?, ?)
            ");
        
            $action = "add patient";
            $affected_data = $patient_name;
            $status = "failed";
        
            $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
            $log->execute();
            $log->close();
        
            $error_msg = $stmt->error ?: $conn->error ?: 'Unknown database error';
        
            echo "<script>
                alert('Failed to add patient:\\n" . addslashes($error_msg) . "');
                window.history.back();
            </script>";
        }

        $stmt->close();
    } catch (Exception $e) {
        echo "<script>alert('Server error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    }
}

?>

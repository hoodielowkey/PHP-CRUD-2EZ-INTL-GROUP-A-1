
<div class="modal-content">
    <div class="wrapper-like">

        <?php

            if(isset($_GET['id'])) {
                $id = $_GET['id'];
            }

            $sqlApprove = "SELECT * FROM appointments WHERE id = $id";

            $resApprove = mysqli_query($conn, $sqlApprove);

            if($resApprove == TRUE) {
                $countApprove = mysqli_num_rows($resApprove);

                if($countApprove == 1) {
                    $rowApprove = mysqli_fetch_assoc($resApprove);
                    
                    $id = $rowApprove['id'];
                    $patient_name = $rowApprove['patient_name'];
                    $email = $rowApprove['email'];
                    $contact = $rowApprove['contact'];
					$appointment_datetime = $rowApprove['appointment_datetime'];
					$service = $rowApprove['service'];
                    $note = $rowApprove['note'];
                    $appointment_code = $rowApprove['appointment_code'];
                } else {
                    header('location:'.SITEURL.'official.php');
                }
            }
        ?>
        
        <form action="" method="POST">
            <!-- Hidden inputs for submitted data -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="patient_name" value="<?php echo $patient_name; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="contact" value="<?php echo $contact; ?>">
            <input type="hidden" name="appointment_datetime" value="<?php echo $appointment_datetime; ?>">
            <input type="hidden" name="service" value="<?php echo $service; ?>">
            <input type="hidden" name="note" value="<?php echo $note; ?>">
            <input type="hidden" name="appointment_code" value="<?php echo $appointment_code; ?>">

            <table class="modal-table">
                <tr>
                    <td>Patient Name: </td>
                    <td><?php echo $patient_name; ?></td>
                </tr>

                <tr>
                    <td>Email: </td>
                    <td><?php echo $email; ?></td>
                </tr>

                 <tr>
                    <td>Contact: </td>
                    <td><?php echo $contact; ?></td>
                </tr>

                 <tr>
                    <td>Date: </td>
                    <td><?php echo $appointment_datetime; ?></td>
                </tr>

                <tr>
                    <td>Service: </td>
                    <td><?php echo $service; ?></td>
                </tr>

                <tr>
                    <td>Note: </td>
                    <td><?php echo $note; ?></td>
                </tr>

                <tr>
                    <td>Appointment Code: </td>
                    <td><?php echo $appointment_code; ?></td>
                </tr>

                <tr>
                    <td colspan="2">
                        <!-- hidden input removed -->
                        <input type="submit" name="submitApprove" value="Approve Request" class="btn btn-primary">
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <?php
if(isset($_POST['submitApprove'])) {
    $id = $_POST['id'];
    $patient_name = $_POST['patient_name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $appointment_datetime = $_POST['appointment_datetime'];
    $service = $_POST['service'];
    $note = $_POST['note'];
    $appointment_code = $_POST['appointment_code'];
    $status = "Approved";

    // Check for duplicate information
    $sqlCheckInfo = "SELECT * FROM official WHERE patient_name = '$patient_name' AND contact = '$contact'";
    $resCheckInfo = mysqli_query($conn, $sqlCheckInfo);

    if(mysqli_num_rows($resCheckInfo) > 0) {
        // Info already exists
        echo "<script>alert('Error: Appointment already exist.'); window.history.back();</script>";
        ?>
        <script type="text/javascript">
            window.location.href = "request.php";
        </script>
        <?php
    } else {
        // Proceed with approve if no duplicate found
        $sqlInsertOfficial = "INSERT INTO official
        (patient_name,
        email,
        contact,
        appointment_datetime,
        service,
        note,
        appointment_code,
        status)
        VALUES (
        '$patient_name',
        '$email',
        '$contact',
        '$appointment_datetime',
        '$service',
        '$note',
        '$appointment_code',
        '$status')";

        $resInsertOfficial = mysqli_query($conn, $sqlInsertOfficial);

        if($resInsertOfficial == TRUE) {

            // 🔔 CREATE NOTIFICATION
            $message = "Your appointment ($appointment_code) has been Approved!";
        
            $sql_notif = "INSERT INTO notifications (user_email, appointment_id, message)
                          VALUES (?, ?, ?)";
        
            $stmt_notif = mysqli_prepare($conn, $sql_notif);
            mysqli_stmt_bind_param($stmt_notif, "sis", $email, $id, $message);
            mysqli_stmt_execute($stmt_notif);
        
            // Delete original appointment after successful transfer
            $sqlDeleteAppointment = "DELETE FROM appointments WHERE id = '$id'";
            mysqli_query($conn, $sqlDeleteAppointment);
        
            echo "<script>alert('Appointment Request Approved!'); window.location.href='request.php';</script>";
        } else {
            echo "<script>alert('Error: Cannot approve request right now.'); window.history.back();</script>";
        }
    }
}
?>

</div>
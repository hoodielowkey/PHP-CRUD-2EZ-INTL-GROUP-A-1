<div class="modal-content">
    <div class="wrapper-like">

        <form action="" method="POST">
            <!-- Hidden inputs -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="patient_name" value="<?php echo $patient_name; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="contact" value="<?php echo $contact; ?>">
            <input type="hidden" name="appointment_datetime" value="<?php echo $appointment_datetime; ?>">
            <input type="hidden" name="service" value="<?php echo $service; ?>">
            <input type="hidden" name="note" value="<?php echo $note; ?>">
            <input type="hidden" name="appointment_code" value="<?php echo $appointment_code; ?>">
            <input type="hidden" name="reason" value="<?php echo $reason; ?>">

            <table class="modal-table">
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
                    <td>Reason: </td>
                    <td><textarea name="reason" required></textarea></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submitDeny" value="Deny Request" class="btn btn-primary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

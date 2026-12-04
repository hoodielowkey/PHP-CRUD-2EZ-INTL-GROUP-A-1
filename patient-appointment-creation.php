<?php
if (isset($_SESSION['error'])) {
    echo '<div style="padding: 12px; margin: 15px 0; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;">'
         . htmlspecialchars($_SESSION['error'])
         . '</div>';
    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    echo '<div style="padding: 12px; margin: 15px 0; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;">'
         . htmlspecialchars($_SESSION['success'])
         . '</div>';
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/admin-page.css">
</head>
<body>
    <?php include 'patient-sidebar.php' ?>

    <div class="main-content">
        <h1>Welcome, <?php echo $_SESSION['user_email'] ?? 'User'; ?></h1>

        <?php
        // Pass the email to a variable
        $email = $_SESSION['user_email'] ?? 'User';
        
        // Count pending appointments for this user
        $sqlCheckPending = "SELECT COUNT(*) AS total FROM appointments WHERE email = '$email' AND status = 'Pending'";
        $resultCheckPending = mysqli_query($conn, $sqlCheckPending);
        $rowCheckPending = mysqli_fetch_assoc($resultCheckPending);
        
        $pendingCount = $rowCheckPending['total'] ?? 0;
        
        // Disable button if 3 or more pending
        $disabledClass = ($pendingCount >= 3) ? 'disabled-link' : '';
        ?>
        
        <style>
        .disabled-link {
            pointer-events: none;   /* Prevent clicking */
            opacity: 0.5;           /* Greyed out */
            cursor: not-allowed;    /* Show forbidden cursor */
        }
        </style>
        
        <div class="dropdown">
        <a class="buttonOption active" href="#">BOOK APPOINTMENT</a>
            <div class="dropdown-content">
            <a href="#" data-toggle="modal" data-target="#add-appointment-modal">Single Booking</a>
            <a href="#" data-toggle="modal" data-target="##add-multiple-appointment-modal">Multiple Booking</a>
            </div>
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="add-appointment-modal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h1 class="modal-title">Book Appointment</h1>
                    </div>
                    <div class="modal-body">
                        <?php include './actions/add-appointment.php'; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Appointments</h2>
            <div class="table-container">
            <table class="modal-table">
            <tr>
                <th> # </th>
                <th> Code </th>
                <th> Service </th>
                <th> Appointment Date </th>
                <th> Status </th>
                <th> Actions </th>
            </tr>

            <?php
            $sql = "
                SELECT id, appointment_code, service, appointment_datetime, status, amount_paid
                FROM archive WHERE email = '$email'
                
                UNION
                
                SELECT id, appointment_code, service, appointment_datetime, status, NULL AS amount_paid
                FROM official WHERE email = '$email'
                
                UNION
                
                SELECT id, appointment_code, service, appointment_datetime, status, NULL AS amount_paid
                FROM appointments WHERE email = '$email';
            ";
            $res = mysqli_query($conn, $sql);

            if ($res == TRUE) {
                $count = mysqli_num_rows($res);

                $sn = 1;

                if ($count > 0) {
                    while ($rows = mysqli_fetch_assoc($res)) {
                        $id = $rows['id'];
                        $code = $rows['appointment_code'];
                        $service = $rows['service'];
                        $raw_datetime = $rows['appointment_datetime'];
                        $date = date('F j, Y (D) @ g:i A', strtotime($raw_datetime));
                        $status = $rows['status'];
                        
                ?>

                <tr>
                    <td> <?php echo $sn++; ?> </td>
                    <td> <?php echo $code; ?> </td>
                    <td> <?php echo $service; ?> </td>
                    <td> <?php echo $date; ?> </td>
                    <td>
                        <?php 
                        if ($status == 'Approved'): ?>
                            <span style="color: #44BDE8;"><?php echo $status; ?></span>
                        
                        <?php elseif ($status == 'Completed'): 
                        
                            // Get the amount_paid from archive table based on id
                            $id_safe = intval($id); // make sure id is safe
                            $sqlArchive = "SELECT amount_paid FROM archive WHERE id = $id_safe LIMIT 1";
                            $resArchive = mysqli_query($conn, $sqlArchive);
                        
                            if ($resArchive && mysqli_num_rows($resArchive) == 1) {
                                $rowArchive = mysqli_fetch_assoc($resArchive);
                                $amount_paid = $rowArchive['amount_paid'];
                            } else {
                                $amount_paid = 0; // default if not found
                            }
                            ?>
                            <span style="color: #49ff17;">
                                <?php echo $status . ' - P' . number_format($amount_paid, 2); ?>
                            </span>
                        
                        <?php elseif ($status == 'Pending'): ?>
                            <span style="color: yellow;"><?php echo $status; ?></span>
                        
                        <?php else: ?>
                            <button class="buttonAction" type="button" data-toggle="modal" data-target="#status<?php echo $id; ?>">
                                <img src="./icon/sad.png" alt="status" title="status" width="16px"> Declined
                            </button>
                        <?php endif; ?>

                        <!-- Patient Profile Modal -->
                        <div class="modal fade" id="status<?php echo $id;?>" role="dialog">
        
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h1 class="modal-title">Appointment Declined</h1>
                                    </div>
                                    <div class="modal-body">
                                        <div class="modal-content">
                                    <div class="wrapper-like">
                                        <table class="modal-table">
                                            <tr>
                                                <td>Reason:</td>
                                            </tr>
                                            <tr>
                                                <?php 
                                                // GET Reason from archive
                                                $sqlReason = "SELECT reason FROM archive WHERE id = $id";
                                                $resReason = mysqli_query($conn, $sqlReason);
                                                
                                                if ($resReason && mysqli_num_rows($resReason) == 1) {
                                                    $rowReason = mysqli_fetch_assoc($resReason);
                                                    $reason = $rowReason['reason'];
                                                } else {
                                                    $reason = "No reason found";
                                                }
                                                ?>
                                                <td><?php echo htmlspecialchars($reason); ?></td>
                                                
                                            </tr>
                                        </table>
                                </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
        
                        </div>
                    </td>

                    <td>
                    <div class="action-buttons">
                        <!-- Edit Button -->
                        <?php if ($status == 'Pending') : ?>
                            <button class="buttonAction" type="button" data-toggle="modal" data-target="#edit-appointment<?php echo $code; ?>">
                                <img src="./icon/edit.png" alt="remove-info" title="edit appointment" width="16px">
                            </button>
                        <?php endif; ?>

                        
                        <!-- Edit Modal -->
                        <div class="modal fade" id="edit-appointment<?php echo $code; ?>" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h1 class="modal-title">Edit Appointment> <?php echo $code; ?></h1>
                                    </div>
                                    <div class="modal-body">
                                        <?php
                                        $appointment_code = $code; // ✅ Now properly set
                                        $appointment_datetime = $raw_datetime;
                                        include './actions/edit-appointment.php'; 
                                        ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div><!-- End of action-buttons -->
                    </td>

                </tr>

                <?php
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center;'>No appointments available.</td></tr>";
                }
            }
            ?>
            </table>
            </div> <!-- Table Container -->
        </div>
        
    </div>

</body>
</html>

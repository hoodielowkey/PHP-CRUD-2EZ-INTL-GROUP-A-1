<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account</title>
    <link rel="stylesheet" href="css/admin-page.css">
</head>
<body>
    <?php include 'patient-sidebar.php' ?>

    <div class="main-content">
        <?php $currentlyLogged = $_SESSION['user_email']; ?>
        <h1>Welcome, <?php echo $_SESSION['user_email'] ?? 'User'; ?></h1>

        <div class="dropdown">
        <a class="buttonOption active" href="patient-account.php">Account Management</a>
        </div>

        <div class="panel">
            <h2>Account Management</h2>
            <div class="table-container">
            <table class="modal-table">
            <tr>
                <th> # </th>
                <th> Full Name </th>
                <th> Contact </th>
                <th> Date of Birth </th>
                <th> Address </th>
                <th> Email Address </th>
                <th> Login Time </th>
                <th> Actions </th>
            </tr>

            <?php
            $sql = "SELECT * FROM patients WHERE email = '$currentlyLogged'";
            $res = mysqli_query($conn, $sql);

            if ($res == TRUE) {
                $count = mysqli_num_rows($res);

                $sn = 1;

                if ($count > 0) {
                    while ($rows = mysqli_fetch_assoc($res)) {
                        $id = $rows['id'];
                        $patient_name = $rows['patient_name'];
                        $contact = $rows['contact'];
                        $address = $rows['address'];
                        $birthdate = $rows['birthdate'];
                        $email = $rows['email'];
                        $login_time = $rows['login_time'];
                        
                ?>

                <tr>
                    <td> <?php echo $sn++; ?> </td>
                    <td> <?php echo $patient_name; ?> </td>
                    <td> <?php echo $contact; ?> </td>
                    <td> <?php echo $birthdate; ?> </td>
                    <td> <?php echo $address; ?> </td>
                    <td> <?php echo $email; ?> </td>
                    <td> <?php echo humanReadableTime($login_time); ?> </td>

                    <td>
                    <div class="action-buttons">
                        <!-- Edit Button -->
                            <button class="buttonAction" type="button" data-toggle="modal" data-target="#edit-patient-account<?php echo $id; ?>">
                                <img src="./icon/edit.png" alt="edit-patient-account" title="edit patient account" width="16px">
                            </button>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="edit-patient-account<?php echo $id;?>" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h1 class="modal-title">Edit Account Information</h1>
                                    </div>
                                    <div class="modal-body">
                                        <?php include('./actions/edit-patient-account.php'); ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Change Password -->
                        <?php
                        // Check if username and session match
                        $checkQuery = "SELECT * FROM patients WHERE email = '$currentlyLogged'";
                        $checkResult = mysqli_query($conn, $checkQuery);
                        $accountMatched = mysqli_num_rows($checkResult) > 0;
                        ?>

                        <!-- Show Change Password button only for the account owner -->
                            <button class="buttonAction" type="button" data-toggle="modal" data-target="#change-patient-password<?php echo $id; ?>">
                                <img src="./icon/security.png" alt="change-patient-password" title="change patient password" width="16px">
                            </button>

                        <!-- Change Password -->
                        <div class="modal fade" id="change-patient-password<?php echo $id;?>" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h1 class="modal-title">Change Password</h1>
                                    </div>
                                    <div class="modal-body">
                                        <?php include('./actions/change-patient-password.php'); ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    </td>

                </tr>

                <?php
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center;'>Account Information Not Found.</td></tr>";
                }
            }
            ?>
            </table>
            </div> <!-- Table Container -->
        </div>
        
    </div>

</body>
</html>

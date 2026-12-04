<?php
    // Add a unique suffix to avoid ID duplication
    $uid = isset($id) ? $id : uniqid();
?>

<div class="modal-content">
    <div class="wrapper-like">

        <!-- Get information from FORM -->
        <form action="" method="POST">
            <table class="modal-table">

                <tr>
                    <td>Current Password: </td>
                    <td>
                        <input class="inputType" type="password" name="current_password" id="current_password_<?php echo $uid; ?>" placeholder="Current Password" required>
                        <p>
                            <input type="checkbox" onclick="togglePassword('current_password_<?php echo $uid; ?>')"> Show
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>New Password: </td>
                    <td>
                        <input class="inputType" type="password" name="new_password" id="new_password_<?php echo $uid; ?>" placeholder="New Password" required>
                        <p>
                            <input type="checkbox" onclick="togglePassword('new_password_<?php echo $uid; ?>')"> Show
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>Confirm Password:</td>
                    <td>
                        <input class="inputType" type="password" name="confirm_password" id="confirm_password_<?php echo $uid; ?>" placeholder="Confirm Password" required>
                        <p>
                            <input type="checkbox" onclick="togglePassword('confirm_password_<?php echo $uid; ?>')"> Show
                        </p>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input class="btn-primary" type="submit" name="submitChangePassword" value="Change Password">
                    </td>
                </tr>

            </table>
        </form>


    </div>
</div>

<?php
    if(isset($_POST['submitChangePassword'])) {
        $id = (int) $_POST['id'];
        $current_password = md5($_POST['current_password']);
        $new_password = md5($_POST['new_password']);
        $confirm_password = md5($_POST['confirm_password']);

        // PassAvail means Password Available & Check if current password matched.
        $sqlPassAvailMatched = "SELECT * FROM patients WHERE id = $id AND password = '$current_password'";
        // PassAvail means Password Available
        $resPassAvailMatched = mysqli_query($conn, $sqlPassAvailMatched);

        if($resPassAvailMatched == TRUE) {
            $countRow = mysqli_num_rows($resPassAvailMatched);

            // Check for password availability
            if($countRow == 1) {
                if($new_password == $confirm_password) {
                    $sqlChangePassword2 = "UPDATE patients SET
                        password = '$new_password'
                        WHERE id = $id
                    ";

                    $resChangePassword2 = mysqli_query($conn, $sqlChangePassword2);
                        
                    if($resChangePassword2 == TRUE) {
                        echo "<script>alert('Password Change Successful!'); window.location.href='./patient-account.php';</script>";
                    }

                } else {
                    echo "<script>alert('Error: Password did not match.'); window.location.href='./patient-account.php';</script>";
                }
            } else {
            echo "<script>alert('Current Password Incorrect!'); window.location.href='./patient-account.php';</script>";
        
            }

        } 
    }
?>

<!-- Toggle Password Script -->
<script>
function togglePassword(inputId) {
    var input = document.getElementById(inputId);
    if (input) {
        input.type = input.type === "password" ? "text" : "password";
    }
}
</script>

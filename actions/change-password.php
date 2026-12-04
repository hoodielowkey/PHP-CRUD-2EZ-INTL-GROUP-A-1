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
        <td colspan="2">
            <div class="modern-input-group">
                <input 
                    type="password" 
                    name="current_password" 
                    id="current_password_<?php echo $uid; ?>" 
                    placeholder=" " 
                    required>
                <label for="current_password_<?php echo $uid; ?>">Current Password</label>
            </div>
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <div class="modern-input-group">
                <input
                    type="password"
                    name="new_password"
                    id="new_password_<?php echo $uid; ?>"
                    placeholder=" "
                    pattern="(?=.*[A-Z])(?=.*[0-9]).{6,}"
                    title="Password must be at least 6 characters, include 1 uppercase letter and 1 number."
                    required>
                <label for="new_password_<?php echo $uid; ?>">New Password</label>
            </div>

            <label class="show-password-box">
                <input type="checkbox" id="showPassword_<?php echo $uid; ?>">
                Show password
            </label>

            <div class="password-strength">
                <div class="strength-bar">
                    <div id="strengthFill_<?php echo $uid; ?>"></div>
                </div>

                <small id="strengthText_<?php echo $uid; ?>">Password strength</small>

                <ul class="password-rules">
                    <li id="ruleLength_<?php echo $uid; ?>">At least 6 characters</li>
                    <li id="ruleUppercase_<?php echo $uid; ?>">At least 1 uppercase letter</li>
                    <li id="ruleNumber_<?php echo $uid; ?>">At least 1 number</li>
                </ul>
            </div>
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <div class="modern-input-group">
                <input 
                    type="password" 
                    name="confirm_password" 
                    id="confirm_password_<?php echo $uid; ?>" 
                    placeholder=" " 
                    required>
                <label for="confirm_password_<?php echo $uid; ?>">Confirm Password</label>
            </div>
        </td>
    </tr>

    <tr>
        <td colspan="2" style="text-align: right;">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input class="btn btn-primary" type="submit" name="submitChangePassword" value="Change Password">
        </td>
    </tr>

</table>
        </form>


    </div>
</div>

<?php
if(isset($_POST['submitChangePassword'])) {

    $id = (int) $_POST['id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Get current hashed password from DB
    $sql = "SELECT password FROM accounts WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if(!$row) {
        echo "<script>alert('User not found.'); window.location.href='./accounts.php';</script>";
        exit();
    }

    // 2. Verify current password
    if(!password_verify($current_password, $row['password'])) {
        echo "<script>alert('Current Password Incorrect!'); window.location.href='./accounts.php';</script>";
        exit();
    }

    // 3. Check new password match
    if($new_password !== $confirm_password) {
        echo "<script>alert('Error: Password did not match.'); window.location.href='./accounts.php';</script>";
        exit();
    }
    
    // Password Match
    if (!preg_match('/^(?=.*[A-Z])(?=.*[0-9]).{6,}$/', $new_password)) {
        echo "<script>alert('Password must be at least 6 characters, include 1 uppercase letter and 1 number.'); window.location.href='./accounts.php';</script>";
        exit();
    }

    // 4. Hash new password
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

    // 5. Update password
    $update_sql = "UPDATE accounts SET password = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "si", $new_hash, $id);

    if(mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Password Change Successful!'); window.location.href='./accounts.php';</script>";
    } else {
        echo "<script>alert('Failed to update password.'); window.location.href='./accounts.php';</script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_stmt_close($update_stmt);
}
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const uid = "<?php echo $uid; ?>";

    const currentPassword = document.getElementById("current_password_" + uid);
    const newPassword = document.getElementById("new_password_" + uid);
    const confirmPassword = document.getElementById("confirm_password_" + uid);
    const showPassword = document.getElementById("showPassword_" + uid);

    const strengthFill = document.getElementById("strengthFill_" + uid);
    const strengthText = document.getElementById("strengthText_" + uid);

    const ruleLength = document.getElementById("ruleLength_" + uid);
    const ruleUppercase = document.getElementById("ruleUppercase_" + uid);
    const ruleNumber = document.getElementById("ruleNumber_" + uid);

    showPassword.addEventListener("change", function () {
        const type = this.checked ? "text" : "password";

        currentPassword.type = type;
        newPassword.type = type;
        confirmPassword.type = type;
    });

    newPassword.addEventListener("input", function () {
        const value = newPassword.value;
        let score = 0;

        const hasLength = value.length >= 6;
        const hasUppercase = /[A-Z]/.test(value);
        const hasNumber = /[0-9]/.test(value);

        ruleLength.classList.toggle("valid", hasLength);
        ruleUppercase.classList.toggle("valid", hasUppercase);
        ruleNumber.classList.toggle("valid", hasNumber);

        if (hasLength) score++;
        if (hasUppercase) score++;
        if (hasNumber) score++;

        if (score === 0) {
            strengthFill.style.width = "0%";
            strengthFill.style.background = "#ef4444";
            strengthText.textContent = "Password strength";
        } else if (score === 1) {
            strengthFill.style.width = "33%";
            strengthFill.style.background = "#ef4444";
            strengthText.textContent = "Weak";
        } else if (score === 2) {
            strengthFill.style.width = "66%";
            strengthFill.style.background = "#fbbf24";
            strengthText.textContent = "Medium";
        } else {
            strengthFill.style.width = "100%";
            strengthFill.style.background = "#22c55e";
            strengthText.textContent = "Strong";
        }
    });
});
</script>

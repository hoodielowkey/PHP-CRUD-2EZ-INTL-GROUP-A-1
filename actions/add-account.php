<!-- HTML Modal -->
<div class="modal-content">
    <div class="wrapper-like">
        <form method="POST" action="">
            <table class="modal-table">
                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input 
                                type="text" 
                                name="account_name" 
                                id="account_name"
                                value=""
                                placeholder="" 
                                required
                            >
                            <label for="patient_name">Account Name</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                    <div class="modern-input-group">
                        <input 
                            type="text" 
                            name="username" 
                            id="username"
                            value=""
                            placeholder="" 
                            required
                        >
                        <label for="patient_name">Username</label>
                    </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="modern-input-group">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder=" "
                                pattern="(?=.*[A-Z])(?=.*[0-9]).{6,}"
                                title="Password must be at least 6 characters, include 1 uppercase letter and 1 number."
                                required>
                            <label for="password">Password</label>
                        </div>
                
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div id="strengthFill"></div>
                            </div>
                            
                            <small id="strengthText">Password strength</small>
                
                            <ul class="password-rules">
                                <li id="ruleLength">At least 6 characters</li>
                                <li id="ruleUppercase">At least 1 uppercase letter</li>
                                <li id="ruleNumber">At least 1 number</li>
                            </ul>
                        </div>
                        
                        <!-- SHow password -->
                        <label class="show-password-box">
                            <input type="checkbox" id="showPassword">
                            Show password
                        </label>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="modern-input-group">
                            <select name="role" id="role" required>
                                <option value="" selected disabled hidden>Select a role</option>
                                <option value="Admin">Admin</option>
                                <option value="Dentist">Dentist</option>
                                <option value="Assistant">Assistant</option>
                                <option value="Receptionist">Receptionist</option>
                            </select>
                            <label for="role">Role</label>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td>
                        <div class="modern-input-group">
                            <select name="status" id="status" required>
                                <option value="Active" selected>Active</option>
                                <option value="Disabled">Disabled</option>
                            </select>
                            <label for="status">Status</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" style="text-align: right;">
                        <input type="submit" name="addAccount" value="Add Account" class="btn btn-primary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php include('./js/password-strength.js'); ?>
<script>
const showPassword = document.getElementById("showPassword");
const passwordInput = document.getElementById("password");

showPassword.addEventListener("change", function () {
    passwordInput.type = this.checked ? "text" : "password";
});
</script>

<?php
include('./config/connOnly.php');

if (isset($_POST['addAccount'])) {

    $account_name = mysqli_real_escape_string($conn, $_POST['account_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password_raw = $_POST['password'];
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    $check_sql = "SELECT id FROM accounts WHERE username = '$username' LIMIT 1";
    $check_res = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_res) > 0) {
        echo "<script>alert('Account already exists. Please choose another username.'); window.history.back();</script>";
    } else {

        $sql = "INSERT INTO accounts 
                (full_name, username, password, role, status) 
                VALUES 
                ('$account_name', '$username', '$password', '$role', '$status')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Account added successfully.'); window.location.href='accounts.php';</script>";
        } else {
            echo "<script>alert('Error: Please check account information and try again.'); window.history.back();</script>";
        }
    }
}
?>
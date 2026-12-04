<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make an Appointment</title>
    <link rel="stylesheet" type="text/css" href="css/appointment-form.css">
</head>
<body>
    <div class="form-wrapper">
        <div class="centered"><img src="./icon/logo2.png" width="200px" /></div>
        <h2>Account Registration</h2>
        <form action="submit-registration.php" method="POST">
            <label>Patient Name: </label>
            <div class="datetime-group">
                <input type="text" id="first_name" name="first_name" placeholder="First Name" onkeypress="return onlyLetters(event)" required>
                <input type="text" id="last_name" name="last_name" placeholder="Last Name" onkeypress="return onlyLetters(event)" required>
                <p style="color: #e65449;">required</p>
                <!-- Hidden full name field -->
                <input type="hidden" id="patient_name" name="patient_name">
            </div>

            <label for="birthdate">Birthdate: </label>
            <div class="datetime-group">
                <input type="date" id="birthdate" name="birthdate" required>
                <p style="color: #e65449;">required</p>
            </div>

            <label for="contact">Contact Number:</label>
            <div class="datetime-group">
                <input type="number" id="contact" name="contact" placeholder="Ex. 09123456789" required>
                <p style="color: #e65449;">required</p>
            </div>

            <label for="email">Email:</label>
            <div class="datetime-group">
                <input type="email" id="email" name="email" placeholder="Ex. 123456@hotmail.com" required>
                <p style="color: #e65449;">required</p>
            </div>

            <input type="submit" value="Register">
        </form>
    </div>

    <script>
        function onlyLetters(e) {
            let char = String.fromCharCode(e.which);
            const regex = /^[a-zA-Z\s]*$/;
            if (!regex.test(char)) {
                e.preventDefault();
                return false;
            }
            return true;
        }

        // Combine first and last name before submit
        document.querySelector('form').addEventListener('submit', function() {
            const first = document.getElementById('first_name').value.trim();
            const last = document.getElementById('last_name').value.trim();
            document.getElementById('patient_name').value = `${first} ${last}`;
        });
    </script>
</body>
</html>

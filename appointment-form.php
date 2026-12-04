<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make an Appointment</title>
    <link rel="stylesheet" type="text/css" href="css/appointment-form.css">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body>
    <div class="form-wrapper">
        <h2>Book an Appointment</h2>
        <form action="submit-appointment.php" method="POST">
            <label>Patient Name: <small>(First and Last Name)</small></label>
            <div class="datetime-group">
                <input type="text" id="first_name" name="first_name" placeholder="First Name" onkeypress="return onlyLetters(event)" required>
                <input type="text" id="last_name" name="last_name" placeholder="Last Name" onkeypress="return onlyLetters(event)" required>
                <p style="color: #e65449;">required</p>
            <!-- Hidden full name field -->
            <input type="hidden" id="patient_name" name="patient_name">
            </div>
            <label for="age">Age:</label>
            <input type="number" id="age" name="age" min="3" max="99" placeholder="Enter your age" required>

            <label for="contact">Contact Number:</label>
            <div class="datetime-group">
            <input type="number" id="contact" name="contact" placeholder="Ex. 09123456789" required>
            <p style="color: #e65449;">required</p>
            </div>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Ex. 123456@hotmail.com">

            <label for="appointment_date">Appointment Date:</label>
            <div class="datetime-group">
                <input type="text" name="appointment_date" id="appointment_date" placeholder="Select a date" required>
                <input type="time" name="appointment_time" id="appointment_time" placeholder="Pick a time" required>
            </div>

            <label for="service">Select Service:</label>
            <select id="service" name="service" required>
                <option value="" disabled selected>Select a service</option>
                <option value="Cleaning">Teeth Cleaning</option>
                <option value="Filling">Dental Filling</option>
                <option value="Extraction">Tooth Extraction</option>
                <option value="Whitening">Teeth Whitening</option>
                <option value="Braces Consultation">Braces Consultation</option>
                <option value="Other">Other</option>
            </select>

            <label for="note">Note:</label>
            <textarea id="note" name="note" rows="3" placeholder="Note to doctor..."></textarea>

            <input type="submit" value="Book Now">
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#appointment_date", {
            dateFormat: "Y-m-d",
            minDate: "today",
            disable: [
                function(date) {
                    // Disable Sundays (0 = Sunday)
                    return date.getDay() === 0;
                }
            ],
            onDayCreate: function(dObj, dStr, fp, dayElem) {
                const date = dayElem.dateObj;
                if (date.getDay() === 0) {
                    dayElem.style.background = "#ff6b6b"; // red for Sundays
                    dayElem.style.color = "#fff";         // white text
                }
            }
        });

        flatpickr("#appointment_time", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:i K", // 12-hour format with AM/PM
            time_24hr: false,
            minuteIncrement: 30,
            minTime: "8:00",
            maxTime: "17:00",
            enable: [
                "08:00", // 8:00 AM
                "13:00"  // 1:00 PM (internally 24-hour format)
            ]
        });
    </script>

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
    
        // Combine first and last name into full name on submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const first = document.getElementById('first_name').value.trim();
            const last = document.getElementById('last_name').value.trim();
            document.getElementById('patient_name').value = `${first} ${last}`;
        });
    </script>
</body>
</html>

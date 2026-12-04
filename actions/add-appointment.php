<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make an Appointment</title>
    <link rel="stylesheet" type="text/css">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body>
    <div class="form-wrapper">
        <form action="patient-submit-appointment.php" method="POST">
            <label for="appointment_date">Appointment Date:</label>
            <div class="datetime-group">
                <input type="text" name="appointment_date" id="appointment_date" placeholder="Select a date" required>
                <input type="time" name="appointment_time" id="appointment_time" placeholder="Pick a time" required>
            </div>

            <label for="service">Select Service:</label>
            <select id="service" name="service" required>
                <option value="" disabled selected>Select a service</option>
                <?php
                // Fetch services from DB
                $sql = "SELECT id, service_name, description, cost FROM services ORDER BY service_name ASC";
                $result = mysqli_query($conn, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $serviceName = htmlspecialchars($row['service_name']);
                        $description = htmlspecialchars($row['description']);
                        $cost = number_format($row['cost'], 2);

                        // Pass service name instead of ID
                        echo "<option value='{$serviceName}'>{$serviceName} - {$description} (₱{$cost})</option>";
                    }
                } else {
                    echo "<option value='' disabled>No services available</option>";
                }
                ?>
            </select>

            <label for="note">Note:</label>
            <textarea id="note" name="note" rows="3" placeholder="Note to doctor..."></textarea>

            <input type="submit" value="Book Now">
        </form>
    </div> <!-- End of form-wrapper -->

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
</body>
</html>

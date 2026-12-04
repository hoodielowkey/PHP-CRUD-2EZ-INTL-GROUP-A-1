<div class="form-wrapper">
    <h2>View Appointment</h2>
    <form method="GET" action="appointment-creation.php">
        <input type="hidden" name="page" value="exist">

        <label for="patient_name">Patient Name:</label>
        <input type="text" id="patient_name" name="patient_name" required>

        <label for="appointment_code">Appointment Code:</label>
        <input type="text" id="appointment_code" name="appointment_code" required>

        <input type="submit" value="Check">
    </form>
</div>

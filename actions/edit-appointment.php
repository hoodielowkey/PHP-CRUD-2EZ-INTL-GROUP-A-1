<?php
// Fetch blocked dates from DB
$blockedDates = [];
$resultBlocked = $conn->query("SELECT blocked_date FROM blocked_dates");
while ($row = $resultBlocked->fetch_assoc()) {
    $blockedDates[] = $row['blocked_date'];
}

// Convert to JSON for JS
$blockedDatesJson = json_encode($blockedDates);
?>

<div class="wrapper-like">

    <?php
    $appointment_code = "";
    $raw_datetime = "";
    $service = "";
    $note = "";
    $appointment_date = "";
    $appointment_time = "";
    
    if (isset($_REQUEST['appointment_code'])) {
    
        $appointment_code = $_REQUEST['appointment_code'];
    
        // Use prepared statement (secure)
        $stmt = mysqli_prepare($conn, "SELECT * FROM appointments WHERE appointment_code = ?");
        mysqli_stmt_bind_param($stmt, "s", $appointment_code);
        mysqli_stmt_execute($stmt);
        $resultApcode = mysqli_stmt_get_result($stmt);
    
        if ($resultApcode && mysqli_num_rows($resultApcode) > 0) {
    
            $rowApcode = mysqli_fetch_assoc($resultApcode);
    
            $raw_datetime = $rowApcode['appointment_datetime'];
            $service = $rowApcode['service'];
            $note = $rowApcode['note'];
    
            $appointment_date = date('Y-m-d', strtotime($raw_datetime));
            $appointment_time = date('H:i', strtotime($raw_datetime));
    
        } else {
            echo "Appointment not found.";
            exit;
        }
    }
    ?>

<form action="confirm-edit-appointment.php" method="POST">
    <input type="hidden" id="appointment_code" name="appointment_code">

    <label for="appointment_date">Appointment Date: <?php echo $raw_datetime; ?></label>
    <div class="datetime-group">
        <input type="date" name="appointment_date" id="appointment_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
            value="<?php echo $appointment_date; ?>" required>
        <div>
            <label for="appointment_time">Time</label>
            <select id="appointment_time" name="appointment_time" required>
                <option value="" disabled><?php echo "-- Select Time --"; ?></option>
                <option value="08:00" <?php if($appointment_time == "08:00") echo "selected"; ?>>8:00 AM</option>
                <option value="09:00" <?php if($appointment_time == "09:00") echo "selected"; ?>>9:00 AM</option>
                <option value="10:00" <?php if($appointment_time == "10:00") echo "selected"; ?>>10:00 AM</option>
                <option value="11:00" <?php if($appointment_time == "11:00") echo "selected"; ?>>11:00 AM</option>
                <option value="12:00" <?php if($appointment_time == "12:00") echo "selected"; ?>>12:00 PM</option>
                <option value="13:00" <?php if($appointment_time == "13:00") echo "selected"; ?>>1:00 PM</option>
                <option value="14:00" <?php if($appointment_time == "14:00") echo "selected"; ?>>2:00 PM</option>
                <option value="15:00" <?php if($appointment_time == "15:00") echo "selected"; ?>>3:00 PM</option>
                <option value="16:00" <?php if($appointment_time == "16:00") echo "selected"; ?>>4:00 PM</option>
            </select>
        </div>
    </div>

    <label for="service">Select Service:</label>
    <select id="service" name="service" required>
        <option value="" disabled><?php echo $service; ?></option>
        <?php
        $sql = "SELECT id, service_name, cost FROM services ORDER BY service_name ASC";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $serviceName = htmlspecialchars($row['service_name']);
                $cost = number_format($row['cost'], 2);

                $selected = ($serviceName === $service) ? "selected" : "";
                echo "<option value='{$serviceName}' {$selected}>{$serviceName} - (₱{$cost})</option>";
            }
        } else {
            echo "<option value='' disabled>No services available</option>";
        }
        ?>
    </select>

    <label for="note">Note:</label>
    <textarea id="note" name="note" rows="3"><?php echo htmlspecialchars($note); ?></textarea>

    <input type="submit" value="Edit Appointment">
</form>
</div>

<script>
const input = document.getElementById("appointment_date");
const blockedDates = <?php echo $blockedDatesJson; ?>;

input.addEventListener("change", function() {

    const selected = new Date(this.value);

    if (isNaN(selected)) return;

    const dateStr = selected.toISOString().split("T")[0];

    if (selected.getDay() === 0) {
        alert("Clinic is closed on Sundays.");
        this.value = "";
        return;
    }

    if (blockedDates.includes(dateStr)) {
        alert("This date is unavailable.");
        this.value = "";
        return;
    }

});
</script>

<script>
flatpickr("#appointment_time", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "H:i",
    time_24hr: true,
    hourIncrement: 1,
    minuteIncrement: 30,

    minTime: "08:00",
    maxTime: "17:00",
    defaultHour: 8,
    defaultMinute: 0,

    // Snap to 00 or 30 when closing / selecting
    onClose: function(selectedDates, dateStr, instance) {
        if (!selectedDates || !selectedDates[0]) return;

        const date = selectedDates[0];
        let min = date.getMinutes();
        const rounded = Math.round(min / 30) * 30;

        if (rounded === 60) {
            date.setHours(date.getHours() + 1);
            date.setMinutes(0);
        } else {
            date.setMinutes(rounded);
        }

        // Also enforce min/max again after rounding
        if (date < instance.parseDate(instance.config.minTime, "H:i")) {
            instance.setDate(instance.parseDate(instance.config.minTime, "H:i"), true);
        } else if (date > instance.parseDate(instance.config.maxTime, "H:i")) {
            instance.setDate(instance.parseDate(instance.config.maxTime, "H:i"), true);
        } else {
            instance.setDate(date, true);
        }
    },

    // Optional: also snap on every change (more aggressive)
    onChange: function(selectedDates, dateStr, instance) {
        // Same logic as above if you want instant snapping
    }
});
</script>

<style>
    /* =============================================
   Reset / Base for the form wrapper
============================================= */
.wrapper-like {
    max-width: 520px;
    margin: auto;
    padding: 1rem;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08),
                0 1px 4px rgba(0, 0, 0, 0.04);
    font-family: system-ui, -apple-system, sans-serif;
    color: #1f2937;
}

/* Headings / Labels */
.wrapper-like label {
    display: block;
    margin: 1rem 0 0.5rem;
    font-weight: 600;
    font-size: 0.95rem;
    color: #374151;
}

.wrapper-like label:first-of-type {
    margin-top: 0.5rem;
}

/* All text inputs, date, time, select, textarea */
.wrapper-like input[type="date"],
.wrapper-like input[type="time"],
.wrapper-like select,
.wrapper-like textarea,
.wrapper-like input:not([type="submit"]) {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    background: #f9fafb;
    transition: all 0.18s ease;
    box-sizing: border-box;
}

.wrapper-like input[type="date"]:focus,
.wrapper-like input[type="time"]:focus,
.wrapper-like select:focus,
.wrapper-like textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    background: #ffffff;
}

/* Flatpickr inputs get special treatment */
.flatpickr-input {
    background: #f9fafb url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%236b7280" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>') no-repeat right 1rem center;
    background-size: 16px;
    padding-right: 2.8rem !important;
}

/* Group date + time side by side on larger screens */
.datetime-group {
    
    gap: 1rem;
    flex-wrap: wrap;
}

.datetime-group input {
    flex: 1;
    min-width: 160px;
}

/* Select styling */
.wrapper-like select {
    appearance: none;
    background: #f9fafb url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="%236b7280"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>') no-repeat right 1rem center;
    background-size: 12px;
    padding-right: 2.5rem;
}

/* Textarea */
.wrapper-like textarea {
    resize: vertical;
    min-height: 90px;
}

/* Submit button */
.wrapper-like input[type="submit"] {
    margin-top: 1.8rem;
    padding: 0.9rem 1.5rem;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    width: 100%;
}

.wrapper-like input[type="submit"]:hover {
    background: #2563eb;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.wrapper-like input[type="submit"]:active {
    transform: translateY(0);
}

/* Error / disabled states (optional enhancement) */
input:invalid:not(:placeholder-shown),
select:invalid:not([value=""]) {
    border-color: #ef4444;
}

input:invalid:not(:placeholder-shown):focus {
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
}

/* Make it responsive */
@media (max-width: 500px) {
    .wrapper-like {
        margin: 1.2rem;
        padding: 1.6rem 1.3rem;
    }
    
    .datetime-group {
        flex-direction: column;
        gap: 0.8rem;
    }
}
</style>

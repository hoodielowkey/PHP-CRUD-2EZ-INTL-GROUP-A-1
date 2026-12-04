<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css?v=<?php echo time(); ?>">
    <title>Book an appointment!</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="page-content">
        
    <div class="register-pane">
        <a href="../"
           style="display:inline-flex;align-items:center;justify-content:center;padding:5px;width:auto;height:42px;background:#45B093;color:#fff;text-decoration:none;border-radius:10px;font-size:22px;font-weight:bold;transition:0.2s ease;box-shadow:0 4px 10px rgba(0,0,0,.15);">
            ⏴ Login </a>
        <h2>Appointment Booking For New Patients</h2>
    
        <!-- Progress bar -->
        <div class="progressbar">
            <div class="progress" id="progress"></div>
            <div class="progress-step active" data-title="Info"></div>
            <div class="progress-step" data-title="Schedule"></div>
            <div class="progress-step" data-title="Medical"></div>
        </div>
        
    <form id="appointmentForm" action="actions/book-appointment.php" method="POST">
    
        <!-- STEP 1 -->
        <div class="form-step active">
            <div class="input-group">
                <label>First Name & Last Name</label>
                <input
                type="text"
                name="full_name"
                placeholder="Ex. Jose Rizal"
                required
                pattern="^[A-Za-zÀ-ÿ .'-]+$"
                title="Name can only contain letters, spaces, apostrophes, periods, and hyphens.">
            </div>
            
            <?php if (isset($_GET['error']) && $_GET['error'] == 'contact_exists'): ?>
            <div style="color: red;">
                This contact number already has an active appointment.***
            </div>
            <?php endif; ?>
            <div class="input-group">
                <label>Contact Number</label>
                <input
                type="tel"
                name="contact"
                placeholder="Ex. 09123456789"
                required
                pattern="^09\d{9}$"
                maxlength="11"
                inputmode="numeric"
                title="Enter a valid 11-digit mobile number starting with 09.">
            </div>
    
            <div class="input-group">
                <label>Email (Optional)</label>
                <input
                type="email"
                name="email"
                placeholder="Ex. joserizal@gmail.com"
                pattern="^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.com$"
                title="Please enter a valid email ending in .com">
            </div>
    
            <div class="button-group">
                <button type="button" class="btn next-btn">Next</button>
            </div>
        </div>
    
        <!-- STEP 2 -->
        <div class="form-step">
    
            <div class="input-group">
                <label>Appointment Date</label>
                <input type="date" id="appointment_date" name="appointment_date" required>
            </div>
    
            <div class="input-group">
                <label>Appointment Time</label>
                <select name="appointment_time" id="appointment_time" required>
                    <option value="">Select Time</option>
                </select>
            </div>
    
            <div class="input-group">
                <label>Dental Service</label>
                <select name="service_id" id="serviceSelect" required>
                    <option>Loading...</option>
                </select>
            </div>
    
            <div class="button-group">
                <button type="button" class="btn secondary prev-btn">Previous</button>
                <button type="button" class="btn next-btn">Next</button>
            </div>
    
        </div>
    
        <!-- STEP 3 -->
        <div class="form-step">
    
            <div class="input-group">
                <label>Medical Conditions</label>
                <textarea name="conditions"></textarea>
            </div>
    
            <div class="input-group">
                <label>Allergies</label>
                <textarea name="allergies"></textarea>
            </div>
    
            <div class="button-group">
                <button type="button" class="btn secondary prev-btn">Previous</button>
                <button type="submit" class="btn">Book Appointment</button>
            </div>
    
        </div>
    
    </form>
    </div>
    
    </main>

    <?php include 'footer.php'; ?>

</body>

<script>
fetch("actions/fetch-public-services.php")
    .then(res => res.json())
    .then(data => {
        const select = document.getElementById("serviceSelect");
        select.innerHTML = '<option value="">Select Service</option>';

        data.forEach(service => {
            const option = document.createElement("option");
            option.value = service.id;
            option.textContent = `${service.name} - ₱${service.cost}`;
            select.appendChild(option);
        });
    })
    .catch(() => {
        document.getElementById("serviceSelect").innerHTML =
            '<option value="">Failed to load services</option>';
    });

const steps = document.querySelectorAll(".form-step");
const nextBtns = document.querySelectorAll(".next-btn");
const prevBtns = document.querySelectorAll(".prev-btn");
const progress = document.getElementById("progress");
const progressSteps = document.querySelectorAll(".progress-step");

let currentStep = 0;

function updateForm() {

    // Show current step
    steps.forEach((step, index) => {
        step.classList.toggle("active", index === currentStep);
    });

    // Update circles
    progressSteps.forEach((step, index) => {
        step.classList.toggle("active", index <= currentStep);
    });

    // Update progress line
    const percent =
        currentStep / (progressSteps.length - 1) * 100;

    progress.style.width = percent + "%";
}

const fullName = document.querySelector('input[name="full_name"]');

fullName.addEventListener("input", function () {
    this.value = this.value.replace(/[^A-Za-zÀ-ÿ .'-]/g, "");
});

const contact = document.querySelector('input[name="contact"]');

contact.addEventListener("input", function () {
    this.value = this.value
        .replace(/\D/g, "")   // Remove non-digits
        .slice(0, 11);        // Max 11 digits
});

// Next
nextBtns.forEach(btn => {
    btn.addEventListener("click", function () {

        const currentFormStep = this.closest(".form-step");
        const fields = currentFormStep.querySelectorAll("input, select, textarea");

        // Validate every field in this step
        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                field.focus();
                return;
            }
        }

        if (currentStep < steps.length - 1) {
            currentStep++;
            updateForm();
        }
    });
});

const dateInput = document.getElementById("appointment_date");

// Prevent selecting past dates
dateInput.min = new Date().toISOString().split("T")[0];

dateInput.addEventListener("change", function () {

    if (!this.value) return;

    // Parse as local date to avoid timezone issues
    const [year, month, day] = this.value.split("-").map(Number);
    const selectedDate = new Date(year, month - 1, day);

    if (selectedDate.getDay() === 0) {
        alert("The clinic is closed on Sundays. Please choose another appointment date.");
        this.value = "";
        this.focus();
    }

});

const timeSelect = document.getElementById("appointment_time");

for (let hour = 8; hour <= 17; hour++) {
    for (let minute = 0; minute < 60; minute += 30) {

        // Don't go beyond 5:00 PM
        if (hour === 17 && minute > 0) continue;

        const option = document.createElement("option");

        const date = new Date();
        date.setHours(hour, minute);

        option.value = `${String(hour).padStart(2, "0")}:${String(minute).padStart(2, "0")}`;

        option.textContent = date.toLocaleTimeString([], {
            hour: "numeric",
            minute: "2-digit"
        });

        timeSelect.appendChild(option);
    }
}

// Previous
prevBtns.forEach(btn => {
    btn.addEventListener("click", () => {

        if (currentStep > 0) {
            currentStep--;
            updateForm();
        }

    });
});

updateForm();
</script>
</html>

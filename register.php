<?php
session_start();
if (isset($_SESSION['user_name'])) {
    header("Location: mob-dashboard.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css?v=<?php echo time(); ?>">
    <title>Brade Dental Clinic Login</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Start of Main Content -->
    <main class="main-content">
        
        <div class="register-pane">
            <form id="multiStepForm">
                <!-- Progress bar -->
                <div class="progressbar">
                    <div class="progress" id="progress"></div>
                    <div class="progress-step active" data-title="Account"></div>
                    <div class="progress-step" data-title="Details"></div>
                    <div class="progress-step" data-title="Confirm"></div>
                </div>
        
                <!-- Step 1 -->
                <div class="form-step active">
                    <h2>Create Account</h2>
                    <input type="email" placeholder="Email" required>
                    <input type="password" placeholder="Password" required>
                    <button type="button" class="btn next-btn">Next</button>
                    <label>Already have an account? <a href="index.php">Login</a></label>
                </div>
        
                <!-- Step 2 -->
                <div class="form-step">
                    <h2>Personal Details</h2>
                    <input type="text" placeholder="First Name" required>
                    <input type="text" placeholder="Last Name" required>
                    <input type="text" placeholder="Phone Number">
                    <input type="date" placeholder="Date of Birth" required>
                    <div class="btns-group">
                        <button type="button" class="btn prev-btn">Previous</button>
                        <button type="button" class="btn next-btn">Next</button>
                    </div>
                </div>
        
                <!-- Step 3 -->
                <div class="form-step">
                    <h2>Confirm</h2>
                    <label class="verify-text">
                        A verification code has been sent to your email. Please enter it below to continue.
                    </label>
                
                    <input type="text" placeholder="Enter verification code" required maxlength="6">
                
                    <!-- Countdown timer -->
                    <label id="countdown">300 seconds remaining</label>
                
                    <div class="btns-group">
                        <button type="button" class="btn prev-btn">Previous</button>
                        <button type="submit" class="btn" id="registerBtn">Register</button>
                    </div>
                </div>
            </form>
        </div>
    
    </main>
    <!-- End of main content -->

    <?php include 'footer.php'; ?>
    
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const prevBtns       = document.querySelectorAll(".prev-btn");
        const nextBtns       = document.querySelectorAll(".next-btn");
        const formSteps      = document.querySelectorAll(".form-step");
        const progress       = document.getElementById("progress");
        const progressSteps  = document.querySelectorAll(".progress-step");
    
        let formStepsNum = 0;
    
        // ────────────────────────────────────────────────
        // Validation rules per field type
        // ────────────────────────────────────────────────
        function validateField(input) {
            const val = input.value.trim();
            const type = input.type;
            const name = input.placeholder.toLowerCase(); // or use name attribute if you add it
    
            if (!val && input.required) {
                return { valid: false, message: `${input.placeholder} is required` };
            }
    
            if (type === "email") {
                const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
                if (!emailRegex.test(val)) {
                    return { valid: false, message: "Please enter a valid email address" };
                }
            }
    
            if (type === "password") {
                if (val.length < 8) {
                    return { valid: false, message: "Password must be at least 8 characters" };
                }
            }
    
            if (name.includes("first name") || name.includes("last name")) {
                if (val.length < 2) {
                    return { valid: false, message: `${input.placeholder} must be at least 2 characters` };
                }
            }
    
            if (name.includes("phone")) {
                if (val !== "") { // only validate if filled (since not required)
                    const phoneRegex = /^\+63\d{10}$/;
                    if (!phoneRegex.test(val)) {
                        return { valid: false, message: "Phone must start with +63 followed by 10 digits (e.g. +639171234567)" };
                    }
                }
            }
    
            return { valid: true, message: "" };
        }
    
        // ────────────────────────────────────────────────
        // Check if current step is valid + collect errors
        // ────────────────────────────────────────────────
        function isCurrentStepValid() {
            const currentStep = formSteps[formStepsNum];
            const inputs = currentStep.querySelectorAll("input");
            let allValid = true;
    
            // Reset previous error messages
            currentStep.querySelectorAll(".error-message").forEach(el => el.remove());
    
            inputs.forEach(input => {
                const result = validateField(input);
                
                // Remove any existing error for this input first
                const existingError = input.previousElementSibling;
                if (existingError && existingError.classList.contains("error-message")) {
                    existingError.remove();
                }
            
                if (!result.valid) {
                    allValid = false;
            
                    // Create error message ABOVE the input
                    const errorEl = document.createElement("small");
                    errorEl.className = "error-message";
                    errorEl.textContent = result.message;
            
                    // Insert before the input
                    input.parentNode.insertBefore(errorEl, input);
                }
            });
    
            return allValid;
        }
    
        // ────────────────────────────────────────────────
        // Update Next button state
        // ────────────────────────────────────────────────
        function updateNextButtonState() {
            const currentNextBtn = formSteps[formStepsNum]?.querySelector(".next-btn");
            if (!currentNextBtn) return;
    
            const isValid = isCurrentStepValid();
            currentNextBtn.disabled = !isValid;
            currentNextBtn.classList.toggle("disabled", !isValid);
        }
    
        // ────────────────────────────────────────────────
        // Next button behavior
        // ────────────────────────────────────────────────
        nextBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if (isCurrentStepValid()) {
                    formStepsNum++;
                    if (formStepsNum >= formSteps.length) {
                        formStepsNum = formSteps.length - 1;
                        return;
                    }
                    updateFormSteps();
                    updateProgressbar();
                } else {
                    // Shake feedback
                    formSteps[formStepsNum].classList.add("shake");
                    setTimeout(() => formSteps[formStepsNum].classList.remove("shake"), 600);
                }
            });
        });
    
        prevBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                formStepsNum = Math.max(0, formStepsNum - 1);
                updateFormSteps();
                updateProgressbar();
            });
        });
    
        function updateFormSteps() {
            formSteps.forEach(step => step.classList.remove("active"));
            formSteps[formStepsNum].classList.add("active");
            updateNextButtonState();
        }
    
        function updateProgressbar() {
            progressSteps.forEach((step, idx) => {
                step.classList.toggle("active", idx <= formStepsNum);
            });
            const activeCount = document.querySelectorAll(".progress-step.active").length;
            progress.style.width = ((activeCount - 1) / (progressSteps.length - 1)) * 100 + "%";
        }
    
        // Real-time validation on input/change
        formSteps.forEach(step => {
            step.querySelectorAll("input").forEach(input => {
                input.addEventListener("input", () => {
                    updateNextButtonState();
                });
                input.addEventListener("change", updateNextButtonState);
            });
        });
    
        // Initial state
        updateNextButtonState();
    });
    </script>

    <script>
    // Countdown timer
    document.addEventListener("DOMContentLoaded", () => {
        const countdownEl = document.getElementById("countdown");
        const registerBtn = document.getElementById("registerBtn");
    
        let timeLeft = 300; // 5 minutes in seconds
    
        const timer = setInterval(() => {
            timeLeft--;
            countdownEl.textContent = `${timeLeft} seconds remaining`;
    
            if (timeLeft <= 0) {
                clearInterval(timer);
                countdownEl.textContent = "Code expired. Please request a new one.";
                registerBtn.disabled = true; // disable register button
                registerBtn.style.background = "#aaa"; // gray out button
                registerBtn.style.cursor = "not-allowed";
            }
        }, 1000);
    });
    </script>
</body>
</html>

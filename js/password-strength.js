<script>
const password = document.getElementById("password");
const strengthFill = document.getElementById("strengthFill");
const strengthText = document.getElementById("strengthText");

const ruleLength = document.getElementById("ruleLength");
const ruleUppercase = document.getElementById("ruleUppercase");
const ruleNumber = document.getElementById("ruleNumber");

password.addEventListener("input", function () {
    const value = password.value;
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
</script>
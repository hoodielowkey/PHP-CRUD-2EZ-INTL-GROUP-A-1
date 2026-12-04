let idleTime = 0;
const maxIdle = 1800; // 30 minutes

function resetTimer() {
    idleTime = 0;
}

// Reset idle timer on user activity
window.onload = resetTimer;
document.onmousemove = resetTimer;
document.onkeypress = resetTimer;
document.ontouchstart = resetTimer; // mobile touch
document.onclick = resetTimer;

// Increment idle time every second
setInterval(() => {
    idleTime++;
    if (idleTime >= maxIdle) {
        alert("Session expired due to inactivity. Please log in again.");
        window.location.href = "index.php?expired=1";
    }
}, 1000);

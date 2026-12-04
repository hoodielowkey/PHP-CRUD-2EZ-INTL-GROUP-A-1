<!-- appointments.php -->
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <link href="css/fullcalendar.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <style>
        /* Modal Styling */
        #hourly-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        #hourly-modal > div {
            background: white;
            padding: 25px;
            border-radius: 12px;
            max-width: 550px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,172,193,0.2);
            border: 1px solid #00acc1;
        }
        #hourly-modal h3 {
            color: #00acc1;
            border-bottom: 1px solid #e0f7ff;
            padding-bottom: 10px;
            margin-top: 0;
        }
        #create-form {
            border: 1px solid #e0f7ff;
            border-radius: 8px;
        }
        .slot-row {
            transition: background 0.2s;
        }
        .slot-row:hover:not(.disabled-slot) {
            background: #e0f7ff !important;
            cursor: pointer;
        }
        .disabled-slot {
            opacity: 0.6;
            cursor: not-allowed;
        }
        button[type="submit"] {
            transition: background 0.2s;
        }
        button[type="submit"]:hover:not(:disabled) {
            background: #008fa0;
        }
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<?php
if (!isset($_SESSION['user_name']) && !isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}
include 'menu-header.php';
?>

<script> // This script opens the edit appointment modal inside fetch-appointments-list.php
function openEditModal(code, service, datetime){

    const modal = document.getElementById("editAppointmentModal");
    modal.style.display = "flex";
    
    document.getElementById("editAppointmentTitle").textContent =
        "Edit Appointment " + code;

    document.getElementById("appointment_code").value = code;
    const date = new Date(datetime);
    document.getElementById("appointment_date").value =
        date.toISOString().split('T')[0];
    document.getElementById("appointment_time").value =
        date.toTimeString().slice(0,5);

    document.getElementById("service").value = service;
}

function closeEditModal() {
    document.getElementById("editAppointmentModal").style.display = "none";
}
</script>

<!-- Expose session values to JavaScript -->
<script>
    const currentUser = {
        name:  <?= json_encode($_SESSION['user_name'] ?? 'Guest') ?>,
        email: <?= json_encode($_SESSION['user_email'] ?? '') ?>
    };
</script>

<main class="main-content">
    <div class="small-box">
        <div class="nav-buttons-2">
            <button class="tab-btn active" data-target="calendar-section">Calendar</button>
            <button class="tab-btn" data-target="appointments-section">Appointments</button>
        </div>
    </div>
    <div class="half-box">
        <div id="calendar-section" class="tab-content active">
            <div id="calendar"></div>
        </div>
        <div id="appointments-section" class="tab-content" style="display:none;">
            <div id="appointments-list">Loading appointments...</div>
        </div>
    </div>
</main>

<?php include 'menu-footer.php'; ?>

<script>
// Global calendar
let calendar = null;

document.addEventListener('DOMContentLoaded', async function () {

    await Promise.all([
        loadBlockedDates(),
        loadPartialBlockedDates()
    ]);

    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        events: 'actions/fetch-daily-counts.php',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        nowIndicator: true,
        eventDisplay: 'block',
        
        // Make today visible but style it
        dayCellDidMount: function(info) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
        
            const cellDate = new Date(info.date);
            cellDate.setHours(0, 0, 0, 0);
        
            const d = info.date;
            const dateStr =
                d.getFullYear() + '-' +
                String(d.getMonth() + 1).padStart(2,'0') + '-' +
                String(d.getDate()).padStart(2,'0');
        
            const isToday   = cellDate.getTime() === today.getTime();
            const isSunday  = cellDate.getDay() === 0;
            const isBlocked = blockedDates[dateStr];
            const isPartialBlocked = partialBlockedDates.includes(dateStr);
            
            console.log("Checking:", dateStr, blockedDates);
        
            // Start clean
            info.el.style.backgroundColor = '';
            info.el.style.cursor = 'default';
        
            if (isToday) {
                info.el.style.backgroundColor = '#f0f8ff';     // light blue for today
                info.el.style.cursor = 'not-allowed';
                // You can keep the normal day number here or also change it — up to you
                // info.el.querySelector('.fc-daygrid-day-number').textContent = 'Today';
            }
            else if (isSunday) {
                info.el.style.backgroundColor = '#f8d7da';     // light red for Sundays (keep this)
                info.el.style.cursor = 'not-allowed';
                // Day number stays visible
            }
            else if (isPartialBlocked) {
                info.el.style.backgroundColor = "#FFFF8F";
                info.el.style.cursor = "pointer";
            
                info.el.title = "Break Time";
            
                const dayNumber = info.el.querySelector(".fc-daygrid-day-number");
                if (dayNumber) {
                    dayNumber.style.position = "absolute";
                    dayNumber.style.top = "20%";
                    dayNumber.style.left = "50%";
                    dayNumber.style.transform = "translate(-50%, -50%)";
                    dayNumber.style.color = "black";
                    dayNumber.style.fontWeight = "bold";
                    dayNumber.style.fontSize = "18px";
                    dayNumber.style.zIndex = "2";
                }
                
                const frame = document.createElement("div");
                
                frame.style.position = "absolute";
                frame.style.top = "40%";
                frame.style.left = "4px";
                frame.style.right = "4px";
                frame.style.bottom = "4px";
                
                frame.style.width = "90%";
                frame.style.textAlign = "center";
                frame.style.backgroundColor = "#E1C16E";
                frame.style.borderRadius = "10px";
                frame.style.zIndex = "0";
                
                frame.style.fontSize = "10px";
                frame.style.fontWeight = "600";
                frame.style.color = "#fff";
                frame.style.lineHeight = "1.2";
                frame.style.wordBreak = "break-word";
                
                frame.textContent = "Break Time";
                
                info.el.style.position = "relative";
                
                info.el.appendChild(frame);
            }
            else if (isBlocked) {

            info.el.style.cursor = 'not-allowed';
        
            info.el.style.color = "#fff";
            info.el.style.cursor = "not-allowed";
            
            const dayNumber = info.el.querySelector(".fc-daygrid-day-number");

            if (dayNumber) {
                dayNumber.style.position = "absolute";
                dayNumber.style.top = "20%";
                dayNumber.style.left = "50%";
                dayNumber.style.transform = "translate(-50%, -50%)";
            
                dayNumber.style.color = "black";
                dayNumber.style.fontWeight = "bold";
                dayNumber.style.fontSize = "18px";
                dayNumber.style.zIndex = "2";
            }
            
            const frame = document.createElement("div");
            
            frame.style.position = "absolute";
            frame.style.top = "40%";
            frame.style.left = "4px";
            frame.style.right = "4px";
            frame.style.bottom = "4px";
            
            frame.style.width = "90%";
            frame.style.textAlign = "center";
            frame.style.backgroundColor = "#dc3545";
            frame.style.borderRadius = "10px";
            frame.style.zIndex = "0";
            
            frame.style.fontSize = "10px";
            frame.style.fontWeight = "600";
            frame.style.color = "#fff";
            frame.style.lineHeight = "1.2";
            frame.style.wordBreak = "break-word";
            
            const reason = blockedDates[dateStr];

            frame.innerHTML = reason
            ? `Closed<br><br>${reason}`
            : `Clinic Closed`;
            
            info.el.style.position = "relative";
            
            info.el.appendChild(frame);
            
            info.el.title = blockedDates[dateStr] || "Clinic Closed";
        }
        
            // If you want today or Sundays to also say "closed" instead of keeping number → just add similar code there
        },
        
        dateClick: function(info) {
            const dateStr = info.dateStr;                     // "2025-04-15" format
            const clickedDate = new Date(dateStr);
            clickedDate.setHours(0, 0, 0, 0);
        
            const today = new Date();
            today.setHours(0, 0, 0, 0);
        
            // ────────────────────────────────────────────────
            // Check all blocked conditions in one place
            // ────────────────────────────────────────────────
            let blockReason = null;
        
            if (clickedDate.getTime() === today.getTime()) {
                blockReason = "Cannot create appointments on the current day.";
            }
            else if (clickedDate.getDay() === 0) {             // Sunday
                blockReason = "Cannot create appointments on Sundays.";
            }
            else if (blockedDates[dateStr]) {
                blockReason = blockedDates[dateStr];
            }
        
            if (blockReason !== null) {
                alert(blockReason);
                return;                                        // ← stops here — modal never opens
            }
        
            // Only reaches here if date is allowed
            showHourlyModal(dateStr);
        },
        
        validRange: function(nowDate) {
            // allow only dates AFTER today
            let tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            tomorrow.setHours(0,0,0,0);
            return { start: tomorrow };
        },

        eventClick: function(info) {
            const clickedDate = new Date(info.event.start);
            clickedDate.setHours(0,0,0,0);
    
            const today = new Date();
            today.setHours(0,0,0,0);
    
            if (clickedDate.getTime() === today.getTime() || clickedDate.getDay() === 0) {
                alert("This date is not selectable.");
                return;
            }
    
            showHourlyModal(info.event.start.toISOString().split('T')[0]);
        },
        
        eventDidMount: function(info) {
            // Only affect the daily count events (adjust condition as needed)
            if (info.event.allDay && info.event.title.includes('patient')) {
                info.el.style.pointerEvents = 'none';
                info.el.style.cursor = 'default';
                
                // Optional: make sure clicks go to the day instead
                info.el.addEventListener('click', function(e) {
                    e.stopPropagation();
                    // do NOT preventDefault() here — let it bubble to day
                });
            }
        }

    });

    calendar.render();
    
    // ✅ AUTO REFRESH EVENTS
    setInterval(() => {
        if (calendar) calendar.refetchEvents();
    }, 30000);

    window.addEventListener('resize', () => {
        if (calendar) calendar.updateSize();
    });

    // Single submit handler (added once)
    document.addEventListener('submit', function(e) {
        if (e.target.id !== 'new-appointment-form') return;
        e.preventDefault();
        e.stopPropagation();

        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Creating...';

        const formData = new FormData(e.target);

        fetch('actions/create-appointment.php', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;

            if (data.success) {
                alert(`Success! Appointment created.\nTracking code: ${data.code}`);
                document.getElementById('hourly-modal')?.remove();
                if (calendar) calendar.refetchEvents();
            } else {
                alert('Error: ' + (data.error || 'Something went wrong'));
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
            console.error(err);
            alert('Network error: Could not create appointment');
        });
    }, false);
});

// Date function
function normalizeDate(dateStr) {
    if (!dateStr) {
        console.error('normalizeDate received invalid value:', dateStr);
        return null;
    }
    return new Date(dateStr).toISOString().split('T')[0];
}

// Modal function
function showHourlyModal(date) {
    let modal = document.getElementById('hourly-modal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'hourly-modal';
        modal.innerHTML = `
            <div>
                <h3>Appointments on ${date}</h3>
                <div id="hourly-content">Loading hourly breakdown...</div>
                
                <div id="create-form" style="display:none; margin-top:20px; padding:15px; background:#f8f9fa; border-radius:6px;">
                    <h4 id="form-title">Create New Appointment</h4>
                    <form id="new-appointment-form" method="POST">
    <input type="hidden" name="date" id="create-date" value="${date}">
    <input type="hidden" name="time" id="create-time">

    <div style="margin-bottom:16px;">
        <label>Patient Name:</label>
        <div style="padding:10px; background:#f0f8ff; border:1px solid #b3e0ff; border-radius:4px; margin-top:6px;">
            ${currentUser.name.replace(/"/g, '&quot;')}
        </div>
        <input type="hidden" name="patient_name" value="${currentUser.name.replace(/"/g, '&quot;')}">
    </div>

    <div style="margin-bottom:16px;">
        <label>Email:</label>
        <div style="padding:10px; background:#f0f8ff; border:1px solid #b3e0ff; border-radius:4px; margin-top:6px;">
            ${currentUser.email.replace(/"/g, '&quot;')}
        </div>
        <!-- Email is already in session — no need to send again -->
    </div>

    <!-- Service, Note, Submit button remain the same -->
    <div style="margin-bottom:16px;">
        <label for="create-service">Service: </label><br>
        <select id="create-service" name="service_id" required style="width:100%; padding:10px; margin-top:6px;">
            <option value="">-- Select a service --</option>
        </select>
        <small id="service-desc" style="color:#666; display:block; margin-top:6px; min-height:1.2em;"></small>
        <small id="service-cost" style="color:#2c7be5; font-weight:500; display:block; margin-top:4px;"></small>
    </div>

    <div style="margin-bottom:16px;">
        <label for="create-note">Note / Concerns:</label>
        <textarea id="create-note" name="note" rows="3" style="width:100%; padding:10px; margin-top:6px; resize:vertical;"></textarea>
    </div>

    <button type="submit" style="padding:10px 20px; background:#00acc1; color:white; border:none; border-radius:4px; cursor:pointer;">
        Create Appointment
    </button>
    <button type="button" id="cancel-btn" style="margin-left:10px; padding:10px 20px; background:#6c757d; color:white; border:none; border-radius:4px; cursor:pointer;">
        Cancel
    </button>
</form>
                </div>

                <button onclick="this.closest('#hourly-modal').remove()" style="margin-top:15px; padding:10px 20px; background:#dc3545; color:white; border:none; border-radius:4px; cursor:pointer;">
                    Close
                </button>
            </div>
        `;
        document.body.appendChild(modal);

        // Load services
        fetch('actions/fetch-public-services.php')
            .then(r => {
                if (!r.ok) throw new Error(`HTTP ${r.status}`);
                return r.json();
            })
            .then(services => {
                console.log('Services loaded:', services);
                const select = document.getElementById('create-service');
                const descEl = document.getElementById('service-desc');
                const costEl = document.getElementById('service-cost');
                select.innerHTML = '<option value="">-- Select a service --</option>';
                services.forEach(svc => {
                    const option = document.createElement('option');
                    option.value = svc.id;
                    option.textContent = svc.name;
                    option.dataset.description = svc.description;
                    option.dataset.cost = svc.cost;
                    select.appendChild(option);
                });
                select.addEventListener('change', () => {
                    const selected = select.options[select.selectedIndex];
                    if (selected.value) {
                        descEl.textContent = selected.dataset.description || '';
                        costEl.textContent = `Cost: ₱${parseFloat(selected.dataset.cost).toFixed(2)}`;
                    } else {
                        descEl.textContent = '';
                        costEl.textContent = '';
                    }
                });
            })
            .catch(err => {
                console.error('Failed to load services:', err);
                document.getElementById('create-service').innerHTML = '<option value="">Error loading services</option>';
            });
    }

    // Load hourly slots
    const content = document.getElementById('hourly-content');
    content.innerHTML = 'Loading hourly breakdown...';

    fetch(`actions/fetch-hourly-slots.php?date=${date}`)
        .then(r => r.json())
        .then(slots => {
            let html = '<table style="width:100%; border-collapse:collapse;">';
            html += '<tr><th style="padding:12px; text-align:left;">Time Slot</th><th style="padding:12px; text-align:center;">Patients</th></tr>';
            for (let h = 8; h <= 16; h++) {
                const slot = slots[h] || { count: 0, user_booked: false };
                const count = slot.count;
                // Check for blocked slots
                const userBooked = slot.user_booked;
                const blocked = slot.blocked;
                // Disable row if either is true
                const disabledClass =
                (blocked || userBooked)
                    ? "disabled-slot"
                    : "";
                
                const timeStr = h === 12 ? '12:00 PM' : (h < 12 ? `${h}:00 AM` : `${h-12}:00 PM`);
                let bg;

                if (blocked) {
                    bg = "#dc3545";
                }
                else if (count === 0) {
                    bg = "#e9f7ff";
                }
                else if (count <= 2) {
                    bg = "#d4edda";
                }
                else if (count <= 4) {
                    bg = "#fff3cd";
                }
                else {
                    bg = "#f8d7da";
                }
                
                html += `
                    <tr class="slot-row ${disabledClass}" data-hour="${h}" data-time-str="${timeStr}"
                        style="
                        background:${blocked ? '#dc3545' : bg};
                        cursor:${blocked || userBooked ? 'not-allowed' : 'pointer'};
                        color:${blocked ? '#fff' : '#000'};
                        ">
                        <td style="padding:14px; border:1px solid #dee2e6;">${timeStr}</td>
                        <td style="padding:14px;border:1px solid #dee2e6;text-align:center;font-weight:bold;">
                            ${blocked ? "⛔ BREAK TIME" : count}
                        </td>
                    </tr>
                `;
            }
            html += '</table>';
            content.innerHTML = html;

            document.querySelectorAll('.slot-row:not(.disabled-slot)').forEach(row => {
                row.addEventListener('click', () => {
                    const hour = row.dataset.hour;
                    const timeStr = row.dataset.timeStr;
                    const time = hour < 10 ? `0${hour}:00:00` : `${hour}:00:00`;
                    document.getElementById('create-time').value = time;
                    document.getElementById('create-date').value = date;
                    document.getElementById('form-title').textContent = `${timeStr} Selected`;
                    document.getElementById('create-form').style.display = 'block';
                    setTimeout(() => {
                        document.getElementById('create-form').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 80);
                });
            });
        })
        .catch(err => {
            content.innerHTML = `<p style="color:red;">Error loading slots: ${err.message}</p>`;
        });

    // Cancel button handler (only if modal is newly created)
    const cancelBtn = document.getElementById('cancel-btn');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            document.getElementById('form-title').textContent = 'Create New Appointment';
            document.getElementById('create-form').style.display = 'none';
        });
    }
}
</script>

<script>
// Tab switching + appointments list
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function () {
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            tabContents.forEach(content => content.style.display = 'none');
            const targetId = this.getAttribute('data-target');
            const targetContent = document.getElementById(targetId);
            if (targetContent) {
                targetContent.style.display = 'block';
                if (targetId === 'calendar-section' && calendar) {
                    calendar.updateSize();
                }
                if (targetId === 'appointments-section') {
                    loadAppointmentsList();
                }
            }
        });
    });

    function loadAppointmentsList() {
        const container = document.getElementById('appointments-list');
        if (!container) return;
        container.innerHTML = 'Loading appointments...';
        fetch('actions/fetch-appointments-list.php', {
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            return response.text();
        })
        .then(html => {
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Failed to load appointments list:', error);
            container.innerHTML = `<p style="color: red; text-align: center; padding: 2rem;">
                Error loading appointments.<br><small>${error.message}</small>
            </p>`;
        });
    }
});
</script>

<script>
// Fully blocked dates (date => reason)
let blockedDates = {};

// Dates that have some blocked time slots
let partialBlockedDates = [];

async function loadBlockedDates() {
    try {

        const res = await fetch('actions/fetch-blocked-dates.php');
        if (!res.ok) throw new Error();

        const data = await res.json();

        blockedDates = {};

        data.forEach(item => {
            blockedDates[item.date] = item.reason;
        });


    } catch(err){
        console.error(err);
    }
}

async function loadPartialBlockedDates() {
    try {

        const res = await fetch('actions/fetch-partial-blocked-dates.php');
        if (!res.ok) throw new Error();

        const data = await res.json();

        partialBlockedDates = data.map(item => item.date);

        console.log("Partial blocked dates:", partialBlockedDates);

        if (calendar) {
            calendar.render();
        }

    } catch (err) {
        console.error("Could not load partial blocked dates", err);
    }
}

</script>

<script>
function openDeleteModal(code){

    const modal = document.getElementById("deleteModal");

    if(!modal){
        console.error("Delete modal not found");
        return;
    }

    document.getElementById("delete_appointment_code").value = code;

    modal.style.display = "flex";
}

function closeDeleteModal(){
    const modal = document.getElementById("deleteModal");
    if(modal){
        modal.style.display = "none";
    }
}
</script>

<script>
function openScheduleModal(code, service, datetime) {

    document.getElementById("schedule_code").textContent = code;
    document.getElementById("schedule_service").textContent = service;
    
    const d = new Date(datetime);
    
    const datePart = d.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        timeZone: 'Asia/Manila'
    }).toUpperCase();

    const timePart = d.toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true,
        timeZone: 'Asia/Manila'
    });
    
    document.getElementById("schedule_datetime").textContent =
        `${datePart} @ ${timePart} PHT`;

    document.getElementById("scheduleModal").style.display = "flex";
}

function closeScheduleModal() {
    document.getElementById("scheduleModal").style.display = "none";
}

window.onclick = function(event) {
    const modal = document.getElementById("scheduleModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
}
</script>

<script>
function openTransactionModal(code, service, datetime, amount) {

    document.getElementById("transaction_code").textContent = code;
    document.getElementById("transaction_service").textContent = service;
    document.getElementById("transaction_datetime").textContent = new Date(datetime).toLocaleString();
    document.getElementById("transaction_amount").textContent =
        new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2 }).format(amount || 0);

    document.getElementById("transactionModal").style.display = "flex";
}

function closeTransactionModal() {
    document.getElementById("transactionModal").style.display = "none";
}

window.onclick = function(event) {
    const modal = document.getElementById("transactionModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
}
</script>
</body>

<?php include 'home-footer.php'; ?>
</html>
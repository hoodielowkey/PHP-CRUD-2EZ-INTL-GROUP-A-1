<!-- menu-footer.php -->
<footer class="menu-footer">
    <nav class="menu-nav">
        <a href="mob-dashboard.php" class="menu-item">
            <span class="icon">🏠</span>
            <span class="label">Home</span>
        </a>
        <a href="appointments.php" class="menu-item">
            <span class="icon">📅</span>
            <span class="label">Appointments</span>
        </a>
       
        <!-- Quick Add Appointment Button (opens modal) -->
        <button id="quickAddBtn" class="menu-item quick-add">
            <span class="plus">+</span>
        </button>
           
        <a href="account-settings.php" class="menu-item">
            <span class="icon">👤</span>
            <span class="label">Account</span>
        </a>
        <a href="settings.php" class="menu-item">
            <span class="icon">⚙️</span>
            <span class="label">Settings</span>
        </a>
    </nav>
</footer>

<!-- Quick Appointment Modal -->
<div id="quickAppointmentModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close-modal" id="closeQuickModal">&times;</span>
        <h2>Quick Add Appointment</h2>
        <form id="quickAppointmentForm">
            <div class="form-group">
                <label for="quickService">Service</label>
                <select id="quickService" name="service_id" required class="uniform-input">
                    <option value="">-- Select Service --</option>
                </select>
            </div>

            <div class="form-group">
                <label for="quickDate">Date</label>
                <input type="date" id="quickDate" name="date" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>" class="uniform-input">
            </div>

            <div class="form-group">
                <label for="quickTime">Time</label>
                <select id="quickTime" name="time" required class="uniform-input">
                    <option value="">-- Select Time --</option>
                    <option value="08:00:00">8:00 AM</option>
                    <option value="09:00:00">9:00 AM</option>
                    <option value="10:00:00">10:00 AM</option>
                    <option value="11:00:00">11:00 AM</option>
                    <option value="12:00:00">12:00 PM</option>
                    <option value="13:00:00">1:00 PM</option>
                    <option value="14:00:00">2:00 PM</option>
                    <option value="15:00:00">3:00 PM</option>
                    <option value="16:00:00">4:00 PM</option>
                </select>
            </div>

            <div class="form-group">
                <label for="quickNotes">Notes (optional)</label>
                <textarea id="quickNotes" name="notes" rows="3" placeholder="Any special requests..." class="wrapper-like"></textarea>
            </div>

            <button type="submit" class="submit-btn">Create Appointment</button>
        </form>
        <div id="quickMessage" class="message"></div>
    </div>
</div>

<style>
/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2000;
}

.modal-content {
    background: white;
    padding: 25px;
    border-radius: 12px;
    width: 90%;
    max-width: 480px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.close-modal {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 2rem;
    color: #555;
    cursor: pointer;
}

.close-modal:hover { color: #000; }

/* Unified input styling */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
}

.uniform-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    box-sizing: border-box;
    background: #fff;
    transition: border-color 0.2s;
    
    appearance: none;
    background: #f9fafb url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="%236b7280"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>') no-repeat right 1rem center;
    background-size: 12px;
    padding-right: 2.5rem;
}

.uniform-input:focus {
    outline: none;
    border-color: #00acc1;
    box-shadow: 0 0 0 3px rgba(0,172,193,0.15);
}

textarea.wrapper-like {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    background: #f9fafb;
    transition: all 0.18s ease;
    box-sizing: border-box;
}

.submit-btn {
    width: 100%;
    padding: 12px;
    background: #00acc1;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    cursor: pointer;
    transition: background 0.2s;
}

.submit-btn:hover { background: #008fa0; }

.message {
    margin-top: 15px;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
}

.success { background: #d4edda; color: #155724; }
.error   { background: #f8d7da; color: #721c24; }
</style>

<script>
    let quickBlockedDates = [];
    
    // Load blocked dates
    fetch('actions/fetch-blocked-dates.php')
        .then(r => r.json())
        .then(data => {
            quickBlockedDates = data;
        })
        .catch(err => {
            console.error("Could not load blocked dates", err);
        });
</script>

<script>
// Quick Add Modal Controls
const quickBtn = document.getElementById('quickAddBtn');
const quickModal = document.getElementById('quickAppointmentModal');
const closeQuick = document.getElementById('closeQuickModal');
const quickForm = document.getElementById('quickAppointmentForm');
const quickMsg = document.getElementById('quickMessage');

const quickDateInput = document.getElementById('quickDate');

quickDateInput.addEventListener('change', function() {

    const selected = new Date(this.value);

    if (isNaN(selected)) return;

    const dateStr =
        selected.getFullYear() + '-' +
        String(selected.getMonth()+1).padStart(2,'0') + '-' +
        String(selected.getDate()).padStart(2,'0');

    // Block Sunday
    if (selected.getDay() === 0) {
        alert("Clinic is closed on Sundays.");
        this.value = "";
        return;
    }

    // Block admin blocked dates
    if (quickBlockedDates.includes(dateStr)) {
        alert("This date is unavailable due to upcoming holidays.");
        this.value = "";
        return;
    }

});

// Open modal
quickBtn.addEventListener('click', () => {
    quickModal.style.display = 'flex';
    quickMsg.textContent = '';
    quickMsg.className = '';
});

// Close modal
closeQuick.addEventListener('click', () => {
    quickModal.style.display = 'none';
});

// Close on outside click
quickModal.addEventListener('click', (e) => {
    if (e.target === quickModal) quickModal.style.display = 'none';
});

// Load services into dropdown
fetch('actions/fetch-public-services.php')
    .then(r => r.json())
    .then(services => {
        const select = document.getElementById('quickService');
        services.forEach(svc => {
            const option = document.createElement('option');
            option.value = svc.id;
            option.textContent = svc.name;
            select.appendChild(option);
        });
    })
    .catch(() => {
        quickMsg.textContent = 'Failed to load services';
        quickMsg.className = 'error';
    });

// Form submission
quickForm.addEventListener('submit', (e) => {
    e.preventDefault();
    quickMsg.textContent = 'Creating appointment...';
    quickMsg.className = '';

    const formData = new FormData(quickForm);
    
    fetch('actions/create-appointment.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            quickMsg.textContent = 'Appointment created successfully!';
            quickMsg.className = 'success';
            quickForm.reset();
            
            // Redirect after short delay
            setTimeout(() => {
                window.location.href = 'appointments.php';
            }, 2000);
        } else {
            quickMsg.textContent = data.error || 'Failed to create appointment';
            quickMsg.className = 'error';
        }
    })
    .catch(err => {
        quickMsg.textContent = 'Network error: ' + err.message;
        quickMsg.className = 'error';
    });
});
</script>
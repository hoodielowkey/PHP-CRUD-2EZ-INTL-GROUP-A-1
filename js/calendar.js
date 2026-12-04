let blockedDates = [];
let partialBlockedDates = [];
let month = currentMonth - 1;
let year = currentYear;

const title = document.getElementById("calendarTitle");
const grid = document.getElementById("calendarGrid");

const monthNames = [
    "January","February","March","April","May","June",
    "July","August","September","October","November","December"
];

function populateTimeDropdowns(){

    const start = document.getElementById("startTime");
    const end = document.getElementById("endTime");

    start.innerHTML = "";
    end.innerHTML = "";

    for(let h = 8; h <= 17; h++){

        for(let m = 0; m < 60; m += 30){

            if(h == 17 && m > 0) break;

            const value =
                String(h).padStart(2,"0") + ":" +
                String(m).padStart(2,"0") + ":00";

            let display =
                new Date("1970-01-01T"+value)
                .toLocaleTimeString([],{
                    hour:'numeric',
                    minute:'2-digit'
                });

            start.innerHTML +=
                `<option value="${value}">${display}</option>`;

            end.innerHTML +=
                `<option value="${value}">${display}</option>`;
        }

    }

}

populateTimeDropdowns();

async function loadBlockedDates() {

    try {

        // Load entire-day blocks
        const response = await fetch("../actions/fetch-blocked-dates.php");
        blockedDates = await response.json();

        // Load partial-day blocks
        const response2 = await fetch("../actions/fetch-partial-blocked-dates.php");
        partialBlockedDates = await response2.json();

        renderCalendar();

    } catch (error) {

        console.error("Failed to load blocked dates.", error);

    }

}

loadBlockedDates();

// Block Dates
document.getElementById("btnUnblockDay").addEventListener("click", async function () {

    const selectedDate = document.getElementById("blockDateInput").value;

    if (!confirm("Unblock this day?")) {
        return;
    }

    try {

        const response = await fetch("../actions/unblock-date.php", {

            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "date=" + encodeURIComponent(selectedDate)

        });

        const result = await response.json();

        if (result.success) {

            $("#calendarModal").modal("hide");

            loadBlockedDates();

        } else {

            alert(result.message);

        }

    } catch (err) {

        console.error(err);
        alert("Unable to unblock date.");

    }

});

// Block times
document.getElementById("btnSpecificTime").addEventListener("click", function () {

    // close first modal
    $("#calendarModal").modal("hide");

    // copy selected date
    document.getElementById("timeBlockDate").value =
        document.getElementById("blockDateInput").value;

    document.getElementById("timeBlockDateDisplay").value =
        document.getElementById("selectedDate").innerText;

    // open second modal
    $("#timeBlockModal").modal("show");

});

document.getElementById("startTime").addEventListener("change", function () {

    const start = document.getElementById("startTime");
    const end = document.getElementById("endTime");

    if (end.selectedIndex <= start.selectedIndex) {
        end.selectedIndex = Math.min(
            start.selectedIndex + 1,
            end.options.length - 1
        );
    }

});

document.getElementById("prevMonth").onclick = () => {

    month--;

    if(month < 0){
        month = 11;
        year--;
    }

    renderCalendar();

};

document.getElementById("nextMonth").onclick = () => {

    month++;

    if(month > 11){
        month = 0;
        year++;
    }

    renderCalendar();

};

// Functions
function renderCalendar(){

    grid.innerHTML = "";

    title.textContent =
        monthNames[month] + " " + year;

    const firstDay =
        new Date(year,month,1).getDay();

    const daysInMonth =
        new Date(year,month+1,0).getDate();

    const prevDays =
        new Date(year,month,0).getDate();

    // Previous month's trailing days
    for(let i=firstDay;i>0;i--){

        const cell=document.createElement("div");

        cell.className="calendar-day other-month";

        cell.innerHTML = `
            <span class="day-number">${prevDays - i + 1}</span>
        `;

        grid.appendChild(cell);

    }
    
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    // Current month
    for(let day=1;day<=daysInMonth;day++){

        const cell=document.createElement("div");

        cell.className="calendar-day";
        
        const cellDate = new Date(year, month, day);
        cellDate.setHours(0, 0, 0, 0);
        
        // Highlight today
        if (cellDate.getTime() === today.getTime()) {
            cell.classList.add("today");
        }
        
        // Disable today and past dates
        if (cellDate.getTime() <= today.getTime()) {
            cell.classList.add("disabled-day");
        }

        const fullDate =
            `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            
        const blocked = blockedDates.find(item => item.date === fullDate);
        const partialBlocked = partialBlockedDates.find(item => item.date === fullDate);

        if (blocked) {
            
            document.querySelector("#blockDayForm input[name='reason']").value =
                blocked.reason || "";
        
            cell.classList.add("blocked-day");
        
            cell.title = blocked.reason || "Blocked";
        
        } else if (partialBlocked) {

            cell.classList.add("partial-blocked-day");
            cell.title = "Partially Blocked";
        
        }
        
        // Clear it
        document.querySelector("#blockDayForm input[name='reason']").value = "";
        
        cell.dataset.date = fullDate;
        cell.dataset.day = day;
        cell.dataset.month = month + 1;
        cell.dataset.year = year;
        
        cell.innerHTML = `
            <div class="calendar-day-content">
        
                <span class="day-number">${day}</span>
        
                ${
                    blocked
                    ? `<div class="blocked-label">${blocked.reason || "Closed"}</div>`
                    : partialBlocked
                        ? `<div class="blocked-label">Break Time ></div>`
                        : ""
                }
        
            </div>
        `;
        
        // Block time
        if (cellDate.getTime() > today.getTime()) {

            cell.addEventListener("click", function () {
        
                const selectedDate = this.dataset.date;
        
                document.getElementById("selectedDate").textContent = selectedDate;
                document.getElementById("blockDateInput").value = selectedDate;
                
                // Load blocked times
                fetch("../actions/get-blocked-times.php?date=" + selectedDate)
                .then(res => res.json())
                .then(times => {
                
                    const container = document.getElementById("blockedTimesContent");
                    const panel = document.getElementById("blockedTimesList");
                
                    container.innerHTML = "";
                
                    if (times.length) {
                
                        panel.style.display = "block";
                
                        // Display all blocked time ranges
                        times.forEach(item => {
                
                            const start = new Date("1970-01-01T" + item.start_time)
                                .toLocaleTimeString([], {
                                    hour: 'numeric',
                                    minute: '2-digit'
                                });
                
                            const end = new Date("1970-01-01T" + item.end_time)
                                .toLocaleTimeString([], {
                                    hour: 'numeric',
                                    minute: '2-digit'
                                });
                
                            container.innerHTML += `
                                <div class="blocked-time-item">
                            
                                    <div class="blocked-time-header">
                            
                                        <strong>Closed (${start} - ${end})</strong>
                            
                                        <button
                                            class="btn btn-danger btn-sm unblock-time-btn"
                                            data-id="${item.id}">
                                            Unblock
                                        </button>
                            
                                    </div>
                            
                                    <div class="blocked-time-reason">
                                        ${item.reason || "Break Time"}
                                    </div>
                            
                                </div>
                            `;
                
                        });
                
                        // ===========================
                        // Attach Unblock Time buttons
                        // ===========================
                        document.querySelectorAll(".unblock-time-btn").forEach(btn => {
                
                            btn.addEventListener("click", async function () {
                
                                if (!confirm("Unblock this time?")) {
                                    return;
                                }
                                    console.log("Deleting ID:", this.dataset.id);
                
                                try {
                
                                    const response = await fetch("../actions/unblock-time.php", {
                
                                        method: "POST",
                
                                        headers: {
                                            "Content-Type": "application/x-www-form-urlencoded"
                                        },
                
                                        body: "id=" + encodeURIComponent(this.dataset.id)
                
                                    });
                
                                    const result = await response.json();
                
                                    if (result.success) {
                
                                        // Refresh the blocked dates and calendar
                                        loadBlockedDates();
                
                                        // Refresh the blocked time list
                                        document.querySelector(
                                            `.calendar-day[data-date="${selectedDate}"]`
                                        ).click();
                
                                    } else {
                
                                        alert(result.message || "Unable to unblock time.");
                
                                    }
                
                                } catch (err) {
                
                                    console.error(err);
                                    alert("Unable to unblock time.");
                
                                }
                
                            });
                
                        });
                
                    } else {
                
                        panel.style.display = "none";
                
                    }
                
                });
        
                if (blocked) {
                    // Day is blocked
                    document.getElementById("btnUnblockDay").style.display = "block";
                    document.getElementById("blockedInfo").style.display = "block";
                    
                    document.querySelector("#blockDayForm button").textContent =
                        "Update Block";
                    
                    document.getElementById("blockedReason").textContent =
                        blocked.reason || "No reason provided";
        
                } else {
        
                    // Day is available
                    document.getElementById("btnUnblockDay").style.display = "none";
                    document.getElementById("blockedInfo").style.display = "none";
                    
                    document.querySelector("#blockDayForm button").textContent =
                        "Block Entire Day";
        
                }
        
                $("#calendarModal").modal("show");
        
            });
        
        }

        grid.appendChild(cell);

    }
    
    // Fill remaining cells to make 42
    while(grid.children.length<42){

        const cell=document.createElement("div");

        cell.className="calendar-day other-month";

        cell.innerHTML=
        `<span>${grid.children.length-firstDay-daysInMonth+1}</span>`;

        grid.appendChild(cell);

    }

}
document.addEventListener("DOMContentLoaded", function () {

    const input = document.getElementById("queueNameInput");
    const addBtn = document.getElementById("addQueueBtn");
    const queueList = document.getElementById("queueList");

    // Load queue from localStorage
    let queue = JSON.parse(localStorage.getItem("smartSmileQueue")) || [];


    // Save queue to localStorage
    function saveQueue() {
        localStorage.setItem("smartSmileQueue", JSON.stringify(queue));
    }


    // Display queue
    function renderQueue() {

        queueList.innerHTML = "";
    
        // Get only visible queue members
        const visibleQueue = queue.filter(function (person) {
            return !person.hidden;
        });
    
        // No visible patients in queue
        if (visibleQueue.length === 0) {
            queueList.innerHTML = `
                <p class="queue-empty">No patients currently in queue.</p>
            `;
            return;
        }
    
    
        queue.forEach(function (person, index) {
    
            // Don't display hidden completed names
            if (person.hidden) {
                return;
            }
    
    
            const queueItem = document.createElement("div");
            queueItem.className = "queue-item";
    
    
            // Checkbox
            const checkbox = document.createElement("input");
            checkbox.type = "checkbox";
            checkbox.className = "queue-checkbox";
            checkbox.checked = person.completed;
    
    
            // Name
            const nameSpan = document.createElement("span");
            nameSpan.className = "queue-name";
            nameSpan.textContent = person.name;
    
    
            // Cross out completed names
            if (person.completed) {
                nameSpan.classList.add("completed");
            }
    
    
            // Checkbox event
            checkbox.addEventListener("change", function () {
    
                queue[index].completed = this.checked;
    
                if (this.checked) {
    
                    queue[index].completedAt = Date.now();
                    queue[index].hidden = false;
    
                    nameSpan.classList.add("completed");
    
                } else {
    
                    queue[index].completedAt = null;
                    queue[index].hidden = false;
    
                    nameSpan.classList.remove("completed");
                }
    
                saveQueue();
                renderQueue();
            });
    
    
            // Edit button
            const editButton = document.createElement("button");
    
            editButton.type = "button";
            editButton.className = "queue-edit-btn";
            editButton.textContent = "✎";
    
    
            editButton.addEventListener("click", function () {
    
                const newName = prompt(
                    "Edit name:",
                    queue[index].name
                );
    
                if (newName === null) {
                    return;
                }
    
                const trimmedName = newName.trim();
    
                if (trimmedName === "") {
                    return;
                }
    
                queue[index].name = trimmedName;
    
                saveQueue();
                renderQueue();
            });
    
    
            // Add elements
            queueItem.appendChild(checkbox);
            queueItem.appendChild(nameSpan);
            queueItem.appendChild(editButton);
    
            queueList.appendChild(queueItem);
    
        });
    }


    // Add person to queue
    function addToQueue() {

        const name = input.value.trim();


        if (name === "") {
            input.focus();
            return;
        }


        // Add new person
        queue.push({
            name: name,
            completed: false,
            completedAt: null,
            hidden: false
        });


        // Save
        saveQueue();


        // Refresh queue display
        renderQueue();


        // Clear input
        input.value = "";
        input.focus();
    }


    // Add button
    addBtn.addEventListener("click", addToQueue);


    // Press Enter to add
    input.addEventListener("keydown", function (e) {

        if (e.key === "Enter") {

            e.preventDefault();

            addToQueue();

        }

    });


    // Hide completed names after 10 minutes
    function hideExpiredCompleted() {

        const now = Date.now();

        let changed = false;


        queue.forEach(function (person) {

            // Make sure old queue entries have the new properties
            if (typeof person.hidden === "undefined") {
                person.hidden = false;
            }

            if (typeof person.completedAt === "undefined") {
                person.completedAt = null;
            }


            // Check 5-minute expiration
            if (
                person.completed &&
                person.completedAt &&
                now - person.completedAt >= 5 * 60 * 1000
            ) {

                person.hidden = true;

                changed = true;
            }

        });


        if (changed) {

            saveQueue();

            renderQueue();

        }

    }


    // Initial display
    renderQueue();


    // Check every 10 seconds
    setInterval(hideExpiredCompleted, 10000);


    // Check immediately when page loads
    hideExpiredCompleted();

});

const rightSidebar = document.getElementById('rightSideBar');
const rightSidebarToggle = document.getElementById('rightSidebarToggle');
const rightSidebarClose = document.getElementById('rightSidebarClose');
const rightSidebarOverlay = document.getElementById('rightSidebarOverlay');


// Open sidebar
rightSidebarToggle?.addEventListener('click', () => {

    rightSidebar.classList.add('active');
    rightSidebarToggle.classList.add('active');
    rightSidebarOverlay.classList.add('active');

});


// Close sidebar
rightSidebarClose?.addEventListener('click', () => {

    rightSidebar.classList.remove('active');
    rightSidebarToggle.classList.remove('active');
    rightSidebarOverlay.classList.remove('active');

});


// Close when clicking outside
rightSidebarOverlay?.addEventListener('click', () => {

    rightSidebar.classList.remove('active');
    rightSidebarToggle.classList.remove('active');
    rightSidebarOverlay.classList.remove('active');

});
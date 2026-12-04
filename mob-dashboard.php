<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'config/connOnly.php';
?>

<?php
if (isset($_GET['ajax']) && isset($_GET['tab'])) {

    $user_email = $conn->real_escape_string($_SESSION['user_email']);
    $tab = $_GET['tab'];

    $sql = "
        SELECT created_at, appointment_code, patient_name, appointment_datetime, service, status
        FROM (
            SELECT created_at,appointment_code, patient_name, appointment_datetime, service, status, email FROM appointments
            UNION ALL
            SELECT created_at,appointment_code, patient_name, appointment_datetime, service, status, email FROM official
            UNION ALL
            SELECT
    a.created_at,
    a.appointment_code,
    a.patient_name,
    a.appointment_datetime,
    GROUP_CONCAT(
        ap.description COLLATE utf8mb4_general_ci
        ORDER BY ap.id
        SEPARATOR ', '
    ) AS service,
    a.status,
    a.email
FROM archive a
LEFT JOIN archive_procedures ap
    ON ap.archive_id = a.id
GROUP BY
    a.id,
    a.created_at,
    a.appointment_code,
    a.patient_name,
    a.appointment_datetime,
    a.status,
    a.email
        ) AS combined
        WHERE email = '$user_email'
    ";

    if ($tab === 'ongoing' || $tab === 'pending') {
        $sql .= " AND status IN ('pending', 'ongoing')";
    } elseif ($tab === 'finished') {
        $sql .= " AND status IN ('Completed', 'Declined')";
    }

    $sql .= " ORDER BY created_at DESC LIMIT 3";
    $result = $conn->query($sql);

    echo '<table border="0" cellpadding="8" cellspacing="0">
            <tr>
                <th>Created At</th>
                <th>Code</th>
                <th>Patient Name</th>
                <th>Date Requested</th>
                <th>Service</th>
                <th>Status</th>
            </tr>';
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . date('l, F j, Y g:i A', strtotime($row['created_at'])) . '</td>';
            echo '<td>' . htmlspecialchars($row['appointment_code']) . '</td>';
            echo '<td>' . htmlspecialchars($row['patient_name']) . '</td>';
            $appointmentDate = trim((string)$row['appointment_datetime']);

            echo "<td>";
            
            if ($appointmentDate === '' || $appointmentDate === '0000-00-00 00:00:00') {
                echo "-";
            } else {
                echo date('l, F j, Y g:i A', strtotime($appointmentDate));
            }
            
            echo "</td>";
            echo '<td>' . htmlspecialchars($row['service']) . '</td>';
            echo '<td>' . htmlspecialchars(ucfirst($row['status'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="5">No appointments found.</td></tr>';
    }
    echo '</table>';
    exit; // important — stop page rendering for AJAX requests
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <title>Dashboard</title>
</head>
<body>
    <?php
    if (!isset($_SESSION['user_name']) && !isset($_SESSION['user_email'])) {
        // No session → redirect to login
        header("Location: index.php");
        exit();
    }
    
    // Session exists → load dashboard
    include 'menu-header.php';
    $username = $_SESSION['user_name'] ?? '';
    $user_email = $conn->real_escape_string($_SESSION['user_email']);
    
    $currentlyLogged = $_SESSION['user_email'] ?? $_SESSION['user_name'] ?? '';
    ?>

    <main class="main-content">
        
        <div class="left-box">
            <div class="box-heading">UPCOMING APPOINTMENT</div>
            
                <?php
                
                // Query upcoming approved appointments
                $sqlUpcoming = "SELECT * FROM official 
                        WHERE status = 'approved' 
                        AND appointment_datetime >= CURDATE()
                        ORDER BY appointment_datetime ASC
                        ";
                
                $resultUpcoming = $conn->query($sqlUpcoming);
                
                if ($resultUpcoming->num_rows > 0) {
                $rowUpcoming = $resultUpcoming->fetch_assoc();
                ?>
                <div class="box-1">
                    <label>Appointment Code:</label>
                    <p><?php echo htmlspecialchars($rowUpcoming['appointment_code']); ?></p>
        
                    <label>Type of Service:</label>
                    <p><?php echo htmlspecialchars($rowUpcoming['service']); ?></p>
        
                    <label>Contact Us:</label>
                    <p><?php echo htmlspecialchars($rowUpcoming['contact']); ?></p>
                </div>
        
                <div class="box-2">
                    <label>Date & Time:</label>
                    <p><?php echo date('l F j, Y g:i A', strtotime($rowUpcoming['appointment_datetime'])); ?></p>
        
                    <label>Status:</label>
                    <p><?php echo htmlspecialchars($rowUpcoming['status']); ?></p>
                </div>
        
                <div class="box-3">
                    <label>Special Notes:</label>
                    <p><?php echo htmlspecialchars($rowUpcoming['note'] ?: 'None'); ?></p>
                </div>
                
                <?php
                } else {
                    ?>
                    <div class="box-1">
                        <p>No upcoming approved appointments found.</p>
                    </div>
                    <?php
                }
                ?>
                
        </div> <!-- End of Left-box -->

        <div class="login-container">
            <?php
            include 'profile-pane.php';
            ?>
        </div>
        
    </main>
    
    <div class="bottom-content">
        <div class="bottom-box">
            
            <div class="box-heading">RECENT APPOINTMENTS</div>

        <div class="box-1">
            <?php
            // --- Count totals for the buttons ---
            $countAll = $conn->query("SELECT COUNT(*) AS total FROM (
                SELECT id FROM appointments WHERE email = '$user_email'
                UNION ALL
                SELECT id FROM official WHERE email = '$user_email'
                UNION ALL
                SELECT id FROM archive WHERE email = '$user_email' 
            ) AS combined")->fetch_assoc()['total'];
            
            $countOngoing = $conn->query("
                SELECT COUNT(*) AS total 
                FROM appointments 
                WHERE status = 'Pending' AND email = '$user_email'
            ")->fetch_assoc()['total'];
            
            $countFinished = $conn->query("
                SELECT COUNT(*) AS total 
                FROM archive 
                WHERE status IN ('Completed', 'Declined') AND email = '$user_email'
            ")->fetch_assoc()['total'];
        
            ?>
        
            <!-- Navigation buttons -->
            <div class="nav-buttons">
                <button data-tab="all">All (<?php echo $countAll; ?>)</button>
                <button data-tab="ongoing">Pending (<?php echo $countOngoing; ?>)</button>
                <button data-tab="finished">Finished (<?php echo $countFinished; ?>)</button>
            </div>
        
            <!-- Content area -->
            <div id="leftBoxContent" class="left-box-content">
            <?php
            $tab = $_GET['tab'] ?? 'all';
            
            // Base query (all tables combined)
            $sql = "
            SELECT created_at, appointment_code, patient_name, appointment_datetime, service, status
                FROM (
                    SELECT created_at,appointment_code, patient_name, appointment_datetime, service, status, email FROM appointments
                    UNION ALL
                    SELECT created_at,appointment_code, patient_name, appointment_datetime, service, status, email FROM official
                    UNION ALL
                    SELECT
                        a.created_at,
                        a.appointment_code,
                        a.patient_name,
                        a.appointment_datetime,
                        GROUP_CONCAT(
                            ap.description COLLATE utf8mb4_general_ci
                            ORDER BY ap.id
                            SEPARATOR ', '
                        ) AS service,
                        a.status,
                        a.email
                    FROM archive a
                    LEFT JOIN archive_procedures ap
                        ON ap.archive_id = a.id
                    GROUP BY
                        a.id,
                        a.created_at,
                        a.appointment_code,
                        a.patient_name,
                        a.appointment_datetime,
                        a.status,
                        a.email
                ) AS combined
                WHERE email = '$user_email'
            ";
            
            // Filter by tab
            if ($tab === 'ongoing' || $tab === 'pending') {
                $sql .= " AND status IN ('pending', 'ongoing')";
            } elseif ($tab === 'finished') {
                $sql .= " AND status IN ('Completed', 'Declined')";
            }
            
            $sql .= " ORDER BY created_at DESC LIMIT 3";
            
            $result = $conn->query($sql);
            ?>
                <table border="0" cellpadding="8" cellspacing="0">
                    <tr>
                        <th>Created At</th>
                        <th>Code</th>
                        <th>Patient Name</th>
                        <th>Date Requested</th>
                        <th>Service</th>
                        <th>Status</th>
                    </tr>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . date('l, F j, Y g:i A', strtotime($row['created_at'])) . "</td>";
                            echo "<td>" . htmlspecialchars($row['appointment_code']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['patient_name']) . "</td>";
                            echo "<td>" . date('l, F j, Y g:i A', strtotime($row['appointment_datetime'])) . "</td>";
                            echo "<td>" . htmlspecialchars($row['service']) . "</td>";
                            echo "<td>" . htmlspecialchars(ucfirst($row['status'])) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No appointments found.</td></tr>";
                    }
                    ?>
                </table>
                
            </div>
            
            <!-- View all button -->
                <div style="text-align:center; margin-top: 10px;">
                    <a href="appointments.php" class="view-all-btn">View All Appointments</a>
                </div>
        
        </div>

        </div>
    </div>
    
    
    <?php include 'menu-footer.php'; ?>
    
    <script>
let offset = 0;

function loadUpcoming() {
    fetch('fetch_upcoming.php?offset=' + offset)
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                const data = result.data;

                document.getElementById('appointment_code').textContent = data.appointment_code;
                document.getElementById('service').textContent = data.service;
                document.getElementById('contact').textContent = data.contact;
                document.getElementById('datetime').textContent = formatDate(data.appointment_datetime);
                document.getElementById('status').textContent = capitalize(data.status);
                document.getElementById('note').textContent = data.note ? data.note : 'None';

                checkButtons();
            } else {
                document.getElementById('appointment_code').textContent = "No upcoming approved appointments found.";
                document.getElementById('service').textContent = "—";
                document.getElementById('contact').textContent = "—";
                document.getElementById('datetime').textContent = "—";
                document.getElementById('status').textContent = "—";
                document.getElementById('note').textContent = "—";
                document.getElementById('nextBtn').style.display = 'none';
                document.getElementById('prevBtn').style.display = 'none';
            }
        });
}

// Check if there’s a next record to show
function checkButtons() {
    // Check if next exists
    fetch('fetch_upcoming.php?offset=' + (offset + 1))
        .then(response => response.json())
        .then(result => {
            document.getElementById('nextBtn').style.display = result.success ? 'inline-block' : 'none';
        });

    // Show prev if not on first
    document.getElementById('prevBtn').style.display = offset > 0 ? 'inline-block' : 'none';
}

function formatDate(datetimeStr) {
    const date = new Date(datetimeStr);
    return date.toLocaleString('en-US', {
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
}

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

document.getElementById('nextBtn').addEventListener('click', () => {
    offset++;
    loadUpcoming();
});

document.getElementById('prevBtn').addEventListener('click', () => {
    if (offset > 0) offset--;
    loadUpcoming();
});

// Initial load
loadUpcoming();
</script>

    
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const buttons = document.querySelectorAll(".nav-buttons button");
        const content = document.getElementById("leftBoxContent");
    
        // ✅ Set "All" as active by default
        let activeTab = "all";
        document.querySelector('.nav-buttons button[data-tab="all"]').classList.add("active");
    
        // ✅ Function to load table content
        function loadTab(tab) {
            content.innerHTML = "<p>Loading...</p>";
    
            fetch("?ajax=1&tab=" + tab)
                .then(res => res.text())
                .then(html => {
                    content.innerHTML = html;
                })
                .catch(err => {
                    content.innerHTML = "<p>Error loading data.</p>";
                    console.error(err);
                });
        }
    
        // ✅ Load default "All" tab content on first load
        loadTab(activeTab);
    
        // ✅ Handle tab button clicks
        buttons.forEach(btn => {
            btn.addEventListener("click", () => {
                buttons.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
    
                activeTab = btn.dataset.tab;
                loadTab(activeTab);
            });
        });
    });
    </script>

</body>

<?php include 'home-footer.php'; ?>

</html>

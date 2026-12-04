<?php
// actions/fetch-appointments-list.php
require_once '../config/constant.php';
session_start();

if (!isset($_SESSION['user_email'])) {
    echo '<p style="color:red; text-align:center;">Please log in to view appointments.</p>';
    exit;
}

$user_email = $_SESSION['user_email'];

// Combine records from all three tables
$sql = "
    SELECT id, appointment_code, service, appointment_datetime, created_at, status, NULL AS reason, NULL AS amount_paid
    FROM official
    WHERE email = ?
    
    UNION ALL
    
    SELECT id, appointment_code, service, appointment_datetime, created_at, status, NULL AS reason, NULL AS amount_paid
    FROM appointments
    WHERE email = ?
    
    UNION ALL
    
    SELECT
        a.id,
        a.appointment_code,
        GROUP_CONCAT(
            ap.description COLLATE utf8mb4_general_ci
            ORDER BY ap.id
            SEPARATOR ', '
        ) AS service,
        a.appointment_datetime,
        a.created_at,
        a.status,
        a.reason,
        a.amount_paid
    FROM archive a
    LEFT JOIN archive_procedures ap
        ON ap.archive_id = a.id
    WHERE a.email = ?
    GROUP BY
        a.id,
        a.appointment_code,
        a.appointment_datetime,
        a.created_at,
        a.status,
        a.reason,
        a.amount_paid
    
    ORDER BY created_at DESC
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo '<p style="color:red; text-align:center;">Database error occurred.</p>';
    exit;
}

mysqli_stmt_bind_param($stmt, 'sss', $user_email, $user_email, $user_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo '<p style="text-align:center; color:#777; padding:2rem;">No appointments found in any records.</p>';
    exit;
}
?>

<table class="appointments-table" style="width:100%; border-collapse:collapse;">
    <thead>
        <tr style="background:#f4f6f9;">
            <th style="padding:12px; text-align:left;">Code</th>
            <th style="padding:12px; text-align:left;">Service</th>
            <th style="padding:12px; text-align:center;">Status</th>
            <th style="padding:12px; text-align:center;">Actions</th>
        </tr>
    </thead>
    <tbody>
<?php
$status_classes = [
    'approved'  => 'status-approved',
    'pending'   => 'status-pending',
    'declined'  => 'status-cancelled',
    'completed' => 'status-completed',
    'no-show'   => 'status-no-show',
];

while ($row = mysqli_fetch_assoc($result)):
    $status = strtolower($row['status'] ?? 'pending');
    $class  = $status_classes[$status] ?? 'status-unknown';
?>
        <tr>
            <td style="padding:12px; border-bottom:1px solid #eee;">
                <?= htmlspecialchars($row['appointment_code'] ?: '—') ?>
            </td>
            <td style="padding:12px; border-bottom:1px solid #eee;">
                <?= htmlspecialchars($row['service'] ?: '—') ?>
            </td>
            <td style="padding:12px; text-align:center; border-bottom:1px solid #eee;">
                <span class="status-badge <?= $class ?>">
                    <?= ucfirst($status) ?>
                </span>
            </td>
            <td style="padding:12px; text-align:center; border-bottom:1px solid #eee;">
                <?php
                if($row['status'] == 'Declined') {
                    ?>
                    <a href="javascript:alert('Reason: <?= htmlspecialchars($row['reason']) ?>')" class="btn-reason">
                    Reason
                    </a>
                    <?php
                } elseif ($row['status'] == 'pending') {
                    ?>
                    <a class="btn-edit" href="#" onclick="openEditModal(
                        '<?= $row['appointment_code'] ?>',
                        '<?= $row['service'] ?>',
                        '<?= $row['appointment_datetime'] ?>'
                    ); return false;">
                        Edit
                    </a>
                        
                    <a class="btn-close" href="#" onclick="openDeleteModal(
                        '<?= $row['appointment_code'] ?>',
                    ); return false;">
                        x
                    </a>
                    <?php
                } elseif ($row['status'] == 'Approved') {
                    ?>
                    
                    <a class="btn-schedule" href="#" onclick="openScheduleModal(
                        '<?= $row['appointment_code'] ?>',
                        '<?= $row['service'] ?>',
                        '<?= $row['appointment_datetime'] ?>'
                    ); return false;">
                        Schedule
                    </a>
                    
                    <?php
                }  elseif ($row['status'] == 'Completed') {
                    ?>
                    
                    <a class="btn-transaction" href="#" onclick="openTransactionModal(
                        '<?= $row['appointment_code'] ?>',
                        '<?= $row['service'] ?>',
                        '<?= $row['created_at'] ?>',
                        '<?= $row['amount_paid'] ?? 0 ?>'
                    ); return false;">
                        Receipt
                    </a>
                    
                    <?php
                } else {
                    echo "";
                }
                ?>
                
            </td>
        </tr>
<?php endwhile; ?>
    </tbody>
</table>

<div id="editAppointmentModal" class="editModal">
    <div class="editModal-content">
        <a href="javascript:void(0)" class="close-modal" onclick="closeEditModal()" style="text-decoration:none;">×</a>
        <h2 id="editAppointmentTitle">Edit Appointment</h2>

        <?php include 'edit-appointment.php'; ?>

    </div>
</div>

<div id="deleteModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999;">

    <div style="background:white; padding:25px; border-radius:10px; width:350px; text-align:center;">

        <h3 style="margin-top:0; color:#dc3545;">Delete Appointment</h3>

        <p>Are you sure you want to delete this appointment?</p>

        <form action="actions/delete-appointment.php" method="POST">

            <input type="hidden" name="appointment_code" id="delete_appointment_code">

            <button type="submit"
                style="padding:10px 20px; background:#dc3545; color:white; border:none; border-radius:5px; cursor:pointer;">
                Delete
            </button>

            <button type="button" onclick="closeDeleteModal()"
                style="padding:10px 20px; background:#6c757d; color:white; border:none; border-radius:5px; margin-left:10px; cursor:pointer;">
                Cancel
            </button>

        </form>

    </div>

</div>

<div id="transactionModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999;">

    <div style="background:white; padding:25px; border-radius:10px; width:380px; text-align:left; position:relative;">

        <span onclick="closeTransactionModal()" style="position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer;">×</span>

        <h3 style="margin-top:0; border-bottom: 1px solid;">Receipt</h3>

        <p><strong>Appointment Code:</strong> <span id="transaction_code"></span></p>
        <p><strong>Service:</strong> <span id="transaction_service"></span></p>
        <p><strong>Date:</strong> <span id="transaction_datetime"></span></p>
        <p><strong>Amount Paid:</strong> ₱<span id="transaction_amount"></span></p>

        <div style="text-align:center; margin-top:20px;">
            <button onclick="closeTransactionModal()" 
                style="padding:10px 20px; background:#dc3545; color:white; border:none; border-radius:5px; cursor:pointer;">
                Close
            </button>
        </div>

    </div>

</div>

<div id="scheduleModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999;">

    <div style="background:white; padding:25px; border-radius:10px; width:380px; text-align:left; position:relative;">

        <span onclick="closeScheduleModal()" style="position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer;">×</span>

        <h3 style="margin-top:0; border-bottom: 1px solid;">Official Visit Schedule</h3>

        <p><strong>Appointment Code:</strong> <span id="schedule_code"></span></p>
        <p><strong>Service:</strong> <span id="schedule_service"></span></p>
        <p><strong>Date:</strong> <span id="schedule_datetime"></span></p>
        <p><strong>Location:</strong> <span>Zarate St, San Fabian, 2433 Pangasinan</span></p>
        <p><strong>Note:</strong> <span>Please be at the clinic 5-15 minutes before your appointment.</span></p>

        <div style="text-align:center; margin-top:20px;">
            <button onclick="closeScheduleModal()" 
                style="padding:10px 20px; background:#dc3545; color:white; border:none; border-radius:5px; cursor:pointer;">
                Close
            </button>
        </div>

    </div>

</div>

<!-- Keep your existing status badge styles -->
<style>
.status-badge {
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 0.9em;
    font-weight: 500;
}
.status-approved  { background:#e8f5e9; color:#2e7d32; }
.status-pending   { background:#fff3e0; color:#ef6c00; }
.status-cancelled { background:#ffebee; color:#c62828; }
.status-completed { background:#e3f2fd; color:#1565c0; }
.status-no-show   { background:#f5f5f5; color:#616161; }
.status-unknown   { background:#eceff1; color:#455a64; }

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
}

.uniform-input:focus {
    outline: none;
    border-color: #00acc1;
    box-shadow: 0 0 0 3px rgba(0,172,193,0.15);
}

textarea.uniform-input {
    resize: vertical;
    min-height: 80px;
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

/** action buttons **/
.btn-reason {
    text-decoration: none;
    display: inline-block;
    outline: none;
    cursor: pointer;
    border: 1px solid #c62828;
    border-radius: 5px;
    text-align: left;
    vertical-align: top;
    padding: 5px;
    background-color: #00000000;
    font-size: 14px;
    letter-spacing: 0.16px;
    min-height: 20px;
    line-height: 1.29;
    color: #c62828;
    font-weight: 400;
    transition: background 70ms cubic-bezier(0,0,.38,.9),box-shadow 70ms cubic-bezier(0,0,.38,.9),border-color 70ms cubic-bezier(0,0,.38,.9),outline 70ms cubic-bezier(0,0,.38,.9);
}

.btn-reason:hover {
    background-color: #c62828;
    color: #fff;
}

.btn-edit {
    text-decoration: none;
    display: inline-block;
    outline: none;
    cursor: pointer;
    border: 1px solid #ef6c00;
    border-radius: 5px;
    text-align: left;
    vertical-align: top;
    padding: 5px;
    background-color: #00000000;
    font-size: 14px;
    letter-spacing: 0.16px;
    min-height: 20px;
    line-height: 1.29;
    color: #ef6c00;
    font-weight: 400;
    transition: background 70ms cubic-bezier(0,0,.38,.9),box-shadow 70ms cubic-bezier(0,0,.38,.9),border-color 70ms cubic-bezier(0,0,.38,.9),outline 70ms cubic-bezier(0,0,.38,.9);
}

.btn-edit:hover {
    background-color: #ef6c00;
    color: #fff;
}

.btn-close {
    text-decoration: none;
    display: inline-block;
    outline: none;
    cursor: pointer;
    border: 1px solid #ff4742;
    border-radius: 5px;
    text-align: left;
    vertical-align: top;
    padding: 5px;
    background-color: #00000000;
    font-size: 14px;
    letter-spacing: 0.16px;
    min-height: 20px;
    line-height: 1.29;
    color: #ff4742;
    font-weight: 400;
    transition: background 70ms cubic-bezier(0,0,.38,.9),box-shadow 70ms cubic-bezier(0,0,.38,.9),border-color 70ms cubic-bezier(0,0,.38,.9),outline 70ms cubic-bezier(0,0,.38,.9);
}

.btn-close:hover {
    background-color: #ff4742;
    color: #fff;
}

.btn-transaction {
    text-decoration: none;
    display: inline-block;
    outline: none;
    cursor: pointer;
    border: 1px solid #0f62fe;
    border-radius: 5px;
    text-align: left;
    vertical-align: top;
    padding: 5px;
    background-color: #00000000;
    font-size: 14px;
    letter-spacing: 0.16px;
    min-height: 20px;
    line-height: 1.29;
    color: #0f62fe;
    font-weight: 400;
    transition: background 70ms cubic-bezier(0,0,.38,.9),box-shadow 70ms cubic-bezier(0,0,.38,.9),border-color 70ms cubic-bezier(0,0,.38,.9),outline 70ms cubic-bezier(0,0,.38,.9);
}

.btn-transaction:hover {
    background-color: #0353e9;
    color: #fff;
}

.btn-schedule {
    text-decoration: none;
    display: inline-block;
    outline: none;
    cursor: pointer;
    border: 1px solid #2e7d32;
    border-radius: 5px;
    text-align: left;
    vertical-align: top;
    padding: 5px;
    background-color: #00000000;
    font-size: 14px;
    letter-spacing: 0.16px;
    min-height: 20px;
    line-height: 1.29;
    color: #2e7d32;
    font-weight: 400;
    transition: background 70ms cubic-bezier(0,0,.38,.9),box-shadow 70ms cubic-bezier(0,0,.38,.9),border-color 70ms cubic-bezier(0,0,.38,.9),outline 70ms cubic-bezier(0,0,.38,.9);
}

.btn-schedule:hover {
    background-color: #2e7d32;
    color: #fff;
}

/** edit appointment modal */
.editModal {
  position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 2000;
}


.editModal-content {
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

.close {
  position: absolute;
  top: 0.5rem;
  right: 1rem;
  font-size: 2rem;
  text-decoration: none;
  color: #333;
}
</style>
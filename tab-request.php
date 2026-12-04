<!-- tab-request.php -->
<?php
$sql = "
    SELECT 
        appointments.*,
        patients.id AS patient_id,
        patients.address,
        patients.gender,
        patients.created_at AS patient_created_at,
        patients.birthdate
    FROM appointments
    LEFT JOIN patients 
        ON appointments.email = patients.email
    ORDER BY appointments.appointment_datetime ASC
";
$res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

$sn = 1;

$profileModals = [];

if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {

$id = $row['id']; // official appointment id
$patient_id = $row['patient_id']; // real patient id
$patient_name     = $row['patient_name'];
$timestamp        = strtotime($row['appointment_datetime']);
$date             = date('M d, Y', $timestamp);
$time             = date('g:i A', $timestamp);
$service          = $row['service'];
$email          = $row['email'];
$note             = $row['note'];
$appointment_code = $row['appointment_code'];
$contact          = $row['contact'];

$address = $row['address'] ?? '';
$gender = $row['gender'] ?? '';
$created_at = $row['patient_created_at'] ?? '';
$birthdate = $row['birthdate'] ?? '';
$age = 'N/A';

if (!empty($birthdate)) {
    $birthDateObj = new DateTime($birthdate);
    $todayObj = new DateTime();
    $age = $todayObj->diff($birthDateObj)->y;
}

$profileModals[] = [
    'modal_id' => 'patient-info-' . $id,
    'patient_id' => $patient_id,
    'patient_name' => $patient_name,
    'age' => $age,
    'email' => $email,
    'contact' => $contact,
    'address' => $address,
    'gender' => $gender,
    'created_at' => $created_at,
    'service' => $service,
    'appointment_code' => $appointment_code,
    'date' => $date,
    'time' => $time,
    'note' => $note
];

if (!empty($birthdate)) {
    $birthDateObj = new DateTime($birthdate);
    $todayObj = new DateTime();
    $age = $todayObj->diff($birthDateObj)->y;
}
?>
    <div class="card">
        <div class="left">
            <h1><?= $sn++ ?></h1>
            <div class="info">
                <p><?= htmlspecialchars($appointment_code) ?></p>
                <p><?= htmlspecialchars($service) ?></p>
                <p><?= htmlspecialchars($date . ' • ' . $time) ?></p>
                <p><?= htmlspecialchars($contact) ?></p>
            </div>
        </div>
    
        <div class="right">
            <div class="top">
                <div class="profile-pic"></div>
    
                <div class="details">
                    <p><?= htmlspecialchars($patient_name) ?></p>
                    <p><?= htmlspecialchars($age) ?></p>
                    <?php
                    if (empty(trim($note))) {
                        $short_note = 'No note';
                    } else {
                        if (mb_strlen($note) > 20) {
                            $short_note = mb_substr($note, 0, 20) . '...';
                        } else {
                            $short_note = $note;
                        }
                    }
                    ?>
                    
                    <p class="note" title="<?= htmlspecialchars($note ?: 'No note') ?>">
                        <?= htmlspecialchars($short_note) ?>
                    </p>
                </div>
            </div>
            
            <!-- Patient Profile Button -->
            <button 
                class="btn-view" 
                type="button" 
                data-toggle="modal" 
                data-target="#patient-info-<?= $id ?>">
                View Profile
            </button>

            <a class="dashboard-actions" style="padding: 8px; background: none; border: 1px solid gray;" href="request.php?search=<?= urlencode($appointment_code) ?>&page=1">
                <span style="color: white; font-size: 15px;">Manage</span>
                <span style="color: white;" class="arrow">❯</span>
            </a>
        </div>
    </div>
<?php
    } // End of while
    
    
} else {
    echo "<p>No appointments found</p>";
}
?>

<?php foreach ($profileModals as $modal): ?>
    <div class="modal fade" id="<?= $modal['modal_id'] ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">
                        <?= htmlspecialchars($modal['patient_name'] . " (" . $modal['age'] . " years old)") ?>
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

    <div class="row">
        <div class="col-md-6">
            <p><strong>Patient Name:</strong><br>
                <?= htmlspecialchars($modal['patient_name']) ?>
            </p>

            <p><strong>Age:</strong><br>
                <?= htmlspecialchars($modal['age']) ?>
            </p>

            <p><strong>Gender:</strong><br>
                <?= htmlspecialchars($modal['gender'] ?: 'Not specified') ?>
            </p>

            <p><strong>Contact:</strong><br>
                <?= htmlspecialchars($modal['contact']) ?>
            </p>
        </div>

        <div class="col-md-6">
            <p><strong>Email:</strong><br>
                <?= htmlspecialchars($modal['email']) ?>
            </p>

            <p><strong>Address:</strong><br>
                <?= htmlspecialchars($modal['address'] ?: 'Not specified') ?>
            </p>

            <p><strong>Patient Since:</strong><br>
                <?= !empty($modal['created_at']) 
                    ? date('M d, Y', strtotime($modal['created_at'])) 
                    : 'Unknown' ?>
            </p>
        </div>
    </div>

    <hr>
    <div style="border: 1px solid white; border-radius: 10px;">
        <div style="margin: 10px">
            <h5>Current Request <a href="request.php?search=<?= urlencode($appointment_code) ?>&page=1">?</a></h5>
        
            <p><strong>Appointment Code:</strong><br>
                <?= htmlspecialchars($modal['appointment_code']) ?>
            </p>
        
            <p><strong>Service:</strong><br>
                <?= htmlspecialchars($modal['service']) ?>
            </p>
        
            <p><strong>Date and Time:</strong><br>
                <?= htmlspecialchars($modal['date'] . ' • ' . $modal['time']) ?>
            </p>
        
            <p><strong>Note:</strong><br>
                <?= htmlspecialchars($modal['note'] ?: 'No note') ?>
            </p>
        </div>
    </div>
</div>

            </div>
        </div>
    </div>
<?php endforeach; ?>
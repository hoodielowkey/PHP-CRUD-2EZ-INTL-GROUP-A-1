<?php
$today = date('Y-m-d');

$sql = "
    SELECT 
        official.*,
        patients.id AS patient_id,
        patients.address,
        patients.gender,
        patients.created_at AS patient_created_at,
        patients.birthdate
    FROM official
    LEFT JOIN patients 
        ON official.email = patients.email
    ORDER BY official.appointment_datetime ASC
";
$res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

$sn = 1;

if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {

$id = $row['id']; // official appointment id
$patient_id = $row['patient_id']; // real patient id
$patient_name     = $row['patient_name'];
$timestamp        = strtotime($row['appointment_datetime']);
$date             = date('M d, Y', $timestamp);
$time             = date('g:i A', $timestamp);

$appointmentDate = date('Y-m-d', $timestamp);
$isToday = ($appointmentDate === $today);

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
            
            <?php if ($isToday): ?>
                <div class="today-badge">TODAY</div>
            <?php endif; ?>
        </div>
    
        <div class="right">
            <div class="top">
                <div class="profile-pic"></div>
    
                <div class="details">
                    <p><?= htmlspecialchars($patient_name) ?></p>
                    <p><?= htmlspecialchars($age) ?></p>
                    <?php
                $note = trim($note ?? '');
                
                if ($note === '') {
                    $short_note = 'No note';
                    $full_note = 'No note';
                } else {
                    $full_note = $note;
                    $short_note = mb_strlen($note) > 20
                        ? mb_substr($note, 0, 20) . '...'
                        : $note;
                }
                ?>
                
                <p class="note" data-fullnote="<?= htmlspecialchars($full_note, ENT_QUOTES) ?>">
                    <?= htmlspecialchars($short_note) ?>
                </p>
                </div>
            </div>
    
            <!-- Patient Profile Button -->
            <a class="dashboard-actions" style="padding: 8px;" href="patients.php?search=<?= urlencode($patient_id) ?>&page=1">
                <span style="color: white;">Profile</span>
                <span style="color: white;" class="arrow">❯</span>
            </a>
            
            <a class="dashboard-actions" style="padding: 8px;" href="official.php?search=<?= urlencode($appointment_code) ?>&page=1">
                <span style="color: white;">Manage</span>
                <span style="color: white;" class="arrow">❯</span>
            </a>
        </div> <!-- right -->
    </div> <!-- card -->
<?php
    }
} else {
    echo "<p>No appointments today.</p>";
}
?>
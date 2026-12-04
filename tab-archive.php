<?php
$sql = "
    SELECT 
        archive.*,
        patients.id AS patient_id,
        patients.address,
        patients.gender,
        patients.created_at AS patient_created_at,
        patients.birthdate
    FROM archive
    LEFT JOIN patients 
        ON archive.email = patients.email
        WHERE DATE(archive.created_at) = CURDATE()
    ORDER BY archive.created_at DESC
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
                    
                    <p class="note" data-fullnote="<?= htmlspecialchars($note ?: 'No note') ?>">
                        <?= htmlspecialchars($short_note) ?>
                    </p>
                </div>
            </div>
    
            <!-- Patient Profile Button -->
            <button class="btn-view" type="button" data-toggle="modal" data-target="#patient-info<?php echo $id;?>">
                Profile
            </button>
        </div>
    </div>
<?php
    }
} else {
    echo "<p>No appointments found</p>";
}
?>
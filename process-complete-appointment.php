<?php
// process-complete-appointment.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'config/constant.php';


/**
 * DEBUG
 */
error_log(
    "process-complete-appointment.php called. POST: "
    . print_r($_POST, true)
);


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../official.php");
    exit;
}


/* =========================================================
   READ POST
   ========================================================= */

$id_raw = $_POST['id'] ?? '';

$statusChoice = $_POST['status'] ?? '';

$amount_paid_raw = $_POST['amount_paid'] ?? '0';

$follow_up_description = trim(
    $_POST['follow_up_description'] ?? ''
);


error_log(
    "Received values -> " .
    "id: '{$id_raw}', " .
    "status: '{$statusChoice}', " .
    "amount_paid: '{$amount_paid_raw}', " .
    "follow_up_description: '{$follow_up_description}'"
);


/* =========================================================
   VALIDATE ID
   ========================================================= */

if ($id_raw === '' || !is_numeric($id_raw)) {

    error_log(
        "process-complete-appointment.php: Missing or invalid id in POST."
    );

    echo "
    <script>
        alert('Appointment not found (ID missing or invalid). Check form and request payload.');
        window.location.href='../official.php';
    </script>";

    exit;
}


$id = intval($id_raw);


/* =========================================================
   VALIDATE STATUS
   ========================================================= */

$allowedStatuses = [
    'yes',
    'no-show',
    'follow-up'
];

if (!in_array($statusChoice, $allowedStatuses, true)) {

    echo "
    <script>
        alert('Invalid appointment status.');
        window.location.href='../official.php';
    </script>";

    exit;
}


/* =========================================================
   FETCH APPOINTMENT
   ========================================================= */

$query = "SELECT * FROM official WHERE id = ?";

$stmt = $conn->prepare($query);

if (!$stmt) {

    error_log(
        "Prepare failed: " . $conn->error
    );

    echo "
    <script>
        alert('Server error (prepare). Check logs.');
        window.location.href='../official.php';
    </script>";

    exit;
}


$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();


if (!$result || $result->num_rows === 0) {

    error_log(
        "Appointment not found for id={$id}. POST: "
        . print_r($_POST, true)
    );

    echo "
    <script>
        alert('Appointment not found for id: {$id}.');
        window.location.href='../official.php';
    </script>";

    exit;
}


$appointment = $result->fetch_assoc();


/* =========================================================
   DETERMINE FINAL STATUS
   ========================================================= */

$amount_paid = 0.00;

$finalStatus = "";

$reason = "";


/*
 * YES
 * -----------------------------------------
 * Appointment completed normally.
 */

if ($statusChoice === "yes") {

    $amount_paid =
        is_numeric($amount_paid_raw)
            ? (float)$amount_paid_raw
            : 0.00;

    $finalStatus = "Completed";

    $reason = "";
}


/*
 * NO-SHOW
 * -----------------------------------------
 */

elseif ($statusChoice === "no-show") {

    $amount_paid = 0.00;

    $finalStatus = "No-show";

    $reason = "";
}


/*
 * FOLLOW-UP
 * -----------------------------------------
 */

elseif ($statusChoice === "follow-up") {

    $amount_paid = 0.00;

    $finalStatus = "Follow-up";

    $reason = $follow_up_description;


    // Require description
    if ($reason === '') {

        echo "
        <script>
            alert('Please enter a follow-up description.');
            window.history.back();
        </script>";

        exit;
    }


    /* =====================================================
       GENERATE FOLLOW-UP APPOINTMENT CODE
       NEWFUP1, NEWFUP2, NEWFUP3...
       ===================================================== */

    $fupQuery = "
        SELECT appointment_code
        FROM archive
        WHERE appointment_code LIKE 'NEWFUP%'
        ORDER BY id DESC
    ";

    $fupResult = mysqli_query($conn, $fupQuery);

    $highestFupNumber = 0;

    if ($fupResult) {

        while ($row = mysqli_fetch_assoc($fupResult)) {

            $code = $row['appointment_code'];

            // Extract number after NEWFUP
            if (preg_match('/^NEWFUP(\d+)$/', $code, $matches)) {

                $number = (int)$matches[1];

                if ($number > $highestFupNumber) {
                    $highestFupNumber = $number;
                }
            }
        }
    }


    // Increment
    $highestFupNumber++;

    // New code
    $appointment_code = 'NEWFUP' . $highestFupNumber;
}


/* =========================================================
   APPOINTMENT DATA
   ========================================================= */

$patient_name =
    $appointment['patient_name'] ?? '';

$birthdate =
    $appointment['birthdate'] ?? '';

$email =
    $appointment['email'] ?? '';

$contact =
    $appointment['contact'] ?? '';

$appointment_datetime =
    $appointment['appointment_datetime'] ?? '';

$service =
    $appointment['service'] ?? '';

$note =
    $appointment['note'] ?? '';

/*
 * Keep the original appointment code for
 * Completed and No-show.
 *
 * Follow-up already generated its own
 * NEWFUP# code above.
 */
if ($statusChoice !== "follow-up") {

    $appointment_code =
        $appointment['appointment_code'] ?? '';

}
/* =========================================================
   INSERT INTO ARCHIVE
   ========================================================= */

$archiveQuery = "
    INSERT INTO archive
    (
        patient_name,
        birthdate,
        email,
        contact,
        appointment_datetime,
        service,
        note,
        amount_paid,
        appointment_code,
        status,
        reason
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )
";


$stmtArchive = $conn->prepare($archiveQuery);


if (!$stmtArchive) {

    error_log(
        "Archive prepare failed: "
        . $conn->error
    );

    echo "
    <script>
        alert('Server error (archive prepare). Check logs.');
        window.location.href='../official.php';
    </script>";

    exit;
}


/* =========================================================
   BIND VALUES
   ========================================================= */

$stmtArchive->bind_param(
    "sssssssdsss",
    $patient_name,
    $birthdate,
    $email,
    $contact,
    $appointment_datetime,
    $service,
    $note,
    $amount_paid,
    $appointment_code,
    $finalStatus,
    $reason
);


/* =========================================================
   EXECUTE ARCHIVE INSERT
   ========================================================= */

if (!$stmtArchive->execute()) {

    error_log(
        "Archive insert failed: "
        . $stmtArchive->error
        . " | POST: "
        . print_r($_POST, true)
    );

    echo "
    <script>
        alert('Error archiving appointment (check server logs).');
        window.location.href='../official.php';
    </script>";

    exit;
}


/* =========================================================
   DELETE ORIGINAL APPOINTMENT
   ========================================================= */

$deleteQuery =
    "DELETE FROM official WHERE id = ?";


$stmtDelete =
    $conn->prepare($deleteQuery);


if (!$stmtDelete) {

    error_log(
        "Delete prepare failed: "
        . $conn->error
    );

    echo "
    <script>
        alert('Server error (delete prepare).');
        window.location.href='../official.php';
    </script>";

    exit;
}


$stmtDelete->bind_param(
    "i",
    $id
);


$stmtDelete->execute();


/* =========================================================
   SUCCESS
   ========================================================= */

error_log(
    "Appointment id={$id} archived successfully "
    . "as {$finalStatus} "
    . "with amount_paid={$amount_paid} "
    . "and reason={$reason}."
);


echo "
<script>
    alert('Appointment moved to archive as {$finalStatus}.');
    window.location.href='../official.php';
</script>";

exit;
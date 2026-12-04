<?php
function generateAppointmentCode($length = 10) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    do {
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }
        // Check if code already exists (loop until unique)
        $check = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_code = ?");
        $check->execute([$code]);
    } while ($check->fetchColumn() > 0);
    return $code;
}
?>
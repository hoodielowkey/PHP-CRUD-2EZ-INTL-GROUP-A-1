<?php
$names = [
    "Carlo Garcia", "Ana Silva", "Jessa Garcia", "Jose Torres", "Pedro Mendoza",
    "Carlo Mendoza", "Carlo Ramos", "Liza Lopez", "Juan Dela Cruz", "Maria Silva",
    "Jessa Garcia", "Jessa Dela Cruz", "Ella Torres", "Pedro Dela Cruz", "Marco Garcia",
    "Liza Santos", "Carlo Garcia", "Marco Mendoza"
];

$statuses = ["Approved", "Declined"];
$services = ["Cleaning", "Checkup", "Filling", "Extraction", "Braces"];

include '../config/constant.php';

$inserted = 0;

while ($inserted < 20) {
    $id = rand(2000, 9000);

    // Check if ID already exists
    $checkSql = "SELECT id FROM archive WHERE id = '$id'";
    $checkResult = mysqli_query($conn, $checkSql);

    if (mysqli_num_rows($checkResult) > 0) {
        // ID already exists, try another
        continue;
    }

    // Random name
    $name = $names[array_rand($names)];
    $age = rand(18, 60);
    $contact = "09" . rand(100000000, 999999999);
    $email = strtolower(str_replace(' ', '.', $name)) . "@gmail.com";

    // Random date from past 60 days between 8AM to 5PM
    $timestamp = strtotime("-" . rand(0, 60) . " days " . rand(8, 17) . " hours");
    $appointment_datetime = date("Y-m-d H:i:s", $timestamp);

    $service = $services[array_rand($services)];
    $status = $statuses[array_rand($statuses)];

    $sql = "INSERT INTO archive (id, patient_name, age, contact, email, appointment_datetime, service, status)
            VALUES ('$id', '$name', '$age', '$contact', '$email', '$appointment_datetime', '$service', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo "Inserted ID $id - $name ($status)<br>";
        $inserted++;
    } else {
        echo "Error inserting $name: " . mysqli_error($conn) . "<br>";
    }
}

mysqli_close($conn);
?>

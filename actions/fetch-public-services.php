<?php
// actions/fetch-public-services.php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/constant.php';

// No session/login check — this is public for the landing page & quick modal

$sql = "SELECT id, service_name AS name, description, cost 
        FROM services 
        WHERE active = 'yes' 
        ORDER BY service_name ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([]); // silent fail → empty array
    exit;
}

$services = [];
while ($row = mysqli_fetch_assoc($result)) {
    $services[] = [
        'id'          => (int)$row['id'],
        'name'        => $row['name'],
        'description' => $row['description'] ?? 'No description available',
        'cost'        => (float)$row['cost']
    ];
}

echo json_encode($services);
exit;
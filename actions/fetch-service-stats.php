<?php
// actions/fetch-services.php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/constant.php';
session_start();

if (!isset($_SESSION['user_email'])) {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, service_name, description, cost 
        FROM services 
        WHERE active = 'yes' 
        ORDER BY service_name ASC";

$result = mysqli_query($conn, $sql);
if (!$result) {
    http_response_code(500);
    echo json_encode([]);
    exit;
}

$services = [];
while ($row = mysqli_fetch_assoc($result)) {
    $services[] = [
        'id'          => (int)$row['id'],
        'name'        => $row['service_name'],
        'description' => $row['description'] ?? '',
        'cost'        => (float)$row['cost']
    ];
}

echo json_encode($services);
exit;
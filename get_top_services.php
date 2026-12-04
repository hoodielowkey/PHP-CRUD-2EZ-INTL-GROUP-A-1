<?php
include 'config/constant.php';

$filter = $_GET['filter'] ?? 'all';

function getDateCondition($filter) {
    switch ($filter) {
        case 'weekly':
            return "appointment_datetime >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
        case 'monthly':
            return "appointment_datetime >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
        case 'yearly':
            return "YEAR(appointment_datetime) = YEAR(CURDATE())";
        default:
            return "1";
    }
}

$date_condition = getDateCondition($filter);

$sql = "SELECT service, COUNT(*) as total
        FROM archive
        WHERE status = 'Completed'
        AND $date_condition
        GROUP BY service
        ORDER BY total DESC";

$result = mysqli_query($conn, $sql);

$services = [];
$counts = [];

while ($row = mysqli_fetch_assoc($result)) {
    $services[] = $row['service'];
    $counts[] = (int)$row['total'];
}

// total for percentage
$total = array_sum($counts);

echo json_encode([
    'services' => $services,
    'counts' => $counts,
    'total' => $total
]);
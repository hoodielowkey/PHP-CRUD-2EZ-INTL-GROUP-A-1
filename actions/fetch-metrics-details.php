<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('../config/constant.php');

$range = $_GET['range'] ?? 'daily';
$date  = $_GET['date'] ?? '';

$response = [
    'revenue' => 0,
    'patients' => []
];

if ($date == '') {
    echo json_encode($response);
    exit;
}


// Determine date filter
switch ($range) {

    case 'weekly':

        $start = $date;
        $end = date('Y-m-d', strtotime($date . ' +6 days'));

        $where = "DATE(a.created_at) BETWEEN ? AND ?";
        $params = [$start, $end];

        break;

    case 'monthly':

        $where = "DATE_FORMAT(a.created_at,'%Y-%m') = DATE_FORMAT(?,'%Y-%m')";
        $params = [$date];

        break;

    case 'custom':
    case 'daily':
    default:

        $where = "DATE(a.created_at) = ?";
        $params = [$date];

        break;
}

$sql = "
SELECT
    a.id,
    a.patient_name,
    a.created_at,
    
    GROUP_CONCAT(
        DISTINCT apr.description
        ORDER BY apr.id
        SEPARATOR ', '
    ) AS service,
    
    COUNT(DISTINCT apr.id) AS procedure_count,

    COALESCE(ap.revenue, 0) AS revenue

FROM archive a

LEFT JOIN (
    SELECT
        archive_id,
        SUM(amount) AS revenue
    FROM archive_payments
    GROUP BY archive_id
) ap
    ON ap.archive_id = a.id
    
LEFT JOIN archive_procedures apr
    ON apr.archive_id = a.id

WHERE $where
AND a.status = 'Completed'

GROUP BY
    a.id,
    a.patient_name,
    a.created_at

ORDER BY a.created_at ASC
";

$stmt = mysqli_prepare($conn,$sql);

if (count($params) == 2) {

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $params[0],
        $params[1]
    );

} else {

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $params[0]
    );

}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$totalRevenue = 0;
$patients = [];

while($row = mysqli_fetch_assoc($result)){

    $totalRevenue += $row['revenue'];

    $patients[] = [
        'id'      => $row['id'],
        'name'    => $row['patient_name'],
        'service' => $row['service'],
        'procedure_count' => $row['procedure_count'],
        'date'    => date('F d, Y', strtotime($row['created_at'])),
        'time'    => date('h:i A', strtotime($row['created_at'])),
        'revenue' => $row['revenue']
    ];
}

$response['revenue']=$totalRevenue;
$response['patients']=$patients;

header('Content-Type: application/json');

echo json_encode($response);
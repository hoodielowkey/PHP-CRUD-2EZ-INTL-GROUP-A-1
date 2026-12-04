
<?php
include "../config/connOnly.php";

$result = mysqli_query($conn, "
    SELECT DISTINCT blocked_date
    FROM blocked_times
    ORDER BY blocked_date
");

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        "date" => $row['blocked_date']
    ];
}

header("Content-Type: application/json");
echo json_encode($data);
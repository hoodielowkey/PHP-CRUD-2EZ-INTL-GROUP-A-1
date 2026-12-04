<?php

include "../config/connOnly.php";

$id = intval($_POST['id']);

$stmt = $conn->prepare("DELETE FROM blocked_times WHERE id = ?");
$stmt->bind_param("i", $id);

echo json_encode([
    "success" => $stmt->execute()
]);
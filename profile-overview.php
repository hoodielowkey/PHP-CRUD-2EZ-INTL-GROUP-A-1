<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include 'config/constant.php';

    $sql = "SELECT * FROM patients WHERE id = $id";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $raw_last_visit = $row['last_visit'];
        $patient_name = $row['patient_name'];
        $age = $row['age'];
        $contact = $row['contact'];
        $email = $row['email'];
        $address = $row['address'];
        $created_at = $row['created_at'];

        if (!empty($raw_last_visit) && $raw_last_visit !== '0000-00-00') {
            $year = date("Y", strtotime($raw_last_visit));
            $last_visit = ((int)$year < 2021) ? "None" : date("F j, Y", strtotime($raw_last_visit));
        } else {
            $last_visit = "None";
        }
    } else {
        die("Patient not found.");
    }

    // Sample visit history (replace with actual data later)
    $visit_history = [
        ["2025-07-20", "Cleaning"],
        ["2024-12-05", "Filling"],
        ["2023-11-12", "Extraction"]
    ];
} else {
    die("No patient selected.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Profile Overview</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #121212;
            color: #e0e0e0;
        }

        .main-wrapper {
            display: flex;
            gap: 20px;
            padding: 50px;
        }

        .profile-container {
            flex: 2;
            background-color: #1e1e1e;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0, 172, 193, 0.2);
            position: relative;
        }

        .visit-sidebar {
            flex: 1;
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0, 172, 193, 0.2);
            height: fit-content;
        }

        .visit-sidebar h3 {
            margin-top: 0;
            color: #00acc1;
            text-align: center;
        }

        .visit-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .visit-table th, .visit-table td {
            padding: 10px;
            border: 1px solid #333;
            text-align: left;
        }

        .visit-table th {
            background-color: #00acc1;
            color: #fff;
        }

        .back-button-top {
            position: absolute;
            top: 20px;
            left: 30px;
            background-color: #00acc1;
            color: #fff;
            border: none;
            padding: 8px 16px;
            font-size: 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .back-button-top:hover {
            background-color: #0097a7;
        }

        .profile-header {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 40px;
        }

        .profile-header h2 {
            margin: 0;
            color: #00acc1;
            font-size: 28px;
        }

        .profile-detail {
            display: grid;
            grid-template-columns: 1fr 2fr;
            row-gap: 20px;
            column-gap: 10px;
            font-size: 16px;
        }

        .label {
            color: #bbb;
            font-weight: bold;
        }

        .value {
            color: #f5f5f5;
        }

        .back-btn-bottom {
            display: block;
            margin: 40px auto 0;
            padding: 10px 20px;
            background-color: #00acc1;
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .back-btn-bottom:hover {
            background-color: #0097a7;
        }

        @media (max-width: 768px) {
            .main-wrapper {
                flex-direction: column;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    <!-- Patient Profile -->
    <div class="profile-container">
        <button class="back-button-top" onclick="window.history.back()">← Back</button>

        <div class="profile-header">
            <h2><?php echo htmlspecialchars($patient_name); ?></h2>
        </div>

        <div class="profile-detail">
            <div class="label">Age:</div>
            <div class="value"><?php echo $age; ?></div>

            <div class="label">Contact:</div>
            <div class="value"><?php echo htmlspecialchars($contact); ?></div>

            <div class="label">Email:</div>
            <div class="value"><?php echo htmlspecialchars($email); ?></div>

            <div class="label">Address:</div>
            <div class="value"><?php echo htmlspecialchars($address); ?></div>

            <div class="label">Last Visit:</div>
            <div class="value"><?php echo $last_visit; ?></div>

            <div class="label">Profile Created:</div>
            <div class="value"><?php echo date("F j, Y", strtotime($created_at)); ?></div>
        </div>

        <button class="back-btn-bottom" onclick="window.history.back()">Back</button>
    </div>

    <!-- Visit History Sidebar -->
    <div class="visit-sidebar">
        <h3>Visit History</h3>
        <table class="visit-table">
            <tr>
                <th>Date</th>
                <th>Service</th>
            </tr>
            <?php foreach ($visit_history as $visit): ?>
                <tr>
                    <td><?php echo date("F j, Y", strtotime($visit[0])); ?></td>
                    <td><?php echo htmlspecialchars($visit[1]); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>

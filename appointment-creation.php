<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointments</title>
  <link rel="stylesheet" type="text/css" href="css/appointment-form.css">
</head>
<body>

  <div class="appointment-container">
    <div class="sidebar-appointment-form">
        <a class="btn" href="index.php">< Go Back</a>
        <a class="btn" href="appointment-creation.php?page=form">Book Appointment</a>
        <a class="btn" href="appointment-creation.php?page=view">Check Appointment</a>
    </div>

    <div class="content">
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            if ($page === 'form') {
                include 'appointment-form.php';
            } elseif ($page === 'view') {
                include 'check-appointment.php';
            } elseif ($page === 'exist') {
                include 'appointment-exist.php';
            } else {
                include 'appointment-none.php';
            }
        } else {
            echo "<p>Select an option from the sidebar.</p>";
        }
        ?>
    </div>
    </div>

</body>
</html>

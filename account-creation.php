<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Account Registration</title>
  <link rel="stylesheet" type="text/css" href="css/appointment-form.css">
</head>
<body>

  <div class="appointment-container">
    <div class="sidebar-appointment-form">
        <a class="btn" href="index.php">< Go Back</a>
        <a class="btn" href="login.php">Log In</a>
    </div>

    <div class="content">
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            if ($page === 'form') {
                include 'signup-form.php';
            } else {
                echo "";
            }
        } else {
            echo "<p>Select an option from the sidebar.</p>";
            echo "<p>Step 1: Fill Up Account Registration</p>";
            echo "<p>Step 2: Enter verification code</p>";
            echo "<p>Step 3: Login and you're ready to make appointments!</p>";
        }
        ?>
    </div>
    </div>

</body>
</html>
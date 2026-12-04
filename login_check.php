<?php
    if(!isset($_SESSION['user'])) {
        $_SESSION['no-login-message'] = "<div class='error'><a href='login.php?' class='close' data-dismiss='alert'>x</a>Please login to access hidden pages.</div>";
        header('location: login.php');
    }
?>
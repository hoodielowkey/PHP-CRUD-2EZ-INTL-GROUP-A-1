<?php
include('../config/constant.php');

    if(isset($_POST['id'])) {
       
        $id = (int)$_POST['id'];
        $username = $_SESSION['user_name'] ?? 'User';
        
        // Get service name BEFORE deleting
        $get = mysqli_query($conn, "SELECT service_name FROM services WHERE id = $id");
        $row = mysqli_fetch_assoc($get);
        $serviceName = $row['service_name'] ?? "ID $id";
        
        // Delete the service
        $sql = "DELETE FROM services WHERE id = $id";
        $res = mysqli_query($conn, $sql);
        
        if ($res) {
        
            $log_sql = "INSERT INTO logs (username, action, affected_data, status)
                        VALUES ('$username', 'delete service', '$serviceName', 'success')";
            mysqli_query($conn, $log_sql);
        
            echo "<script>alert('Service Deleted.'); window.location.href='../services.php';</script>";
        
        } else {
        
            $log_sql = "INSERT INTO logs (username, action, affected_data, status)
                        VALUES ('$username', 'delete service', '$serviceName', 'failed')";
            mysqli_query($conn, $log_sql);
        
            echo "<script>alert('Error: Can't delete this service.'); window.history.back();</script>";
        }
    }
?>
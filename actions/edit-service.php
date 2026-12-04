<!-- edit-service.php -->
<div class="modal-content">
    <div class="wrapper-like">

        <?php

            if(isset($_GET['id'])) {
                $id = $_GET['id'];
            }

            $sqlEditService = "SELECT * FROM services WHERE id = $id";

            $resEditService = mysqli_query($conn, $sqlEditService);

            if($resEditService == TRUE) {
                $countEditService = mysqli_num_rows($resEditService);

                if($countEditService == 1) {
                    $rowEditService = mysqli_fetch_assoc($resEditService);

                    $service_name = $rowEditService['service_name'];
                    $description = $rowEditService['description'];
                    $cost = $rowEditService['cost'];
                    $active = $rowEditService['active'];
                } else {
                    header('location:'.SITEURL.'services.php');
                }
            }
        ?>
        
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <table class="modal-table">
                
            <tr>
                <td colspan="2">
                    <div class="modern-input-group">
                        <input 
                            type="text" 
                            name="service_name" 
                            id="service_name_<?php echo $id; ?>" 
                            value="<?php echo htmlspecialchars($service_name); ?>" 
                            placeholder=" " 
                            required
                        >
                        <label for="full_name_<?php echo $id; ?>">Service Name</label>
                    </div>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <div class="modern-textarea-group">
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="4" 
                            required
                        ><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                        <label for="address">Description</label>
                    </div>
                </td>
            </tr>
                
            <tr>   
                <td colspan="2">
                    <div class="modern-input-group">
                        <input 
                            type="number" 
                            name="cost"
                            class="cost"
                            step="0.01" 
                            value="<?php echo $cost; ?>"
                            required
                        >
                        <label for="amount">Cost (₱)</label>
                    </div>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <div class="modern-input-group">
                        <select name="active" id="active" required>
                            <option value="yes" <?= ($active == 'yes') ? 'selected' : '' ?>>Active</option>
                            <option value="no" <?= ($active == 'no') ? 'selected' : '' ?>>Inactive</option>
                        </select>
                        <label for="active">Active</label>
                    </div>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <!-- hidden input removed -->
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <input type="submit" name="submitEdit" value="Edit Service" class="btn btn-primary">
                </td>
            </tr>
            </table>
        </form>
    </div>

    <?php
        if(isset($_POST['submitEdit'])) {
            $id = $_POST['id'];
            $service_name = $_POST['service_name'];
            $description = $_POST['description'];
            $cost = $_POST['cost'];
            
            if(isset($_POST['active'])) {
                $active = $_POST['active'];
            } else {
                $active = "no";
            }

            $sqlEditService = "UPDATE services SET
            service_name = '$service_name',
            description = '$description',
            cost = '$cost',
            active = '$active'
            WHERE id = '$id'
            ";

            $resEditService = mysqli_query($conn, $sqlEditService);
             
            if($resEditService == TRUE) {
                echo "<script>alert('Service Information Updated.'); window.location.href='./services.php';</script>";
                    
            } else {
                echo "<script>alert('Error: Couldn't Update Service Information.'); window.history.back();</script>";

            }
        }
    ?>

</div>
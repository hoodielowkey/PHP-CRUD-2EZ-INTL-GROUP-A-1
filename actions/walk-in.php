<div class="modal-content">
    <div class="wrapper-like">

        <!-- FORM -->
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <table class="modal-table">

                <tr>
                    <td colspan="3">
                        <div class="modern-input-group">
                            <input 
                                type="text" 
                                name="patient_name" 
                                class="patient_name" 
                                value="<?php echo htmlspecialchars($patientName ?? ''); ?>"
                                disabled
                            >
                            <label for="patient_name">Patient Name</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">
                        <div class="modern-input-group date-group">
                            <input
                                type="datetime-local"
                                name="created_at"
                                class="created_at"
                                value="<?php echo date('Y-m-d\TH:i'); ?>"
                                max="<?php echo date('Y-m-d\TH:i'); ?>"
                                required
                            >
                            <label for="created_at">Date & Time</label>
                        </div>
                    </td>
                </tr>
                
                <tbody class="procedureContainer">

                <tr class="procedure-row">
                    <td>
                        <div class="modern-input-group">
                            <input
                                type="text"
                                name="procedure[]"
                                class="procedure-name"
                                list="procedureList"
                                autocomplete="off"
                                placeholder=""
                                required>
                
                            <label>Procedure</label>
                        </div>
                    </td>
                
                    <td width="140">
                        <div class="modern-input-group">
                            <input
                                type="number"
                                class="procedure-amount"
                                name="procedure_amount[]"
                                min="0"
                                step="0.01"
                                placeholder=""
                                required>
                
                            <label>Amount</label>
                        </div>
                    </td>
                
                    <td width="45">
                        <button type="button" class="btn-close" style="display:none;">
                            ✗
                        </button>
                    </td>
                </tr>
                
                </tbody>
                
                <tbody>
                <tr>
                    <td colspan="3">
                
                        <button type="button" class="btn-add-procedure">
                            + Add Procedure
                        </button>
                
                    </td>
                </tr>
                
                <tr>
                    <td colspan="3">
                        <div class="modern-input-group">
                            <input
                                type="number"
                                class="total_amount"
                                name="amount"
                                min="0"
                                step="0.01"
                                required>
                
                            <label>Total Cost</label>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="3">
                        <div class="payment-type">
                            <label class="radio-option">
                                <input type="radio" name="payment_type" value="Full" checked>
                                Full Payment
                            </label>
                
                            <label class="radio-option">
                                <input type="radio" name="payment_type" value="Partial">
                                Partial Payment
                            </label>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="3">
                        <div class="modern-input-group">
                            <input
                                type="number"
                                class="payment_received"
                                name="payment_received"
                                min="0"
                                step="0.01"
                                readonly
                                required>
                
                            <label>Payment Received</label>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="3">
                        <div class="modern-input-group">
                            <input
                                type="number"
                                class="balance"
                                readonly>
                
                            <label>Remaining Balance</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="3" style="text-align: right;">
                        <input type="submit" name="addWalkin" value="Add Walk-in" class="btn btn-primary">
                    </td>
                </tr>
                </tbody>

            </table>
            
            <datalist id="procedureList">
            <?php
            $services = mysqli_query($conn, "SELECT service_name FROM services");
            
            while($row = mysqli_fetch_assoc($services)){
                echo '<option value="'.htmlspecialchars($row['service_name']).'">';
            }
            ?>
            </datalist>
        </form>

        <?php
        
        // ✅ HANDLE FORM SUBMISSION
        if (isset($_POST['addWalkin'])) {

            $id = mysqli_real_escape_string($conn, $_POST['id']);
        
            $created_at = mysqli_real_escape_string(
                $conn,
                $_POST['created_at']
            );
        
            // Final total entered by the user
            $total_amount = (float)$_POST['amount'];
            $payment_received = (float)$_POST['payment_received'];
            
            // Calculate the original total from all procedures
            $procedure_total = 0;
            
            foreach ($_POST['procedure_amount'] as $amt) {
                $procedure_total += (float)$amt;
            }
            
            // Compute discount
            $discount = 0;
            
            if ($procedure_total > $total_amount) {
                $discount = max(0, $procedure_total - $total_amount);
            }
            
            $payment_type = mysqli_real_escape_string($conn, $_POST['payment_type']);
        
            $procedures = $_POST['procedure'];
            $procedure_amounts = $_POST['procedure_amount'];
        
            mysqli_begin_transaction($conn);
        
            try {
                
                // Validation
                if ($total_amount <= 0) {
                    throw new Exception("Total amount must be greater than zero.");
                }
                
                if ($payment_received < 0) {
                    throw new Exception("Invalid payment amount.");
                }
                
                if ($payment_received > $total_amount) {
                    throw new Exception("Payment cannot exceed the total amount.");
                }
                
                if ($total_amount > $procedure_total) {
                    throw new Exception("Total cost cannot exceed the total of all procedures.");
                }
        
                // Fetch patient
                $patientQuery = mysqli_query(
                    $conn,
                    "SELECT patient_name,birthdate,email,contact
                     FROM patients
                     WHERE id='$id'
                     LIMIT 1"
                );
        
                if (!$patientQuery || mysqli_num_rows($patientQuery) == 0) {
                    throw new Exception("Patient not found.");
                }
        
                $patient = mysqli_fetch_assoc($patientQuery);
        
                $patient_name = mysqli_real_escape_string($conn, $patient['patient_name']);
                $birthdate    = mysqli_real_escape_string($conn, $patient['birthdate']);
                $email        = mysqli_real_escape_string($conn, $patient['email']);
                $contact      = mysqli_real_escape_string($conn, $patient['contact']);
        
                // Generate Unique WLKIN ID
                do {

                    $appointment_code = 'WLKIN-' . strtoupper(substr(bin2hex(random_bytes(4)),0,6));
                
                    $exists = mysqli_query(
                        $conn,
                        "SELECT id FROM archive WHERE appointment_code='$appointment_code'"
                    );
                
                } while(mysqli_num_rows($exists) > 0);
        
                // Insert archive
                $sql = "
                INSERT INTO archive
                (
                    patient_name,
                    birthdate,
                    email,
                    contact,
                    note,
                    amount_charged,
                    amount_paid,
                    appointment_code,
                    status,
                    reason,
                    created_at
                )
                VALUES
                (
                    '$patient_name',
                    '$birthdate',
                    '$email',
                    '$contact',
                    '',
                    '$total_amount',
                    '$payment_received',
                    '$appointment_code',
                    'Completed',
                    '',
                    '$created_at'
                )";
        
                if (!mysqli_query($conn, $sql)) {
                    throw new Exception(mysqli_error($conn));
                }
        
                $archive_id = mysqli_insert_id($conn);
        
                // Insert procedures
                foreach ($procedures as $index => $procedure) {
        
                    $procedure = mysqli_real_escape_string($conn, trim($procedure));
                    $amount = (float)$procedure_amounts[$index];
        
                    if ($procedure == '') {
                        continue;
                    }
        
                    $sql = "
                    INSERT INTO archive_procedures
                    (
                        archive_id,
                        description,
                        amount
                    )
                    VALUES
                    (
                        '$archive_id',
                        '$procedure',
                        '$amount'
                    )";
        
                    if (!mysqli_query($conn, $sql)) {
                        throw new Exception(mysqli_error($conn));
                    }
                }
        
                // Initial payment
                $sql = "
                INSERT INTO archive_payments
                (
                    archive_id,
                    payment_date,
                    amount,
                    remarks
                )
                VALUES
                (
                    '$archive_id',
                    '$created_at',
                    '$payment_received',
                    '$payment_type'
                )";
        
                if (!mysqli_query($conn, $sql)) {
                    throw new Exception(mysqli_error($conn));
                }
                
                if ($discount > 0) {

                    $discountAmount = -$discount;
                
                    $sql = "
                    INSERT INTO archive_payments
                    (
                        archive_id,
                        payment_date,
                        amount,
                        remarks
                    )
                    VALUES
                    (
                        '$archive_id',
                        '$created_at',
                        '$discountAmount',
                        'Discount'
                    )";
                
                    if (!mysqli_query($conn, $sql)) {
                        throw new Exception(mysqli_error($conn));
                    }
                }
        
                mysqli_commit($conn);
                
                // Log Walk-In Details
                $db_username = $_SESSION['user_name'];

                $action = "add walk-in";
                $affected_data = $patient_name;
                $status = "success";
                
                $log = $conn->prepare("
                    INSERT INTO logs (username, action, affected_data, status)
                    VALUES (?, ?, ?, ?)
                ");
                
                $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
                $log->execute();
                $log->close();
                
                echo "<script>
                    alert('Walk-in recorded successfully!');
                    window.location='patients.php';
                </script>";
                exit;
        
            } catch (Exception $e) {

                mysqli_rollback($conn);
            
                $db_username = $_SESSION['user_name'] ?? 'Unknown';
            
                $action = "add walk-in";
                $affected_data = $patient_name ?? "Patient ID: $id";
                $status = "failed";
            
                $log = $conn->prepare("
                    INSERT INTO logs (username, action, affected_data, status)
                    VALUES (?, ?, ?, ?)
                ");
            
                $log->bind_param("ssss", $db_username, $action, $affected_data, $status);
                $log->execute();
                $log->close();
            
                echo "<div style='color:red;'>Error: ".$e->getMessage()."</div>";
            }
        }
        ?>

    </div>
    
    <script>
(() => {

    const modal = document.currentScript.closest(".modal-content");
    if (!modal) return;

    const form = modal.querySelector("form");
    if (!form) return;

    const procedureContainer = form.querySelector(".procedureContainer");
    const addProcedureBtn = form.querySelector(".btn-add-procedure");

    const totalInput = form.querySelector(".total_amount");
    const paymentInput = form.querySelector(".payment_received");
    const balanceInput = form.querySelector(".balance");

    function updateRemoveButtons() {

        const rows = procedureContainer.querySelectorAll(".procedure-row");

        rows.forEach(row => {

            const btn = row.querySelector(".btn-close");

            btn.style.display = rows.length === 1 ? "none" : "inline-block";

        });

    }

    function updatePaymentField() {

        const total = parseFloat(totalInput.value) || 0;

        const selected = form.querySelector('input[name="payment_type"]:checked');
        if (!selected) return;

        const paymentType = selected.value;

        if (paymentType === "Full") {

            paymentInput.value = total.toFixed(2);
            paymentInput.readOnly = true;

        } else {

            paymentInput.readOnly = false;

            if ((parseFloat(paymentInput.value) || 0) > total) {
                paymentInput.value = total.toFixed(2);
            }

        }

        const payment = parseFloat(paymentInput.value) || 0;

        balanceInput.value = (total - payment).toFixed(2);

    }
    
    function updateTotalAmount() {

        let total = 0;
    
        procedureContainer.querySelectorAll(".procedure-amount").forEach(input => {
    
            total += parseFloat(input.value) || 0;
    
        });
    
        totalInput.value = total.toFixed(2);
    
        updatePaymentField();
    
    }

    addProcedureBtn.addEventListener("click", function () {

        const row = document.createElement("tr");
        row.className = "procedure-row";

        row.innerHTML = `
            <td>
                <div class="modern-input-group">
                    <input
                        type="text"
                        name="procedure[]"
                        class="procedure-name"
                        list="procedureList"
                        autocomplete="off"
                        placeholder=""
                        required>

                    <label>Procedure</label>
                </div>
            </td>

            <td width="140">
                <div class="modern-input-group">
                    <input
                        type="number"
                        class="procedure-amount"
                        name="procedure_amount[]"
                        min="0"
                        step="0.01"
                        placeholder=""
                        required>

                    <label>Amount</label>
                </div>
            </td>

            <td width="45">
                <button type="button" class="btn-close">✗</button>
            </td>
        `;

        procedureContainer.appendChild(row);

        updateRemoveButtons();
        updateTotalAmount();

    });

    procedureContainer.addEventListener("click", function(e){

        if(e.target.classList.contains("btn-close")){

            e.target.closest("tr").remove();

            updateRemoveButtons();
            updateTotalAmount();

        }

    });

    procedureContainer.addEventListener("input", function(e){

        if(e.target.classList.contains("procedure-amount")){

            updateTotalAmount();

        }

    });

    form.querySelectorAll('input[name="payment_type"]').forEach(radio => {

        radio.addEventListener("change", updatePaymentField);

    });

    totalInput.addEventListener("input", updatePaymentField);
    paymentInput.addEventListener("input", updatePaymentField);

    updateRemoveButtons();
    updateTotalAmount();
    updatePaymentField();

})();
</script>
</div>



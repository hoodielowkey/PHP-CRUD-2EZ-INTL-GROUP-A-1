<?php

$procedureQuery = mysqli_query($conn,
    "SELECT *
     FROM archive_procedures
     WHERE archive_id = '$archive_id'
     ORDER BY created_at ASC");

$paymentQuery = mysqli_query($conn,
    "SELECT *
     FROM archive_payments
     WHERE archive_id = '$archive_id'
     ORDER BY payment_date ASC");

$totalProcedure = 0;
$totalPaid = 0;
$totalDiscount = 0;

?>

<h5><?php echo htmlspecialchars($patient_name); ?></h5>

<h6 style="margin-top:20px;">Breakdown</h6>

<table class="modal-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Procedure</th>
            <th>Remarks</th>
            <th>Amount Charged</th>
            <th>Amount Paid</th>
        </tr>
    </thead>

    <tbody>
    
    <?php
    $hasRows = false;
    ?>
    
    <!-- Procedures -->
    <?php while($procedure = mysqli_fetch_assoc($procedureQuery)): ?>
    
        <?php
            $hasRows = true;
    
            $amount = (float)$procedure['amount'];
            $totalProcedure += $amount;
        ?>
    
        <tr>
            <td><?php echo date('M d, Y', strtotime($procedure['created_at'])); ?></td>
            <td><?php echo htmlspecialchars($procedure['description']); ?></td>
            <td>-</td>
            <td>₱<?php echo number_format($amount,2); ?></td>
            <td>-</td>
        </tr>
    
    <?php endwhile; ?>
    
    
    <!-- Payments -->
    <?php while($payment = mysqli_fetch_assoc($paymentQuery)): ?>
    
        <?php
            $hasRows = true;
            
            $paid = (float)$payment['amount'];

            if (stripos($payment['remarks'], 'Discount') !== false) {
                $totalDiscount += abs($paid);
            } else {
                $totalPaid += $paid;
            }
        ?>
    
        <tr>
            <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
            <td>-</td>
            <td><?php echo htmlspecialchars($payment['remarks']); ?> Payment</td>
            <td>-</td>
            <td>₱<?php echo number_format($paid,2); ?></td>
        </tr>
    
    <?php endwhile; ?>
    
    
    <?php if(!$hasRows): ?>
    
    <tr>
        <td colspan="5" style="text-align:center;">
            No records found.
        </td>
    </tr>
    
    <?php endif; ?>
    
    <!-- Totals -->
    <tr style="font-weight:bold; background: black;">
        <td colspan="3" style="text-align:right;">Total</td>
        <td>₱<?php echo number_format($totalProcedure,2); ?></td>
        <td style="background:black; color:white;">
            ₱<?php echo number_format($totalPaid,2); ?>
        </td>
    </tr>
    
    <tr style="font-weight:bold;">
        <td colspan="4" style="text-align:right;">Remaining Balance</td>
        <td>₱<?php echo number_format(($totalProcedure - $totalDiscount) - $totalPaid,2); ?></td>
    </tr>
    
    </tbody>
</table>
<!-- HTML Modal -->
<div class="modal-content">
    <div class="wrapper-like">

        <form method="POST" action="../process-complete-appointment.php">

            <input type="hidden"
                   name="id"
                   value="<?php echo isset($appointmentId) ? $appointmentId : ''; ?>">

            <table class="modal-table">

                <!-- STATUS -->
                <tr>
                    <td colspan="2">

                        <h4>Status:</h4>

                        <h4 style="margin-left: 10px;">
                            <input
                                type="radio"
                                name="status"
                                value="yes"
                                required
                            >
                            Yes
                        </h4>

                        <h4 style="margin-left: 10px;">
                            <input
                                type="radio"
                                name="status"
                                value="no-show"
                                required
                            >
                            No-show
                        </h4>

                        <h4 style="margin-left: 10px;">
                            <input
                                type="radio"
                                name="status"
                                value="follow-up"
                                required
                            >
                            For follow-up
                        </h4>

                    </td>
                </tr>


                <!-- AMOUNT PAID -->
                <tr class="payment-row" style="display: none;">

                    <td colspan="2">

                        <div class="modern-input-group">

                            <input
                                type="number"
                                name="amount_paid"
                                class="amount-paid-input"
                                step="0.01"
                                min="1"
                                placeholder=" "
                            >

                            <label>Amount Paid (₱)</label>

                        </div>

                    </td>

                </tr>


                <!-- FOLLOW-UP DESCRIPTION -->
                <tr class="follow-up-row" style="display: none;">

                    <td colspan="2">

                        <div class="modern-input-group">

                            <textarea
                                name="follow_up_description"
                                class="follow-up-description"
                                placeholder=" Remarks "
                                rows="3"
                            ></textarea>

                        </div>

                    </td>

                </tr>


                <!-- SUBMIT -->
                <tr>
                    <td colspan="2" style="text-align: right;">

                        <button
                            type="submit"
                            class="btn btn-primary">
                            Submit
                        </button>

                    </td>
                </tr>

            </table>

        </form>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const statusRadios =
        document.querySelectorAll('input[name="status"]');

    statusRadios.forEach(radio => {

        radio.addEventListener("change", function () {

            const modalContent =
                this.closest('.modal-content');

            if (!modalContent) return;


            const paymentRow =
                modalContent.querySelector('.payment-row');

            const paymentInput =
                modalContent.querySelector('.amount-paid-input');


            const followUpRow =
                modalContent.querySelector('.follow-up-row');

            const followUpInput =
                modalContent.querySelector('.follow-up-description');


            /* ==========================================
               YES
               ========================================== */

            if (this.value === "yes") {

                paymentRow.style.display = "table-row";

                if (paymentInput) {
                    paymentInput.required = true;
                }


                followUpRow.style.display = "none";

                if (followUpInput) {
                    followUpInput.required = false;
                    followUpInput.value = "";
                }

            }


            /* ==========================================
               FOLLOW-UP
               ========================================== */

            else if (this.value === "follow-up") {

                followUpRow.style.display = "table-row";

                if (followUpInput) {
                    followUpInput.required = true;
                }


                paymentRow.style.display = "none";

                if (paymentInput) {
                    paymentInput.required = false;
                    paymentInput.value = "";
                }

            }


            /* ==========================================
               NO-SHOW
               ========================================== */

            else {

                paymentRow.style.display = "none";

                if (paymentInput) {
                    paymentInput.required = false;
                    paymentInput.value = "";
                }


                followUpRow.style.display = "none";

                if (followUpInput) {
                    followUpInput.required = false;
                    followUpInput.value = "";
                }

            }

        });

    });

});
</script>

<style>
.card{
    border-radius:10px;
}

.card-header{
    font-weight:600;
}

.form-label{
    margin-bottom:.4rem;
}
</style>

<div class="card-body">

<form id="main"
      method="post"
      action="<?php echo base_url().'index.php/'; ?>Admin/add_paymentterms_data"
      autocomplete="off">

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-credit-card text-primary"></i>
            Payment Term Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    Payment Term
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="payment_term"
                    id="payment_term"
                    class="form-control"
                    placeholder="e.g. Net 30 Days"
                    required>

                <!-- <small class="text-muted">
                    Enter a payment term that will be available while creating quotations and invoices.
                </small> -->

            </div>

        </div>

    </div>

</div>

<div class="text-end">

    <button
        type="submit"
        id="add"
        class="btn btn-primary">

        <i class="fa fa-save"></i>
        Save Payment Term

    </button>

</div>

</form>

</div>

</div>
</div>
</div>
</div>
</div>

<script>
document.getElementById("main").addEventListener("keydown", function(event) {
    if (event.key === "Enter" && event.target.tagName !== "TEXTAREA") {
        event.preventDefault();
    }
});
</script>
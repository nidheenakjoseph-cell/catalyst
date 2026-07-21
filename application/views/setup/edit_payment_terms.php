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

<form id="addform"
      method="post"
      action="<?php echo base_url().'index.php/'; ?>Admin/update_payment_terms_data"
      autocomplete="off">

<?php foreach($records as $row): ?>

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
                    value="<?php echo $row->payment_term; ?>"
                    placeholder="e.g. Net 30 Days"
                    required>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    class="form-control select2"
                    required>

                    <option value="0" <?php if($row->status==0) echo 'selected'; ?>>
                        Active
                    </option>

                    <option value="1" <?php if($row->status==1) echo 'selected'; ?>>
                        Inactive
                    </option>

                </select>

            </div>

        </div>

    </div>

</div>

<input
    type="hidden"
    name="id"
    value="<?php echo $row->id; ?>">

<?php endforeach; ?>

<div class="text-end">

    <button
        type="submit"
        id="edit"
        class="btn btn-primary">

        <i class="fa fa-save"></i>
        Update Payment Term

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
document.getElementById("addform").addEventListener("keydown", function(event) {
    if (event.key === "Enter" && event.target.tagName !== "TEXTAREA") {
        event.preventDefault();
    }
});
</script>
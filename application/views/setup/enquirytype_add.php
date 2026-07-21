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
      action="<?php echo base_url().'index.php/'; ?>Admin/add_enquirytype_data"
      autocomplete="off">

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-question-circle text-primary"></i>
            Enquiry Type Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    Enquiry Type
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="enquiry_name"
                    id="enquiry_name"
                    class="form-control"
                    placeholder="e.g. General Enquiry"
                    required>

                <small class="text-muted">
                    Enter a unique enquiry type.
                </small>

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
        Save Enquiry Type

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
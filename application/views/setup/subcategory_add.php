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
      action="<?php echo base_url().'index.php/'; ?>Admin/add_subcategory_data"
      autocomplete="off">

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-sitemap text-primary"></i>
            Subcategory Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    Subcategory Name
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="subcategory_name"
                    id="subcategory_name"
                    class="form-control"
                    placeholder="e.g. Electrical Parts"
                    required>

                <small class="text-muted">
                    Enter a unique subcategory name.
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
        Save Subcategory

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
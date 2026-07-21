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

.input-group-text{
    background:#f8f9fa;
    cursor:pointer;
}
</style>

<div class="card-body">

<form id="main"
      method="post"
      action="<?php echo base_url().'index.php/'; ?>Admin/add_tax_details"
      autocomplete="off">

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-percent text-primary"></i>
            VAT Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row">

            <!-- VAT Percentage -->
            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">
                    VAT Percentage
                    <span class="text-danger">*</span>
                </label>

                <div class="input-group">

                    <input
                        type="number"
                        step="0.01"
                        name="vat_percent"
                        id="vat_percent"
                        class="form-control"
                        placeholder="Enter VAT %"
                        required>

                    <span class="input-group-text">%</span>

                </div>

            </div>

            <!-- Applicable Date -->
            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">
                    Applicable From
                    <span class="text-danger">*</span>
                </label>

                <div class="input-group">

                    <input
                        type="text"
                        id="applicable_date"
                        name="applicable_date"
                        class="form-control datepicker1"
                        value="<?php echo date('d-m-Y');?>"
                        required
                        autocomplete="off">

                    <span class="input-group-text">
                        <i class="fa fa-calendar"></i>
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="text-end">

    <button type="submit" class="btn btn-primary">
        <i class="fa fa-save"></i> Save VAT
    </button>

</div>

</form>

</div>
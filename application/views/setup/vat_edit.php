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
}

</style>
<div class="card-body">
          <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Admin/update_tax_details" id="addform" autocomplete="off" >
            <?php foreach($records as $row): ?>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-percent text-primary"></i>
            VAT Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">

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
                        value="<?php echo $row->vat_percent; ?>"
                        required>

                    <span class="input-group-text">%</span>

                </div>

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    Applicable Date
                    <span class="text-danger">*</span>
                </label>

                <div class="input-group">

    <input
        type="text"
        class="form-control datepicker1"
        id="applicable_date"
        name="applicable_date"
        value="<?php
        if($row->applicable_date=='' ||
           $row->applicable_date=='0000-00-00' ||
           $row->applicable_date=='1970-01-01'){
            echo '';
        } else {
            echo date('d-m-Y',strtotime($row->applicable_date));
        }
        ?>"
        required>

    <span class="input-group-text">
        <i class="fa fa-calendar"></i>
    </span>

</div>

            </div>

        </div>

    </div>

</div>

<input type="hidden"
       name="vat_id"
       value="<?php echo $row->vat_id; ?>">

<?php endforeach; ?>

<div class="text-end">

    <button
        type="submit"
        class="btn btn-primary">

        <i class="fa fa-save"></i>
        Update VAT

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
  $('.datepicker1').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true
});
</script>
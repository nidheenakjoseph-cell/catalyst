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

textarea{
    resize:vertical;
}

.bg-soft-gray{
    background:#f8f9fa !important;
}
</style>

<div class="card-body">

<form id="main"
      method="post"
      action="<?php echo base_url().'index.php/'; ?>Admin/update_terms_details"
      autocomplete="off"
      enctype="multipart/form-data">

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-edit text-primary"></i>
            Edit Terms & Conditions
        </h5>
    </div>

    <div class="card-body">

        <div class="row">

            <!-- Term Name -->
            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">
                    Term Name
                </label>

                <input type="text"
                       class="form-control bg-soft-gray"
                       readonly
                       value="<?php
                            if($tname=='D') echo 'Delivery Terms';
                            elseif($tname=='O') echo 'Offer Validity';
                            elseif($tname=='P') echo 'Payment Terms';
                            elseif($tname=='T') echo 'Other Terms';
                            elseif($tname=='C') echo 'AMC Conditions';
                            elseif($tname=='X') echo 'AMC Exclusions';
                       ?>">

            </div>

        </div>

        <?php foreach($records as $row){ ?>

        <div class="row">

            <div class="col-12 mb-3">

                <label class="form-label fw-bold">
                    Terms Description
                </label>

                <textarea
                    name="details[]"
                    rows="4"
                    class="form-control"
                    placeholder="Enter Terms & Conditions"><?php echo $row->notes; ?></textarea>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<input type="hidden"
       name="id"
       value="<?php echo $row->tid; ?>">

<input type="hidden"
       name="tname"
       value="<?php echo $tname; ?>">

<div class="text-end">

    <button type="submit"
            class="btn btn-primary">

        <i class="fa fa-save"></i>
        Update Terms

    </button>

</div>

</form>

</div>
      
      

   


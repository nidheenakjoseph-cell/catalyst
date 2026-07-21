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

textarea{
    resize:vertical;
}
</style>

<div class="card-body">

<form id="main"
      method="post"
      action="<?php echo base_url().'index.php/'; ?>Admin/update_currency_details"
      autocomplete="off">

<?php foreach($records as $row): ?>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-money text-primary"></i>
            Currency Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row">

            <!-- Country -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    Country
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="country"
                       id="country"
                       class="form-control"
                       value="<?php echo $row->country; ?>"
                       required>
            </div>

            <!-- Currency -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    Currency
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="currency"
                       id="currency"
                       class="form-control"
                       value="<?php echo $row->currency; ?>"
                       required>
            </div>

            <!-- Currency Code -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    Currency Code
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="currabrev"
                       id="currabrev"
                       class="form-control text-uppercase"
                       maxlength="5"
                       value="<?php echo $row->currabrev; ?>"
                       required>
            </div>

            <!-- Exchange Rate -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    Exchange Rate
                    <span class="text-danger">*</span>
                </label>

                <div class="input-group">

                    <input type="number"
                           step="0.000001"
                           name="rate"
                           id="rate"
                           class="form-control"
                           value="<?php echo sprintf('%0.6f',$row->rate); ?>"
                           required>

                    <span class="input-group-text">
                        Rate
                    </span>

                </div>
            </div>

            <!-- Status -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    Status
                </label>

                <select name="status"
                        id="status"
                        class="form-select select2">

                    <option value="0" <?php if($row->status==0) echo 'selected'; ?>>
                        Active
                    </option>

                    <option value="1" <?php if($row->status==1) echo 'selected'; ?>>
                        Inactive
                    </option>

                </select>
            </div>

            <!-- Inactive Date -->
            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">
                    Inactive Date
                </label>

                <div class="input-group">

                    <input type="text"
                           id="inactive_date"
                           name="inactive_date"
                           class="form-control datepicker1"
                           value="<?php
                           if(!empty($row->inactive_date) &&
                              $row->inactive_date!='0000-00-00')
                           {
                               echo date('d-m-Y',strtotime($row->inactive_date));
                           }
                           ?>">

                    <span class="input-group-text">
                        <i class="fa fa-calendar"></i>
                    </span>

                </div>

            </div>

            <!-- Remark -->
            <div class="col-12">

                <label class="form-label fw-bold">
                    Remark
                </label>

                <textarea name="remark"
                          id="remark"
                          rows="4"
                          class="form-control"
                          placeholder="Enter Remark"><?php echo $row->remark; ?></textarea>

            </div>

        </div>

    </div>

</div>

<input type="hidden"
       name="id"
       value="<?php echo $row->id; ?>">

<?php endforeach; ?>

<div class="text-end">

    <button type="submit"
            class="btn btn-primary">

        <i class="fa fa-save"></i>
        Update Currency

    </button>

</div>

</form>

</div>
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

<form id="main"
      method="post"
      action="<?php echo base_url().'index.php/'; ?>Admin/add_currency_data"
      autocomplete="off">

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
                       placeholder="Eg. India"
                       tabindex="1"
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
                       placeholder="Eg. Rupee"
                       tabindex="2"
                       required>
            </div>

            <!-- Currency Abbreviation -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    Currency Code
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="currabrev"
                       id="currabrev"
                       class="form-control text-uppercase"
                       placeholder="Eg. INR"
                       tabindex="3"
                       maxlength="5"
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
                           step="0.01"
                           name="rate"
                           id="rate"
                           class="form-control"
                           placeholder="0.00"
                           tabindex="4"
                           required>

                    <span class="input-group-text">
                        Rate
                    </span>

                </div>

            </div>

            <!-- Remark -->
            <div class="col-12">

                <label class="form-label fw-bold">
                    Remark
                </label>

                <textarea
                    name="remark"
                    id="remark"
                    rows="4"
                    class="form-control"
                    placeholder="Enter Remark (Optional)"
                    tabindex="5"></textarea>

            </div>

        </div>

    </div>

</div>

<div class="text-end">

    <button type="submit"
            id="add"
            class="btn btn-primary">

        <i class="fa fa-save"></i>
        Save Currency

    </button>

</div>

</form>

</div>
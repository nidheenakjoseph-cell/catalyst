<style>	
	.enquiry-header{
    background:#42A5F5;
    color:#fff;
    padding:15px 20px;
    border-radius:12px 12px 0 0;
    font-size:18px;
    font-weight:600;
}

.card{
    border-radius:12px;
}

.table thead th{
    background:#E3F2FD;
    color:#1565C0;
    font-weight:600;
    text-align:center;
    vertical-align:middle;
}

.table tbody td{
    vertical-align:middle;
    padding:12px;
}

.form-control,
.form-select{
    height:40px;
    border-radius:8px;
}

.select2-container--default .select2-selection--single{
    height:40px !important;
    border-radius:8px !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered{
    line-height:38px !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow{
    height:38px !important;
}

.btn-outline-danger{
    border-radius:8px;
}

.table-hover tbody tr:hover{
    background:#F5FAFF;
}
</style>
<div class="card shadow-sm border-0 mt-4">

    <div class="card-header enquiry-header d-flex align-items-center">
        <i class="fa fa-shopping-cart me-2"></i>
        <h5 class="mb-0">Trading Products</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle text-center mb-0" id="tab_logic">

                <thead class="table-primary">

                    <tr>
                        <th width="70%">Product</th>
                        <th width="20%">Quantity</th>
                        <th width="10%">Action</th>
                    </tr>

                </thead>

                <tbody id="mytbbody">

                    <tr id="addr0">

                        <td>

                            <select class="form-select select2"
                                    id="product_id0"
                                    name="product_id[]"
                                    style="width:100%;">

                                <option value="">Select Product</option>

                                <?php foreach($products as $s){ ?>

                                    <option value="<?php echo $s->product_id; ?>">
                                        <?php echo $s->product_description;?>
                                    </option>

                                <?php } ?>

                            </select>

                        </td>

                        <td>

                            <input
                                type="number"
                                class="form-control text-center trading_qty"
                                id="trading_qty0"
                                name="trading_qty[]"
                                placeholder="Qty">

                        </td>

                        <td>

                            <button
                                type="button"
                                class="btn btn-outline-danger btn-sm"
                                onclick="remove_row(0)"
                                title="Delete Row">

                                <i class="fa fa-trash"></i>

                            </button>

                        </td>

                    </tr>

                    <tr id="addr1"></tr>

                </tbody>

            </table>

        </div>

    </div>

</div>
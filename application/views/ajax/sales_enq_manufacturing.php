<style>
	.enquiry-header{
    background:#42A5F5;
    color:#fff;
    padding:15px 20px;
    border-radius:12px 12px 0 0;
    font-size:18px;
    font-weight:600;
}

.table thead th{
    background:#E3F2FD;
    color:#1565C0;
    text-align:center;
    font-weight:600;
}

.table tbody td{
    vertical-align:middle;
    padding:12px;
}

.form-control,
.form-select{
    border-radius:8px;
    height:40px;
}

.btn-outline-danger{
    border-radius:8px;
}

.table-hover tbody tr:hover{
    background:#F8FBFF;
}
</style>	
<div class="card shadow-sm border-0 mt-4">

    <div class="card-header enquiry-header d-flex align-items-center">
        <i class="fa fa-cogs me-2"></i>
        <h5 class="mb-0">Manufacturing Products</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle text-center mb-0" id="tab_logic">

                <thead class="table-primary">

                    <tr>
                        <th width="35%">Product</th>
                        <th width="12%">Length (mm)</th>
                        <th width="12%">Height (mm)</th>
                        <th width="16%">Colour</th>
                        <th width="10%">Qty</th>
                        <th width="8%">Action</th>
                    </tr>

                </thead>

                <tbody id="mytbbody">

                    <tr id="addr0">

                        <td>

                            <select
                                class="form-select select2"
                                id="product_id0"
                                name="product_id[]"
                                onchange="get_trading_product_info(0)"
                                style="width:100%;">

                                <option value="">Select Product</option>

                                <?php foreach($products as $s){ ?>

                                    <option value="<?php echo $s->product_id; ?>">
                                        <?php echo $s->product_code; ?>
                                    </option>

                                <?php } ?>

                            </select>

                            <input type="hidden"
                                   name="desc[]"
                                   id="desc0">

                        </td>

                        <td>

                            <input
                                type="number"
                                class="form-control text-center"
                                id="manf_length0"
                                name="manf_length[]"
                                placeholder="Length">

                        </td>

                        <td>

                            <input
                                type="number"
                                class="form-control text-center"
                                id="manf_height0"
                                name="manf_height[]"
                                placeholder="Height">

                        </td>

                        <td>

                            <input
                                type="text"
                                class="form-control"
                                id="manf_color0"
                                name="manf_color[]"
                                placeholder="Colour">

                        </td>

                        <td>

                            <input
                                type="number"
                                class="form-control text-center manf_qty"
                                id="manf_qty0"
                                name="manf_qty[]"
                                placeholder="Qty">

                        </td>

                        <td>

                            <button
                                type="button"
                                class="btn btn-outline-danger btn-sm"
                                onclick="remove_row(0)"
                                title="Delete">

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
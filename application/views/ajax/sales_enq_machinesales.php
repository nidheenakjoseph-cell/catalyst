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

.btn-outline-danger{
    border-radius:8px;
}

.table-hover tbody tr:hover{
    background:#F8FBFF;
}
</style>
<?php
$machine_sales_brands = array();
foreach ($products as $s) {
    $brand_name = trim((string)$s->brand);
    if ($brand_name !== '' && !in_array($brand_name, $machine_sales_brands, true)) {
        $machine_sales_brands[] = $brand_name;
    }
}
sort($machine_sales_brands);
?>

<div class="card shadow-sm border-0 mt-4">

    <div class="card-header enquiry-header d-flex align-items-center">
        <i class="fa fa-industry me-2"></i>
        <h5 class="mb-0">Machine Sales Products</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle text-center mb-0" id="tab_logic">

                <thead class="table-primary">

                    <tr>
                        <th width="15%">Brand</th>
                        <th width="25%">Product</th>
                        <th width="20%">Description</th>
                        <th width="12%">Model</th>
                        <th width="12%">Capacity</th>
                        <th width="8%">Qty</th>
                        <th width="8%">Action</th>
                    </tr>

                </thead>

                <tbody id="mytbbody">

                    <tr id="addr0">

                        <!-- Brand -->

                        <td>

                            <select
                                class="form-select select2"
                                id="brand_id0"
                                name="brand_select[]"
                                onchange="populateMachineSalesProducts(0)"
                                style="width:100%;">

                                <option value="">Select Brand</option>

                                <?php foreach($machine_sales_brands as $brand_name){ ?>

                                    <option value="<?php echo htmlspecialchars($brand_name, ENT_QUOTES); ?>">
                                        <?php echo htmlspecialchars($brand_name, ENT_QUOTES); ?>
                                    </option>

                                <?php } ?>

                            </select>

                        </td>

                        <!-- Product -->

                        <td>

                            <select
                                class="form-select select2"
                                id="product_id0"
                                name="product_id[]"
                                onchange="get_trading_product_info(0)"
                                style="width:100%;">

                                <option value="">Select Product</option>

                            </select>

                        </td>

                        <!-- Description -->

                        <td>

                            <input
                                type="text"
                                class="form-control"
                                id="desc0"
                                name="desc[]"
                                placeholder="Description"
                                readonly>

                        </td>

                        <!-- Model -->

                        <td>

                            <input
                                type="text"
                                class="form-control text-center"
                                id="model0"
                                name="model[]"
                                placeholder="Model"
                                readonly>

                        </td>

                        <!-- Capacity -->

                        <td>

                            <input
                                type="text"
                                class="form-control text-center"
                                id="capacity0"
                                name="capacity[]"
                                placeholder="Capacity"
                                readonly>

                        </td>

                        <!-- Hidden Brand -->

                        <input
                            type="hidden"
                            id="brand0"
                            name="brand[]">

                        <!-- Quantity -->

                        <td>

                            <input
                                type="number"
                                class="form-control text-center ms_qty"
                                id="trading_qty0"
                                name="trading_qty[]"
                                placeholder="Qty">

                        </td>

                        <!-- Delete -->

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
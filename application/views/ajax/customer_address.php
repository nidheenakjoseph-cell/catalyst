<style>
	.form-switch .form-check-input {
		width: 3rem;
		height: 1.5rem;
		cursor: pointer;
	}

	.form-switch .form-check-label {
		font-size: 14px;
		font-weight: 600;
	}

	.card-header h5 {
		font-size: 17px;
	}

	.col-form-label {
		font-weight: 600;
	}
</style>
<?php $i = 51;
foreach ($records as $row) { ?>
	<h6>Customer Billing Address</h6>
	<div class="form-group row">
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Address:</label>
		<div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
			<input type="text" id="billing_addr1" name="billing_addr1" class="form-control col-sm-2 form-control-sm" placeholder="write billing address" tabindex="14" value="<?php echo $row->billing_address; ?>">
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-2 control-label">City:</label>
		<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4">
			<input id="billing_city" name="billing_city" type="text" class="form-control col-sm-2 form-control-sm" tabindex="15" value="<?php echo $row->billing_city; ?>" />
		</div>
		<label class="col-sm-2 control-label">State:</label>
		<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4">
			<input id="billing_state" name="billing_state" type="text" class="form-control col-sm-2 form-control-sm" tabindex="16" value="<?php echo $row->billing_state; ?>" />
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-2 control-label">PO Box:</label>
		<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4">
			<input id="billing_po" name="billing_po" type="text" tabindex="17" class="form-control col-sm-2 form-control-sm" value="<?php echo $row->billing_po_box; ?>" />
		</div>
		<label class="col-sm-2 control-label">Country:</label>
		<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4">
			<input id="billing_country" name="billing_country" type="text" tabindex="18" class="form-control col-sm-2 form-control-sm" value="<?php echo $row->billing_country; ?>" />
		</div>
	</div>
	<div class="card shadow-sm border-0 mb-4">

		<div class="card-header bg-light d-flex justify-content-between align-items-center">

			<h5 class="mb-0">
				<i class="fa fa-truck text-primary"></i>
				Customer Shipping Address
			</h5>

			<div class="form-check form-switch mb-0">
				<input class="form-check-input"
					type="checkbox"
					id="copy_address"
					onclick="copy_billing_address()">

				<label class="form-check-label fw-bold ms-2"
					for="copy_address">
					Same As Billing
				</label>
			</div>

		</div>

		<div class="card-body">
			<div class="form-group row mb-3">
				<label class="col-lg-2 col-form-label fw-bold">Address</label>
				<div class="col-lg-10">
					<input type="text"
						id="shipping_addr1"
						name="shipping_addr1"
						class="form-control form-control-sm"
						value="<?php echo $row->shipping_address; ?>">
				</div>
			</div>

			<div class="form-group row mb-3">

				<label class="col-lg-2 col-form-label fw-bold">City</label>
				<div class="col-lg-4">
					<input type="text"
						id="shipping_city"
						name="shipping_city"
						class="form-control form-control-sm"
						value="<?php echo $row->shipping_city; ?>">
				</div>

				<label class="col-lg-2 col-form-label fw-bold">State</label>
				<div class="col-lg-4">
					<input type="text"
						id="shipping_state"
						name="shipping_state"
						class="form-control form-control-sm"
						value="<?php echo $row->shipping_state; ?>">
				</div>

			</div>

			<div class="form-group row mb-0">

				<label class="col-lg-2 col-form-label fw-bold">PO Box</label>
				<div class="col-lg-4">
					<input type="text"
						id="shipping_po"
						name="shipping_po"
						class="form-control form-control-sm"
						value="<?php echo $row->shipping_po_box; ?>">
				</div>

				<label class="col-lg-2 col-form-label fw-bold">Country</label>
				<div class="col-lg-4">
					<input type="text"
						id="shipping_country"
						name="shipping_country"
						class="form-control form-control-sm"
						value="<?php echo $row->shipping_country; ?>">
				</div>

			</div>

		</div>
	</div>

	<div class="form-group row">
		<table class="table table-bordered table-hover" id="tab_logic">
			<thead>
				<tr>
					<th title="Item">Select</th>
					<th title="Item">Customer Contact Person</th>
					<th title="Item">Mobile Number</th>
					<th title="Item">Email Id</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($cp_list)) {
					foreach ($cp_list as $r) { ?>
						<tr>
							<td>
								<input type='radio' name='cp_select' value='<?php echo $r->cp_id; ?>' checked />
								<input type="hidden" name="cp_new<?php echo $r->cp_id; ?>" value='0' />
							</td>
							<td><input type="text" name="cp_name<?php echo $r->cp_id; ?>" id="cp_name" class="form-control" placeholder="" value="<?php echo $r->cp_name; ?>"></td>
							<td><input type="text" name="cp_mobile<?php echo $r->cp_id; ?>" id="cp_mobile" class="form-control" placeholder="" value="<?php echo $r->cp_mobile; ?>"></td>
							<td><input type="email" name="cp_email<?php echo $r->cp_id; ?>" id="cp_email" class="form-control" placeholder="" value="<?php echo $r->cp_email; ?>">
								<input type="hidden" name="trans_id[]" value="<?php echo $r->cp_id; ?>">
							</td>
							<!--<td>
						<a  href="javascript:confirmcancel(<?php echo $r->cp_id; ?>)" title="Delete" class="btn btn-xs bg-orange"><span class="fa fa-trash"></span></a></td>-->
						</tr>
					<?php  } ?>

					<tr>
						<td>
							<input type='radio' name='cp_select' value='0' />
							<input type="hidden" name="cp_new0" value='1' />
						</td>
						<td><input type="text" name="cp_name0" id="cp_name" tabindex='2' class="form-control" placeholder=""></td>
						<td><input type="text" name="cp_mobile0" id="cp_mobile" tabindex='3' class="form-control" placeholder=""></td>
						<td><input type="email" name="cp_email0" id="cp_email" tabindex='3' class="form-control" placeholder=""></td>
					</tr>
				<?php
				} else { ?>
					<tr>
						<td>
							<input type='radio' name='cp_select' value='0' />
							<input type="text" name="cp_new0" value='1' />
						</td>
						<td><input type="text" name="cp_name0" id="cp_name" tabindex='2' class="form-control" placeholder=""></td>
						<td><input type="text" name="cp_mobile0" id="cp_mobile" tabindex='3' class="form-control" placeholder=""></td>
						<td><input type="email" name="cp_email0" id="cp_email" tabindex='3' class="form-control" placeholder=""></td>
					</tr>
				<?php  } ?>
			</tbody>
		</table>
	</div>

<?php $i++;
} ?>
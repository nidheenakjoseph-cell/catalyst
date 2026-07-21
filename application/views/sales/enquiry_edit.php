<style>
	.select2Width {
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
		max-width: 320px !important;
		min-width: 320px !important;
	}

	/* Card */

	.card {
		border: none;
		border-radius: 12px;
		box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
	}

	.card-header {
		font-weight: 600;
		font-size: 15px;
	}

	.enquiry-header {
		background: #4FC3F7 !important;
		color: #fff;
	}

	/* Inputs */

	.form-control,
	.form-select {
		border-radius: 8px;
		min-height: 38px;
	}

	/* Table */

	.table thead th{
		background:#4FC3F7 !important;
		color:#fff !important;
		font-weight:600;
		vertical-align:middle;
	}

	.table td {
		vertical-align: middle;
	}

	.table-hover tbody tr:hover {
		background: #f5faff;
	}

	/* Buttons */

	.btn {
		border-radius: 8px;
	}

	.btn-primary {
		padding: 8px 24px;
	}

	/* Select2 */

	.select2-container .select2-selection--single {
		height: 38px !important;
		border-radius: 8px !important;
	}

	.select2-container--default .select2-selection--single .select2-selection__rendered {
		line-height: 36px !important;
	}

	.select2-container--default .select2-selection--single .select2-selection__arrow {
		height: 36px !important;
	}
</style>
<div class="card shadow-sm border-0">

	<div class="card-header enquiry-header text-white">
		<h4 class="mb-0">
			<i class="fa fa-edit"></i>
			Edit Sales Enquiry
		</h4>
	</div>

	<div class="card-body">

		<form id="main" method="post" action="<?php echo base_url() . 'index.php/Sales/update_enquiry_data'; ?>" autocomplete="off" enctype="multipart/form-data">
			<?php foreach ($records as $row) : ?>
				<hr>
				<div class="form-group row">
					<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Enquiry Code <span style="color: red;"> * </span></label>
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
						<input type="text" class="form-control form-control-sm" id="enq_date" name="enq_date" value="<?php echo $row->enquiry_code; ?>" readonly tabindex=1>
					</div>
				</div>
				<hr>
				<div class="form-group row">
					<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Enquiry Date <span style="color: red;"> * </span></label>
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3" role='group'>
						<div class="input-group date datepicker1">
							<input type="text" class="form-control form-control-sm" id="enq_date" name="enq_date" value="<?php echo date('d-m-Y', strtotime($row->enq_date)); ?>" tabindex=1>
							<div class="input-group-addon">
								<i class="fa fa-calendar"></i>
							</div>
						</div>
					</div>

				</div>
				<hr>
				<div class="form-group row">
					<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Select Customer<span style="color: red;"> * </span></label>
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
						<a title="View customer details" target='blank' href="<?php echo base_url() . 'index.php/Users/edit_customer/' . $row->cust_id; ?>"><?php echo $row->cust_code . ' ' . $row->cust_name; ?></a>
					</div>
					<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Enquiry Type <span style="color: red;"> * </span></label>
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
						<select tabindex="4" class="form-select form-control-sm " id="enquiry_type" name="enquiry_type" disabled>
							<option value="">Select</option>
							<option <?php if ($row->enq_type == '1') echo 'selected'; ?> value="1">Trading</option>
							<option <?php if ($row->enq_type == '2') echo 'selected'; ?> value="2">Manufacturing</option>
							<option <?php if ($row->enq_type == '3') echo 'selected'; ?> value="3">Machine Sales</option>
						</select>
						<input type='hidden' id="enq_type" name="enq_type" value='<?php echo $row->enq_type; ?>' />
					</div>
				</div>
				<hr>
				<div class="form-group row">
					<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Client Ref </label>
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
						<input type="text" class="form-control form-control-sm" id="client_ref" name="client_ref" value="<?php echo $row->client_ref; ?>" tabindex=1>
					</div>
					<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Remark/Comments</label>
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
						<input type='text' tabindex="7" class="form-control form-control-sm" id="remark" name="remark" value="<?php echo $row->remark; ?>" />
					</div>
				</div>
				<hr>
				<div class="form-group row">
					<?php
					if ($row->enq_type == '2') { ?>
						<table class="table table-bordered table-hover align-middle" id="tab_logic">
							<thead>
								<tr>

									<th width='30%'>sSelect Product</th>
									<th width='20%'>Length(MM)</th>
									<th width='20%'>Height(MM)</th>
									<th width='20%'>Colour</th>
									<th width='20%'>Quantity</th>
									<th width='10%'><?php if ($edit_flag == 1) { ?><a id="add_row_manf" title="Add" class="btn btn-primary btn-sm"><span class="fa fa-plus"></span></a><?php } ?></th>

									</th>
								</tr>
							</thead>
							<tbody id="mytbbodyf">
								<?php $i = 5001;
								foreach ($trans_records as $r) : ?>
									<tr id='addrf0'>
										<td>
											<select tabindex="11" class="form-select form-control-sm select2 select2Width" id="product_id<?php echo $i; ?>" name="product_id[]" onchange="get_trading_product_info(<?php echo $i; ?>)">
												<option value="">Select Code</option>
												<?php foreach ($products as $s) { ?>
													<option <?php if ($s->product_id == $r->product_id) echo 'selected'; ?> value="<?php echo $s->product_id; ?>"><?php echo $s->product_code; ?></option>
												<?php } ?>
											</select>

											<?php //foreach($products as $s) { if($s->product_id==$r->product_id) {
											?>
											<input type="hidden" name="desc[]" id="desc<?php echo $i; ?>" tabindex='16' class="form-control form-control-sm" placeholder="" readonly="true">
											<?php //}}
											?>
										</td>
										<td>
											<input type="number" name="manf_length[]" id="manf_length<?php echo $i; ?>" tabindex='10' class="form-control form-control-sm" value="<?php echo $r->manf_length; ?>" required>
											<input type="hidden" name="trans_id[]" value="<?php echo $r->trans_id; ?>">
										</td>
										<td>

											<input type="number" name="manf_height[]" id="manf_height<?php echo $i; ?>" tabindex='10' class="form-control form-control-sm" value="<?php echo $r->manf_height; ?>" required>
											<input type="hidden" name="trans_id[]" value="<?php echo $r->trans_id; ?>">
										</td>
										<td>
											<input type="text" name="manf_color[]" id="manf_color<?php echo $i; ?>" tabindex='10' class="form-control form-control-sm" value="<?php echo $r->manf_color; ?>" required>
											<input type="hidden" name="trans_id[]" value="<?php echo $r->trans_id; ?>">
										</td>
										<td>
											<input type="number" name="manf_qty[]" id="manf_qty<?php echo $i; ?>" tabindex='10' class="form-control form-control-sm manf_qty" value="<?php echo $r->quantity; ?>" required>
											<input type="hidden" name="trans_id[]" value="<?php echo $r->trans_id; ?>">
										</td>

										<td>
										<td><a id='delete_row' title="Delete" onclick='remove_row(0)' class="btn btn-danger btn-sm remove1"><span class="fa fa-trash"></span></a></td>
									</tr>
								<?php $i++;
								endforeach; ?>

								<tr id='addrf1'></tr>
							</tbody>
						</table>
					<?php } else if ($row->enq_type == '3') {
					?>
						<table class="table table-bordered table-hover align-middle" id="tab_logic">
							<thead>
								<tr>

									<th width='15%'>Select Product</th>
									<th width='15%'>Brand</th>
									<th width='20%'>Description</th>
									<th width='15%'>Model</th>
									<th width='15%'>Capacity</th>
									<th width='15%'>Quantity</th>

									<th width='10%'>
										<?php if ($edit_flag == 1) { ?><a id="add_row" title="Add" class="btn btn-primary btn-sm"><span class="fa fa-plus"></span></a><?php } ?></th>
								</tr>
							</thead>
							<tbody id="mytbbody">
								<?php $i = 50001;
								foreach ($trans_records as $r) : ?>
									<tr>
										<td>
											<select tabindex="11" class="form-select form-control-sm select2 select2Width" id="product_id<?php echo $i; ?>" name="product_id[]" onchange="get_trading_product_info(<?php echo $i; ?>)">
												<option value="">Select Code</option>
												<?php foreach ($products as $s) { ?>
													<option <?php if ($s->product_id == $r->product_id) echo 'selected'; ?> value="<?php echo $s->product_id; ?>"><?php echo $s->product_code; ?></option>
												<?php } ?>
											</select>

										</td>
										<td><input type="text" name="brand[]" id="brand0" tabindex='14' class="form-control form-control-sm" value="<?php echo $r->brand; ?>"></td>
										<td><input type="text" name="desc[]" id="desc0" tabindex='15' class="form-control form-control-sm" value="<?php echo $r->quantity; ?>"></td>
										<td><input type="text" name="model[]" id="model0" tabindex='16' class="form-control form-control-sm" value="<?php echo $r->model; ?>"></td>
										<td><input type="text" name="capacity[]" id="capacity0" tabindex='16' class="form-control form-control-sm" value="<?php echo $r->capacity; ?>"></td>

										<td>
											<input type="number" name="trading_qty[]" id="trading_qty0" tabindex='10' class="form-control form-control-sm ms_qty" value="<?php echo $r->quantity; ?>" required>
											<input type="hidden" name="trans_id[]" value="<?php echo $r->trans_id; ?>">
										</td>

										<td><a id='delete_row' title="Delete" onclick='remove_row(0)' class="btn btn-danger btn-sm remove1"><span class="fa fa-trash"></span></a></td>
									</tr>
								<?php $i++;
								endforeach; ?>

								<tr id='addr1'></tr>
							</tbody>
						</table>
					<?php } else {
					?>
						<table class="table table-bordered table-hover align-middle" id="tab_logic">
							<thead>
								<tr>

									<th width='60%' title="Item">Items</th>
									<th width='20%' title="Item">Quantity</th>
									<th width='10%'>
										<?php if ($edit_flag == 1) { ?><a id="add_row" title="Add" class="btn btn-primary btn-sm"><span class="fa fa-plus"></span></a><?php } ?></th>
								</tr>
							</thead>
							<tbody id="mytbbody">
								<?php $i = 50001;
								foreach ($trans_records as $r) : ?>
									<tr>
										<td>
											<select tabindex="11" class="form-select form-control-sm select2 select2Width" id="product_id<?php echo $i; ?>" name="product_id[]" onchange="get_trading_product_info(<?php echo $i; ?>)">
												<option value="">Select Code</option>
												<?php foreach ($products as $s) { ?>
													<option <?php if ($s->product_id == $r->product_id) echo 'selected'; ?> value="<?php echo $s->product_id; ?>"><?php echo $s->product_description; ?></option>
												<?php } ?>
											</select>

										</td>
										<td>
											<input type="number" name="trading_qty[]" id="trading_qty0" tabindex='10' class="form-control form-control-sm trading_qty" value="<?php echo $r->quantity; ?>" required>
											<input type="hidden" name="trans_id[]" value="<?php echo $r->trans_id; ?>">
										</td>

										<td><a id='delete_row' title="Delete" onclick='remove_row(0)' class="btn btn-danger btn-sm remove1"><span class="fa fa-trash"></span></a></td>
									</tr>
								<?php $i++;
								endforeach; ?>

								<tr id='addr1'></tr>
							</tbody>
						</table>
					<?php } ?>
				</div>
				<hr>

				<div class="form-group row">

					<label class="col-xs-12 col-sm-2 col-md-2 col-lg-3 col-form-label">Other Document(PDF/PNG/JPEG) </label>
					<div class="col-xs-12 col-sm-9 col-md-2 col-lg-3">
						<input type='file' tabindex="501" class="form-control form-control-sm" id="other_file" name="other_file" placeholder="" />
						<?php if ($row->other_file != '') { ?>
							<a download href="<?php echo base_url() . 'public/uploaded_documents/' . $row->other_file; ?>"><?php echo $row->other_file; ?></a>
						<?php } ?>
						<?php
						if ($row->other_file != '') {
							$file = base_url() . 'public/uploaded_documents/' . $row->other_file;
							$ext = strtolower(pathinfo($row->other_file, PATHINFO_EXTENSION));

							if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
								echo '<img src="' . $file . '" width="250" class="img-thumbnail"><br><br>';
							} elseif ($ext == 'pdf') {
								echo '<iframe src="' . $file . '" width="100%" height="500px"></iframe><br>';
							}

							echo '<a href="' . $file . '" target="_blank">Open File</a>';
						}
						?>
					</div>
					<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Sales Person:</label>
					<div class="col-xs-12 col-sm-9 col-md-2 col-lg-3">
						<select tabindex="1" class="form-select form-control-sm select2" id="user_id" name="user_id" required style='width:155px'>
							<option value="">Select</option>
							<?php foreach ($user_records as $s) { ?>
								<option <?php if ($row->sales_person == $s->user_id) echo 'selected'; ?> value="<?php echo $s->user_id ?>"><?php echo $s->user_name; ?></option>
							<?php } ?>
						</select>
					</div>
				</div>



	</div>
	<hr>
	<div class="form-group row">
		<hr>

		<div class="d-flex justify-content-between align-items-center">

			<div>
				<?php if ($edit_flag == 1) { ?>

					<label class="mb-0">
						<input type="checkbox"
							name="create_revision"
							id="create_revision"
							value="1">

						Create New Revision

					</label>

				<?php } ?>
			</div>

			<div>

				<input type="hidden" name="id" value="<?php echo $row->enquiry_id; ?>">

				<input type="hidden" name="revision" value="<?php echo $row->revision; ?>">

				<button type="submit"
					id="edit"
					class="btn btn-primary">

					<i class="fa fa-save"></i>

					Update Enquiry

				</button>

			</div>

		</div>
	</div>
<?php endforeach; ?>


</div>
</div>

<script>
	$(document).ready(function() {

	$("#add_row").on("click", function (e) {
			e.preventDefault();

			var currentRow = $("#mytbbody tr:last");

			addNewRow2(currentRow);
		});

		var enq_type = document.getElementById("enquiry_type").value;
		$(document).keypress(function(event) {
			if (event.which == 13) {
				if ($(event.target).is('input, select')) {
					event.preventDefault();
				}
			}
		});

		$(document).keyup(function(e) {
			if ($(".manf_qty").is(":focus") && e.keyCode == 13) {
				var currentRow = $(".manf_qty:focus").closest('tr');
				addNewRow(currentRow);
			} else if (($(".ms_qty").is(":focus") && e.keyCode == 13)) {
				var currentRow = $(".ms_qty:focus").closest('tr');
				addNewRow3(currentRow);
			} else if (($(".trading_qty").is(":focus") && e.keyCode == 13)) {
				var currentRow = $(".trading_qty:focus").closest('tr');
				addNewRow2(currentRow);
			}

		});
		var i = 1;

		function addNewRow(row) {
			var newRowHtml = '<tr id="addr' + i + '">' +
				'<td>' +
				'<select class="form-select form-control-sm select2 col-lg-2" name="product_id[]" id="product_id' + i + '" onchange="get_trading_product_info(' + i + ')">' +
				'<option value="">Select</option>';

			<?php foreach ($products2 as $s): ?>
				newRowHtml += '<option value="<?php echo $s->product_id; ?>"><?php echo $s->product_code; ?></option>';
			<?php endforeach; ?>

			newRowHtml += '</select><br/><input type="hidden" name="desc[]" id="desc' + i + '"  class="form-control form-control-sm" readonly="true"></td>' +
				'<td><input type="number" name="manf_length[]" id="manf_length' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
				'<td><input type="number" name="manf_height[]" id="manf_height' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
				'<td><input type="text" name="manf_color[]" id="manf_color' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
				'<td><input type="number" name="manf_qty[]" id="manf_qty' + i + '" class="form-control form-control-sm manf_qty" placeholder=""></td>' +
				'<td><a onclick="remove_row(' + i + ')" class="btn btn-danger btn-sm remove1" title="Delete"><span class="fa fa-trash"></span></a></td>' +
				'</tr>';

			row.after(newRowHtml);
			i++;
		}


		function addNewRow2(row) {
			var i = $('tr').length;
			var newRowHtml = '<tr id="addr' + i + '">' +

				'<td><select tabindex="11" class="form-select form-control-sm select2" id="product_id' + i + '" name="product_id[]" onchange="get_trading_product_info(' + i + ')" style="width:400px;">' +
				'<option value="">Select</option>';

			<?php foreach ($products1 as $s): ?>
				newRowHtml += '<option value="<?php echo $s->product_id; ?>"><?php echo $s->product_description; ?></option>';
			<?php endforeach; ?>

			newRowHtml += '</select></td>' +
				'<td><input type="number" name="trading_qty[]" id="trading_qty' + i + '" tabindex="14" class="form-control form-control-sm trading_qty" placeholder=""></td>' +
				'<td><a onclick="remove_row(' + i + ')" class="btn btn-danger btn-sm remove1" title="Delete"><span class="fa fa-trash"></span></a></td>' +
				'</tr>';

			row.after(newRowHtml); // Append new row after current row
			$('.select2').select2(); // Initialize select2 if needed
			i++; // Increment row index
		}

		function addNewRow3(row) {
			var i = $('tr').length;
			var newRowHtml = '<tr id="addr' + i + '">' +
				'<td><select tabindex="11" class="form-select form-control-sm select2" id="product_id' + i + '" name="product_id[]" onchange="get_trading_product_info(' + i + ')" >' +
				'<option value="">Select</option>';

			<?php foreach ($products3 as $s): ?>
				newRowHtml += '<option value="<?php echo $s->product_id; ?>"><?php echo $s->product_code; ?></option>';
			<?php endforeach; ?>

			newRowHtml += '</select></td>' +
				'<td><input type="text" name="brand[]" id="brand' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
				'<td><input type="text" name="desc[]" id="desc' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
				'<td><input type="text" name="model[]" id="model' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
				'<td><input type="text" name="capacity[]" id="capacity' + i + '" class="form-control form-control-sm" ></td>' +
				'<td><input type="number" name="trading_qty[]" id="trading_qty' + i + '" class="form-control form-control-sm ms_qty" placeholder=""></td>' +
				'<td><a onclick="remove_row(' + i + ')" class="btn btn-danger btn-sm remove1" title="Delete"><span class="fa fa-trash"></span></a></td>' +
				'</tr>';

			row.after(newRowHtml); // Append new row after current row
			$('.select2').select2(); // Initialize select2 if needed
		}

		$("#delete_row").click(function() {
			if (i > 1) {
				$("#addr" + (i - 1)).html('');
				i--;
			}
		});

	});

	function remove_row(append_id) {
		$('#addr' + append_id).attr("id", "addr" + append_id + "x");
		$('#addr' + append_id + "x").remove();
	}

	function get_product_info_old(append_id) {
		var product_id = document.getElementById("product_id" + append_id).value;
		if (product_id != '') {
			$.ajax({
				url: "<?php echo site_url('Product/ajax_get_product_details'); ?>",
				type: 'POST',
				data: {
					product_id: product_id
				},
				dataType: "json",
				success: function(msg) {
					document.getElementById("desc_old" + append_id).value = msg.product_description;
				}
			});
		}
	}

	function get_trading_product_info(append_id) {

		var product_id = document.getElementById("product_id" + append_id).value;
		var enq_type = document.getElementById("enquiry_type").value;

		if (product_id != '' && enq_type == '1') {
			$.ajax({
				url: "<?php echo site_url('Product/ajax_get_product_details'); ?>",
				type: 'POST',
				data: {
					product_id: product_id
				},
				dataType: "json",
				success: function(msg) {
					document.getElementById("desc" + append_id).value = msg.item_desc;
				}
			});
		} else if (product_id != '' && enq_type == '3') {

			$.ajax({
				url: "<?php echo site_url('Product/ajax_get_ms_product_details'); ?>",
				type: 'POST',
				data: {
					product_id: product_id
				},
				dataType: "json",
				success: function(msg) {
					document.getElementById("desc" + append_id).value = msg.item_desc;
					document.getElementById("brand" + append_id).value = msg.brand;
					document.getElementById("model" + append_id).value = msg.model;
				}
			});
		} else if (product_id != '' && enq_type == '2') {
			$.ajax({
				url: "<?php echo site_url('Product/ajax_get_manf_product_details'); ?>",
				type: 'POST',
				data: {
					product_id: product_id
				},
				dataType: "json",
				success: function(msg) {
					document.getElementById("desc" + append_id).value = msg.item_desc;
					document.getElementById("manf_length" + append_id).value = msg.length;
					document.getElementById("manf_height" + append_id).value = msg.height;
					document.getElementById("manf_color" + append_id).value = msg.colour;

				}
			});
		} else {
			document.getElementById("desc" + append_id).value = '';
		}
	}

	function confirmcancel(id) {
		var r = confirm("Are you sure you want to Delete Record?");
		if (r == true) {
			$.ajax({
				url: "<?php echo base_url() ?>index.php/Ajax/delete_record",
				type: "POST",
				data: {
					table_name: 'enquiry_transaction',
					where_key: 'trans_id',
					where_val: id
				},
				success: function(msg) {
					if (msg == 1) {
						alert("Record deleted");
						window.location.href = "<?php echo $_SERVER['PHP_SELF'] ?>";
					} else {
						alert("Can't Delete record. Data already used!!!");
					}
				},
			});
			return true;
		} else
			return false;

	}

	function p_check() {
		var checked = $('input[name="select_checkbox[]"]:checked').length;

		if (checked > 0) {
			document.getElementById("convert_excel").disabled = false;
			document.getElementById("rfq_div").style.display = 'block';
			$('#supplier_id').attr('required', true);
		} else {
			document.getElementById("convert_excel").disabled = true;
			document.getElementById("rfq_div").style.display = 'none';
			$('#supplier_id').attr('required', false);
		}

		var allVals = [];
		$(".case:checked").each(function() {
			allVals.push($(this).val());
		});
		document.getElementById("selected_tr").value = allVals;
	}
	// if all checkbox are selected, check the selectall checkbox and viceversa

	$('#selectall').click(function(event) {
		var checked = $('input[name="select_checkbox[]"]:checked');

		if (this.checked) {
			// Iterate each checkbox
			$('.case:checkbox').each(function() {
				this.checked = true;
				document.getElementById("convert_excel").disabled = false;
				document.getElementById("rfq_div").style.display = 'block';
				$('#supplier_id').attr('required', true);
			});
		} else {
			$('.case:checkbox').each(function() {
				this.checked = false;
				document.getElementById("convert_excel").disabled = true;
				document.getElementById("rfq_div").style.display = 'none';
				$('#supplier_id').attr('required', false);
			});
		}

		$('.case').on('click', function() {
			if ($('.case:checked').length == $('.case').length) {
				$('#select_checkbox').prop('checked', true);
			} else {
				$('#select_checkbox').prop('checked', false);
			}
		});

		var allVals = [];
		$(".case:checked").each(function() {
			allVals.push($(this).val());
		});
		document.getElementById("selected_tr").value = allVals;
	});

	function add_supllier_id() {
		var sid = document.getElementById("supplier_id").value;
		var user_id = document.getElementById("user_id").value;
		document.getElementById("sales_person").value = user_id;
		if (sid == '') {
			alert('Please Select Supplier');
			return false;
		} else {
			//var pterm= document.getElementById("term1").value;
			//var dterm= document.getElementById("term2").value;
			var remark = document.getElementById("terms").value;
			document.getElementById("supp_id").value = sid;
			// document.getElementById("pterm").value=pterm;
			// document.getElementById("dterm").value=dterm;
			document.getElementById("remark").value = remark;
			return true;
		}
	}
</script>
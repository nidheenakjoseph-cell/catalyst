<div class="container-fluid">

	<form id="main"
		method="post"
		action="<?php echo base_url() . 'index.php/Admin/add_company_records'; ?>"
		autocomplete="off"
		enctype="multipart/form-data">

		<?php foreach ($company_details as $row) { ?>

			<!-- ========================================= -->
			<!-- Page Title -->
			<!-- ========================================= -->

			<!-- <div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-primary text-white">

					<div class="d-flex justify-content-between align-items-center">

						<h4 class="mb-0">
							<i class="fa fa-building"></i>
							Company Settings
						</h4>

						<span class="badge bg-light text-dark">
							Update Company Information
						</span>

					</div>

				</div>

			</div> -->


			<!-- ========================================= -->
			<!-- Company Information -->
			<!-- ========================================= -->

			<div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-light">

					<h5 class="mb-0">
						<i class="fa fa-building text-primary"></i>
						Company Information
					</h5>

				</div>

				<div class="card-body">

					<!-- Company Name -->

					<div class="row mb-3">

						<label class="col-lg-2 col-form-label fw-bold">
							Company Name
							<span class="text-danger">*</span>
						</label>

						<div class="col-lg-10">

							<input
								type="text"
								name="company_name"
								id="company_name"
								class="form-control"
								value="<?php echo $row->company_name; ?>"
								placeholder="Enter Company Name"
								required>

						</div>

					</div>


					<!-- Address -->

					<div class="row mb-3">

						<label class="col-lg-2 col-form-label fw-bold">
							Address
							<span class="text-danger">*</span>
						</label>

						<div class="col-lg-10">

							<input
								type="text"
								name="company_address"
								id="company_address"
								class="form-control"
								value="<?php echo $row->company_address; ?>"
								placeholder="Enter Company Address"
								required>

						</div>

					</div>


					<!-- City -->

					<div class="row mb-3">

						<div class="col-lg-6">

							<div class="row">

								<label class="col-lg-4 col-form-label fw-bold">

									City

									<span class="text-danger">*</span>

								</label>

								<div class="col-lg-8">

									<input
										type="text"
										name="company_city"
										id="company_city"
										class="form-control"
										value="<?php echo $row->company_city; ?>"
										placeholder="Enter City"
										required>

								</div>

							</div>

						</div>


						<div class="col-lg-6">

							<div class="row">

								<label class="col-lg-4 col-form-label fw-bold">

									PO Box

									<span class="text-danger">*</span>

								</label>

								<div class="col-lg-8">

									<input
										type="text"
										name="company_pincode"
										id="company_pincode"
										class="form-control"
										value="<?php echo $row->company_pincode; ?>"
										placeholder="PO Box"
										required>

								</div>

							</div>

						</div>

					</div>


					<!-- Country -->

					<div class="row mb-3">

						<div class="col-lg-6">

							<div class="row">

								<label class="col-lg-4 col-form-label fw-bold">

									Country

									<span class="text-danger">*</span>

								</label>

								<div class="col-lg-8">

									<input
										type="text"
										name="company_country"
										id="company_country"
										class="form-control"
										value="<?php echo $row->company_country; ?>"
										placeholder="Country"
										required>

								</div>

							</div>

						</div>


						<div class="col-lg-6">

							<div class="row">

								<label class="col-lg-4 col-form-label fw-bold">

									TRN No

								</label>

								<div class="col-lg-8">

									<input
										type="text"
										name="company_trn"
										id="company_trn"
										class="form-control"
										value="<?php echo $row->company_TRN; ?>"
										placeholder="TRN Number">

								</div>

							</div>

						</div>

					</div>


					<!-- Email -->

					<div class="row mb-3">

						<div class="col-lg-6">

							<div class="row">

								<label class="col-lg-4 col-form-label fw-bold">

									Email

								</label>

								<div class="col-lg-8">

									<input
										type="email"
										name="company_email_id"
										id="company_email_id"
										class="form-control"
										value="<?php echo $row->company_email_id; ?>"
										placeholder="Email Address">

								</div>

							</div>

						</div>


						<div class="col-lg-6">

							<div class="row">

								<label class="col-lg-4 col-form-label fw-bold">

									Telephone

								</label>

								<div class="col-lg-8">

									<input
										type="text"
										name="company_telephone"
										id="company_telephone"
										class="form-control"
										value="<?php echo $row->company_telephone; ?>"
										placeholder="Telephone">

								</div>

							</div>

						</div>

					</div>


					<!-- Website -->

					<div class="row">

						<label class="col-lg-2 col-form-label fw-bold">

							Website

						</label>

						<div class="col-lg-10">

							<input
								type="text"
								name="website"
								id="website"
								class="form-control"
								value="<?php echo $row->company_website; ?>"
								placeholder="https://yourcompany.com">

						</div>

					</div>

				</div>

			</div>
			<!--
		     <div class="form-group row">
			
			<label class="col-sm-2 control-label">Logo</label>
			<div class="col-sm-4">
			  <input type="file" name="logo" id="logo" class="form-control"  placeholder=""  >
			</div>
		      </div>-->
			<!-- ====================================================== -->
			<!-- Company Bank Details -->
			<!-- ====================================================== -->

			<div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-light d-flex justify-content-between align-items-center">

					<h5 class="mb-0">
						<i class="fa fa-bank text-success"></i>
						Company Bank Details
					</h5>

					<button type="button"
						id="add_row"
						class="btn btn-success btn-sm">
						<i class="fa fa-plus"></i> Add Bank
					</button>

				</div>

				<div class="card-body p-0">

					<div class="table-responsive">

						<table class="table table-bordered table-hover align-middle mb-0"
							id="tab_logic">

							<thead class="table-primary">

								<tr>

									<th width="18%">Bank Name</th>

									<th width="18%">Account Number</th>

									<th width="18%">Branch</th>

									<th width="22%">IBAN</th>

									<th width="18%">SWIFT</th>

									<th width="6%" class="text-center">
										Action
									</th>

								</tr>

							</thead>

							<tbody id="mytbbody">

								<!-- Existing Bank Details -->

								<?php foreach ($bank_details as $r) { ?>

									<tr>

										<td>

											<input
												type="text"
												class="form-control form-control-sm"
												name="bname_old[]"
												value="<?php echo $r->bank_name; ?>"
												placeholder="Bank Name"
												required>

										</td>

										<td>

											<input
												type="text"
												class="form-control form-control-sm"
												name="bacc_old[]"
												value="<?php echo $r->bank_account; ?>"
												placeholder="Account Number">

										</td>

										<td>

											<input
												type="text"
												class="form-control form-control-sm"
												name="bbranch_old[]"
												value="<?php echo $r->bank_branch; ?>"
												placeholder="Branch">

										</td>

										<td>

											<input
												type="text"
												class="form-control form-control-sm"
												name="biban_old[]"
												value="<?php echo $r->bank_iban; ?>"
												placeholder="IBAN">

										</td>

										<td>

											<input
												type="text"
												class="form-control form-control-sm"
												name="bswift_old[]"
												value="<?php echo $r->bank_swift; ?>"
												placeholder="SWIFT">

										</td>

										<td class="text-center">

											<input
												type="hidden"
												name="trans_id[]"
												value="<?php echo $r->bid; ?>">

											<button
												type="button"
												onclick="confirmcancel(<?php echo $r->bid; ?>)"
												class="btn btn-danger btn-sm">

												<i class="fa fa-trash"></i>

											</button>

										</td>

									</tr>

								<?php } ?>


								<!-- New Row -->

								<tr id="addr0">

									<td>

										<input
											type="text"
											name="bname[]"
											class="form-control form-control-sm"
											placeholder="Bank Name">

									</td>

									<td>

										<input
											type="text"
											name="bacc[]"
											class="form-control form-control-sm"
											placeholder="Account Number">

									</td>

									<td>

										<input
											type="text"
											name="bbranch[]"
											class="form-control form-control-sm"
											placeholder="Branch">

									</td>

									<td>

										<input
											type="text"
											name="biban[]"
											class="form-control form-control-sm"
											placeholder="IBAN">

									</td>

									<td>

										<input
											type="text"
											name="bswift[]"
											class="form-control form-control-sm"
											placeholder="SWIFT">

									</td>

									<td class="text-center">

										<button
											type="button"
											onclick="remove_row(0)"
											class="btn btn-outline-danger btn-sm">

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

			<div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-light d-flex justify-content-between align-items-center">

					<h5 class="mb-0">
						<i class="fa fa-image text-primary"></i>
						Company Stamp Images
					</h5>

					<button type="button"
						id="add_new_row"
						class="btn btn-primary btn-sm">
						<i class="fa fa-plus"></i> Add Stamp
					</button>

				</div>

				<div class="card-body p-0">

					<div class="table-responsive">

						<table class="table table-bordered table-hover mb-0">

							<thead class="table-primary">

								<tr>

									<th width="35%">Stamp Name</th>

									<th width="55%">Image</th>

									<th width="10%" class="text-center">
										Action
									</th>

								</tr>

							</thead>

							<tbody id="mystamp">

								<!-- Existing Images -->

								<?php foreach ($stamp_details as $r) { ?>

									<tr>

										<td>

											<input type="text"
												class="form-control"
												name="image_name_old[]"
												value="<?php echo $r->stamp_name; ?>">

										</td>

										<td>

											<?php
											$binary = base64_decode(str_replace(" ", "+", $r->stamp_image));
											?>

											<img
												src="<?php if ($binary != '') echo 'data:;base64,' . base64_encode($binary); ?>"
												class="img-thumbnail"
												style="height:90px;">

										</td>

										<td class="text-center">

											<input type="hidden"
												name="img_id[]"
												value="<?php echo $r->img_id; ?>">

											<button
												type="button"
												class="btn btn-danger btn-sm"
												onclick="confirmcancel_image(<?php echo $r->img_id; ?>)">
												<i class="fa fa-trash"></i>
											</button>

										</td>

									</tr>

								<?php } ?>

								<!-- New Row -->

								<tr id="new_addr0">

									<td>

										<input
											type="text"
											class="form-control"
											name="image_name[]"
											placeholder="Stamp Name">

									</td>

									<td>

										<input
											type="file"
											class="form-control"
											name="stamp_image[]">

									</td>

									<td class="text-center">

										<button
											type="button"
											class="btn btn-outline-danger btn-sm remove-stamp">

											<i class="fa fa-trash"></i>

										</button>

									</td>

								</tr>

							</tbody>

						</table>

					</div>

				</div>

			</div>

			<!-- ====================================================== -->
			<!-- Company Digital Signatures -->
			<!-- ====================================================== -->

			<div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-light d-flex justify-content-between align-items-center">

					<h5 class="mb-0">
						<i class="fa fa-pencil-square-o text-success"></i>
						Company Digital Signatures (Positioned Persons)
					</h5>

					<button type="button"
						id="add_sig_row"
						class="btn btn-success btn-sm">
						<i class="fa fa-plus"></i> Add Signature
					</button>

				</div>

				<div class="card-body p-0">

					<div class="table-responsive">

						<table class="table table-bordered table-hover mb-0">

							<thead class="table-primary">

								<tr>

									<th width="20%">Person Name</th>

									<th width="20%">Position / Designation</th>

									<th width="25%">Digital Signature Image</th>

									<th width="25%">Include In Documents</th>

									<th width="10%" class="text-center">
										Action
									</th>

								</tr>

							</thead>

							<tbody id="mysignature">

								<!-- Existing Digital Signatures -->

								<?php if (!empty($digital_signatures)) {
									foreach ($digital_signatures as $sig) { ?>

									<tr>

										<td>

											<input type="text"
												class="form-control form-control-sm"
												name="sig_person_name_old[]"
												value="<?php echo htmlspecialchars($sig->person_name); ?>"
												placeholder="Person Name (e.g. John Doe)"
												required>

										</td>

										<td>

											<input type="text"
												class="form-control form-control-sm"
												name="sig_designation_old[]"
												value="<?php echo htmlspecialchars($sig->designation); ?>"
												placeholder="Designation (e.g. Director, Manager)"
												required>

										</td>

										<td>

											<?php
											$sig_binary = base64_decode(str_replace(" ", "+", $sig->signature_image));
											if (!empty($sig_binary)) { ?>
												<div class="mb-1">
													<img src="data:image/png;base64,<?php echo base64_encode($sig_binary); ?>"
														class="img-thumbnail"
														style="height:60px; max-width:180px;">
												</div>
											<?php } ?>
											<input type="file"
												class="form-control form-control-sm"
												name="sig_image_old[]"
												accept="image/*">

										</td>

										<td>

											<div class="form-check">
												<input class="form-check-input" type="checkbox" name="sig_show_warranty_old[<?php echo $sig->sig_id; ?>]" value="1" id="warr_<?php echo $sig->sig_id; ?>" <?php echo ($sig->show_in_warranty == 1) ? 'checked' : ''; ?>>
												<label class="form-check-label" for="warr_<?php echo $sig->sig_id; ?>">Warranty</label>
											</div>

											<div class="form-check">
												<input class="form-check-input" type="checkbox" name="sig_show_quotation_old[<?php echo $sig->sig_id; ?>]" value="1" id="quot_<?php echo $sig->sig_id; ?>" <?php echo ($sig->show_in_quotation == 1) ? 'checked' : ''; ?>>
												<label class="form-check-label" for="quot_<?php echo $sig->sig_id; ?>">Quotation</label>
											</div>

											<div class="form-check">
												<input class="form-check-input" type="checkbox" name="sig_show_invoice_old[<?php echo $sig->sig_id; ?>]" value="1" id="inv_<?php echo $sig->sig_id; ?>" <?php echo ($sig->show_in_invoice == 1) ? 'checked' : ''; ?>>
												<label class="form-check-label" for="inv_<?php echo $sig->sig_id; ?>">Invoice</label>
											</div>

										</td>

										<td class="text-center">

											<input type="hidden"
												name="sig_id[]"
												value="<?php echo $sig->sig_id; ?>">

											<button
												type="button"
												class="btn btn-danger btn-sm"
												onclick="confirmcancel_signature(<?php echo $sig->sig_id; ?>)">
												<i class="fa fa-trash"></i>
											</button>

										</td>

									</tr>

								<?php } } ?>

								<!-- New Row Template if none exists -->
								<?php if (empty($digital_signatures)) { ?>

								<tr id="new_sig_0">

									<td>

										<input type="text"
											class="form-control form-control-sm"
											name="sig_person_name[]"
											placeholder="Person Name (e.g. John Doe)">

									</td>

									<td>

										<input type="text"
											class="form-control form-control-sm"
											name="sig_designation[]"
											placeholder="Position (e.g. Director, Manager)">

									</td>

									<td>

										<input type="file"
											class="form-control form-control-sm"
											name="sig_image[]"
											accept="image/*">

									</td>

									<td>

										<div class="form-check">
											<input class="form-check-input" type="checkbox" name="sig_show_warranty[0]" value="1" id="warr_new_0">
											<label class="form-check-label" for="warr_new_0">Warranty</label>
										</div>

										<div class="form-check">
											<input class="form-check-input" type="checkbox" name="sig_show_quotation[0]" value="1" id="quot_new_0">
											<label class="form-check-label" for="quot_new_0">Quotation</label>
										</div>

										<div class="form-check">
											<input class="form-check-input" type="checkbox" name="sig_show_invoice[0]" value="1" id="inv_new_0">
											<label class="form-check-label" for="inv_new_0">Invoice</label>
										</div>

									</td>

									<td class="text-center">

										<button type="button"
											class="btn btn-outline-danger btn-sm remove-signature">
											<i class="fa fa-trash"></i>
										</button>

									</td>

								</tr>

								<?php } ?>

							</tbody>

						</table>

					</div>

				</div>

			</div>

			<div class="card shadow-sm border-0">

				<div class="card-body text-end">

					<input type="hidden"
						name="company_id"
						value="<?php echo $row->company_id; ?>">

					<button
						type="submit"
						class="btn btn-success btn-lg">

						<i class="fa fa-save"></i>

						Save Company Details

					</button>

				</div>

			</div>
<?php } //end foreach
?>
</form>
</div>


<script>
	$(document).ready(function() {

		/* ===========================
		   BANK DETAILS
		============================*/
		let bankIndex = 1;

		$("#add_row").click(function(e) {
			e.preventDefault();

			let html = `
        <tr id="addr${bankIndex}">
            <td>
                <input type="text" name="bname[]" class="form-control" placeholder="Bank Name" required>
            </td>
            <td>
                <input type="text" name="bacc[]" class="form-control" placeholder="Account Number">
            </td>
            <td>
                <input type="text" name="bbranch[]" class="form-control" placeholder="Branch">
            </td>
            <td>
                <input type="text" name="biban[]" class="form-control" placeholder="IBAN">
            </td>
            <td>
                <input type="text" name="bswift[]" class="form-control" placeholder="SWIFT Code">
            </td>
            <td class="text-center">
                <button type="button"
                        class="btn btn-danger btn-sm remove-bank"
                        data-id="${bankIndex}">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>`;

			$("#mytbbody").append(html);

			bankIndex++;
		});

		$(document).on("click", ".remove-bank", function() {

			$(this).closest("tr").fadeOut(300, function() {
				$(this).remove();
			});

		});

		/* ===========================
		   STAMP DETAILS
		============================*/

		let stampIndex = 1;

		$("#add_new_row").click(function(e) {

			e.preventDefault();

			let html = `
        <tr id="new_addr${stampIndex}">
            <td>
                <input type="text"
                       name="image_name[]"
                       class="form-control"
                       placeholder="Stamp Name"
                       required>
            </td>

            <td>
                <input type="file"
                       name="stamp_image[]"
                       class="form-control"
                       accept="image/*">
            </td>

            <td class="text-center">
                <button type="button"
                        class="btn btn-danger btn-sm remove-stamp"
                        data-id="${stampIndex}">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>`;

			$("#mystamp").append(html);

			stampIndex++;

		});

		$(document).on("click", ".remove-stamp", function() {

			$(this).closest("tr").fadeOut(300, function() {
				$(this).remove();
			});

		});

		/* ===========================
		   DIGITAL SIGNATURE DETAILS
		============================*/

		let sigIndex = <?php echo !empty($digital_signatures) ? count($digital_signatures) : 1; ?>;

		$("#add_sig_row").click(function(e) {
			e.preventDefault();

			let html = `
        <tr id="new_sig_${sigIndex}">
            <td>
                <input type="text" name="sig_person_name[]" class="form-control form-control-sm" placeholder="Person Name (e.g. John Doe)" required>
            </td>
            <td>
                <input type="text" name="sig_designation[]" class="form-control form-control-sm" placeholder="Position (e.g. Director, Manager)" required>
            </td>
            <td>
                <input type="file" name="sig_image[]" class="form-control form-control-sm" accept="image/*" required>
            </td>
            <td>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="sig_show_warranty[${sigIndex}]" value="1" id="warr_new_${sigIndex}">
                    <label class="form-check-label" for="warr_new_${sigIndex}">Warranty</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="sig_show_quotation[${sigIndex}]" value="1" id="quot_new_${sigIndex}">
                    <label class="form-check-label" for="quot_new_${sigIndex}">Quotation</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="sig_show_invoice[${sigIndex}]" value="1" id="inv_new_${sigIndex}">
                    <label class="form-check-label" for="inv_new_${sigIndex}">Invoice</label>
                </div>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm remove-signature">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>`;

			$("#mysignature").append(html);
			sigIndex++;
		});

		$(document).on("click", ".remove-signature", function() {
			$(this).closest("tr").fadeOut(300, function() {
				$(this).remove();
			});
		});

	});


	/*==========================================
	 DELETE EXISTING BANK
	===========================================*/

	function confirmcancel(id) {

		if (confirm("Delete this bank account?")) {

			$.ajax({

				url: "<?php echo base_url() ?>index.php/Ajax/delete_record",

				type: "POST",

				data: {
					table_name: 'company_bank_details',
					where_key: 'bid',
					where_val: id
				},

				success: function(msg) {

					if (msg == 1) {

						alert("Bank deleted successfully.");

						location.reload();

					} else {

						alert("Cannot delete. This bank is already used.");

					}

				}

			});

		}

	}


	/*==========================================
	 DELETE EXISTING STAMP
	===========================================*/

	function confirmcancel_image(id) {

		if (confirm("Delete this stamp?")) {

			$.ajax({

				url: "<?php echo base_url() ?>index.php/Ajax/delete_record",

				type: "POST",

				data: {
					table_name: 'company_stamp_image',
					where_key: 'img_id',
					where_val: id
				},

				success: function(msg) {

					if (msg == 1) {

						alert("Stamp deleted successfully.");

						location.reload();

					} else {

						alert("Cannot delete. Stamp already used.");

					}

				}

			});

		}

	}


	/*==========================================
	 DELETE EXISTING DIGITAL SIGNATURE
	===========================================*/

	function confirmcancel_signature(id) {

		if (confirm("Delete this digital signature?")) {

			$.ajax({

				url: "<?php echo base_url() ?>index.php/Ajax/delete_record",

				type: "POST",

				data: {
					table_name: 'company_digital_signatures',
					where_key: 'sig_id',
					where_val: id
				},

				success: function(msg) {

					if (msg == 1) {

						alert("Digital signature deleted successfully.");

						location.reload();

					} else {

						alert("Cannot delete digital signature.");

					}

				}

			});

		}

	}
</script>
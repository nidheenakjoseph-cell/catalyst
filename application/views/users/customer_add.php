<div class="card-body">
	<form action="<?php echo base_url() . 'index.php/'; ?>Users/add_new_customer" id="question" method="post" name="question">

		<div class="card shadow-sm border-0 mb-4">
		<div class="card-header bg-light">

				<h5 class="mb-0">
					<i class="fa fa-user"></i>
					Customer Information
				</h5>

			</div>
			<div class="card-body">

				<div class="row mb-3">

					<div class="col-md-6">

						<label class="form-label fw-bold">
							Customer / Company Name
							<span class="text-danger">*</span>
						</label>

						<input
							type="text"
							name="cust_name"
							id="cust_name"
							class="form-control"
							placeholder="Enter Customer Name"
							required>

					</div>

					<div class="col-md-6">

						<label class="form-label fw-bold">
							Email Address
						</label>

						<input
							type="email"
							name="email"
							id="email"
							class="form-control"
							placeholder="example@email.com">

					</div>

				</div>


				<div class="row mb-3">

					<div class="col-md-4">

						<label class="form-label fw-bold">
							Telephone
						</label>

						<input
							type="text"
							name="contact_no"
							id="contact_no"
							class="form-control">

					</div>

					<div class="col-md-4">

						<label class="form-label fw-bold">
							TRN Number
						</label>

						<input
							type="text"
							name="trn_no"
							id="trn_no"
							class="form-control">

					</div>

					<div class="col-md-4">

						<label class="form-label fw-bold">
							Emirate
						</label>

						<select
							name="emirate"
							id="emirate"
							class="form-select select2">

							<option value="">Select Emirate</option>

							<option>Abu Dhabi</option>
							<option>Dubai</option>
							<option>Sharjah</option>
							<option>Ajman</option>
							<option>Umm Al-Quwain</option>
							<option>Fujairah</option>
							<option>Ras Al Khaimah</option>

						</select>

					</div>

				</div>

			</div>

		</div>

		<!-- <div class="form-group row">		
			<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Type:<span style="color: red;"> * </span></label>
			<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4">
				<select id='ctype' name='ctype' class="form-control col-sm-2 form-control-sm">
					<option value=''>Select</option>
					<option value="System Supplies">System Supplies (Actual work automation projects - OEM)</option>
					<option value='Traders'>Traders</option>
				</select>
			</div>
		</div> -->
		<div class="card shadow-sm border-0 mb-4">

			<div class="card-header bg-light">

				<h5 class="mb-0">
					<i class="fa fa-map-marker text-primary"></i>
					Billing Address
				</h5>

			</div>

			<div class="card-body">

				<!-- Address -->

				<div class="row mb-3">

					<div class="col-md-12">

						<label class="form-label fw-bold">
							Address
						</label>

						<input
							type="text"
							name="billing_addr1"
							id="billing_addr1"
							class="form-control">

					</div>

				</div>

				<!-- City State -->

				<div class="row mb-3">

					<div class="col-md-6">

						<label>City</label>

						<input
							type="text"
							name="billing_city"
							id="billing_city"
							class="form-control">

					</div>

					<div class="col-md-6">

						<label>State</label>

						<input
							type="text"
							name="billing_state"
							id="billing_state"
							class="form-control">

					</div>

				</div>

				<!-- PO Country -->

				<div class="row">

					<div class="col-md-6">

						<label>P.O. Box</label>

						<input
							type="text"
							name="billing_po"
							id="billing_po"
							class="form-control">

					</div>

					<div class="col-md-6">

						<label>Country</label>

						<input
							type="text"
							name="billing_country"
							id="billing_country"
							class="form-control">

					</div>

				</div>

			</div>

		</div>
		<div class="card shadow-sm border-0 mb-4">

			<div class="card-header bg-light d-flex justify-content-between align-items-center">

				<h5 class="mb-0">
					<i class="fa fa-truck text-success"></i>
					Shipping Address
				</h5>

				<div class="form-check">

					<input
						class="form-check-input"
						type="checkbox"
						id="copy_address"
						onclick="copy_billing_address()">

					<label class="form-check-label">
						Same as Billing
					</label>

				</div>

			</div>

			<div class="card-body">

				<div class="row mb-3">

					<div class="col-md-12">

						<label>Address</label>

						<input
							type="text"
							id="shipping_addr1"
							name="shipping_addr1"
							class="form-control">

					</div>

				</div>

				<div class="row mb-3">

					<div class="col-md-6">

						<label>City</label>

						<input
							type="text"
							id="shipping_city"
							name="shipping_city"
							class="form-control">

					</div>

					<div class="col-md-6">

						<label>State</label>

						<input
							type="text"
							id="shipping_state"
							name="shipping_state"
							class="form-control">

					</div>

				</div>

				<div class="row">

					<div class="col-md-6">

						<label>PO Box</label>

						<input
							type="text"
							id="shipping_po"
							name="shipping_po"
							class="form-control">

					</div>

					<div class="col-md-6">

						<label>Country</label>

						<input
							type="text"
							id="shipping_country"
							name="shipping_country"
							class="form-control">

					</div>

				</div>

			</div>

		</div>

		<div class="card shadow-sm border-0 mb-4">

			<div class="card-header bg-light d-flex justify-content-between align-items-center">

				<h5 class="mb-0">

					<i class="fa fa-users text-info"></i>

					Contact Persons

				</h5>

				<button
					type="button"
					id="add_row"
					class="btn btn-success btn-sm">

					<i class="fa fa-plus"></i>

					Add Contact

				</button>

			</div>

			<div class="card-body p-0">

				<div class="table-responsive">

					<table class="table table-bordered table-hover mb-0" id="tab_logic">

						<thead class="table-primary">

							<tr>

								<th width="35%">Contact Person</th>

								<th width="30%">Mobile</th>

								<th width="30%">Email</th>

								<th width="5%">Action</th>

							</tr>

						</thead>

						<tbody id="mytbbody">

							<tr>

								<td>

									<input
										type="text"
										name="cp_name[]"
										class="form-control"
										placeholder="Contact Person"
										required>

								</td>

								<td>

									<input
										type="text"
										name="cp_mobile[]"
										class="form-control"
										placeholder="Mobile">

								</td>

								<td>

									<input
										type="email"
										name="cp_email[]"
										class="form-control"
										placeholder="Email">

								</td>

								<td class="text-center">

									<button
										type="button"
										class="btn btn-danger btn-sm remove-contact">

										<i class="fa fa-trash"></i>

									</button>

								</td>

							</tr>

						</tbody>

					</table>

				</div>

			</div>

		</div>
		<div class="form-group row">
			<label class="col-sm-2"></label>
			<div class="col-sm-10">
				<button type="submit" tabindex="18" id="add" class="btn btn-primary m-b-0">Submit</button>
			</div>
		</div>
	</form>

</div>
</div>
</div>
</div>
</div>
</div>

<script>
	$(document).ready(function() {

		let rowIndex = 1;

		$("#add_row").click(function(e) {

			e.preventDefault();

			let row = `
        <tr>

            <td>
                <input type="text" name="cp_name[]" class="form-control" placeholder="Contact Person" required>
            </td>

            <td>
                <input type="text" name="cp_mobile[]" class="form-control" placeholder="Mobile">
            </td>

            <td>
                <input type="email" name="cp_email[]" class="form-control" placeholder="Email">
            </td>

            <td class="text-center">

                <button
                    type="button"
                    class="btn btn-danger btn-sm remove-contact">

                    <i class="fa fa-trash"></i>

                </button>

            </td>

        </tr>`;

			$("#mytbbody").append(row);

			rowIndex++;

		});

		$(document).on("click", ".remove-contact", function() {

			$(this).closest("tr").remove();

		});

	});
	//    function remove_row(append_id)
	//    {    	 
	//         $('#addr'+append_id).attr("id","addr"+append_id+"x");
	//         $('#addr'+append_id+"x").remove();
	//    }

	function copy_billing_address() {
		var checkBox = document.getElementById("copy_address");
		// If the checkbox is checked, display the output text
		if (checkBox.checked == true) {
			var billing_addr1 = document.getElementById("billing_addr1").value;
			var billing_city = document.getElementById("billing_city").value;
			var billing_state = document.getElementById("billing_state").value;
			var billing_po = document.getElementById("billing_po").value;
			var billing_country = document.getElementById("billing_country").value;

			document.getElementById("shipping_addr1").value = billing_addr1;
			document.getElementById("shipping_city").value = billing_city;
			document.getElementById("shipping_state").value = billing_state;
			document.getElementById("shipping_po").value = billing_po;
			document.getElementById("shipping_country").value = billing_country;

		} else {

			document.getElementById("shipping_addr1").value = '';
			document.getElementById("shipping_city").value = '';
			document.getElementById("shipping_state").value = '';
			document.getElementById("shipping_po").value = '';
			document.getElementById("shipping_country").value = '';
		}
	}
</script>
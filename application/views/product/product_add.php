<div class="card-body">
	<form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Product/add_new_product" autocomplete="off" enctype="multipart/form-data">


		<div class="form-group row">
			<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Product Category <span style="color: red;"> * </span></label>
			<div class="col-xs-12 col-sm-9 col-md-4 col-lg-3">
				<select name="itype" tabindex="3" id="itype" class="form-control form-control-sm select2" onchange='showfields();' required>
					<option value=''>Select</option>
					<?php
					foreach ($cat_records as $c): ?>
						<option value='<?php echo $c->category_id; ?>'><?php echo $c->category_name; ?></option>
					<?php
					endforeach
					?>
				</select>
			</div>

			<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Product Code </label>
			<div class="col-xs-12 col-sm-9 col-md-4 col-lg-3">
				<input tabindex="1" type="text" name="pcode" id="pcode" class="form-control form-control-sm " value="<?php echo $pcode; ?>" />
			</div>


		</div>


		<div
			class="card shadow-sm border-0 mb-4"
			id="ms_div"
			style="display:none;">

			<div class="card-header bg-light">

				<h5 class="mb-0">

					Product Details

				</h5>

			</div>

			<div class="card-body">

				<div class="row g-3">

					<div class="col-md-3">

						<label class="form-label">

							Brand

						</label>

						<input
							type="text"
							name="brand"
							id="brand"
							class="form-control">

					</div>

					<div class="col-md-3">

						<label class="form-label">

							Type

						</label>

						<select
							name="type"
							class="form-select">

							<option value="">Select</option>

							<option>Ducted Split</option>

							<option>Wall Split</option>

							<option>Wall Split - Rotary</option>

							<option>Wall Split - Piston</option>

							<option>Wall Split - Scroll</option>

							<option>Ducted Split - Inverter</option>

							<option>Wall split - Inverter</option>

							<option>Package Unit</option>

							<option>Free Standing Unit</option>

							<option>Cassette Unit</option>

							<option>Ceiling Mounted Unit</option>

							<option>VRF</option>

						</select>

					</div>

					<div class="col-md-3">

						<label class="form-label">

							Model Number

						</label>

						<input
							type="text"
							name="model_no"
							id="model_no"
							class="form-control">

					</div>

					<div class="col-md-3">

						<label class="form-label">

							Capacity (Ton)

						</label>

						<input
							type="text"
							name="capacity"
							id="capacity"
							class="form-control">

					</div>

				</div>

			</div>

		</div>


		<div class="card shadow-sm border-0 mb-4">

			<div class="card-header bg-light">
				<h5 class="mb-0">Product Description</h5>
			</div>

			<div class="card-body">

				<label class="form-label fw-bold">
					Description
				</label>

				<textarea
					name="desc"
					id="desc"
					rows="5"
					class="form-control"></textarea>

			</div>

		</div>



		<div
			class="card shadow-sm border-0 mb-4"
			id="manf_div"
			style="display:none;">

			<div class="card-header bg-light">

				<h5 class="mb-0">

					Manufacturing Details

				</h5>

			</div>

			<div class="card-body">

				<div class="row g-3">

					<div class="col-md-4">

						<label class="form-label">

							Length

						</label>

						<input
							type="number"
							step="0.01"
							name="length"
							id="length"
							class="form-control">

					</div>

					<div class="col-md-4">

						<label class="form-label">

							Height

						</label>

						<input
							type="number"
							step="0.01"
							name="height"
							id="height"
							class="form-control">

					</div>

					<div class="col-md-4">

						<label class="form-label">

							Colour

						</label>

						<input
							type="text"
							name="colour"
							id="colour"
							class="form-control">

					</div>

				</div>

			</div>

		</div>


		<div class="card shadow-sm border-0 mb-4">

			<div class="card-header bg-light">

				<h5 class="mb-0">

					Pricing

				</h5>

			</div>

			<div class="card-body">

				<div class="row">

					<div class="col-md-4">

						<label class="form-label fw-bold">

							Unit Price
							<span class="text-danger">*</span>

						</label>

						<input
							type="number"
							step="0.01"
							name="price"
							id="price"
							class="form-control"
							placeholder="0.00"
							required>

					</div>

				</div>

			</div>

		</div>


		<div class="text-end">

			<button
				type="submit"
				class="btn btn-primary">

				<i class="fa fa-save"></i>

				Save Product

			</button>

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

		showfields();

		$("#itype").change(function() {
			showfields();
		});

	});

	function check_item_duplicate(e) {

		var itype = $('#itype').val();
		var desc = $('#desc').val();

		$.ajax({
			url: "<?php echo site_url('Ajax/check_duplicate_item_exist'); ?>",
			type: 'POST',
			data: {
				idesc: desc,
				itype: itype
			},
			success: function(msg) {
				if (msg != 0) {
					$("#user_exits").html("Code already exits");
					$('#iname').val('');
					return false;
				} else {
					document.getElementById("main").submit();
				}
			}
		});
	}

	// function updatesubCategory(){

	// 	var mainDropdown = document.getElementById("itype");
	//   	var secondaryDropdown = document.getElementById("prd_type");
	//   	var selectedOption = mainDropdown.value;

	//   // Clear existing options
	//   secondaryDropdown.innerHTML = "";
	//   $.ajax
	// 	({
	// 		url: "<?php echo site_url('Ajax/ajax_get_subcategory'); ?>",
	// 		type: 'POST',
	// 		data: {cat:selectedOption},
	// 		success: function(msg) {
	// 			var options = JSON.parse(msg);
	// 			$("#prd_type").append('<option value="">Select</option>');
	// 			for (var obj of options) {
	// 				$("#prd_type").append('<option value="' + obj.category_id + '">' + obj.category_name + '</option>');
	// 			}


	// 		}


	// 	}); hidefields();

	// }
	// function showfields() {
	//     var type = document.getElementById("itype").value;

	//     if (type === '2') {
	//         document.getElementById("manf_div").style.display = 'flex';
	//        document.getElementById("ms_div").style.display = 'none';
	//     } else if ( type === '1') {
	//         document.getElementById("trad_div").style.display = 'flex';
	//         document.getElementById("manf_div").style.display = 'none';
	//     }else if (type === '3' ) {
	//         document.getElementById("ms_div").style.display = 'flex';
	//         document.getElementById("manf_div").style.display = 'none';
	// 		// document.getElementById("trad_div").style.display = 'none';
	//     }
	// 	 else {
	//         document.getElementById("manf_div").style.display = 'none';
	// 		document.getElementById("ms_div").style.display = 'none';
	//         // document.getElementById("trad_div").style.display = 'none';
	//     }
	// }
	function showfields() {

		var type = $("#itype").val();

		// Hide all sections first
		$("#ms_div").hide();
		$("#manf_div").hide();

		// If trad_div exists, hide it too
		if ($("#trad_div").length) {
			$("#trad_div").hide();
		}

		switch (type) {

			case "1":
				if ($("#trad_div").length) {
					$("#trad_div").show();
				}
				break;

			case "2":
				$("#manf_div").show();
				break;

			case "3":
				$("#ms_div").show();
				break;

			default:
				break;
		}
	}
</script>
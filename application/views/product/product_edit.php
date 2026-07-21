<div class="card-body">
	<form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Product/update_product_data" id="addform" autocomplete="off" enctype="multipart/form-data">
		<?php foreach ($records as $row) : ?>

			<div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-light">
					<h5 class="mb-0">
						Product Information
					</h5>
				</div>

				<div class="card-body">

					<div class="row">

						<div class="col-md-6">

							<label class="form-label fw-bold">
								Product Category
							</label>

							<input type="text"
								class="form-control"
								readonly
								value="<?php
										if ($row->prd_category == 1) echo 'Trading';
										else if ($row->prd_category == 2) echo 'Manufacturing';
										else if ($row->prd_category == 3) echo 'Machine Sales';
										else echo 'AMC Materials';
										?>">

						</div>

						<div class="col-md-6">

							<label class="form-label fw-bold">
								Product Code
							</label>

							<input type="text"
								name="pcode"
								id="pcode"
								class="form-control"
								value="<?php echo $row->product_code; ?>">

						</div>

					</div>

				</div>

			</div>


			<?php if ($row->prd_category == 3) { ?>

				<div class="card shadow-sm border-0 mb-4">

					<div class="card-header bg-light">
						<h5 class="mb-0">
							Product Details
						</h5>
					</div>

					<div class="card-body">

						<div class="row g-3">

							<div class="col-md-3">
								<label class="form-label">Brand</label>
								<input type="text"
									name="brand"
									class="form-control"
									value="<?php echo $row->brand; ?>">
							</div>

							<div class="col-md-3">
								<label class="form-label">Type</label>

								<select name="type" class="form-select">

									<option value="<?php echo $row->type; ?>">
										<?php echo $row->type; ?>
									</option>

									<option>Ducted Split</option>
									<option>Wall Split</option>
									<option>Package Unit</option>
									<option>VRF</option>

								</select>
							</div>

							<div class="col-md-3">
								<label class="form-label">Model Number</label>

								<input type="text"
									name="model_no"
									class="form-control"
									value="<?php echo $row->model_no; ?>">
							</div>

							<div class="col-md-3">
								<label class="form-label">Capacity</label>

								<input type="text"
									name="capacity"
									class="form-control"
									value="<?php echo $row->capacity; ?>">
							</div>

						</div>

					</div>

				</div>

			<?php } ?>

			<div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-light">
					<h5 class="mb-0">
						Product Description
					</h5>
				</div>

				<div class="card-body">

					<textarea
						name="desc"
						id="desc"
						rows="5"
						class="form-control"
						required><?php echo $row->product_description; ?></textarea>

				</div>

			</div>



			<?php if ($row->prd_category == 2) { ?>

				<div class="card shadow-sm border-0 mb-4">

					<div class="card-header bg-light">
						<h5 class="mb-0">
							Manufacturing Details
						</h5>
					</div>

					<div class="card-body">

						<div class="row g-3">

							<div class="col-md-4">
								<label>Length</label>

								<input type="number"
									step="0.01"
									name="length"
									class="form-control"
									value="<?php echo $row->length; ?>">
							</div>

							<div class="col-md-4">
								<label>Height</label>

								<input type="number"
									step="0.01"
									name="height"
									class="form-control"
									value="<?php echo $row->height; ?>">
							</div>

							<div class="col-md-4">
								<label>Colour</label>

								<input type="text"
									name="colour"
									class="form-control"
									value="<?php echo $row->colour_code; ?>">
							</div>

						</div>

					</div>

				</div>

			<?php } ?>

			<div class="card shadow-sm border-0 mb-4">

				<div class="card-header bg-light">
					<h5 class="mb-0">
						Pricing
					</h5>
				</div>

				<div class="card-body">

					<div class="col-md-4">

						<label class="form-label fw-bold">
							Unit Price
						</label>

						<input type="number"
							step="0.01"
							name="price"
							class="form-control"
							required
							value="<?php echo $row->unit_price; ?>">

					</div>

				</div>

			</div>
			<div class="text-end">

				<input type="hidden"
					name="id"
					value="<?php echo $row->product_id; ?>">

				<button type="submit"
					class="btn btn-primary">

					<i class="fa fa-save"></i>
					Update Product

				</button>

			</div>
		<?php endforeach; ?>
	</form>


</div>
</div>
</div>
</div>
</div>
</div>

<script>
	// function check_item_duplicate()
	// {

	// 	var iname= $('#iname').val();

	// 	$.ajax
	// 	({
	// 		url: "<?php echo site_url('Ajax/check_duplicate_item_exist'); ?>",
	// 		type: 'POST',
	// 		data: {iname:'iname', cat_id:'cat_id'},
	// 		success: function(msg) {
	// 			if(msg!=0)
	// 			{
	// 				$("#user_exits").html("Code already exits");
	// 				$('#iname').val('');
	// 				return false;
	// 			}
	// 			else
	// 			{
	// 				return true;
	// 			}
	// 		}
	// 	});
	// }
</script>
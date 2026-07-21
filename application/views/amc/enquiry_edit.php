
<div class="card-body">
	<div class="col-sm-8">
		<button type="button"  tabindex="31"  id="quotation" onclick="location.href='<?php echo base_url(); ?>index.php/AMC/add_quotation/'+<?php echo $id; ?>;" class="btn btn-primary m-b-0">Quotation</button>
	</div>
	<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>AMC/update_enquiry_data" id="addform" autocomplete="off"   enctype="multipart/form-data">
		<?php  foreach($records as $row) :?>

		<div class="form-group row">
		
	  		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-1 col-form-label">Enq:Code</label>
	  		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">						                  
		    			<input type="text" class="form-control form-control-sm" id="amc_enq_code" name="amc_enq_code" value="<?php echo $row->amc_enq_code; ?>" tabindex=1>
						<input type="hidden" id="amc_enq_id" name="amc_enq_id" value="<?php echo $row->amc_enq_id; ?>" tabindex=1>
				</div>
				<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Customer:</label>
		    <div class="col-xs-12 col-sm-10 col-md-3 col-lg-3">
			     <input type='text' tabindex="5" class="form-control form-control-sm" id="customer_name" name="customer_name" value="<?php echo $row->cust_code." ".$row->cust_name?>" readonly ="true" />
				 <input type='hidden' tabindex="5" class="form-control form-control-sm" id="cust_id" name="cust_id" value="<?php echo $row->cust_id?>" readonly ="true" />
		    </div> 	
    	    <label class="col-xs-12 col-sm-2 col-md-2 col-lg-1 col-form-label">Enq:Date </label>
	  		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" role='group'>
				<div class="input-group date datepicker1">			                  
		    		<input type="text" class="form-control form-control-sm datepicker1" id="enq_date" name="enq_date" value="<?php echo date('d-m-Y',strtotime($row->enq_date));?>" required tabindex=1>
				   <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
				</div>
    	    </div>
					  
		</div>

		<div class="form-group row">
	  		
	  		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-1 col-form-label">Enq:Type</label>
	  		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
	    			<select tabindex="4" class="form-select form-control-sm select2 " id="enquiry_type" name="enquiry_type" required onchange="get_div_active();">
				    <?php foreach($enq_records as $s) {?>
					<option value="<?php echo $s->id; ?>" <?php if($row->enq_type == $s->id) { echo "selected"; } ?>><?php echo $s->enquiry_name; ?></option>
					<?php } ?>
					<!-- <option value="<?php echo $row->enq_type; ?>"><?php if($row->enq_type =="1"){echo "Company Products";}elseif($row->enq_type =="2"){echo "New Products";}else {echo "Partial Company/Partial New";} ?></option>
					<option value="1">Company Products </option>
					<option value="2">New products </option>
					<option value="3">Partial Company/Partial New</option> -->
			      </select>
	  		</div>
			  <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Project Name</label>
			<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
					<input type="text" class="form-control" id="project_name" name="project_name" value="<?php echo $row->project_name; ?>">
			</div>

		</div>
		<div class="form-group row">
			<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Remark/Comments </label>
	  		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-6">
	    			<input type='text' tabindex="9" class="form-control form-control-sm" id="remark" name="remark" placeholder="" value="<?php echo $row->remark; ?>" />	
	  		</div>
		</div>

		<div class="form-group row">
	  		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Client Ref No  </label>
	  		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >			                  
	    			<input type="text" class="form-control form-control-sm" id="client_ref" name="client_ref" value="<?php echo $row->client_ref; ?>" tabindex=8>
    	    </div>
			<label class="col-xs-12 col-sm-2 col-md-2 col-lg-3 col-form-label">
    Upload Document(PDF/PNG/JPEG)
		</label>

		<div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
			<input type="file"
				tabindex="501"
				class="form-control form-control-sm"
				id="other_file"
				name="other_file" />

			<?php if(!empty($row->other_file)) { ?>

				<?php
				$filepath = FCPATH.'public/uploaded_documents/'.$row->other_file;
				if(file_exists($filepath))
				{
				?>
					<br>
					<a href="<?php echo base_url('public/uploaded_documents/'.$row->other_file); ?>"
					target="_blank">View Uploaded File</a>

				<?php } else { ?>

					<br>
					<span class="text-danger">
						File not found on server
					</span>

				<?php } ?>

			<?php } ?>
		</div>
	  		
		</div>
		
		<div class="d-flex justify-content-between align-items-center mb-2">
			<h4 class="mb-0">Details</h4>
			<button type="button" class="btn btn-sm btn-success add-detail-row" title="Add detail row">
				<span class="fa fa-plus"></span>
			</button>
		</div>
		<div class="form-group row">
		<table class="table table-bordered table-hover" id="tab_logic">
			<thead>
			<tr>
					<th>Description</th> 
					<th>Brand</th> 
					<th>Capacity-TR</th>     
					<th>Quantity</th>  
					<th></th>
			</tr>
			</thead>
			
			<tbody  id="mytbbody">
			<?php $row_count = 0; if (!empty($trans_records)) { foreach($trans_records as $s) { ?>
				<tr id='addr<?php echo $row_count; ?>'>
					<td>
						<input type="text" name="prod_id[]" id="prod_id<?php echo $row_count; ?>" readonly class="form-control form-control-sm" placeholder="" value="<?php echo $s->product_id;?>">
					</td>
					<td><input type="text"  name="brand[]" id="brand<?php echo $row_count; ?>" class="form-control  form-control-sm" value="<?php echo $s->brand;?>"></td> 
					<td><input type="text"  name="capacity[]" id="capacity<?php echo $row_count; ?>" class="form-control  form-control-sm" value="<?php echo $s->capacity;?>"></td> 
					<td><input type="number" name="qty[]" id="qty<?php echo $row_count; ?>"  class="form-control form-control-sm" value="<?php echo $s->quantity;?>"></td>
					<td><a title='Delete' class='btn btn-sm bg-orange remove_row'><span class='fa fa-trash'></span></a></td>
				</tr>
				<?php $row_count++; }} else { ?>
				<tr id='addr0'>
					<td>
						<input type="text" name="prod_id[]" id="prod_id0" readonly class="form-control form-control-sm" placeholder="">
					</td>
					<td><input type="text"  name="brand[]" id="brand0" class="form-control  form-control-sm"></td> 
					<td><input type="text"  name="capacity[]" id="capacity0" class="form-control  form-control-sm"></td> 
					<td><input type="number" name="qty[]" id="qty0"  class="form-control form-control-sm"></td>
					<td><a title='Delete' class='btn btn-sm bg-orange remove_row'><span class='fa fa-trash'></span></a></td>
				</tr>
			<?php } ?>
			</tbody>
			
			</table>
		</div>
		     

		    
		<?php endforeach; ?>
                     

        </div>
		
		<div class="col-sm-8">
		<button type="submit"  tabindex="31"  id="add" class="btn btn-primary m-b-0">Update Enquiry</button>
			<button type="reset"  id='reset' class="btn btn-primary m-b-0">Reset</button>
			<button class="btn btn-primary m-b-0" onclick="goBack()">Back</button>
		</div>
		
    </div>
</div>
</div>
</div>
</div>

<script>

$(document).ready(function() {
    var i = 1; // Start with 1 because addr0 is already there
	$(document).keypress(function(event) {
		if (event.which == 13) {
		    if ($(event.target).is('input, select')) {
		        event.preventDefault();
		    }
		}
	    });

	function addNewRow() {
		var rowIndex = i;
		var newRowHtml = "<td><input type='text' id='prod_id["+rowIndex+"]' name='prod_id[]' class='form-control form-control-sm'></td>" +
					"<td><input type='text' id='brand["+rowIndex+"]' class='form-control form-control-sm' name='brand[]'></td>" +
					 "<td><input type='text' id='capacity["+rowIndex+"]' class='form-control form-control-sm' name='capacity[]'></td>" +
					 "<td><input type='number' id='qty["+rowIndex+"]' class='form-control form-control-sm' name='qty[]'></td>" +
					 "<td><a title='Delete' class='btn btn-sm bg-orange remove_row'><span class='fa fa-trash'></span></a></td>";

		$('#mytbbody').append('<tr id="addr' + rowIndex + '">' + newRowHtml + '</tr>');
		i++;
		return rowIndex;
	}

	$(document).on('keyup', 'input[name^="qty"]', function(event) {
	    if (event.which === 13) { // Enter key
	        event.preventDefault(); // Prevent form submission
	        var rowIndex = addNewRow();
	        $('#addr' + rowIndex + ' input:first').focus();
	    }
	});

	$(document).on('click', '.add-detail-row', function() {
		var rowIndex = addNewRow();
		$('#addr' + rowIndex + ' input:first').focus();
	});

	$(document).on('click', '.remove_row', function() {
		if ($('#mytbbody tr').length > 1) {
			$(this).closest('tr').remove();
		} else {
			alert('At least one detail row is required.');
		}
	});
});
	
   
  
   
function get_product_info_old(append_id)
{
	var product_id= document.getElementById("product_id"+append_id).value;
	if(product_id!='')
	{
	$.ajax
	({
		url: "<?php echo site_url('Product/ajax_get_product_details'); ?>",
		type: 'POST',
		data: {product_id: product_id },
		dataType: "json",
		success: function(msg) {
				document.getElementById("desc_old"+append_id).value=msg.product_description;
		}
	});
	}
}



function confirmcancel(id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/Ajax/delete_record",
     		type: "POST",
     		data: {table_name:'enquiry_transaction', where_key:'trans_id', where_val:id} ,
     		success: function(msg) {
     			if(msg==1) 
     			{     	
			         alert("Record deleted"); 				
        			 window.location.href="<?php echo $_SERVER['PHP_SELF']?>";   		                    		  
			}
		        else {
			      	alert("Can't Delete record. Data already used!!!");
		       }
		    },
		});
      		return true;
      	}
        else
        	return false;
	    	
}


</script>

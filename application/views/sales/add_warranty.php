<?php $this->load->view('sales/partials/sales_form_styles'); ?>
<div class="card shadow-sm border-0">
	<div class="card-header bg-light">
		<h5 class="mb-0">
			<i class="fa fa-shield text-primary me-2"></i>
			New Warranty Certificate
		</h5>
	</div>
	<div class="card-body">
	<form onsubmit="return check_selected_age();" id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Sales/add_warranty_data" autocomplete="off" enctype="multipart/form-data">
		<div class="form-group row">
	  		<label class="col-xs-12 col-sm-2 col-md-3 col-lg-3 col-form-label">Select Invoice <span style="color: red;"> * </span></label>
	  		<div class="col-xs-12 col-sm-9 col-md-4 col-lg-4" role='group'>
				<select tabindex="3" class="form-select form-control-sm select2" id="inv_id" name="inv_id" required onchange="get_invoice_info()" >
				<option value="">Select Invoice</option>
				<?php foreach($records as $s) {?>
				  <option value="<?php echo $s->invoice_id ?>"><?php echo $s->invoice_code.'-'.$s->cust_name;?></option>
				<?php } ?>
			      </select>
    	     		 </div>
		</div>
		<div class="form-group row" >
		<label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Supplier Name</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			      <input type="text" name="supplier_name" id="supplier_name" class="form-control form-control-sm bg-soft-gray"  >
		     </div>
			 <label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Invoice No:</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			      <input type="text" name="sup_inv_no" id="sup_inv_no" class="form-control form-control-sm bg-soft-gray" >
		     </div>
			 <label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Invoice Date</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			      <input type="date" name="sup_inv_date" id="sup_inv_date" class="form-control form-control-sm bg-soft-gray" >
		     </div>
		</div>
		<div class="form-group row" >
	    	<div class="col-md-12" >
			<div class="dt-responsive" >
			<table class='bg-soft-green' width='100%' cellspacing="0" colspacing="0" border='1' >
				<tr>
					<th  style="background-color:#cccccc!important;">Voucher Code</th>
					<th  style="background-color:#cccccc!important;">Invoice Date </th>
					<th  style="background-color:#cccccc!important;">Customer</th>
				</tr>
				<tr>
					<th  style="background-color:#cccccc!important;" >
					
					<input type="text" id='invoice_code' name='invoice_code' class="form-control" >
					<input type="hidden" id='enquiry_revision' name='enquiry_revision' >  
					</th>
					<th  style="background-color:#cccccc!important;"><input class="form-control" type="text" id='invoice_date' name='invoice_date' ></th>
					
					<input type="hidden" id='customer_id' class="form-control" value="" readonly="TRUE"></th>
					<th  style="background-color:#cccccc!important;" >
                        <input type="text" id='cust_name' name='cust_name' class="form-control" value="" readonly="TRUE" class="form-control">
                   </th>
				</tr>
			</table>
			</div>
	   	</div>
		</div>
		
        <div class="form-group row" style="height:250px; overflow: auto;">
		  	<table class="table table-bordered table-hover" id="tab_logic">
              <thead>
                <tr>
                        <th title="Item">Sl.No</th>     
                        <th title="Item">Description</th> 
                        <th title="Item">Quantity</th>     
                        <th></th>
                </tr>
                </thead>	
					<tbody id="item_list_id">
						<tr>
							
						</tr>
					   </tbody>	 
					    
				</table>
		</div>
       
		<div class="form-group row">
        <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Warranty Terms:</label>
	    <div class="col-xs-12 col-sm-10 col-md-6 col-lg-8">

		<textarea name="warranty_terms" id="warranty_terms" class="form-control">
		
	    </textarea>
		
			
	    </div> 

        </div>
		
		<div class="form-group row">
		<label class="col-sm-2"></label>
		<div class="col-sm-10">
		<button type="submit"  tabindex="12"  id="add" class="btn btn-primary m-b-0">Generate Warranty</button>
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

  
function get_invoice_info() 
 {
   	var inv_id = document.getElementById("inv_id").value;	
   
	   	$.ajax({
	   	async:"false",
		type: "POST",
		url:"<?php echo base_url()?>index.php/Ajax/ajax_get_invoice_info_for_warranty",
		data: {inv_id:inv_id} ,
		dataType: "json",
		success: function(msg){
          
			document.getElementById("invoice_code").value=msg.invoice_code;
            document.getElementById("cust_name").value=msg.cust_name;
            document.getElementById("invoice_date").value=msg.invoice_date;

			var invoiceDateParts = msg.invoice_date.split('-'); // Split the date string into parts
			var invoiceDate = new Date(invoiceDateParts[2], invoiceDateParts[1] - 1, invoiceDateParts[0]); // Create a new Date object

			// Calculate date after one year
			var oneYearLater = new Date(invoiceDate);
			oneYearLater.setFullYear(oneYearLater.getFullYear() + 1);
			var formattedDate = ("0" + oneYearLater.getDate()).slice(-2) + "-" + ("0" + (oneYearLater.getMonth() + 1)).slice(-2) + "-" + oneYearLater.getFullYear();			
			document.getElementById("warranty_terms").value ="One year for full unit until "+formattedDate+". \n Five years for factory installed original sealed compressor if not damaged by external force.";
			get_enquiry_items_list();
		     }
		});
	
 } 
 
function get_enquiry_items_list()
{
	var inv_id=$("#inv_id").val();
	$.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_invoice_items_list_for_warranty",
        data: {inv_id:inv_id} ,
        success: function(msg){	       	
		document.getElementById('item_list_id').innerHTML=msg;
	     }
	});
}


</script>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center bg-light border-bottom px-4 py-3">
    <h4 class="mb-0">
        <i class="fa fa-file-text-o text-primary"></i>
        Add Quotation
    </h4>

    <a href="<?php echo base_url();?>index.php/Sales/quotation_list"
       class="btn btn-secondary btn-sm">
        <i class="fa fa-arrow-left"></i> Back
    </a>
</div>

<div class="card-body">
	<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Sales/add_quotation_data" autocomplete="off" enctype="multipart/form-data">
		<div class="card shadow-sm mb-4">

<div class="card-header bg-light">
    <strong>Quotation Information</strong>
</div>

<div class="card-body">

<div class="form-group row mb-3">
	  		<label class="col-xs-12 col-sm-2 col-md-3 col-lg-2 col-form-label">Select From <span style="color: red;"> * </span></label>
	  		<div class="col-xs-12 col-sm-9 col-md-6 col-lg-3" role='group'>
				<select tabindex="1" class="form-select form-control-sm select2" id="doc_type" name="doc_type" onchange="get_listing()" >
				  	<option value="Enquiry">Enquiry</option>
				  	<!-- <option value="Estimate">Estimate</option>				 -->
			      </select>
    	    </div>
			
			
			<div class="col-xs-12 col-sm-9 col-md-6 col-lg-3" id ="enq_list" >
				<select tabindex="2" class="form-select form-control-sm select2" id="enq_id" name="enq_id" onchange="get_enquiry_info()" >
				<option value="">Select</option>
				<?php foreach($enq_records as $s) {?>
				  <option value="<?php echo $s->enquiry_id ?>"><?php echo $s->enquiry_code.' '.$s->cust_name;?></option>
				<?php } ?>
			      </select>
    	     		 </div>
			<div class="col-xs-12 col-sm-9 col-md-6 col-lg-3" id="est_list" style="display:none">
				<select tabindex="3" class="form-select form-control-sm select2" id="est_id" name="est_id" onchange="get_estimate_info()" >
				<option value="">Select</option>
				<?php foreach($est_records as $s) {?>
				  <option value="<?php echo $s->estimate_id ?>"><?php echo $s->estimate_code.' '.$s->cust_name;?></option>
				<?php } ?>
			      </select>
    	     		 </div>
    	     		
		</div>
		<div class="form-group row mb-3">
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Quotation date</label>
		    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3" role='group'>
				<div class="input-group date datepicker1">			                  
		    			<input type="text" class="form-control form-control-sm datepicker1" id="qdate" name="qdate" value="<?php echo date('d-m-Y')?>" tabindex='4'>
					<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
			      	</div>
     		     </div>

	     	    <label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Quotation Code:</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
			      <input type="text" name="qcode" id="qcode" class="form-control form-control-sm bg-soft-gray"  tabindex='5' value="<?php echo $code; ?>">
		     </div>
		</div>
		</div>
</div>
		<div class="card shadow-sm mb-4" id="enq_div">

<div class="card-header bg-light">
    <strong>Enquiry Details</strong>
</div>

<div class="card-body">

<div class="row">

<div class="col-md-3">
<label class="fw-bold">Enquiry Code</label>
<div id="enq_code"></div>
</div>

<div class="col-md-3">
<label class="fw-bold">Enquiry Date</label>

<input type="text"
id="enq_date"
class="form-control"
readonly>

</div>

<div class="col-md-3">
<label class="fw-bold">Customer</label>

<div id="cust_name"></div>

</div>

<div class="col-md-3">

<label class="fw-bold">Client Ref</label>

<input type="text" id="client_ref" name="client_ref" class="form-control">

</div>

</div>

</div>

</div>

		<div class="form-group row mb-3" id="est_div" style="display:none">
	    	<div class="col-md-12">
			<div class="dt-responsive">
				<table class="table table-bordered table-hover table-sm align-middle">
				<tr>
					<th  style="background-color:#cccccc!important;">Estimate Code</th>
					<th  style="background-color:#cccccc!important;">Estimate Date</th>
					<th  style="background-color:#cccccc!important;">Customer</th>
					<th  style="background-color:#cccccc!important;">Client Ref</th>
				</tr>
				<tr>
					<th><label id='est_code'></label></th>
					<th><input type="text" id='est_date' class="form-control text-black" value="" readonly="TRUE"></th>					
					<th  id='est_cust_name'> </th>
					<th ><input type="text" id='est_client_ref' name='client_ref' class="form-control text-black"></th>
				</tr>
				
				<input type="hidden" id='est_customer_id' name='est_customer_id' class="form-control" value="" readonly="TRUE">
				<input type="hidden" id='est_enq_type' name='est_enq_type' value="2" > 
				<input type="hidden" id='estiate_code' name='estimate_code' > 
				
			</table>
			</div>
	   	</div>
		</div>
		<!-- <a id="add_row" title="Add" class="btn btn-sm bg-orange" ><span class="fa fa-plus"></span></a>
		<a id="add_row1" title="Add" class="btn btn-sm bg-orange" >Add Main Heading<span class="fa fa-plus"></span></a> -->
<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-primary text-white">
        <i class="fa fa-list me-2"></i>
        <strong>Quotation Items</strong>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <div id="item_list_id"></div>

        </div>

    </div>

</div>
		
		<div id='product_div1'>
	
		</div>
		<div class="card shadow-sm mb-4">

<div class="card-header bg-light">

<strong>Quotation Summary</strong>

</div>

<div class="card-body">

<div class="form-group row mb-3">
		    <label class="col-xs-12 col-sm-3 col-md-1 col-lg-1 col-form-label">SubTot</label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		     	 <input type="text" id='sub_total' name='sub_total' readonly class="form-control form-control-sm" value="0" tabindex=6>
		    </div>

	     	    <label class="col-xs-12 col-sm-1 col-md-1 col-lg-1 col-form-label">Dis.%:</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
			      <input type="number" name="discount" id="discount" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value=0 tabindex=7>
		      </div>
	    	    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
			      <input type="number" step="0.01" name="discount_amt" id="discount_amt" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value='0' tabindex=8>
		     </div>
		    <label class="col-xs-12 col-sm-2 col-md-2  col-lg-2 col-form-label">Total before VAT</label>
		    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
		       <input type="text" id='total_before_vat' name='total_before_vat' tabindex=9 readonly class="form-control form-control-sm" value="0" >
		      </div>
		</div>
		<hr class='bg-primary'></hr>
		<div class=" form-group row mb-3">
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">VAT (<?php echo $vat_percent?>%) 
		    <input type='checkbox' id='vatbox' value='1' checked onclick='check_vat_option()' /></label>
		    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
		      <input type="text" id='vat_amt' name='vat_amt' class="form-control form-control-sm" readonly="TRUE" value="0" readonly>
		      <input type="hidden" id='vat_percent' name='vat_percent' class="form-control" value="<?php echo $vat_percent;?>" >
	            </div>
		   
		</div>
		<div class="form-group row mb-3">
		    <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Select Currency<span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		      		<select tabindex="14" class="form-select form-control-sm select2" id="currency_id" tabindex=10 name="currency_id" required onchange="get_currency_conversion()" style='width:160px'>
					<!-- <option value="">Select</option> -->
					<?php foreach($currency_list as $s) {?>
					  <option value="<?php echo $s->id.'@'.$s->rate.'@'.$s->currabrev; ?>"><?php echo $s->country.' '.$s->currabrev;?></option>
					<?php } ?>
			      </select>
		      		<input type="hidden" id='cid' name='cid' >
		      		<input type="hidden" id='crate' name='crate' value='0'>
		      </div>
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Grand Total <span id='currabrev'></span><span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		      <input type="text" id='grand_total' name='grand_total' readonly class="form-control form-control-sm"  value="0" required>
		      </div>
		</div>
		</div>
</div>
		<hr>
		<div class="card shadow-sm mb-4">

<div class="card-header bg-light">

<strong>Terms & Conditions</strong>

</div>

<div class="card-body"></div>
		<div class="form-group row mb-3">
		     	<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Validity:</label>
		    	<div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
		    		<input type="text" list="validity" tabindex=11 name="validity" class="form-control form-control-sm" value="15 days from quotation date"/>
				
		       </div>
		</div>
		<div class="form-group row mb-3">
		   <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Payment Term:</label>
		    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
			<select class="form-control select2" name="term1" id="term1" required style="width:100%">
				<option value="">Select Payment Term</option>
				<?php foreach($payment_terms as $s){ ?>
					<option value="<?= htmlspecialchars($s->payment_term, ENT_QUOTES); ?>">
						<?= htmlspecialchars($s->payment_term, ENT_QUOTES); ?>
					</option>
				<?php } ?>
			</select>
		    </div>
		</div>
		<div class="form-group row mb-3">
		   <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Delivery Terms:</label>
		    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
		    		<input type="text" list="term2"  name="term2" class="form-control form-control-sm" value="To Site" tabindex=13/>
				   
		    </div>
		</div>
		<div class="form-group row mb-3">
		   <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Availability:</label>
		    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
		    		<input type="text" name="avail_term" class="form-control form-control-sm" value="Ex.stock subject to prior sale. Some units are available. The rest will be updated on the confirmation of the order." tabindex=13/>
				   
		    </div>
		</div>
<div class="form-group row mb-3">
		   <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Warranty:</label>
		    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
		    		<input type="text" name="warranty" class="form-control form-control-sm" value="One year warranty for the whole unit and 5 years for the compressor." tabindex=13/>
				   
		    </div>
		</div>
		</div>

</div>
		<div class="card shadow-sm mb-4">

<div class="card-header bg-light">

<strong>Customer Address</strong>

</div>

<div class="card-body">

<div id="cust_address"></div>

</div>

</div>
		<div class="card shadow-sm mb-4">

<div class="card-header bg-light">

<strong>Company Bank Details</strong>

</div>

<div class="card-body">
		<div class="form-group row mb-3">
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Select Bank<span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
		  	<table class="table table-bordered table-hover" id="tab_logic">
				   <thead>
				    <tr>
				    	     <th title="Item">Select</th>
				    	     <th title="Item">Bank Name</th>
				    	    <th title="Item">Bank Account</th>    
				    	    <th title="Item">Bank Branch</th>    
				    	    <th title="Item">Bank IBAN</th>    
				    	    <th title="Item">Bank SWIFT</th>   
					</tr>
				    </thead>		 
				    <tbody id="mytbbody">
					<?php foreach($bank_details as $r){?>
				    	<tr style='font-size: 13px;'>
						<td width='30px'>
						<input type='radio' name='bank' value='<?php echo $r->bid;?>' checked />
						<input type="hidden"  name="trans_id[]" value="<?php echo $r->bid;?>" >
						</td>
						<td><input type="text" name="bname_old[]" id="bname" tabindex='2' class="form-control" placeholder="" value="<?php echo $r->bank_name;?>" readonly></td>
						<td><input type="text" name="bacc_old[]" id="bacc" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_account;?>"readonly ></td>
						<td><input type="text" name="bbranch_old[]" id="bbranch" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_branch;?>" readonly></td>
						<td><input type="text" name="biban_old[]" id="biban" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_iban;?>" readonly></td>
						<td><input type="text" name="bswift_old[]" id="bswift" tabindex='3' class="form-control" placeholder="" value="<?php echo $r->bank_swift;?>" readonly></td>
					</tr>
	     				<?php } ?>
				</tbody>
			</table>
		</div>
		</div>

</div>
		<div class="text-end mt-4">

<button
type="submit"
id="add"
class="btn btn-success px-4">

<i class="fa fa-save"></i>

Create Quotation

</button>

<a href="<?php echo base_url();?>index.php/Sales/quotation_list"
class="btn btn-secondary">

Cancel

</a>

</div>
		</div>
		<input type="hidden" id="customer_id" name="customer_id">
<input type="hidden" id="enquiry_code" name="enquiry_code">
<input type="hidden" id="enquiry_revision" name="enquiry_revision">
<input type="hidden" id="enq_type" name="enq_type">
<input type="hidden" id="delivery_date" name="delivery_date">
		</form>

        </div>
    </div>
</div>
</div>
</div>
</div>


<!-- Add Payment Term Modal -->
<div class="modal fade" id="paymentTermModal" name="paymentTermModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Payment Term</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="new_payment_term" class="form-label">Payment term</label>
          <input type="text" id="new_payment_term" class="form-control" />
        </div>
      </div>
      <div class="modal-footer">
        <button type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal">Cancel</button>
        <button type="button"
                class="btn btn-primary"
                id="save_payment_term_btn">Save</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
	var i=1;
	$(document).on('click', '#add_row', function() {
        
    });
        $("#delete_row").click(function(){
    		 if(i>1){
			 $("#addr"+(i-1)).html('');
			 i--;
		 }
	 });
	 
	
   });   
   function remove_row(append_id)
   {    	 
        $('#addr'+append_id).attr("id","addr"+append_id+"x");
        $('#addr'+append_id+"x").remove();
        calculate_grand_total();
   }
   function remove_product_div(append_id)
   {    	 
        $('#product_div'+append_id).remove();
        calculate_grand_total();
   }
   function remove_subrow(div_id,append_id)
   {    	
   	var x= div_id+'_ptr'+append_id;
        $('#'+x).remove();
        calculate_grand_total();
   }
  function add_nxt_row(div_id, append_id)
  {
  	const myArray = div_id.split("d");
  	var one= myArray[0];
  	var two= myArray[1];
	var pcode= parseFloat($('#row_id_'+div_id).val());
  	var k = parseFloat(pcode);
  	var m = parseFloat(k+1);
  	var tmp =div_id+'_ptr'+k;
  	var tmp2 ='mybody_'+div_id;
  	var tmp3 =div_id+'_ptr'+m;
  
  	 $('#'+tmp).html("<td><textarea name='sub_details"+two+"[]' id='sub_details"+div_id+k+"' class='form-control form-control-sm' ></textarea><input type='hidden' name='qty"+two+"[]' id='qty"+div_id+k+"' tabindex='10' class='form-control form-control-sm' value='1'></td><td  align='center'><a title='Delete' onclick=remove_subrow('"+div_id+"','"+k+"') class='btn btn-xs bg-orange remove1'><span class='fa fa-trash'></span></a></td>");
	  $('#'+tmp).after("<tr id='"+tmp3+"'></tr>");
	  $('#row_id_'+div_id).val(m);
  }
function get_enquiry_info() 
 {
   	var enq_id = document.getElementById("enq_id").value;	
   	if(enq_id!='')
   	{
	   	$.ajax({
	   	async:"false",
		type: "POST",
		url:"<?php echo base_url()?>index.php/Ajax/ajax_get_enquiry_info",
		data: {enq_id:enq_id} ,
		dataType: "json",
		success: function(msg){

			var url1= 'index.php/Sales/edit_enquiry/'+msg.enq_id+'/1';
			var x = '<u><a target="blank" href="<?php echo base_url()?>' + url1 + '">'+msg.enquiry_code+'</a></u>';
			document.getElementById("enq_code").innerHTML=x;
			document.getElementById("enquiry_code").value=msg.enquiry_code;		
			document.getElementById("enq_date").value=msg.enquiry_date;
			document.getElementById("customer_id").value=msg.customer_id;		
			document.getElementById("cust_name").innerHTML=msg.cust_code+' '+msg.cust_name;
			document.getElementById("client_ref").value=msg.client_ref;
			document.getElementById("enquiry_revision").value=msg.revision;		
			document.getElementById("enq_type").value=msg.enq_type;
			
			get_enquiry_items_list();
		     }
		});
	}
	else
	{
		document.getElementById("enq_code").innerHTML='';
		document.getElementById("enq_date").value='';
		document.getElementById("customer_id").value='';
		document.getElementById("cust_name").value='';
		document.getElementById("delivery_date").value='';
			
		document.getElementById('item_list_id').innerHTML='';
	}
 } 
 
function get_enquiry_items_list()
{
	var enq_id=$("#enq_id").val();
	var customer_id=$("#customer_id").val();
	var rev_version=$("#enquiry_revision").val();	
	$.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_enquiry_items_for_quote",
        data: {enq_id:enq_id, rev_version:rev_version} ,
        success: function(msg){	       	
		document.getElementById('item_list_id').innerHTML=msg;
		calculate_grand_total();
	     }
	});
	$.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_customer_address",
        data: {customer_id:customer_id} ,
        success: function(msg){	       	
		document.getElementById('cust_address').innerHTML=msg;
	     }
	});
}
function get_estimate_items_list()
{
	var est_id=$("#est_id").val();
	var customer_id=$("#customer_id").val();
	var rev_version=$("#enquiry_revision").val();	
	$.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_estimate_items_for_quote",
        data: {est_id:est_id, rev_version:rev_version} ,
        success: function(msg){	       	
			
		document.getElementById('item_list_id').innerHTML=msg;
		calculate_grand_total();
	     }
	});
	
}


function get_estimate_info() 
 {
   	var est_id = document.getElementById("est_id").value;	
   	if(est_id!='')
   	{
	   	$.ajax({
	   	async:"false",
		type: "POST",
		url:"<?php echo base_url()?>index.php/Ajax/ajax_get_estimate_info",
		data: {est_id:est_id} ,
		dataType: "json",
		success: function(msg){

			var url1= 'index.php/Sales/edit_enquiry/'+msg.enq_id+'/1';
			var x = '<u><a target="blank" href="<?php echo base_url()?>' + url1 + '">'+msg.enquiry_code+'</a></u>';
			document.getElementById("est_code").innerHTML=x;
			document.getElementById("enquiry_code").value=msg.enquiry_code;		
			document.getElementById("est_date").value=msg.enquiry_date;
			document.getElementById("est_customer_id").value=msg.customer_id;		
			document.getElementById("est_cust_name").innerHTML=msg.cust_code+' '+msg.cust_name;
			document.getElementById("est_client_ref").value=msg.client_ref;
			document.getElementById("enq_type").value=msg.enq_type;
			
			get_estimate_items_list();
		     }
		});
	}
	
 } 


function calculate_total(append_id)
{
	var price 	 = parseFloat(document.getElementById("price"+append_id).value);
	var quantity = parseFloat(document.getElementById("qty"+append_id).value);
	var total 	 = price*quantity;
	document.getElementById("total"+append_id).value=parseFloat(total).toFixed(2);

	calculate_grand_total();
}

function calculate_manf_total(append_id)
{
	var length 	 = (parseFloat(document.getElementById("manf_length"+append_id).value));
	var width 	 = (parseFloat(document.getElementById("manf_height"+append_id).value));
	var price 	 = parseFloat(document.getElementById("price"+append_id).value);
	var quantity = parseFloat(document.getElementById("qty"+append_id).value);

	// Calculate area based on length and width
	// var area = length * width;
	// var cost = (area / (1000 * 100)) * price; 
	// var total 	 = cost.toFixed(2) * quantity;
    var total 	 = price * quantity;

	document.getElementById("total"+append_id).value=parseFloat(total).toFixed(2);

	calculate_grand_total();
}

function calculate_discount(event,append_id){
	var total=0;
	var new_tot=0;
	if(event.target.id == "dis_per"+append_id){
		var dis_per = event.target.value;
		if( !isNaN(dis_per) && dis_per > 0 ){
		document.getElementById("dis_val"+append_id).value = 0;
		var price = parseFloat(document.getElementById("price"+append_id).value);
		var quantity = parseFloat(document.getElementById("qty"+append_id).value);
		var total = price*quantity;
		 new_tot = total - ((dis_per/100)*total);
		 document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
		

	}
	else{
		calculate_total(append_id);
	}
	}
	else if(event.target.id == "dis_val"+append_id){
		var dis_val = event.target.value;
		if(!isNaN(dis_val) && dis_val != 0){
		document.getElementById("dis_per"+append_id).value = '';
		var price = parseFloat(document.getElementById("price"+append_id).value);
		var quantity = parseFloat(document.getElementById("qty"+append_id).value);
		var total = price*quantity;
		 new_tot = total - dis_val;
		 document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
		
	}
	else{
		calculate_total(append_id);
	}
	}
	
	calculate_grand_total();
	
}
function calculate_grand_total()
{
	var i_value=0;i_total=0;
	$('.subItemAmt').each(function()
	{
		i_value=$(this).val();
		if(i_value=='')
			 i_value = 0;
		else
			i_total+=parseFloat(i_value);
	});
	if(isNaN(i_total)) var s_total = 0;

	document.getElementById("sub_total").value= parseFloat(i_total).toFixed(2);

	 if(document.getElementById("discount").value==0)
	 	var discount=0;
	 else
	 {
	 	var discount_per = parseFloat(document.getElementById("discount").value/100);
	 	var discount= i_total*discount_per;
	 	document.getElementById("discount_amt").value= parseFloat(discount).toFixed(2);
	 }
	 var discount= document.getElementById("discount_amt").value;
	 var total_before_vat = i_total-discount;
	
	document.getElementById("total_before_vat").value= parseFloat(total_before_vat).toFixed(2);


	var vat_percent= document.getElementById("vat_percent").value;
	var vat_per= parseFloat(vat_percent/100);
   	var calVatAmt = parseFloat(total_before_vat*vat_per);
	document.getElementById("vat_amt").value= parseFloat(calVatAmt).toFixed(2);
   	var grand_total = parseFloat(calVatAmt+total_before_vat);
	
	var crate=1;
	var grand_total = parseFloat(grand_total*crate);
	document.getElementById("grand_total").value= parseFloat(grand_total).toFixed(2);
}
function calculate_margin(event,append_id){
	var total=0;
	var new_tot=0;
	if(event.target.id == "mar_per"+append_id){
		var mar_per = event.target.value;
		if( !isNaN(mar_per) && mar_per > 0 ){
		document.getElementById("mar_val"+append_id).value = 0;

		var length 	 = (parseFloat(document.getElementById("manf_length"+append_id).value));
		var width 	 = (parseFloat(document.getElementById("manf_height"+append_id).value));
		var price 	 = parseFloat(document.getElementById("price"+append_id).value);
		var quantity = parseFloat(document.getElementById("qty"+append_id).value);

		// Calculate area based on length and width
		var area = length * width;
		var cost = (area / (1000 * 100)) * price; 
		var total 	 = cost.toFixed(2) * quantity;
		new_tot = total + ((mar_per/100)*total);
		document.getElementById("mar_val"+append_id).value = ((mar_per/100)*total);
		document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
		

	}
	else{
		calculate_manf_total(append_id);
	}
	}
	else if(event.target.id == "mar_val"+append_id){
		var mar_val = event.target.value;
		if(!isNaN(mar_val) && mar_val != 0){
		document.getElementById("mar_per"+append_id).value = '';
		var length 	 = (parseFloat(document.getElementById("manf_length"+append_id).value));
		var width 	 = (parseFloat(document.getElementById("manf_height"+append_id).value));
		var price 	 = parseFloat(document.getElementById("price"+append_id).value);
		var quantity = parseFloat(document.getElementById("qty"+append_id).value);

		// Calculate area based on length and width
		var area = length * width;
		var cost = (area / (1000 * 100)) * price; 
		var total 	 = cost.toFixed(2) * quantity;
		 new_tot = parseFloat(total) + parseFloat(mar_val);
		 document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
		
	}
	else{
		calculate_manf_total(append_id);
	}
	}
	
	calculate_grand_total();
	
}
function check_vat_option()
{
	var checkBox = document.getElementById("vatbox");
	var vat_percent="<?php echo $vat_percent?>";
	if (checkBox.checked == true){
		$("#vat_percent").val(vat_percent);		
		calculate_grand_total();
	 	
	} else {
	 
		$("#vat_percent").val(0);
	 	document.getElementById("vat_amt").value=0.00;
		calculate_grand_total();
	}
}
function get_currency_conversion()
{
	var str=$('#currency_id').val();
	var myarray = str.split("@");
	var cid=myarray[0];
	var crate=myarray[1];
	var currabrev=myarray[2];
	document.getElementById('cid').value=cid;
	document.getElementById('crate').value=crate;
	document.getElementById('currabrev').innerHTML=currabrev;
	calculate_grand_total();
}

 
function copy_billing_address()
{
	var checkBox = document.getElementById("copy_address");
	// If the checkbox is checked, display the output text
	if (checkBox.checked == true){
		var billing_addr1 = document.getElementById("billing_addr1").value;
		var billing_city = document.getElementById("billing_city").value;
		var billing_state = document.getElementById("billing_state").value;
		var billing_po = document.getElementById("billing_po").value;
		var billing_country = document.getElementById("billing_country").value;
		
	 	document.getElementById("shipping_addr1").value=billing_addr1;
	 	document.getElementById("shipping_city").value=billing_city;
	 	document.getElementById("shipping_state").value=billing_state;
	 	document.getElementById("shipping_po").value=billing_po;
	 	document.getElementById("shipping_country").value=billing_country;
	 	
	} else {
	 
	 	document.getElementById("shipping_addr1").value='';
	 	document.getElementById("shipping_city").value='';
	 	document.getElementById("shipping_state").value='';
	 	document.getElementById("shipping_po").value='';
	 	document.getElementById("shipping_country").value='';
	}
}

function get_trading_product_info(append_id)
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
				document.getElementById("desc"+append_id).value=msg.item_desc;
		}
	});
	}
	else
	{
		document.getElementById("desc"+append_id).value='';
	}
}
function get_listing() {
    var doctype = document.getElementById("doc_type").value;
 
    if (doctype === "Enquiry") {
        document.getElementById('enq_list').style.display = 'block';
        document.getElementById('est_list').style.display = 'none';
        document.getElementById('enq_div').style.display = 'block';
		document.getElementById('est_div').style.display = 'none';

        //document.getElementById('doc_type').disabled = 'true';
    } else if (doctype === "Estimate") {
        document.getElementById('enq_list').style.display = 'none';
        document.getElementById('est_list').style.display = 'block';
        document.getElementById('est_div').style.display = 'block';
		document.getElementById('enq_div').style.display = 'none';

    }
}

document.addEventListener('DOMContentLoaded', function () {
    var selectedEnqId = '<?php echo !empty($selected_enq_id) ? $selected_enq_id : ''; ?>';
    var enqSelect = document.getElementById('enq_id');
    if (selectedEnqId && enqSelect) {
        enqSelect.value = selectedEnqId;
        if (typeof get_enquiry_info === 'function') {
            get_enquiry_info();
        }
    }
});

$(function () {
	
	$('#term1').data('select2')
if ($('#term1').hasClass("select2-hidden-accessible")) {
    $('#term1').select2('destroy');
}

$('#term1').select2({
    placeholder: "Select Payment Term",
    allowClear: true,
    width: '100%',
    escapeMarkup: function(markup) {
        return markup;
    },
 language: {
    noResults: function () {
        console.log("noResults called");
        return "Testing...";
    }
}
});
//   $('#term1').select2({
//     placeholder: "Select Payment Term",
//     allowClear: true,
//     width: '100%',
//     language: {
//         noResults: function () {
//             var searchTerm = $(".select2-search__field").val() || '';

//             return 'No payment term found. <button type="button" class="btn btn-sm btn-primary ms-2" id="add_payment_term_link_btn">Add "' + searchTerm + '"</button>';
//         }
//     },
//     escapeMarkup: function (markup) {
//         return markup;
//     }
// });
$(document).on('click', '#add_payment_term_link_btn', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var searchTerm = $(".select2-search__field").val();

    $('#new_payment_term').val(searchTerm);
    $('#paymentTermModal').modal('show');
});
console.log($.fn.select2.defaults.defaults);



    $('#save_payment_term_btn').on('click', function () {
        var term = $.trim($('#new_payment_term').val());
        if (!term) {
            alert('Please enter a payment term');
            return;
        }

        $.ajax({
            url: "<?php echo base_url('index.php/Ajax/save_payment_term'); ?>",
            type: "POST",
            dataType: "json",
            data: { payment_term: term },
            success: function (response) {
                $('#paymentTermModal').modal('hide');

                var value = response.id ? response.id : term;
                var text = response.payment_term ? response.payment_term : term;

                if ($('#term1 option[value="' + value + '"]').length === 0) {
                    $('#term1').append(new Option(text, value, true, true)).trigger('change');
                } else {
                    $('#term1').val(value).trigger('change');
                }

                $('#new_payment_term').val('');
            },
            error: function () {
                alert('Error saving payment term');
            }
        });
    });
});
</script>

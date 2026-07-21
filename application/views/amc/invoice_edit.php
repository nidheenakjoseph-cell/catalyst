<div class="card-body">
	
<?php 
foreach($records1 as $row) { ?>	
	<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>AMC/update_invoice_data" autocomplete="off" enctype="multipart/form-data">
		<div class="form-group row">
	  		<label class="col-xs-12 col-sm-2 col-md-3 col-lg-2 col-form-label">AMC Agreement Code <span style="color: red;"> * </span></label>
	  		
					  <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
						<input type="text" name="invcode" id="invcode" class="form-control form-control-sm"  tabindex='1' value="<?php echo $row->invoice_code; ?>">
						<input type="hidden" name="invoice_id" id="invoice_id" value="<?php echo $row->invoice_id; ?>">
					</div>
					<label class="col-xs-12 col-sm-2 col-md-3 col-lg-2 col-form-label">AMC Agreement Date <span style="color: red;"> * </span></label>
	  		
					<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >		                  
		    	<input type="text" class="form-control form-control-sm " id="invdate" name="invdate" value="<?php echo $row->invoice_date?>" required tabindex='2' readonly>	
    	    </div>
	  		
		</div>
		

		<div class="form-group row">
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">AMC Start Date<span style="color: red;"> * </span></label>
			<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >
						                  
		    			<input type="date" class="form-control form-control-sm " id="amc_start_date" name="amc_start_date"  value="<?php echo $row->amc_start_date;?>" tabindex='3'>
					
    	    </div>
			<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">AMC End Date<span style="color: red;"> * </span></label>
			<div class="col-xs-12 col-sm-9 col-md-3 col-lg-2" >
						                  
		    			<input type="date" class="form-control form-control-sm " id="amc_end_date" name="amc_end_date" value="<?php echo $row->amc_end_date;?>" required tabindex='4'>
					
    	    </div>
		</div>
		
		
		
		<div id="item_list_id"> 
		<?php //$this->load->helper('stock_helper.php');
 //$this->load->helper('sales_helper.php');?>
<?php foreach($records1 as $row) { ?>	
	<div class="form-group row" >
	    	<div class="col-md-12">
			<div class="dt-responsive">
			<table class='bg-soft-green' width='100%' cellspacing="0" colspacing="0" border='1' >
				<tr>
					<th width="15%">Customer / Enquiry No :</th>	
					<th id='cust_name'><?php echo $row->cust_name."-";?><label id='enq_code'><?php echo $row->amc_enq_code;?></label></th>
					
					
					
				</tr>
				<tr>
					<th>Project</th>
				   <th><input type="text" name='project_name' id='project_name' class="form-control" value="<?php echo $row->project_name;?>" readonly="TRUE"></th>
					
					<input type="hidden" id='customer_id' name='customer_id' class="form-control" value="<?php echo $row->customer_id;?>" readonly="TRUE">
					
					
					<input type="hidden" id='enq_id' name='enq_id' value='<?php echo $row->enq_master_id;?>'> 
					<input type="hidden" id='enquiry_code' name='enquiry_code' value='<?php echo $row->amc_enq_code;?>'>
				</tr>
				<tr><td >Service Scheme Plan : </td><td colspan="2"><input type="text" class="form-control" readonly="true" value="<?php echo $row->service_scheme;?>" name="service_scheme"/></td></tr>
				<tr><td >Scope of Work : </td><td colspan="2"><input type="text" class="form-control" readonly="true" value="<?php echo $row->scope_work;?>" name="scope_work"/></td></tr>
				
			</table>
			</div>
	   	</div>
	</div>
	
	<div class="form-group row" >
		<table>
		<thead>
		<tr>
		<tr>
		    
			<th width='30%'>Description</th>    
			<th width='20%'>Brand</th>     
			<th width='10%'>Capacity</th>     
		    <th width='10%'>Qty</th>  
			<th width='10%'>Rate</th>  
		    <th width='20%'>Total</th>  
			<th></th> 	     
			
		</tr>
				<!-- <a id="add_row" title="Add" class="btn btn-sm bg-orange" ><span class="fa fa-plus"></span></a> -->
			
		</tr>
		</thead>
	        <tbody id="mytbbody">
		<?php $i=5000; foreach($records2 as $r) { ?>
		<tr id="addr<?php echo $i;?>" style="background-color:#94C973!important; font-weight:bold">

			<td >
				
				<input type="text" name ="product_id[]" id = "product_id<?php echo $i;?>" class="form-control" value ="<?php echo $r->product_id; ?>"/>
			</td>
			<td>
				<input type="text" name ="brand[]" id = "brand<?php echo $i;?>" class="form-control" value ="<?php echo $r->brand; ?>"/>
			</td>
			<td >	
			   <input type="text" name ="capacity[]" id = "capacity<?php echo $i;?>" class="form-control" value ="<?php echo $r->capacity; ?>"/>
		</td>
		<td>
			<input type="text" name="qty[]" id="qty<?php echo $i;?>"  class="form-control " value="<?php echo $r->quantity;?>" onchange="calculate_total('<?php echo $i;?>')">
		</td>
		<td>
			<input type="text" step='0.01' name="price[]" id="price<?php echo $i;?>" class="form-control"  onkeyup="calculate_total('<?php echo $i;?>')" required value="<?php echo $r->price;?>">
		</td>
			<td>
				<input type="text" name="total[]" id="total<?php echo $i;?>" value="<?php echo $r->total;?>" class="form-control subItemAmt" readonly required>
				
				<input type="hidden"  name="mainqty[]" value="<?php echo $r->quantity;?>" >
				
				<input type="hidden"  name="trans_id[]" value="<?php echo $r->trans_id;?>" >
				<input type="hidden"  name="append_id[]" value="<?php echo $i;?>" >
				
				
			</td>
			<td><a id='delete_row' title="Delete" onclick='remove_row("<?php echo $i;?>")' class="btn btn-xs bg-orange remove1"><span class="fa fa-trash"></span></a></td>
		</tr>
		
		
		<?php }  $i++; } ?>
		<tr id='addr1'></tr>
		</tbody>
	</table>
	</div>
	
	<div class="form-group row">
		    <label class="col-xs-12 col-sm-3 col-md-1 col-lg-1 col-form-label">SubTot</label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		     	 <input type="text" id='sub_total' name='sub_total' readonly class="form-control form-control-sm bg-soft-gray" value="<?php echo $row->sub_total;?>" >
		    </div>
			<label class="col-xs-12 col-sm-1 col-md-1 col-lg-1 col-form-label">Dis.%:</label>
	    	    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
			      <input type="number" name="discount" id="discount" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value="<?php echo $row->discount_percent;?>" tabindex=7>
		      </div>
	    	    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
			      <input type="number" step="0.01" name="discount_amt" id="discount_amt" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value="<?php echo $row->discount_amt;?>" tabindex=8>
		     </div>
	     	   
		    <label class="col-xs-12 col-sm-2 col-md-2  col-lg-2 col-form-label">Total before VAT</label>
		    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
		       <input type="text" id='total_before_vat' name='total_before_vat' readonly class="form-control form-control-sm bg-soft-gray" value="<?php echo $row->sub_total-$row->discount_amt;?>" >
		      </div>
		</div>
		<hr class='bg-primary'></hr>
		<div class="form-group row">
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">VAT (<?php echo $row->vat_percent?>%) </label>
		    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
		      <input type="text" id='vat_amt' name='vat_amt' class="form-control form-control-sm bg-soft-gray" readonly value="<?php echo $row->vat_amt;?>" readonly>
	     		  <input type="hidden" id='vat_percent' name='vat_percent'  value="<?php echo $row->vat_percent;?>" >
	     		  <input type="hidden" id='vat_percent1' name='vat_percent1' value="<?php echo $row->vat_percent;?>" >
		      </div>
		   
		
		    <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label"> Currency Rate <span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		    	<select tabindex="13" class="form-select form-control-sm" id="currency_id" name="currency_id" onchange="get_currency_conversion()" style='width:175px'>
				
				<?php foreach($currency_list as $s) {?>
				  <option value="<?php echo $s->id.'@'.$s->rate.'@'.$s->currabrev; ?>"><?php echo $s->country.' '.$s->currabrev;?></option>
				<?php } ?>
		      </select>
	      		<input type="hidden" id='cid' name='cid' value="<?php echo $row->currency_id;?>">
	      		<input type="hidden" id='crate' name='crate' class="form-control form-control-sm bg-soft-gray" readonly value="<?php echo $row->currency_rate;?>">
		      </div>
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Grand Total <span id='currabrev'><?php echo $row->currabrev;?></span><span style="color: red;"> * </span></label>
		    <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
		      <input type="text" id='grand_total' name='grand_total'  class="form-control form-control-sm"  value="<?php echo $row->grand_total;?>" required>
		      </div>
		</div>
		<hr>
		<input type="hidden" name="validity" id="validity" value='<?php echo $row->validity;?>' >
		<input type="hidden" name="revision" id="revision" value='<?php echo $row->revision;?>' >
		
	
	            
		 

		<div class="form-group row">
			<label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label"><span style="color: blue;">Terms of Payment   </span></label>
	    	    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
				<input class="form-control col-sm-2 form-control-sm" type="text" id="payment_terms" name="term1" value="<?php echo $row->payment_term; ?>" readonly/>
		     </div>	
				
		</div>
		<div id="installments_table">

		<table class='table'>
			<tr><th>Installment Name</th><th>Period</th><th>Payment Date</th><th>Amount</th></tr>
			<?php foreach($records3 as $rr) {?>
				<tr><td><input type='text' name='ins_name[]' value='<?php echo $rr->ins_name; ?>' readonly/></td><td>From<input type='date' name='from[]' value='<?php echo $rr->from_date; ?>'/> To<input type='date' name='to[]' value='<?php echo $rr->to_date; ?>'/></td><td><input type='date' name='payment_date[]' value='<?php echo $rr->pay_date; ?>'></td><td><input type='number' name='installment_amount[]' value='<?php echo $rr->installment_amount; ?>'></td></tr>
			<?php } ?>
		</div>
		


		</div>
		<hr>
		<div class="form-group row">
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label" style="color:blue">Conditions of AMC:</label>
		<div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
				<textarea  class="form-control col-sm-2 form-control-sm" rows="6" tabindex="18" name="conditions">
					<?php echo $row->conditions;?>
				</textarea>
			</div>
		</div>
		<hr>
		<div class="form-group row">
		<label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label" style="color:blue">Exclusions from AMC:</label>
		<div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
				<textarea  class="form-control col-sm-2 form-control-sm" rows="6" tabindex="18" name="exclusions">
				<?php echo $row->exclusions;?>
				</textarea>
			</div>
		</div>
<hr>
		
		<hr>
		<h6>Company Bank Details</h6>
		<div class="form-group row">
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
					
				    	<tr style='font-size: 13px;'>
						
						<td><input type="text" name="bname_old[]" id="bname" tabindex='2' class="form-control" placeholder="" value="<?php echo $row->bank_name;?>" readonly></td>
						<td><input type="text" name="bacc_old[]" id="bacc" tabindex='3' class="form-control" placeholder="" value="<?php echo $row->bank_account;?>"readonly ></td>
						<td><input type="text" name="bbranch_old[]" id="bbranch" tabindex='3' class="form-control" placeholder="" value="<?php echo $row->bank_branch;?>" readonly></td>
						<td><input type="text" name="biban_old[]" id="biban" tabindex='3' class="form-control" placeholder="" value="<?php echo $row->bank_iban;?>" readonly></td>
						<td><input type="text" name="bswift_old[]" id="bswift" tabindex='3' class="form-control" placeholder="" value="<?php echo $row->bank_swift;?>" readonly></td>
					</tr>
	     				
				</tbody>
			</table>
		</div>
		
		<div class="form-group row">
		     	<label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Sales Person:</label>
		    	<div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
			      <select tabindex="1" class="form-select form-control-sm select2" id="user_id" name="user_id"  style='width:170px'>
				<option value="">Select</option>
				<?php foreach($user_records as $s) {?>
				  <option <?php if($this->session->userdata('user_id')==$s->user_id) echo 'selected'; ?> value="<?php echo $s->user_id ?>"><?php echo $s->user_name;?></option>
				<?php } ?>
			      </select>
		       </div>
		     	
		</div>
		  
		<div class="form-group row">
			<label class="col-sm-2"></label>
			<div class="col-sm-10">
			<button type="submit"  tabindex="6"  id="add" class="btn btn-primary m-b-0">SAVE</button>
			</div>
		</div>
	    </form>
		<?php } ?>
        </div>
    </div>
</div>
</div>
</div>
</div>

<script>



function remove_row_inv_dr(append_id)
{    	 
$('#inv_dr_addr'+append_id).attr("id","inv_dr_addr"+append_id+"x");
$('#inv_dr_addr'+append_id+"x").remove();
}
function remove_row_inv_cr(append_id)
{    	 
$('#inv_cr_addr'+append_id).attr("id","inv_cr_addr"+append_id+"x");
$('#inv_cr_addr'+append_id+"x").remove();
}


function remove_row(append_id)
   {    	 
        $('#addr'+append_id).attr("id","addr"+append_id+"x");
        $('#addr'+append_id+"x").remove();
        calculate_grand_total();
   }
function get_quotation_info()
{
	var qid = document.getElementById("qid").value;	
   	if(qid!='')
   	{
	   	$.ajax({
	   	async:"false",
		type: "POST",
		url:"<?php echo base_url()?>index.php/Ajax/ajax_get_amc_quotation_info",
		data: {qid:qid} ,
		success: function(msg){
			
			document.getElementById('item_list_id').innerHTML=msg;
			get_inv_code();
			
				$.ajax({
			   	async:"false",
				type: "POST",
				url:"<?php echo base_url()?>index.php/Ajax/ajax_get_cust_accountId_from_quote",
				data: {qid:qid} ,
				success: function(accid){
					
					var grand_total= document.getElementById("grand_total").value;
					var sub_total= document.getElementById("sub_total").value;
					var discount_amt= document.getElementById("discount_amt").value;
					var vat_amt= document.getElementById("vat_amt").value;
					var crate = document.getElementById('crate').value;
					var x= (grand_total*crate).toFixed(2);	
					
				     }
				});
		     }
		});
	}
}

function get_inv_code()
{
	//var type = document.getElementById("inv_type").value;
	var ref_no = '';	
	$('.select3').select2({ width: "220px" });
	$.ajax({
		type: "POST",
		url:"<?php echo base_url()?>index.php/AMC/get_invoice_code",
		data: {ref_no:ref_no} ,
		success: function(msg){	  
			document.getElementById("invcode").value=msg;
		     }
	});
}



 function calculate_percent()
 {
    var grand_total = parseFloat(document.getElementById("grand_total").value);
	var advance_percent = document.getElementById("received_percent").value;	
	var adv_per= parseFloat(advance_percent/100);
	var x= parseFloat(grand_total*adv_per).toFixed(2);
	//alert(x);
	document.getElementById("received_amt").value=x;
	calculate_advance();
 }
 
 
 function calculate_advance()
 {
    	var grand_total = parseFloat(document.getElementById("grand_total").value);
	var received_amt = document.getElementById("received_amt").value;	
	var bal_amt= parseFloat(grand_total-received_amt);
	document.getElementById("balance").value=bal_amt;
 }
 function calculate_total(append_id)
{
	var price = parseFloat(document.getElementById("price"+append_id).value);
	var quantity = parseFloat(document.getElementById("qty"+append_id).value);
	var total = price*quantity;
	document.getElementById("total"+append_id).value=parseFloat(total).toFixed(2);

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
		var discount= i_total*discount_per
	}
	var total_before_vat = i_total-discount;
	
	document.getElementById("discount_amt").value= parseFloat(discount).toFixed(2);
	document.getElementById("total_before_vat").value= parseFloat(total_before_vat).toFixed(2);

	var vat_percent= document.getElementById("vat_percent").value;
	var vat_per= parseFloat(vat_percent/100);
   	var calVatAmt = parseFloat(total_before_vat*vat_per);
	document.getElementById("vat_amt").value= parseFloat(calVatAmt).toFixed(2);
	document.getElementById("inv_cr_amount0").value= parseFloat(i_total).toFixed(2);
	document.getElementById("inv_cr_amount1").value= parseFloat(calVatAmt).toFixed(2);
	document.getElementById("inv_cr_amount2").value= parseFloat(discount).toFixed(2);
   	
	var miscellaneous_amt1= parseFloat(document.getElementById("miscellaneous_amt1").value);
	var miscellaneous_amt2= parseFloat(document.getElementById("miscellaneous_amt2").value);
   	var grand_total = parseFloat(calVatAmt+total_before_vat+miscellaneous_amt1+miscellaneous_amt2);
	
	//var crate= document.getElementById('crate').value;
	var crate=1;
	var grand_total = parseFloat(grand_total*crate);
	document.getElementById("grand_total").value= parseFloat(grand_total).toFixed(2);
	document.getElementById("inv_dr_amount0").value= parseFloat(grand_total*document.getElementById('crate').value).toFixed(2);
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
	
	var grand_total= document.getElementById("grand_total").value;
	var crate = document.getElementById('crate').value;
	var x= (grand_total*crate).toFixed(2);	
	document.getElementById("inv_dr_amount0").value=x; 
			
	//calculate_grand_total();
}
function check_vat_option()
{
	var checkBox = document.getElementById("vatbox");	
	var vat_percent=document.getElementById("vat_percent1").value;
	
	// If the checkbox is checked, display the output text
	if (checkBox.checked == true){
		$("#vat_percent").val(vat_percent);	
		calculate_grand_total();
		//var total_before_vat = document.getElementById("total_before_vat").value;
		//var subtot=parseFloat(total_before_vat*(vat_percent/100)).toFixed(2);
		//var x= parseFloat(total_before_vat)+parseFloat(subtot);
	 	//document.getElementById("vat_amt").value=subtot;
	 	//document.getElementById("grand_total").value=parseFloat(x).toFixed(2);
	 	
	} else {
	 
		$("#vat_percent").val(0);
	 	document.getElementById("vat_amt").value=0.00;	
		calculate_grand_total();
		//var total_before_vat = document.getElementById("total_before_vat").value;
	 	//document.getElementById("grand_total").value=total_before_vat;
	}
}

function get_account_balance(append_id,type,crdr_type)
{
	if(type=='inv_dr' || type=='inv_cr')
		var x= 'inv_';
	else
		var x= 'receipt_';
		
	var account_id=document.getElementById(x+crdr_type+append_id).value;
	var today="<?php echo date('Y-m-d')?>";
	$.ajax
	({
		url: "<?php echo site_url('Accounts/get_account_balance'); ?>",
		type: 'POST',
		data: {account_id: account_id, today:today },
		success: function(msg) {
			if(msg)
			{
				//alert(msg);
				document.getElementById('set_balance'+type+append_id).innerHTML='Balance: '+msg;
				
			}
		}
	});
}
// function check_total()
// {
// 	var type = document.getElementById("inv_type").value;
// 	if(type=='TI')
// 	{
		
// 		document.getElementById("inv_debtor0").required = true;
// 		document.getElementById("inv_dr_amount0").required = true;
		
// 		var a1 = parseFloat(document.getElementById("inv_cr_amount0").value);
// 		var a2 = parseFloat(document.getElementById("inv_cr_amount1").value);
// 		var a3 = parseFloat(document.getElementById("inv_cr_amount2").value);
// 		var a4 =parseFloat(document.getElementById("inv_cr_amount3").value);
// 		var k_total= parseFloat(a1+a2+a4-a3).toFixed(2);
		
// 	 	var dr_total=$('#inv_dr_amount0').val();

// 		 if(parseFloat(k_total) != parseFloat(dr_total))
// 		{
// 		     alert("Both debit total and credit total must match");
// 		     return false;
// 		}
// 	}
// 	else
// 	{
		
// 		document.getElementById("inv_debtor0").required = false;
// 		document.getElementById("inv_dr_amount0").required = false;
// 		return true;
// 	}
// }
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
function generateTable() {
    var numInstallments = parseInt(document.getElementById("num_installments").value, 10);
    var start_date = document.getElementById("amc_start_date").value;
    var end_date = document.getElementById("amc_end_date").value;
    var grand_total = parseFloat(document.getElementById("grand_total").value);

    var tableHTML = "<table class='table'><tr><th>Installment Name</th><th>Period</th><th>Payment Date</th><th>Amount</th></tr>";

    // Convert start_date and end_date to Date objects
    var startDateObj = new Date(start_date);
    var endDateObj = new Date(end_date);

    // Calculate total duration in milliseconds
    var totalDuration = endDateObj.getTime() - startDateObj.getTime();
    
    // Calculate payment amount
    var pay_amt = grand_total / numInstallments;

    // Initialize toDate for the first installment
    var toDate = new Date(startDateObj);

    for (var i = 0; i < numInstallments; i++) {
        // Calculate fromDate for the first installment
        var fromDate = new Date(toDate);

        // For the first installment, set toDate to the end of the period
        if (i === 0) {
            toDate.setTime(startDateObj.getTime() + (totalDuration / numInstallments));
        } else {
            // For subsequent installments, set fromDate to the next day after the previous toDate
            fromDate.setDate(toDate.getDate() + 1);
            // Calculate the toDate based on the same interval as before
            toDate = new Date(fromDate);
            toDate.setTime(fromDate.getTime() + (totalDuration / numInstallments));
        }

        // Format dates as YYYY-MM-DD for HTML input[type='date']
        var fromDateString = fromDate.toISOString().split('T')[0];
        var toDateString = toDate.toISOString().split('T')[0];

        // Determine installment name (e.g., "1st Installment")
        var suffix = (i === 0) ? "st" : (i === 1) ? "nd" : (i === 2) ? "rd" : "th";
        var installmentName = (i + 1) + suffix;
        var ins_name = installmentName + ' Installment';

        // Add row to the table with the installment name
        tableHTML += "<tr><td><input type='text' name='ins_name[" + i + "]' value='" + ins_name + "' readonly/></td><td>From<input type='date' name='from[" + i + "]' value='" + fromDateString + "'/> To<input type='date' name='to[" + i + "]' value='" + toDateString + "'/></td><td><input type='date' name='payment_date[" + i + "]' value='" + fromDateString + "'></td><td><input type='number' name='installment_amount[" + i + "]' value='" + pay_amt.toFixed(2) + "'></td></tr>";
    }

    tableHTML += "</table>";

    // Insert the generated table HTML into the DOM
    document.getElementById("installments_table").innerHTML = tableHTML;
}


</script>

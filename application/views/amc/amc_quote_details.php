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
			      <input type="number" step="0.01" name="discount_amt" id="discount_amt" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value="<?php echo $row->discount;?>" tabindex=8>
		     </div>
	     	   
		    <label class="col-xs-12 col-sm-2 col-md-2  col-lg-2 col-form-label">Total before VAT</label>
		    <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
		       <input type="text" id='total_before_vat' name='total_before_vat' readonly class="form-control form-control-sm bg-soft-gray" value="<?php echo $row->sub_total-$row->discount;?>" >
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
			<label class="col-xs-12 col-sm-1 col-md-2 col-lg-3 col-form-label"><span style="color: blue;">Enter number of instalments</span> <span style="color: red;"> * </span></label>
	    	    <div class="col-xs-12 col-sm-9 col-md-3 col-lg-2">
			      <input type="text" name="num_installments" id="num_installments" class="form-control form-control-sm" required><a style="color:red" onclick="generateTable()">Click to add details</a>
		     </div>		
		</div>
		<div id="installments_table"></div>
		
		<div id="ppm_table" style="margin-top: 20px;"></div>
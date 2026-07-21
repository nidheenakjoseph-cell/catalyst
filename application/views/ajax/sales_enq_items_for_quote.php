<?php $this->load->helper('stock_helper.php');

foreach($records as $res1)
{
   if($res1->enq_type=='1')
   {?>
	<table id="tab_logic">
		<thead>
		<tr>
		   
		    <th width='20%'>Product</th>   
			<th width='20%'>Remarks</th>      
		    <th width='10%'>Qty</th>  
			<th width='20%'>Price</th>   
		    <th width='20%'>Total</th>   
		    <th></th>  
		</tr>
		</thead>	
 		<?php $i=5000; foreach($records2 as $r) { ?>
		<tr id="addr<?php echo $i;?>" style=" font-weight:bold">
			
			<td width='20%'>
				<input type="text"  name="product_code[]" id="product_code<?php echo $i;?>"  class="form-control form-control-sm"  required value="<?php echo $r->product_code;?>">
				<input type="hidden"  name="product_id[]" id="product_id<?php echo $i;?>"  class="form-control form-control-sm"  required value="<?php echo $r->product_id;?>">
				
			</td>
			<td width='20%'>	
				<textarea class="form-control" name ="remarks[]" id="remarks<?php echo $i;?>"></textarea>
				
			</td>
			<td width='10%'>	
				
				<input type="number" name="qty[]" id="qty<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->quantity;?>" onchange="calculate_total('<?php echo $i;?>')">
			</td>
			<td width='20%'>	
				
				<input type="number" step='0.01' name="price[]" id="price<?php echo $i;?>" class="form-control form-control-sm" readonly  onchange="calculate_total('<?php echo $i;?>')" value="<?php echo $r->unit_price;?>" tabindex='9' required>
			</td>
			
			<td width='20%'>
				<input type="number" name="total[]" id="total<?php echo $i;?>" value="<?php echo $r->unit_price*$r->quantity;?>"  class="form-control bg-soft-gray form-control-sm subItemAmt" readonly required>
				
			</td>
			<td>
				
				
				<input type="hidden"  name="trans_id[]" value="<?php echo $r->trans_id;?>" >
				<input type="hidden"  name="append_id[]" value="<?php echo $i;?>" >
				<br>
				<a id='delete_row' title="Delete" onclick='remove_row("<?php echo $i;?>")' class="btn btn-xs bg-orange remove1"><span class="fa fa-trash"></span></a>
			</td>
		</tr>	
		<?php $i++; } ?>
	   	<tbody id="mytbbody"> 
			<tr id='addr1'></tr>
	        </tbody>	
		</table>
<?php }
 elseif($res1->enq_type=='3')
 {?>
  <table id="tab_logic">
	  <thead>
	  <tr>
		 
		  <th colspan="2">Product Details</th> 
		  
		  
		  <th width='20%'>Remarks</th>      
		  <th width='10%'>Qty</th>  
		  <th width='20%'>Price</th>   
		  <th width='20%'>Total</th>   
		  <th></th>  
	  </tr>
	  </thead>	
	   <?php $i=5000; foreach($records2 as $r) { ?>
	  <tr id="addr<?php echo $i;?>" style=" font-weight:bold;border-bottom:2px solid #ccc;margin-top:4%;">
		  
		  <td width='20%'>
			  <input type="text"  name="product_code[]" id="product_code<?php echo $i;?>"  class="form-control form-control-sm"  required value="<?php echo $r->product_code;?>">
			  <input type="hidden"  name="product_id[]" id="product_id<?php echo $i;?>"  class="form-control form-control-sm"  required value="<?php echo $r->product_id;?>">
			  Brand:<br/><input type="text"  name="brand[]" id="brand<?php echo $i;?>"  class="form-control form-control-sm"  required value="<?php echo $r->brand;?>">
			  
		  </td>
		  <td width='20%'>	
		 Model:<br/>
		  	
		  <input type="text"  name="model[]" id="model<?php echo $i;?>"  class="form-control form-control-sm"  value="<?php echo $r->model;?>" readonly>
		 
		  Capacity:<br/>
		 
		  <input type="text"  name="capacity[]" id="capacity<?php echo $i;?>"  class="form-control form-control-sm"  value="<?php echo $r->capacity;?>" readonly>
		  
		  </td>
		  <td width='20%'>	
			  <textarea class="form-control" name ="remarks[]" id="remarks<?php echo $i;?>"></textarea>
			  
		  </td>
		  <td width='10%'>	
			  
			  <input type="number" name="qty[]" id="qty<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->quantity;?>" onchange="calculate_total('<?php echo $i;?>')">
		  </td>
		  <td width='20%'>	
			  
			  <input type="number" step='0.01' name="price[]" id="price<?php echo $i;?>" class="form-control form-control-sm" readonly  onchange="calculate_total('<?php echo $i;?>')" value="<?php echo $r->unit_price;?>" tabindex='9' required>
		  </td>
		  
		  <td width='20%'>
			  <input type="number" name="total[]" id="total<?php echo $i;?>" value="<?php echo $r->unit_price*$r->quantity;?>"  class="form-control bg-soft-gray form-control-sm subItemAmt" readonly required>
			  
		  </td>
		  <td>
			  
			  
			  <input type="hidden"  name="trans_id[]" value="<?php echo $r->trans_id;?>" >
			  <input type="hidden"  name="append_id[]" value="<?php echo $i;?>" >
			  <br>
			  <a id='delete_row' title="Delete" onclick='remove_row("<?php echo $i;?>")' class="btn btn-xs bg-orange remove1"><span class="fa fa-trash"></span></a>
		  </td>
	  </tr>	
	  <?php $i++; } ?>
		 <tbody id="mytbbody"> 
		  <tr id='addr1'></tr>
		  </tbody>	
	  </table>
<?php }
else   //manufacturing
{?>
	<!--<a id="add_row1" title="Add" class="btn btn-sm bg-orange" >Add Main Heading<span class="fa fa-plus"></span></a>-->
	
	<?php $i=5000; 
	//echo '<pre>';print_r($records2);exit;
	
	foreach($records2 as $r) { ?>
	<div class="form-group row"  id='product_div<?php echo $i; ?>'>
	<table   id="pdetails<?php echo $i; ?>">
    		<thead>
		<tr>
		   <!-- <th>Sr </th>  -->
		    <th width='25%'>Product</th>  
			<th width="10%">Length</th> 
			<th width="10%">Width</th>     
		    <th width="10%">Quantity</th>  
			<th width="10%">Price</th>  
		    <th width="8%">Margin(%)</th>  
			<th width="8%">Margin</th>     
		    <th width="15%">Total</th>   
		   
		</tr>
		</thead>
		<tr id="addr<?php echo $i;?>" style="background-color:azure; font-weight:bold;">
			<td>
				<input type="text"  name="product_code[]" id="product_code<?php echo $i;?>"  class="form-control form-control-sm"  required value="<?php echo $r->product_code;?>">
				<input type="hidden"  name="desc[]" id="desc<?php echo $i;?>"  class="form-control form-control-sm"  required value="<?php echo $r->product_description;?>">
				<input type="hidden"  name="product_id[]" value="<?php echo $r->product_id;?>" >
				<br/>
				<textarea class="form-control" name ="remarks[]" id="remarks<?php echo $i;?>"></textarea>
			</td>
			<td>	
				<input type="number" name="manf_length[]" id="manf_length<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->manf_length;?>" onchange="calculate_manf_total('<?php echo $i;?>')">
			</td>
			<td>
				<input type="number" name="manf_height[]" id="manf_height<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->manf_height;?>" onchange="calculate_manf_total('<?php echo $i;?>')" >
				<input type="hidden" name="manf_color[]" id="manf_color<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->manf_color;?>">			
			</td>
			<td>	
				<input type="number" name="qty[]" id="qty<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->quantity;?>" onchange="calculate_manf_total('<?php echo $i;?>')">
			</td><td>
				<input type="number" step='0.01' name="price[]" id="price<?php echo $i;?>" class="form-control bg-soft-gray form-control-sm"  onchange="calculate_manf_total('<?php echo $i;?>')" value="<?php echo $r->unit_price;?>"  required>
			</td>
			<td>	
				<input type="number" name="mar_per[]" id="mar_per<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" placeholder="0%" onchange="calculate_margin(event,'<?php echo $i;?>')">
			</td>
			<td>
				<input type="text" name="mar_val[]" id="mar_val<?php echo $i;?>" class="form-control bg-soft-gray form-control-sm"  onchange="calculate_margin(event,'<?php echo $i;?>')" value=0 >
			</td>
			<td>
				<input type="number" name="total[]" id="total<?php echo $i;?>" value="<?php echo $r->unit_price*$r->quantity;?>"  class="form-control bg-soft-gray form-control-sm subItemAmt" readonly required>
				
			</td>


		</tr>
		<?php $k=0; if($trans_records2){?>
		<tr>
			<td colspan='6'>
				<table width='100%'>
				<?php foreach($trans_records2 as $t) :
				if($t->trans_id1==$r->trans_id){?>
				<tr id="<?php echo 'd'.$i.'_ptr'.$k; ?>" >
					<td>
						<textarea rows='3' cols='10'  name="sub_details<?php echo $i;?>[]" id="sub_detailsd<?php echo $i.$k;?>" style="font-size:11px; font-weight:bold;" class="form-control form-control-sm"  required><?php echo $t->sub_details;?></textarea>
					</td>
					<td align='center'>
						<input type="hidden" name="qty<?php echo $i;?>[]" id="qty<?php echo $i.$k;?>" tabindex='10' class="form-control form-control-sm" value="<?php echo $t->qty;?>">
					<a title="Delete" onclick="remove_subrow('<?php echo "d".$i; ?>',<?php echo $k; ?>)" class="btn btn-xs bg-orange remove1"><span class="fa fa-trash"></span></a>
					</td>
				</tr>
				<?php  $k++;  } endforeach; ?>
		 		<tr id="<?php echo 'd'.$i.'_ptr'.$k; ?>" ></tr>
				</table>
			</td>
		</tr>
		<?php } 
		echo "</table></div>";
		$i++; } ?>
<?php }
}?>

<br/><br/><br/>
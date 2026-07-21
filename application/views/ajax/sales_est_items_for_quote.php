<?php $this->load->helper('stock_helper.php');

foreach($records as $res1)
{?>

		
	<?php $i=5000; 
	
	foreach($records2 as $r) { ?>
	<div class="form-group row"  id='product_div<?php echo $i; ?>'>
	<table class="table table-bordered table-hover"  id="pdetails<?php echo $i; ?>">
    		<thead>
		<tr>
		   <!-- <th>Sr </th>  -->
		    <th width='40%'>Description</th>  
			<th>Dimensions</th> 
			<th width="15%">Colour</th>     
		    <th width="15%">Quantity</th>  
		    <th width="15%">Margin</th>     
		    <th width="15%">Total</th>   
		   
		</tr>
		</thead>
		<tr id="addr<?php echo $i;?>" style="background-color:#94C973!important; font-weight:bold">
			<td>
				<textarea rows='4' cols='40'  name="desc[]" id="desc<?php echo $i;?>" style="font-size:11px; font-weight:bold;" class="form-control form-control-sm"  required><?php echo $r->product_description;?></textarea>
				<input type="hidden"  name="product_id[]" value="<?php echo $r->product_id;?>" >
			</td>
			<td>	
				Length(MM) :<input type="number" name="manf_length[]" id="manf_length<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->manf_length;?>" onchange="calculate_total('<?php echo $i;?>')">
			<br/>
				Height(MM) :<input type="number" name="manf_height[]" id="manf_height<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->manf_height;?>" >
			</td>
			<td>	
				<input type="text" name="manf_color[]" id="manf_color<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->manf_color;?>">
			</td>
			<td>	
				<span>Qty:</span>
				<input type="number" name="qty[]" id="qty<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" value="<?php echo $r->quantity;?>" onchange="calculate_total('<?php echo $i;?>')">
			<br>
				<span>Price:</span>
				<input type="number" step='0.01' name="price[]" id="price<?php echo $i;?>" class="form-control form-control-sm"  onchange="calculate_total('<?php echo $i;?>')" value="<?php echo $r->price;?>" tabindex='9' required><br>
			</td>
			<td >	
				<input type="number" name="mar_per[]" id="mar_per<?php echo $i;?>"  class="form-control bg-soft-gray form-control-sm" placeholder="0%"  value="<?php echo $r->mar_per;?>" onchange="calculate_margin(event,'<?php echo $i;?>')">
			<br>
				<input type="text" pattern="[0-9]+([.,][0-9]+)?" name="mar_val[]" id="mar_val<?php echo $i;?>" class="form-control form-control-sm"  onchange="calculate_margin(event,'<?php echo $i;?>')" value= "<?php echo $r->mar_val;?>"0 tabindex='9'><br>
			</td>
			<td>
				<input type="number" name="total[]" id="total<?php echo $i;?>" value="<?php echo $r->price*$r->quantity;?>"  class="form-control bg-soft-gray form-control-sm subItemAmt" readonly required><br>
				
			</td>


		</tr>
		<?php
		echo "</table></div>";
		$i++;   }
}?>


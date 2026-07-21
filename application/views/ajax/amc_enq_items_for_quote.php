<?php $this->load->helper('stock_helper.php');

foreach($records as $res1)
{ ?>
 
	<table id="tab_logic">
		<thead>
		<tr>
		   
		    <th width='20%'>Description</th>    
			<th width='20%'>Brand</th>     
			<th width='10%'>Capacity</th>     
		    <th width='10%'>Qty</th>  
			<th width='20%'>Rate</th>  
		    <th width='20%'>Total</th>   
		   
		</tr>
		</thead>	
 		<?php $i=5000; foreach($records2 as $r) { ?>
		<tr id="addr<?php echo $i;?>" style=" font-weight:bold;height" overflow="scroll">
			
			<td width='20%'>
			
				<input type="text" name ="product_id[]" id = "product_id<?php echo $i;?>" class="form-control" value ="<?php echo $r->product_id; ?>"/>
			</td>
			<td width='20%'>
				
				<input type="text" name ="brand[]" id = "brand<?php echo $i;?>" class="form-control" value ="<?php echo $r->brand; ?>"/>
			</td>
			
			<td width='10%'>	
			   <input type="text" name ="capacity[]" id = "capacity<?php echo $i;?>" class="form-control" value ="<?php echo $r->capacity; ?>"/>
			</td>
			<td width='10%'>	
				<input type="text" name="qty[]" id="qty<?php echo $i;?>"  class="form-control" value="<?php echo $r->quantity;?>" onkeyup="calculate_total('<?php echo $i;?>')">
			</td>
			<td width='20%'>		
				<input type="number" step='0.01' name="price[]" id="price<?php echo $i;?>" class="form-control"  onkeyup="calculate_total('<?php echo $i;?>')"  tabindex='9' required>
			</td>
			
			<td width='20%'>
				<input type="number" name="total[]" id="total<?php echo $i;?>"  class="form-control subItemAmt" readonly required>
				
			
				<input type="hidden"  name="trans_id[]" value="<?php echo $r->trans_id;?>" >
				<input type="hidden"  name="append_id[]" value="<?php echo $i;?>" >
			</td>
			<td>
				<a id='delete_row' title="Delete" onclick='remove_row("<?php echo $i;?>")' class="btn btn-xs bg-orange remove1"><span class="fa fa-trash"></span></a>
			</td>
		</tr>	
		<?php $i++; } ?>
	   	<tbody id="mytbbody"> 
			<tr id='addr1'></tr>
	        </tbody>	
		</table>
</div>
<?php 
	$i++; } ?>



<?php $this->load->helper('stock_helper.php'); ?>
<style type="text/css">
.card{
    border-radius:10px;
    border:none;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.card-header{
    font-weight:600;
}

.form-label{
    margin-bottom:.4rem;
    font-weight:600;
}

.form-control,
.form-select{
    border-radius:8px;
    min-height:40px;
}

.input-group-text{
    background:#f8f9fa;
}

.select2-container .select2-selection--single{
    height:40px!important;
    border-radius:8px!important;
    border:1px solid #ced4da!important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered{
    line-height:38px!important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow{
    height:38px!important;
}

textarea{
    resize:vertical;
}

</style>
<div class="card shadow-sm border-0">

    <div class="card-header bg-light">
    <h5 class="mb-0">
        <i class="fa fa-file-text text-primary"></i>
        New Sales Enquiry
    </h5>
</div>

    <div class="card-body">

<form id="main" method="post" action="<?php echo base_url('index.php/Sales/add_new_enquiry');?>" autocomplete="off" enctype="multipart/form-data">
	<div class="row mb-3">
	  		<label class="col-md-2 form-label">Enquiry Date <span style="color: red;"> * </span></label>
	  		<div class="col-md-3">
				<div class="input-group date datepicker1">			                  
		    			<input type="text" class="form-control form-control-sm datepicker1" id="enq_date" name="enq_date" value="<?php echo date('d-m-Y')?>" required tabindex=1>
					<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
			      	</div>
    	     		 </div>
	  		
		</div>
		<div class="row mb-3">
	  		<label class="col-md-2 form-label">Select Customer<span style="color: red;"> * </span></label>
	  		<div class="col-md-3">
	    		<select tabindex="2" class="form-select select2" id="customer_id" name="customer_id" required  onchange= "get_customer_info()">
				<option value="">Select</option>	
				<option value="new">New Customer</option>      		
				<?php foreach($cust_records as $s) {?>
				  <option value="<?php echo $s->customer_id ?>"><?php echo $s->cust_code.' '.$s->cust_name;?></option>
				<?php } ?>
			      </select>
	  		</div>
	  		<label class="col-md-2 form-label">Enquiry Type <span style="color: red;"> * </span></label>
	  		<div class="col-md-3">
	    			<select tabindex="3" class="form-select select2" id="enquiry_type" name="enquiry_type" required onchange="get_div_active();">
					<option value="">Select</option>
					<option value="1">Trading </option>
					<option value="2">Manufacturing </option>
					<option value="3">Machine Sales</option>
					
			      </select>
	  		</div>
		</div>
		
		<div id='cust_div' style="display:none;">
		<div class="row mb-3" >	
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Customer Name<span style="color: red;"> * </span>:</label>
		    <div class="col-xs-12 col-sm-10 col-md-3 col-lg-3">
			     <input type='text' tabindex="4" class="form-control form-control-sm" id="customer_name" name="customer_name" placeholder="" />
		    </div> 	
		    <label class="col-xs-12 col-sm-3 col-md-2 col-lg-1 col-form-label"> Email</label>
		    <div class="col-xs-12 col-sm-10 col-md-3 col-lg-2">
			     <input type='text' tabindex="5" class="form-control form-control-sm" id="cust_email" name="cust_email"  placeholder="" />
		    </div> 	
		    <label class="col-xs-12 col-sm-3 col-md-1 col-lg-1 col-form-label">Mobile</label>
		    <div class="col-xs-12 col-sm-10 col-md-2 col-lg-2">
			     <input type='text' tabindex="6" class="form-control form-control-sm" id="cust_mobile" name="cust_mobile"  placeholder="" />
		    </div> 	
		</div>	
		</div>
		<div class="row mb-3">
	  		<label class="col-md-2 form-label">Client Ref No  </label>
	  		<div class="col-md-4" >			                  
	    			<input type="text" class="form-control form-control-sm" id="client_ref" name="client_ref"  tabindex=8>
    	     		 </div>
	  		<label class="col-md-2 form-label">Remark/Comments </label>
	  		<div class="col-md-4">
	    			<input type='text' tabindex="9" class="form-control form-control-sm" id="remark" name="remark" placeholder="" />	
	  		</div>
		</div>
		<div id='enq_form'>
		</div>
		
		
		<div class="row mb-3">
	  		<label class="col-md-2 form-label">Upload Document(PDF/PNG/JPEG) </label>
	  		<div class="col-md-4">
	    			<input type='file' tabindex="501" class="form-control form-control-sm" id="other_file" name="other_file" placeholder="" />	
	  		</div>
		     	<label class="col-md-2 form-label">Sales Person:</label>
		    	<div class="col-xs-12 col-sm-9 col-md-2 col-lg-3">
			      <select tabindex="1" class="form-select select2" id="user_id" name="user_id" required style='width:155px'>
				<option value="">Select</option>
				<?php foreach($user_records as $s) {?>
				  <option <?php if($this->session->userdata('user_id')==$s->user_id) echo 'selected'; ?> value="<?php echo $s->user_id ?>"><?php echo $s->user_name;?></option>
				<?php } ?>
			      </select>
		       </div>
		</div>  
		<hr>

<div class="text-end">

<button type="submit" id="add" class="btn btn-primary px-5"><i class="fa fa-save"></i>Save Enquiry</button>

</div>
		</form>

        </div>
    </div>
</div>
</div>
</div>
</div>

<script>
var machineSalesProducts = <?php echo json_encode(array_map(function($item) {
    $brand_name = trim((string)$item->brand);
    return array(
        'id' => (string)$item->product_id,
        'brand' => $brand_name,
        'text' => trim((string)$item->product_code) . '-' . $brand_name . '-' . trim((string)$item->model_no)
    );
}, $products3)); ?>;
$(document).ready(function(){
	var enq_type = document.getElementById("enquiry_type").value;
	$(document).keypress(function(event) {
		if (event.which == 13) {
		    if ($(event.target).is('input, select')) {
		        event.preventDefault();
		    }
		}
	    });
	
	$(document).keyup(function(e) {
	if ($(".manf_qty").is(":focus") && e.keyCode == 13) {
		var currentRow = $(".manf_qty:focus").closest('tr');
		addNewRow(currentRow);
	} 
	else if(($(".ms_qty").is(":focus") && e.keyCode == 13 )){
		var currentRow = $(".ms_qty:focus").closest('tr');
		addNewRow3(currentRow);
	} 
	else if(($(".trading_qty").is(":focus") && e.keyCode == 13)){
		alert('sdsdsd');
		var currentRow = $(".trading_qty:focus").closest('tr');
		addNewRow2(currentRow);
	} 
	
	});
var i=1;
function addNewRow(row) {
    var newRowHtml = '<tr id="addr'+ i +'">' +
        '<td>' +
        '<select class="form-select select2 col-lg-2" name="product_id[]" id="product_id'+ i +'" onchange="get_trading_product_info('+ i +')">' +
        '<option value="">Select</option>';

    <?php foreach($products2 as $s): ?>
        newRowHtml += '<option value="<?php echo $s->product_id; ?>"><?php echo $s->product_code."-".$s->brand."-".$s->model_no; ?></option>';
    <?php endforeach; ?>

    newRowHtml += '</select><br/><input type="hidden" name="desc[]" id="desc'+i+'"  class="form-control form-control-sm" readonly="true"></td>' +
        '<td><input type="number" name="manf_length[]" id="manf_length'+i+'" class="form-control form-control-sm" placeholder=""></td>' +
        '<td><input type="number" name="manf_height[]" id="manf_height'+i+'" class="form-control form-control-sm" placeholder=""></td>' +
        '<td><input type="text" name="manf_color[]" id="manf_color'+i+'" class="form-control form-control-sm" placeholder=""></td>' +
        '<td><input type="number" name="manf_qty[]" id="manf_qty'+i+'" class="form-control form-control-sm manf_qty" placeholder=""></td>' +
        '<td><a onclick="remove_row('+ i +')" class="btn btn-xs bg-orange remove1" title="Delete"><span class="fa fa-trash"></span></a></td>' +
        '</tr>';
    
    row.after(newRowHtml); 
    i++; 
}


function addNewRow2(row) {
    var i = $('tr').length; 
    var newRowHtml = '<tr id="addr'+ i +'">' +
        
        '<td><select tabindex="11" class="form-select select2" id="product_id'+ i +'" name="product_id[]" onchange="get_trading_product_info('+ i +')" style="width:400px;">' +
        '<option value="">Select</option>';

    <?php foreach($products1 as $s): ?>
		newRowHtml += '<option value="<?php echo $s->product_id; ?>"><?php echo $s->product_code."-".$s->brand."-".$s->model_no; ?></option>';
    <?php endforeach; ?>

    newRowHtml += '</select></td>' +
        '<td><input type="number" name="trading_qty[]" id="trading_qty'+ i +'" tabindex="14" class="form-control form-control-sm trading_qty" placeholder=""></td>' +
        '<td><a onclick="remove_row('+ i +')" class="btn btn-xs bg-orange remove1" title="Delete"><span class="fa fa-trash"></span></a></td>' +
        '</tr>';

    row.after(newRowHtml); // Append new row after current row
    $('.select2').select2(); // Initialize select2 if needed
    i++; // Increment row index
}

function addNewRow3(row) {
    var i = $('tr').length; 
    var newRowHtml = '<tr id="addr' + i + '">' +
        '<td><select tabindex="11" class="form-select select2" id="brand_id' + i + '" name="brand_select[]" onchange="populateMachineSalesProducts(' + i + ')" style="width:160px;">' +
        '<option value="">Select Brand</option>';

    <?php $machine_sales_brands_js = array(); foreach($products3 as $s): $brand_name = trim((string)$s->brand); if ($brand_name !== '' && !in_array($brand_name, $machine_sales_brands_js, true)) { $machine_sales_brands_js[] = $brand_name; } endforeach; sort($machine_sales_brands_js); foreach($machine_sales_brands_js as $brand_name): ?>
        newRowHtml += '<option value="<?php echo addslashes($brand_name); ?>"><?php echo addslashes($brand_name); ?></option>';
    <?php endforeach; ?>

    newRowHtml += '</select></td>' +
        '<td><select tabindex="12" class="form-select select2" id="product_id' + i + '" name="product_id[]" onchange="get_trading_product_info(' + i + ')" style="width:260px;">' +
        '<option value="">Select Product</option></select></td>' +
        '<td><input type="text" name="brand[]" id="brand' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
        '<td><input type="text" name="desc[]" id="desc' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
        '<td><input type="text" name="model[]" id="model' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
		'<td><input type="text" name="capacity[]" id="capacity' + i + '" class="form-control form-control-sm" placeholder=""></td>' +
        
        '<td><input type="number" name="trading_qty[]" id="trading_qty' + i + '" class="form-control form-control-sm ms_qty" placeholder=""></td>' +
        '<td><a onclick="remove_row(' + i + ')" class="btn btn-xs bg-orange remove1" title="Delete"><span class="fa fa-trash"></span></a></td>' +
        '</tr>';

    row.after(newRowHtml); // Append new row after current row
    $('.select2').select2(); // Initialize select2 if needed
}
	 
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
   }
   function remove_product_div(append_id)
   {    	 
        $('#product_div'+append_id).remove();
   }
   function remove_subrow(div_id,append_id)
   {    	
   	var x= div_id+'_ptr'+append_id;
        $('#'+x).remove();
   }
  function add_nxt_row(div_id, append_id)
  {
  	const myArray = div_id.split("d");
  	var one= myArray[0];
  	var two= myArray[1];
	var pcode= parseFloat($('#row_id_'+div_id).val());
  	var k = parseFloat(pcode+1);
  	var m = parseFloat(k+1);
  	var tmp =div_id+'_ptr'+k;
  	var tmp2 ='mybody_'+div_id;
  	var tmp3 =div_id+'_ptr'+m;
  	 $('#'+tmp).html("<td><textarea name='sub_details"+two+"[]' id='sub_details"+div_id+k+"' class='form-control form-control-sm' ></textarea></td><td><input type='hidden' name='qty"+two+"[]' id='qty"+div_id+k+"' tabindex='10' class='form-control form-control-sm' value='1'></td><td><a title='Delete' onclick=remove_subrow('"+div_id+"','"+k+"') class='btn btn-xs bg-orange remove1'><span class='fa fa-trash'></span></a></td>");
	  $('#'+tmp).after("<tr id='"+tmp3+"'></tr>");
	  $('#row_id_'+div_id).val(k);
  }
 
  function get_div_active()
 {
	var enq_type=$("#enquiry_type").val();
	$.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_enquiry_form",
        data: {enq_type:enq_type} ,
        success: function(msg){	       	
		document.getElementById('enq_form').innerHTML=msg;
		$('.select2').select2();
	     }
	});
	
 }
function get_customer_info() 
 {
   	var customer_id = document.getElementById("customer_id").value;
	if(customer_id=='new')
	{		
		document.getElementById("cust_div").style.display = "block";
		document.getElementById("customer_name").required = true;
	}
	else
	{
		document.getElementById("customer_name").required = false;
		document.getElementById("cust_div").style.display = "none";
        }
	
 } 
function get_product_description(append_id)
{
	var pcode= $('#order_code'+append_id).val();
	var newStr = pcode.replaceAll(',','');
	$('#pcode'+append_id).val(newStr);
	$.ajax
	({
		url: "<?php echo site_url('Product/get_product_description'); ?>",
		type: 'POST',
		data: {post_id: pcode },
		success: function(msg) {
			if(msg!=0)
			{
				//alert(msg);
				$('#desc'+append_id).val(msg);
				
			}
			else
			{
				alert('Match not found');
			}
		}
	});
}
function populateMachineSalesProducts(append_id)
{
	var brand = document.getElementById("brand_id"+append_id).value;
	var productSelect = document.getElementById("product_id"+append_id);
	var brandInput = document.getElementById("brand"+append_id);

	if (brandInput) {
		brandInput.value = brand;
	}
	if (!productSelect) {
		return;
	}

	productSelect.innerHTML = '<option value="">Select Product</option>';
	if (typeof machineSalesProducts !== 'undefined' && machineSalesProducts.length) {
		machineSalesProducts.forEach(function(item) {
			if (!brand || item.brand === brand) {
				productSelect.add(new Option(item.text, item.id));
			}
		});
	}
}
function get_trading_product_info(append_id)
{
	
	var product_id= document.getElementById("product_id"+append_id).value;
	var enq_type = document.getElementById("enquiry_type").value;

	if(product_id!='' && enq_type == '1' )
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
	else if(product_id!='' &&  enq_type == '3' )
	{
		
		$.ajax
		({
			url: "<?php echo site_url('Product/ajax_get_ms_product_details'); ?>",
			type: 'POST',
			data: {product_id: product_id },
			dataType: "json",
			success: function(msg) {
					document.getElementById("desc"+append_id).value=msg.item_desc ?? '';
					document.getElementById("brand"+append_id).value=msg.brand ?? '';
					var brandSelect = document.getElementById("brand_id"+append_id);
					if (brandSelect) {
						brandSelect.value = msg.brand ?? '';
					}
					document.getElementById("model"+append_id).value=msg.model ?? '';
					document.getElementById("capacity"+append_id).value=msg.capacity ?? '';
			}
		});
	}
	else if(product_id!='' && enq_type == '2')
	{
		$.ajax
		({
			url: "<?php echo site_url('Product/ajax_get_manf_product_details'); ?>",
			type: 'POST',
			data: {product_id: product_id },
			dataType: "json",
			success: function(msg) {
					document.getElementById("desc"+append_id).value=msg.item_desc;
					document.getElementById("manf_length"+append_id).value=msg.length;
					document.getElementById("manf_height"+append_id).value=msg.height;
					document.getElementById("manf_color"+append_id).value=msg.colour;
					
			}
		});
	}
	else
	{
		document.getElementById("desc"+append_id).value='';
	}
}
 
function get_enquiry_info()
{
	var enq_id=$("#enq_id").val();
	var rev_version=1;	
	$.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_enquiry_items_for_enq",
        data: {enq_id:enq_id, rev_version:1} ,
        success: function(msg){	       	
		document.getElementById('mytbbody').innerHTML=msg;
	     }
	});
}



function populateProductOptions() {
	var enq_type=$("#enquiry_type").val();
  	var productDropdown = document.getElementById("prd_type");
  var selectedOption = mainDropdown.value;

  // Clear existing options
  secondaryDropdown.innerHTML = "";
  $.ajax
	({
		url: "<?php echo site_url('Ajax/ajax_get_subcategory'); ?>",
		type: 'POST',
		data: {cat:selectedOption},
		success: function(msg) {
			var options = JSON.parse(msg);
			$("#prd_type").append('<option value="">Select</option>');
			for (var obj of options) {
				$("#prd_type").append('<option value="' + obj.category_id + '">' + obj.category_name + '</option>');
			}
		// 	msg.forEach(function(obj) {
    	// console.log("Name: " + obj.category_id );
		// 	});
				
		}
	});
  
  }
</script>

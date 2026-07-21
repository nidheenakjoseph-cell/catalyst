<div class="card-body">
	<form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Users/update_customer_data" id="addform" autocomplete="off"   enctype="multipart/form-data">
		<?php  foreach($records as $row) :?>
	     <div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">

        <h5 class="mb-0">
            <i class="fa fa-user"></i>
            Customer Information
        </h5>

    </div>


    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    Customer / Company
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="cust_name"
                    id="cust_name"
                    class="form-control"
                    value="<?php echo $row->cust_name;?>"
                    readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">
                    Customer Code
                </label>

                <input
                    type="text"
                    name="cust_code"
                    id="cust_code"
                    class="form-control"
                    value="<?php echo $row->cust_code;?>"
                    readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">
                    Telephone
                </label>

                <input
                    type="text"
                    name="contact_no"
                    id="contact_no"
                    class="form-control"
                    value="<?php echo $row->contact_no;?>">
            </div>

        </div>

        <div class="row mb-3">

            <div class="col-md-4">

                <label class="form-label fw-bold">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="<?php echo $row->email_id;?>"
                    readonly>

            </div>

            <div class="col-md-4">

                <label class="form-label fw-bold">
                    TRN No
                </label>

                <input
                    type="text"
                    name="trn_no"
                    id="trn_no"
                    class="form-control"
                    value="<?php echo $row->trn_no;?>">

            </div>

            <div class="col-md-4">

                <label class="form-label fw-bold">
                    Emirate
                </label>

                <select
                    name="emirate"
                    id="emirate"
                    class="form-select select2">

                    <option value="">Select</option>

                    <option value="Abu Dhabi" <?php if($row->emirate=="Abu Dhabi") echo "selected"; ?>>Abu Dhabi</option>

                    <option value="Dubai" <?php if($row->emirate=="Dubai") echo "selected"; ?>>Dubai</option>

                    <option value="Sharjah" <?php if($row->emirate=="Sharjah") echo "selected"; ?>>Sharjah</option>

                    <option value="Ajman" <?php if($row->emirate=="Ajman") echo "selected"; ?>>Ajman</option>

                    <option value="Umm Al-Quwain" <?php if($row->emirate=="Umm Al-Quwain") echo "selected"; ?>>Umm Al-Quwain</option>

                    <option value="Fujairah" <?php if($row->emirate=="Fujairah") echo "selected"; ?>>Fujairah</option>

                    <option value="Ras Al Khaimah" <?php if($row->emirate=="Ras Al Khaimah") echo "selected"; ?>>Ras Al Khaimah</option>

                </select>

            </div>

        </div>

    </div>

</div>
	
	       
		
	    <div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">

        <h5 class="mb-0">
            <i class="fa fa-map-marker text-primary"></i>
            Billing Address
        </h5>

    </div>

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-12">

                <label class="form-label fw-bold">
                    Address
                </label>

                <input
                    type="text"
                    name="billing_addr1"
                    id="billing_addr1"
                    class="form-control"
                    value="<?php echo $row->billing_address;?>">

            </div>

        </div>


        <div class="row mb-3">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    City
                </label>

                <input
                    type="text"
                    name="billing_city"
                    id="billing_city"
                    class="form-control"
                    value="<?php echo $row->billing_city;?>">

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    State
                </label>

                <input
                    type="text"
                    name="billing_state"
                    id="billing_state"
                    class="form-control"
                    value="<?php echo $row->billing_state;?>">

            </div>

        </div>


        <div class="row">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    PO Box
                </label>

                <input
                    type="text"
                    name="billing_po"
                    id="billing_po"
                    class="form-control"
                    value="<?php echo $row->billing_po_box;?>">

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    Country
                </label>

                <input
                    type="text"
                    name="billing_country"
                    id="billing_country"
                    class="form-control"
                    value="<?php echo $row->billing_country;?>">

            </div>

        </div>

    </div>

</div>   		
		<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            <i class="fa fa-truck text-success"></i>
            Shipping Address
        </h5>

        <div class="form-check">

            <input
                class="form-check-input"
                type="checkbox"
                id="copy_address"
                onclick="copy_billing_address()">

            <label class="form-check-label" for="copy_address">

                Same As Billing

            </label>

        </div>

    </div>

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-12">

                <label class="form-label fw-bold">
                    Address
                </label>

                <input
                    type="text"
                    name="shipping_addr1"
                    id="shipping_addr1"
                    class="form-control"
                    value="<?php echo $row->shipping_address;?>">

            </div>

        </div>


        <div class="row mb-3">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    City
                </label>

                <input
                    type="text"
                    name="shipping_city"
                    id="shipping_city"
                    class="form-control"
                    value="<?php echo $row->shipping_city;?>">

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    State
                </label>

                <input
                    type="text"
                    name="shipping_state"
                    id="shipping_state"
                    class="form-control"
                    value="<?php echo $row->shipping_state;?>">

            </div>

        </div>


        <div class="row">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    PO Box
                </label>

                <input
                    type="text"
                    name="shipping_po"
                    id="shipping_po"
                    class="form-control"
                    value="<?php echo $row->shipping_po_box;?>">

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    Country
                </label>

                <input
                    type="text"
                    name="shipping_country"
                    id="shipping_country"
                    class="form-control"
                    value="<?php echo $row->shipping_country;?>">

            </div>

        </div>

    </div>

</div>
		
		<div class="form-group row">
		  	<div class="card shadow-sm border-0 mb-4">

<div class="card-header bg-light d-flex justify-content-between align-items-center">

<h5 class="mb-0">
<i class="fa fa-users text-success"></i>
Contact Persons
</h5>

<button
type="button"
id="add_row"
class="btn btn-success btn-sm">

<i class="fa fa-plus"></i>
Add Contact

</button>

</div>

<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-bordered table-hover mb-0">

<thead class="table-primary">

<tr>

<th>Contact Person</th>

<th>Mobile</th>

<th>Email</th>

<th width="80">Action</th>

</tr>

</thead>

<tbody id="mytbbody">

<?php foreach($cp_list as $r){ ?>

<tr>

<td>
<input
type="text"
name="cp_name_old[]"
class="form-control"
value="<?php echo $r->cp_name;?>">
</td>

<td>
<input
type="text"
name="cp_mobile_old[]"
class="form-control"
value="<?php echo $r->cp_mobile;?>">
</td>

<td>
<input
type="email"
name="cp_email_old[]"
class="form-control"
value="<?php echo $r->cp_email;?>">
</td>

<td>

<input
type="hidden"
name="trans_id[]"
value="<?php echo $r->cp_id;?>">

<button
type="button"
class="btn btn-danger btn-sm"
onclick="confirmcancel(<?php echo $r->cp_id;?>)">

<i class="fa fa-trash"></i>

</button>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>
		</div>
		
		<div class="form-group row">
		<label class="col-sm-2"></label>
		<div class="col-sm-10">
			<input type="hidden"  name="id" value="<?php echo $row->customer_id;?>" >
			<button tabindex="46" type="submit" id="edit" class="btn btn-primary m-b-0">Submit</button>
		</div>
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
$(document).ready(function () {

let i = 0;

$("#add_row").click(function (e) {

e.preventDefault();

let html = `
<tr>

<td>
<input
type="text"
name="cp_name[]"
class="form-control"
required>
</td>

<td>
<input
type="text"
name="cp_mobile[]"
class="form-control">
</td>

<td>
<input
type="email"
name="cp_email[]"
class="form-control">
</td>

<td class="text-center">

<button
type="button"
class="btn btn-danger btn-sm remove-contact">

<i class="fa fa-trash"></i>

</button>

</td>

</tr>
`;

$("#mytbbody").append(html);

});

$(document).on("click",".remove-contact",function(){

$(this).closest("tr").remove();

});

});
   
   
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


function confirmcancel(id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/Ajax/delete_record",
     		type: "POST",
     		data: {table_name:'customer_contact_person', where_key:'cp_id', where_val:id} ,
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

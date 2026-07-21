<style>
.card{
    border-radius:10px;
}

.card-header{
    font-weight:600;
}

.form-label{
    margin-bottom:.4rem;
}

textarea{
    resize:vertical;
}
</style>

<div class="card-body">

<form id="main"
      method="post"
      action="<?php echo base_url().'index.php/'; ?>Admin/add_terms_details"
      autocomplete="off"
      enctype="multipart/form-data">

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="fa fa-file-text text-primary"></i>
            Terms & Conditions Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row">

            <!-- Term Name -->
            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">
                    Select Term Name
                    <span class="text-danger">*</span>
                </label>

                <select name="term"
                        id="term"
                        class="form-select select2"
                        required>

                    <option value="">Select Term</option>
                    <option value="C">AMC Conditions</option>
                    <option value="X">AMC Exclusions</option>

                    <!--
                    <option value="D">Delivery Terms</option>
                    <option value="P">Payment Terms</option>
                    -->

                </select>

            </div>

        </div>

        <div class="row">

            <!-- Description -->
            <div class="col-12">

                <label class="form-label fw-bold">
                    Description
                    <span class="text-danger">*</span>
                </label>

                <textarea
                    name="details1"
                    id="details1"
                    rows="10"
                    class="form-control"
                    placeholder="Enter Terms & Conditions..."
                    required></textarea>

            </div>

        </div>

    </div>

</div>

<div class="text-end">

    <button type="submit"
            class="btn btn-primary">

        <i class="fa fa-save"></i>
        Save Terms

    </button>

</div>

</form>

</div>
       
      
      
<script>
// $(document).ready(function(){
// 	var i=1;
// 	$("#add_row").click(function()
// 	{
// 	     $('#addr'+i).html("<td><input type='text' name='bname[]' id='bname' tabindex='2' class='form-control' placeholder=''  required></td><td><input type='text' name='bacc[]' id='bacc' tabindex='3' class='form-control' placeholder='' ></td><td><input type='text' name='bbranch[]' id='bbranch' tabindex='3' class='form-control' placeholder='' ></td><td><input type='text' name='biban[]' id='biban' tabindex='3' class='form-control' placeholder='' ></td><td><input type='text' name='bswift[]' id='bswift' tabindex='3' class='form-control' placeholder='' ></td><td><a onclick='remove_row("+i+");' id='delete_row' title='Delete' class='btn btn-xs bg-orange remove1'><span class='fa fa-trash'></span></a></td>");
// 	    $('#mytbbody tr:last').after('<tr id="addr'+(i+1)+'"></tr>');
// 	      i++; 	     	
// 	});
//         $("#delete_row").click(function(){
//     		 if(i>1){
// 			 $("#addr"+(i-1)).html('');
// 			 i--;
// 		 }
// 	 });
//    });   
//    function remove_row(append_id)
//    {    	 
//         $('#addr'+append_id).attr("id","addr"+append_id+"x");
//         $('#addr'+append_id+"x").remove();
//    }
   </script>
   
   <script>
// function confirmcancel(id)
// {   
// 	var r= confirm("Are you sure you want to Delete Record?");
// 	if(r == true) 
//         {
//       		$.ajax({
//      		url: "<?php echo base_url()?>index.php/Ajax/delete_record",
//      		type: "POST",
//      		data: {table_name:'company_bank_details', where_key:'bid', where_val:id} ,
//      		success: function(msg) {
//      			if(msg==1) 
//      			{     	
// 			         alert("Record deleted"); 				
//         			 window.location.href="<?php echo $_SERVER['PHP_SELF']?>";   		                    		  
// 			}
// 		        else {
// 			      	alert("Can't Delete record. Data already used!!!");
// 		       }
// 		    },
// 		});
//       		return true;
//       	}
//         else
//         	return false;
	    	
// }
</script>

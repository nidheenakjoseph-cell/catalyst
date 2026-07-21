<style>

#datatable{
    border-radius:10px;
    overflow:hidden;
}

#datatable thead th{
    background:linear-gradient(90deg,#0d6efd,#3b82f6);
    color:#fff;
    font-weight:600;
    font-size:14px;
    padding:14px 12px;
    border:none;
    vertical-align:middle;
    letter-spacing:.3px;
}

#datatable tbody td{
    vertical-align:middle;
    padding:12px;
}

#datatable tbody tr:hover{
    background:#eef6ff;
    transition:.2s;
}

#datatable tbody tr{
    border-bottom:1px solid #f1f1f1;
}

.btn-sm{
    margin:2px;
}

</style>
<div class="card-body">
		<div class="dt-responsive table-responsive">
			<table id="datatable" class="table table-striped" data-toggle="data-table">
                <thead>
<tr class="headings">
    <th class="text-center">
        <i class="fa fa-hashtag"></i> Sr.No.
    </th>

    <th>
        <i class="fa fa-barcode"></i> Customer Code
    </th>

    <th>
        <i class="fa fa-user"></i> Customer Name
    </th>

    <th>
        <i class="fa fa-envelope"></i> Email
    </th>

    <th>
        <i class="fa fa-phone"></i> Mobile
    </th>

    <th>
        <i class="fa fa-id-card"></i> TRN No
    </th>

    <th class="text-center">
        <i class="fa fa-cogs"></i> Action
    </th>
</tr>
</thead>
                <tbody>

<?php
$counter = 1;
foreach($records as $row):
?>

<tr>

    <td class="text-center">
        <?php echo $counter++; ?>
    </td>

    <td>
        <strong><?php echo $row->cust_code; ?></strong>
    </td>

    <td>
        <?php echo $row->cust_name; ?>
    </td>

    <td>
        <?php echo $row->email_id; ?>
    </td>

    <td>
        <?php echo $row->contact_no; ?>
    </td>

    <td>
        <?php echo $row->trn_no; ?>
    </td>

    <td class="text-center">

        <a href="<?php echo base_url().'index.php/Users/edit_customer/'.$row->customer_id;?>"
           class="btn btn-sm btn-outline-primary"
           title="Edit">

            <i class="fa fa-edit"></i>

        </a>

        <button
            type="button"
            class="btn btn-sm btn-outline-danger"
            onclick="confirmcancel(<?php echo $row->customer_id;?>)"
            title="Delete">

            <i class="fa fa-trash"></i>

        </button>

    </td>

</tr>

<?php endforeach; ?>

</tbody>
              </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->
        
        
        
<script>

function confirmcancel(id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/Ajax/delete_record",
     		type: "POST",
     		data: {table_name:'customer_master', where_key:'customer_id', where_val:id} ,
     		success: function(msg) {
     			if(msg==1) 
     			{     	
			         alert("Record deleted"); 				
        			 window.location.href="<?php echo $_SERVER['PHP_SELF']?>";   		                    		  
			}
		        else {
			      	alert("Can't Delete record. Data already exist!!!");
		       }
		    },
		});
      		return true;
      	}
        else
        	return false;
	    	
}
</script>

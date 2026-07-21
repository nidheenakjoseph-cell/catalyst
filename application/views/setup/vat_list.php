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
    border:none;
    padding:14px 12px;
    vertical-align:middle;
    letter-spacing:.3px;
}

#datatable tbody td{
    vertical-align:middle;
    padding:12px;
}

#datatable tbody tr:hover{
    background:#eef6ff;
    transition:0.2s;
}

#datatable tbody tr{
    border-bottom:1px solid #f1f1f1;
}

.btn-sm{
    margin:2px;
}

.badge{
    font-size:13px;
    padding:7px 12px;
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
        <i class="fa fa-percent"></i> VAT %
    </th>

    <th>
        <i class="fa fa-calendar"></i> Applicable From
    </th>

    <th class="text-center">
        <i class="fa fa-cogs"></i> Action
    </th>

</tr>
</thead>

							<tbody>

<?php
$i = 1;
foreach($records as $row):
?>

<tr>

    <td class="text-center">
        <?php echo $i++; ?>
    </td>

    <td>
        <span class="badge bg-success fs-6">
            <?php echo number_format($row->vat_percent,2); ?>%
        </span>
    </td>

    <td>
        <i class="fa fa-calendar text-primary me-1"></i>
        <?php echo date('d-M-Y', strtotime($row->applicable_date)); ?>
    </td>

    <td class="text-center">

        <a href="<?php echo base_url().'index.php/Admin/edit_tax/'.$row->vat_id;?>"
           class="btn btn-sm btn-outline-primary"
           title="Edit">

            <i class="fa fa-edit"></i>

        </a>

        <button
            type="button"
            class="btn btn-sm btn-outline-danger"
            onclick="confirmcancel(<?php echo $row->vat_id;?>)"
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

    
<script>
function confirmcancel(id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/Ajax/delete_record",
     		type: "POST",
     		data: {table_name:'vat_master', where_key:'vat_id', where_val:id} ,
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

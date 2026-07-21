<style>
#datatable td,
#datatable th{
    vertical-align: middle;
}

#datatable td:nth-child(4){
    max-width:300px;
    white-space:normal;
    word-break:break-word;
}

.badge{
    font-size:12px;
    padding:6px 10px;
}

.btn-sm{
    margin:2px;
}

#datatable thead th{
    background:linear-gradient(90deg,#0d6efd,#3b82f6);
    color:#fff;
    font-weight:600;
    border:none;
    padding:14px;
    letter-spacing:.3px;
}

#datatable tbody tr:hover{
    background:#eef6ff;
}

#datatable{
    border-radius:10px;
    overflow:hidden;
}
</style>
<div class="card-body">
		<div class="dt-responsive table-responsive">
			<table id="datatable" class="table table-striped" data-toggle="data-table">
                                        <thead>
                                            <tr>
							<th>Sr.no</th>
							<th>Item Code/Brand</th>
							<th>Type/Model</th>
							<th>Item Desc</th>
							<th>Category</th>
							<th>Price</th>   
							         
	                  				<th>Action</th>	     
						</tr>
					</thead>
<tbody>

<?php
$i = 1;
foreach($records as $row):

    if($row->prd_category == 1){
        $category = "Trading";
        $badge = "bg-primary";
    }
    elseif($row->prd_category == 2){
        $category = "Manufacturing";
        $badge = "bg-success";
    }
    elseif($row->prd_category == 3){
        $category = "Machine Sales";
        $badge = "bg-warning text-dark";
    }
    else{
        $category = "AMC Materials";
        $badge = "bg-info";
    }
?>

<tr>

    <td class="align-middle text-center">
        <?php echo $i++; ?>
    </td>

    <td class="align-middle">
        <strong><?php echo $row->product_code; ?></strong>

        <?php if(!empty($row->brand)){ ?>
            <br>
            <small class="text-muted"><?php echo $row->brand; ?></small>
        <?php } ?>
    </td>

    <td class="align-middle">

        <?php
        $typeModel = trim($row->type);

        if(!empty($row->model_no)){
            $typeModel .= "<br><small class='text-muted'>".$row->model_no."</small>";
        }

        echo $typeModel;
        ?>

    </td>

    <td class="align-middle">
        <?php echo nl2br($row->product_description); ?>
    </td>

    <td class="align-middle text-center">
        <span class="badge <?php echo $badge; ?>">
            <?php echo $category; ?>
        </span>
    </td>

    <td class="align-middle text-end">
        <?php echo number_format($row->unit_price,2); ?>
    </td>

    <td class="align-middle text-center">

        <a href="<?php echo base_url().'index.php/Product/edit_product/'.$row->product_id;?>"
           class="btn btn-sm btn-outline-primary"
           title="Edit">
            <i class="fa fa-edit"></i>
        </a>

        <button
            type="button"
            class="btn btn-sm btn-outline-danger"
            onclick="confirmcancel(<?php echo $row->product_id;?>)"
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
     		data: {table_name:'product_master', where_key:'product_id', where_val:id} ,
     		success: function(msg) {
     			if(msg==1) 
     			{     	
			         alert("Record deleted"); 				
					 window.location.href=window.location.pathname;     		                    		  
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


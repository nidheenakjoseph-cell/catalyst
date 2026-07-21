<style>
.headings{
    background:linear-gradient(90deg,#0d6efd,#0b5ed7);
    color:#fff;
}

.headings th{
    color:#fff !important;
    font-weight:600;
    text-transform:uppercase;
    font-size:13px;
    letter-spacing:.5px;
    vertical-align:middle;
    border:none !important;
    padding:12px 10px;
}

.table tbody tr:hover{
    background:#f8fbff;
}

.table td{
    vertical-align:middle;
}

.badge{
    font-size:12px;
    padding:6px 12px;
    border-radius:20px;
}
</style>

<div class="card-body">

    <div class="dt-responsive table-responsive">

        <table id="datatable"
               class="table table-striped table-hover"
               data-toggle="data-table">

            <thead>
                <tr class="headings">
                    <th width="10%">Sr.No</th>
                    <th width="70%">Term Name</th>
                    <th width="20%" class="text-center">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php $i=1; foreach($records as $row): ?>

                <tr>

                    <td><?php echo $i++; ?></td>

                    <td>

                        <?php
                        switch($row->term_name)
                        {
                            case 'D':
                                echo '<span class="badge bg-primary">Delivery Terms</span>';
                                break;

                            case 'O':
                                echo '<span class="badge bg-success">Offer Validity</span>';
                                break;

                            case 'P':
                                echo '<span class="badge bg-warning text-dark">Payment Terms</span>';
                                break;

                            case 'T':
                                echo '<span class="badge bg-info text-dark">Other Terms</span>';
                                break;

                            case 'C':
                                echo '<span class="badge bg-secondary">AMC Conditions</span>';
                                break;

                            case 'X':
                                echo '<span class="badge bg-danger">AMC Exclusions</span>';
                                break;

                            default:
                                echo '<span class="badge bg-light text-dark">'.$row->term_name.'</span>';
                        }
                        ?>

                    </td>

                    <td class="text-center">

                        <a href="<?php echo base_url().'index.php/Admin/edit_terms_condition/'.$row->term_name;?>"
                           title="Edit">
                            <?php echo $this->session->userdata('edit_icon');?>
                        </a>

                        <!--
                        <a href="javascript:confirmcancel(<?php echo $row->id;?>)"
                           class="delete ms-2"
                           title="Delete">
                            <?php echo $this->session->userdata('delete_icon');?>
                        </a>
                        -->

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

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
     		data: {table_name:'currency_master', where_key:'id', where_val:id} ,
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

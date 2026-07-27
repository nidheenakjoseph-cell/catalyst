<style>
.card{
    border:none;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.enquiry-header{
    background:linear-gradient(90deg,#0d6efd,#4FC3F7);
    color:#fff;
    padding:14px 20px;
    border-radius:12px 12px 0 0;
}

.card-header h4{
    margin:0;
    font-weight:600;
}

.table{
    margin-bottom:0;
}

.table thead th{
    background:#0d6efd;
    color:#fff;
    border:none;
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.5px;
}

.table tbody td{
    vertical-align:middle;
    padding:14px 12px;
    font-size:14px;
}

.table-hover tbody tr:hover{
    background:#eaf4ff;
    transition:.2s;
}

.table tbody tr:nth-child(even){
    background:#fafafa;
}

.action-btn{
    width:36px;
    height:36px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    margin-right:5px;
    transition:.25s;
}

.action-btn.edit{
    background:#0d6efd15;
    color:#0d6efd;
}

.action-btn.delete{
    background:#dc354515;
    color:#dc3545;
}

.action-btn:hover{
    transform:scale(1.08);
    text-decoration:none;
}

.badge-type{
    font-size:12px;
    font-weight:500;
    padding:6px 12px;
    border-radius:20px;
}
</style>


<div class="card shadow-sm border-0">

    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">

    <h4 class="mb-0">
        <i class="fa fa-list me-2"></i>
        Sales Enquiry List
    </h4>

    <span class="badge bg-light text-primary">
        <?php echo count($records); ?> Enquiries
    </span>

</div>

    <div class="card-body">

        <div class="table-responsive">

           <table id="datatable" class="table table-bordered table-hover table-striped align-middle">

                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Enquiry</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Client Ref.</th>
                        <th width="110" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php $i=1; foreach($records as $row): ?>

                <tr>

                    <td><?php echo $i++; ?></td>

                    <td>

                        <a href="<?php echo base_url().'index.php/Sales/edit_enquiry/'.$row->enquiry_id.'/1';?>" class="fw-bold text-decoration-none">

                            <?php echo $row->enquiry_code;?>

                        </a>

                        <br>

                        <?php
                        if($row->enq_type=='1'){
                            echo '<span class="badge bg-primary badge-type">Trading</span>';
                        }
                        elseif($row->enq_type=='2'){
                            echo '<span class="badge bg-success badge-type">Manufacturing</span>';
                        }
                        else{
                            echo '<span class="badge bg-warning text-dark badge-type">Machine Sales</span>';
                        }
                        ?>

                    </td>

                    <td>

                        <strong><?php echo date('d-M-Y',strtotime($row->enq_date));?></strong>

                        <?php
                        if($row->revision>0){
                            echo "<hr class='my-1'>";
                            for($k=0;$k<=$row->revision;$k++){
                        ?>

                            <div>

                                <a class="small text-decoration-none"

                                   target="_blank"

                                   href="<?php echo base_url().'index.php/Sales/edit_enquiry/'.$row->enquiry_id.'/0/'.$k;?>">

                                    Revision <?php echo $k;?>

                                </a>

                            </div>

                        <?php
                            }
                        }
                        ?>

                    </td>

                    <td>

                        <a target="_blank" class="fw-semibold text-primary text-decoration-none"

                           href="<?php echo base_url().'index.php/Users/edit_customer/'.$row->cust_id;?>">

                            <?php echo $row->cust_name;?>

                        </a>

                    </td>

                    <td>

                       <?php
                        echo !empty($row->client_ref)
                            ? htmlspecialchars($row->client_ref)
                            : "<span class='text-muted'>N/A</span>";
                        ?>

                    </td>

                    <td class="text-center">

                        <a href="<?php echo base_url().'index.php/Sales/edit_enquiry/'.$row->enquiry_id.'/1/'.$row->revision;?>"

                           class="action-btn edit"

                           title="Edit">

                            <i class="fa fa-pencil"></i>

                        </a>

                        <a href="javascript:void(0)"

                           onclick="confirmcancel(<?php echo $row->enquiry_id;?>)"

                           class="action-btn delete"

                           title="Delete">

                            <i class="fa fa-trash"></i>

                        </a>

                    </td>

                </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>      
        
<script>

function confirmcancel(enquiry_id)
{
    if(!confirm("Are you sure you want to delete this enquiry?"))
        return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Sales/delete_enquiry",
        type: "POST",
        data: { enquiry_id: enquiry_id },
        success: function(msg){

            if(msg==1){
                alert("Enquiry deleted successfully.");
                location.reload();
            }
            else{
                alert("Cannot delete. This enquiry is already in use.");
            }

        },
        error:function(){
            alert("Something went wrong.");
        }
    });
}
</script>

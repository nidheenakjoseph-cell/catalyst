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
    border:none !important;
    padding:12px 10px;
    vertical-align:middle;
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
    font-weight:500;
}
</style>

<div class="card-body">

    <div class="dt-responsive table-responsive">

        <table id="datatable"
               class="table table-striped table-hover"
               data-toggle="data-table">

            <thead>
                <tr class="headings">
                    <th width="6%">Sr.No.</th>
                    <th>Payment Term</th>
                    <th width="15%" class="text-center">Status</th>
                    <th width="18%">Created Date</th>
                    <th width="12%" class="text-center">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php $i=1; foreach($records as $row): ?>

                <tr>

                    <td><?php echo $i++; ?></td>

                    <td>
                        <strong><?php echo $row->payment_term; ?></strong>
                    </td>

                    <td class="text-center">

                        <?php if($row->status==0){ ?>

                            <span class="badge bg-success">
                                Active
                            </span>

                        <?php } else { ?>

                            <span class="badge bg-danger">
                                Inactive
                            </span>

                        <?php } ?>

                    </td>

                    <td>
                        <?php echo date('d-M-Y',strtotime($row->created_date)); ?>
                    </td>

                    <td class="text-center">

                        <a href="<?php echo base_url().'index.php/Admin/edit_paymentterms/'.$row->id;?>"
                           title="Edit">
                            <?php echo $this->session->userdata('edit_icon'); ?>
                        </a>

                        &nbsp;

                        <a href="javascript:confirmcancel(<?php echo $row->id;?>)"
                           title="Delete"
                           class="delete">
                            <?php echo $this->session->userdata('delete_icon'); ?>
                        </a>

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
    if(confirm("Are you sure you want to delete this record?"))
    {
        $.ajax({
            url:"<?php echo base_url()?>index.php/Ajax/delete_record",
            type:"POST",
            data:{
                table_name:'payment_terms',
                where_key:'id',
                where_val:id
            },
            success:function(msg){

                if(msg==1){
                    alert("Record deleted successfully.");
                    location.reload();
                }
                else{
                    alert("Can't delete record. Data already exists.");
                }

            },
            error:function(){
                alert("Something went wrong. Please try again.");
            }
        });
    }
}
</script>
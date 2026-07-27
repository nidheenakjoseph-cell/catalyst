<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-certificate me-2"></i> SAT Certificate List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Certificates</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Customer</th>
                        <th>SAT Date</th>
                        <th>Quotation</th>
                        <th width="130" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($row->cust_code.' '.$row->cust_name); ?></td>
                        <td><?php echo date('d-M-Y',strtotime($row->inspection_date)); ?></td>
                        <td><strong><?php echo $row->quotation_code; ?></strong></td>
                        <td class="text-center">
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_SAT_certificate/'.$row->sat_id;?>" class="action-btn print" title="Print"><i class="fa fa-print"></i></a>
                            <a href="<?php echo base_url().'index.php/Sales/edit_SAT_data/'.$row->sat_id;?>" class="action-btn edit" title="Edit"><i class="fa fa-pencil"></i></a>
                            <a href="javascript:confirmcancel(<?php echo $row->sat_id;?>)" class="action-btn delete" title="Delete"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmcancel(id)
{
    if(!confirm("Are you sure you want to delete this SAT certificate?")) return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Sales/delete_SAT_record",
        type: "POST",
        data: { pl_id: id },
        success: function(msg) {
            if(msg==1) {
                alert("Record deleted successfully.");
                location.reload();
            } else {
                alert("Cannot delete. Data already exists for this record.");
            }
        },
        error: function() {
            alert("Something went wrong.");
        }
    });
}
</script>

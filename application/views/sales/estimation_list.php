<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-bar-chart me-2"></i> Estimation List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Estimations</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Estimation</th>
                        <th>Customer & Ref</th>
                        <th class="text-end">Grand Total</th>
                        <th width="130" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td>
                            <strong><?php echo $row->estimate_code; ?></strong><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->estimate_date)); ?></span>
                        </td>
                        <td>
                            <a title="View customer" target="_blank" class="fw-semibold text-primary text-decoration-none" href="<?php echo base_url().'index.php/Users/edit_customer/'.$row->customer_id; ?>">
                                <?php echo htmlspecialchars($row->cust_name); ?>
                            </a><br>
                            <span class="text-muted small"><?php echo !empty($row->client_ref) ? htmlspecialchars($row->client_ref) : 'N/A'; ?></span>
                        </td>
                        <td class="text-end fw-semibold"><?php echo number_format((float)$row->grand_total, 2, '.', ','); ?></td>
                        <td class="text-center">
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_estimation/'.$row->estimate_id.'/'.$row->revision.'/'.$row->enq_type.'/1';?>" class="action-btn print" title="Print"><i class="fa fa-print"></i></a>
                            <a href="<?php echo base_url().'index.php/Sales/excel_estimation/'.$row->estimate_id.'/'.$row->revision.'/'.$row->enq_type;?>" class="action-btn view" title="Excel"><i class="fa fa-file-excel-o"></i></a>
                            <a href="javascript:confirmcancel(<?php echo $row->estimate_id;?>,<?php echo $row->enq_master_id;?>)" class="action-btn delete" title="Delete"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmcancel(id, enq_master_id)
{
    if(!confirm("Are you sure you want to delete this estimation?")) return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Ajax/delete_sales_estimation",
        type: "POST",
        data: { estID: id, enq_master_id: enq_master_id },
        success: function(msg) {
            if(msg==1) {
                alert("Record deleted successfully.");
                location.reload();
            } else {
                alert("Cannot delete. Data already exists for this estimation.");
            }
        },
        error: function() {
            alert("Something went wrong.");
        }
    });
}
</script>

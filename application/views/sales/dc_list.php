<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-truck me-2"></i> Delivery Order List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Records</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>DO Code</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Invoice</th>
                        <th width="130" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo $row->dc_code; ?></strong></td>
                        <td><?php echo date('d-M-Y',strtotime($row->dc_date)); ?></td>
                        <td><?php echo htmlspecialchars($row->cust_name); ?></td>
                        <td>
                            <?php echo $row->invoice_code; ?><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->invoice_date)); ?></span>
                        </td>
                        <td class="text-center">
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_dc/'.$row->dc_id;?>" class="action-btn print" title="Print"><i class="fa fa-print"></i></a>
                            <a href="<?php echo base_url().'index.php/Sales/edit_delivery_challan/'.$row->dc_id;?>" class="action-btn edit" title="Edit"><i class="fa fa-pencil"></i></a>
                            <a href="javascript:confirmcancel(<?php echo $row->dc_id;?>,<?php echo $row->invoice_id;?>)" class="action-btn delete" title="Delete"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmcancel(id, invoice_id)
{
    if(!confirm("Are you sure you want to delete this delivery order?")) return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Sales/delete_dc_record",
        type: "POST",
        data: { do_id: id, invoice_id: invoice_id },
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

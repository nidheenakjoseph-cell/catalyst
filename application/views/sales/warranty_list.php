<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-shield me-2"></i> Warranty List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Warranties</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Warranty Code</th>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Supplier</th>
                        <th>Created On</th>
                        <th width="130" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo $row->warr_code; ?></strong></td>
                        <td><?php echo $row->inv_code; ?></td>
                        <td><?php echo htmlspecialchars($row->cust_name); ?></td>
                        <td><?php echo htmlspecialchars($row->supplier_name); ?></td>
                        <td><?php echo $row->created_on; ?></td>
                        <td class="text-center">
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_warranty/'.$row->warr_id.'/1';?>" class="action-btn print" title="Print AC Units"><i class="fa fa-print"></i></a>
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_warranty/'.$row->warr_id.'/2';?>" class="action-btn view" title="Print Technical"><i class="fa fa-file-text"></i></a>
                            <a href="javascript:confirmcancel(<?php echo $row->warr_id;?>)" class="action-btn delete" title="Delete"><i class="fa fa-trash"></i></a>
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
    if(!confirm("Are you sure you want to delete this warranty?")) return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Sales/delete_warranty",
        type: "POST",
        data: { warr_id: id },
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

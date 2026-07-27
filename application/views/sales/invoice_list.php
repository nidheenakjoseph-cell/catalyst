<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-file-text-o me-2"></i> Invoice List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Invoices</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Invoice</th>
                        <th>Quotation</th>
                        <th>Customer</th>
                        <th class="text-end">Grand Total</th>
                        <th width="160" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td>
                            <strong><?php echo $row->invoice_code; ?></strong><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->invoice_date)); ?></span>
                        </td>
                        <td>
                            <?php echo $row->quotation_code; ?><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->quotation_date)); ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($row->cust_name); ?></td>
                        <td class="text-end fw-semibold"><?php echo (!empty($row->currabrev) ? $row->currabrev.' ' : '').number_format((float)$row->grand_total, 2, '.', ','); ?></td>
                        <td class="text-center">
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_invoice/'.$row->invoice_id.'/1';?>" class="action-btn print" title="Print 1 - Technical Letter Head"><i class="fa fa-print"></i></a>
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_invoice/'.$row->invoice_id.'/2';?>" class="action-btn view" title="Print 2 - AC Units Letter Head"><i class="fa fa-file-text"></i></a>
                            <a href="javascript:confirmcancel(<?php echo $row->invoice_id;?>,<?php echo $row->quote_id;?>)" class="action-btn delete" title="Delete"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmcancel(id, quote_id)
{
    if(!confirm("Are you sure you want to delete this invoice?")) return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Sales/delete_invoice",
        type: "POST",
        data: { invoice_id: id, quote_id: quote_id },
        success: function(msg) {
            if(msg==1) {
                alert("Record deleted successfully.");
                location.reload();
            } else {
                alert("Cannot delete. Data already exists for this invoice.");
            }
        },
        error: function() {
            alert("Something went wrong.");
        }
    });
}
</script>

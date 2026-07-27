<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-check-circle me-2"></i> Approved Quotation List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Quotations</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Quotation</th>
                        <th>Rev</th>
                        <th>Customer</th>
                        <th>Client PO</th>
                        <th>Approved By</th>
                        <th width="160" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr class="<?php if($row->status==1){ echo 'table-danger'; } else if($row->approval==1){ echo 'table-success'; } else { echo 'table-warning'; } ?>">
                        <td><?php echo $i++; ?></td>
                        <td>
                            <strong><?php echo $row->quotation_code; ?></strong><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->quotation_date)); ?></span>
                            <?php if($row->status==1){ echo '<br><span class="badge bg-danger badge-type">Order Cancelled</span>'; } ?>
                        </td>
                        <td class="text-center"><?php echo 'R'.$row->revision; ?></td>
                        <td><?php echo htmlspecialchars($row->cust_name); ?></td>
                        <td>
                            <a target="_blank" class="action-link" href="<?php echo base_url().'index.php/Sales/view_quotation_files/'.$row->quote_id?>">View / Upload Files</a>
                        </td>
                        <td><?php echo date('d-M-Y',strtotime($row->approval_date)); ?></td>
                        <td class="text-center">
                            <?php if($row->approval==1 && $row->invoice_id==0) { ?>
                            <a href="<?php echo base_url().'index.php/Sales/edit_quotation/'.$row->quote_id.'/'.$row->revision.'/1/'.$row->enq_type.'/';?>" class="btn btn-sm btn-primary mb-1">Unlock & Edit</a>
                            <a href="javascript:confirmcancel(<?php echo $row->quote_id;?>)" class="action-btn delete" title="Cancel"><i class="fa fa-ban"></i></a>
                            <?php } else if($row->approval==2) { ?>
                            <a href="<?php echo base_url().'index.php/Sales/edit_quotation/'.$row->quote_id.'/'.$row->revision.'/1/'.$row->enq_type.'/';?>" class="btn btn-sm btn-success">Accept</a>
                            <?php } ?>
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_quotation/'.$row->quote_id.'/'.$row->revision.'/'.$row->enq_type.'/';?>" class="action-btn print" title="Print"><i class="fa fa-print"></i></a>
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
    if(!confirm("Are you sure you want to cancel this quotation?")) return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Ajax/cancel_record",
        type: "POST",
        data: { table1:'sales_quotation_master', column:'status', value:'1', key_name1:'quote_id', post_id1:id },
        success: function(msg) {
            if(msg==1) {
                alert("Quotation cancelled successfully.");
                location.reload();
            } else {
                alert("Cannot cancel. Data already exists for this quotation.");
            }
        },
        error: function() {
            alert("Something went wrong.");
        }
    });
}
</script>

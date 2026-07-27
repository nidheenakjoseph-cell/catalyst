<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-briefcase me-2"></i> Job Card List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Job Cards</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Job Card</th>
                        <th>Quotation</th>
                        <th>Customer</th>
                        <th>Project</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th width="130" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td>
                            <a target="_blank" class="fw-bold text-decoration-none" href="<?php echo base_url().'index.php/Sales/edit_job_card/'.$row->jcard_id.'/'.$row->revision.'/0'; ?>">
                                <?php echo $row->jcode; ?>
                            </a><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->card_date)); ?></span>
                        </td>
                        <td>
                            <a target="_blank" class="text-decoration-none" href="<?php echo base_url().'index.php/Sales/edit_quotation/'.$row->quot_master_id.'/'.$row->revision.'/0'; ?>">
                                <?php echo $row->quotation_code; ?>
                            </a><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->quotation_date)); ?></span>
                        </td>
                        <td>
                            <a target="_blank" class="fw-semibold text-primary text-decoration-none" href="<?php echo base_url().'index.php/Setup/edit_customer/'.$row->customer_id; ?>">
                                <?php echo htmlspecialchars($row->cust_name); ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($row->project_name); ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row->job_start_date)); ?></td>
                        <td><?php echo date('d-M-Y',strtotime($row->job_end_date)); ?></td>
                        <td class="text-center">
                            <?php $x = ($row->status==0) ? 1 : 0; ?>
                            <a href="<?php echo base_url().'index.php/Sales/edit_job_card/'.$row->jcard_id.'/'.$x;?>" class="action-btn edit" title="Edit"><i class="fa fa-pencil"></i></a>
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_job_card_records/'.$row->jcard_id;?>" class="action-btn print" title="Print"><i class="fa fa-print"></i></a>
                            <a href="javascript:confirmcancel(<?php echo $row->jcard_id;?>)" class="action-btn delete" title="Delete"><i class="fa fa-trash"></i></a>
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
    if(!confirm("Are you sure you want to delete this job card?")) return;

    $.ajax({
        url: "<?php echo base_url()?>index.php/Sales/delete_jobcard",
        type: "POST",
        data: { jcard_id: id },
        success: function(msg) {
            if(msg==1) {
                alert("Record deleted successfully.");
                location.reload();
            } else {
                alert("Cannot delete. Data already exists for this job card.");
            }
        },
        error: function() {
            alert("Something went wrong.");
        }
    });
}
</script>

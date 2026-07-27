<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-calculator me-2"></i> Cost Sheet List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Records</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Customer</th>
                        <th>Project</th>
                        <th>Costing Date</th>
                        <th class="text-end">Total Sales Cost</th>
                        <th width="90" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($row->cust_name); ?></strong><br>
                            <span class="text-muted small">Enq: <?php echo $row->enquiry_code; ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($row->project_name); ?></td>
                        <td><?php echo date('d-M-Y',strtotime($row->cs_date)); ?></td>
                        <td class="text-end fw-semibold"><?php echo number_format((float)$row->sale_cost, 2, '.', ','); ?></td>
                        <td class="text-center">
                            <a href="<?php echo base_url().'index.php/Sales/edit_cost_sheet/'.$row->cost_sheet_id.'/1/0';?>" class="action-btn edit" title="Edit"><i class="fa fa-pencil"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

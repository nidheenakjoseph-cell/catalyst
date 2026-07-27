<?php $this->load->view('sales/partials/sales_list_styles'); ?>
<div class="card shadow-sm border-0">
    <div class="card-header enquiry-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fa fa-handshake-o me-2"></i> Quotation Acknowledgement List</h4>
        <span class="badge bg-light text-primary"><?php echo count($records); ?> Records</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatable" class="table table-bordered table-hover table-striped align-middle" data-toggle="data-table">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Quotation</th>
                        <th>Customer</th>
                        <th>Petrostar No</th>
                        <th>Ack Rev</th>
                        <th>Start / Delivery</th>
                        <th width="90" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=1; foreach($records as $row) :?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td>
                            <strong><?php echo $row->quotation_code; ?></strong><br>
                            <span class="text-muted small"><?php echo date('d-M-Y',strtotime($row->quotation_date)); ?> | R<?php echo $row->revision; ?></span>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row->cust_name); ?><br>
                            <span class="text-muted small">PO: <?php echo !empty($row->po_number) ? htmlspecialchars($row->po_number) : 'N/A'; ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($row->catalyst_ref); ?></td>
                        <td class="text-center"><?php echo $row->ack_revision; ?></td>
                        <td>
                            <?php echo htmlspecialchars($row->start_date); ?><br>
                            <span class="text-muted small"><?php echo htmlspecialchars($row->delivery_date); ?></span>
                        </td>
                        <td class="text-center">
                            <a target="_blank" href="<?php echo base_url().'index.php/Sales/print_quotation_ack/'.$row->quote_id.'/'.$row->revision.'/'.$row->sno;?>" class="action-btn print" title="Print"><i class="fa fa-print"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

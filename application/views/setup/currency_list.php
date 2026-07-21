<style>
	.headings{
    background: linear-gradient(90deg,#0d6efd,#0b5ed7);
    color:#fff;
}

.headings th{
    color:#fff !important;
    font-weight:600;
    text-transform:uppercase;
    font-size:13px;
    letter-spacing:.5px;
    vertical-align:middle;
    border:none !important;
    padding:12px 10px;
}

.table tbody tr:hover{
    background:#f8fbff;
}

.table td{
    vertical-align:middle;
}

.badge{
    font-size:12px;
    padding:6px 10px;
    border-radius:15px;
}
</style>
<div class="card-body">
    <div class="dt-responsive table-responsive">

        <table id="datatable" class="table table-striped table-hover" data-toggle="data-table">

            <thead>
                <tr class="headings">
                    <th>Sr.No.</th>
                    <th>Country</th>
                    <th>Currency</th>
                    <th>Currency Code</th>
                    <th>Exchange Rate</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php $i=1; foreach($records as $row): ?>

                <tr>
                    <td><?php echo $i++; ?></td>

                    <td>
                        <strong><?php echo $row->country; ?></strong>
                    </td>

                    <td>
                        <?php echo $row->currency; ?>
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            <?php echo $row->currabrev; ?>
                        </span>
                    </td>

                    <td class="text-center">
						<span class="px-3 py-2 rounded"
							style="background:#eef6ff;
									color:#0d6efd;
									font-weight:600;
									font-size:14px;">
							<?php echo number_format($row->rate,2); ?>
						</span>
					</td>

                    <td class="text-center">
                        <a href="<?php echo base_url().'index.php/Admin/edit_currency/'.$row->id;?>"
                           title="Edit">
                            <?php echo $this->session->userdata('edit_icon');?>
                        </a>

                        <a href="javascript:confirmcancel(<?php echo $row->id;?>)"
                           title="Delete"
                           class="delete">
                            <?php echo $this->session->userdata('delete_icon');?>
                        </a>
                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>
</div>
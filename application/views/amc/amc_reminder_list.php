
<div class="card-body">
<style>
	.upcoming-reminder {
		background-color: #fff3cd !important;
		border-left: 4px solid #ffc107 !important;
	}
	.reminder-badge {
		display: inline-block;
		padding: 2px 8px;
		border-radius: 3px;
		font-size: 11px;
		font-weight: bold;
		background-color: #ffc107;
		color: #333;
	}
</style>

<div class="dt-responsive table-responsive">
	<h6><u>PPM Reminders</u></h6>

	<form method="post" action="<?php echo base_url('index.php/amc/reminders'); ?>">

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Upcoming Reminder Period</label>

    <div class="col-sm-3">
        <select name="reminder" id="reminder" onchange="this.form.submit()" class="form-control select2">
			<option value="0" <?=($reminder=='0')?'selected':'';?>>All</option>
			<option value="8" <?=($reminder=='8')?'selected':'';?>>🔴 Recent/Urgent</option>
			<option value="7" <?=($reminder=='7')?'selected':'';?>>All Upcoming</option>
			<option value="1" <?=($reminder=='1')?'selected':'';?>>Today</option>
			<option value="2" <?=($reminder=='2')?'selected':'';?>>Next 7 Days</option>
			<option value="3" <?=($reminder=='3')?'selected':'';?>>Next 15 Days</option>
			<option value="4" <?=($reminder=='4')?'selected':'';?>>Next 30 Days</option>
			<option value="5" <?=($reminder=='5')?'selected':'';?>>Next 60 Days</option>
			<option value="6" <?=($reminder=='6')?'selected':'';?>>Next 90 Days</option>			
		</select>
    </div>
</div>

</form>

		<table id="datatable" class="table table-striped" data-toggle="data-table">
			<thead>
				<tr>
					<th>Sr.no</th>
					<th>Project</th>
					<th>PP No</th>
					<th>PPM Schedule Date</th>
					<th>Status</th>
				</tr>
			</thead>

			<tbody>
			<?php $i=1; foreach($ppmrecords as $row) :?>
				<?php 
					$row_class = '';
					$badge_html = '';
					
					if ($row->is_recent == 1) {
						$row_class = 'upcoming-reminder';
						$badge_html = '<span class="reminder-badge">⏰ Upcoming</span> ';
					}
				?>
				<tr class="<?php echo $row_class; ?>">
					<td><?php echo $i;$i++;?></td>
					<td><?php echo $row->project_name;?></td>
					<td><?php echo $row->ppm_num; ?></td>							
					<td><?php echo $badge_html . date('d-M-Y',strtotime($row->ppm_sch_date));?></td>
					<td><?php echo $row->ppm_status;?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
</div>

<div class="dt-responsive table-responsive">
	<h6><u>AMC Renewal Reminders</u></h6>
	<div class="row mb-3">
		<label class="col-sm-2 col-form-label">Upcoming Reminder Period</label>

		<div class="col-sm-3">
			<form method="post" action="<?php echo base_url('index.php/amc/reminders'); ?>">
			<select name="reminder" id="reminder2" onchange="this.form.submit()" class="form-control select2">
				<option value="0" <?=($reminder=='0')?'selected':'';?>>All</option>
				<option value="8" <?=($reminder=='8')?'selected':'';?>>🔴 Recent/Urgent</option>
				<option value="7" <?=($reminder=='7')?'selected':'';?>>All Upcoming</option>
				<option value="1" <?=($reminder=='1')?'selected':'';?>>Today</option>
				<option value="2" <?=($reminder=='2')?'selected':'';?>>Next 7 Days</option>
				<option value="3" <?=($reminder=='3')?'selected':'';?>>Next 15 Days</option>
				<option value="4" <?=($reminder=='4')?'selected':'';?>>Next 30 Days</option>
				<option value="5" <?=($reminder=='5')?'selected':'';?>>Next 60 Days</option>
				<option value="6" <?=($reminder=='6')?'selected':'';?>>Next 90 Days</option>			
			</select>
			</form>
		</div>
	</div>

	<table id="datatable" class="table table-striped" data-toggle="data-table">
		<thead>
			<tr>
				<th>Sr.no</th>
				<th>AMC Code</th>
				<th>Customer</th>
				<th>Project</th>
				<th>AMC Start Date</th>
				<th>AMC End Date</th>
				<th>Amount</th>
				<th>Action</th>
			</tr>
		</thead>

		<tbody>
		<?php $i=1; foreach($records as $row) :?>
			<?php 
				$row_class = '';
				$date_class = '';
				$badge_html = '';
				
				if ($row->is_recent == 1) {
					$row_class = 'upcoming-reminder';
					$date_class = 'font-weight-bold';
					$badge_html = '<span class="reminder-badge">⏰ Upcoming</span> ';
				}
			?>
			<tr class="<?php echo $row_class; ?>">
				<td><?php echo $i;$i++;?></td>
				<td><?php echo $row->invoice_code;?></td>
				<td><?php echo $row->customer_id."-".$row->cust_name;?></td>
				<td><?php echo $row->project_name;?></td>
				<td><?php echo date('d-M-Y',strtotime($row->amc_start_date));?></td>
				<td class="<?php echo $date_class; ?>"><?php echo $badge_html . date('d-M-Y',strtotime($row->amc_end_date));?></td>
				<td><?php echo $row->grand_total;?></td>
				<td><a href="mailto:<?php echo $row->email_id; ?>">Send email</a></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>
</div>
        

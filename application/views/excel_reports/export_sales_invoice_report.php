<?php
header("Content-type: application/octet-stream");
header("Content-Disposition:attachment;filename=Invoice_report.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html>
<body>
	<table width="100%" border=0 cellspacing="0" colspacing="0">
		<tr align="center">
			<td>
				<p style="font-size:16px; font-weight:bold;">Export Invoice Report</p>
			</td>
		</tr>
	</table>
	<table width="100%" border=1 cellspacing="0" colspacing="0">
		<tr align="center">
			<th>Todays Date : <?php echo date('d-M-Y'); ?></th>
			<th> From Date : <?php echo $from; ?> </th>
			<th> To Date : <?php echo $to; ?> </th>
		</tr>
	</table>
	<br>
	<table width='100%' border=1 cellspacing="0" colspacing="0">
		<thead>
			<tr>
				<th>Sr.no</th>
				<th>Invoice</th>
				<th>Quotation</th>
				<th>Customer</th>
				<th>Sales Person</th>
				<th>Grand Total</th>
				<th>Paid Amount</th>
			</tr>
		</thead>
		<tbody>
			<?php if (!empty($records)) : ?>
				<?php $i = 1; foreach ($records as $row) : ?>
					<tr>
						<td><?php echo $i; $i++; ?></td>
						<td>
							<?php echo $row->invoice_code; ?><br>
							<?php echo date('d-M-Y', strtotime($row->invoice_date)); ?>
						</td>
						<td>
							<?php echo $row->quotation_code; ?><br>
							<?php echo date('d-M-Y', strtotime($row->quotation_date)); ?>
						</td>
						<td><?php echo $row->cust_name; ?></td>
						<td><?php echo $row->user_name; ?></td>
						<td><?php echo $row->grand_total; ?></td>
						<td><?php echo $row->paid_amt; ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</body>
</html>

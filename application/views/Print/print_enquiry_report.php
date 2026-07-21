<?php
foreach ($comapny_records as $row) {
	$company_name = $row->company_name;
	$company_address = $row->company_address;
	$company_city = $row->company_city;

	$company_pincode = $row->company_pincode;
	$company_country = $row->company_country;
	$company_email_id = $row->company_email_id;
	$company_telephone = $row->company_telephone;
	$company_website = $row->company_website;
	$company_TRN = $row->company_TRN;
}
?>
<html>

<body>
	<table width="100%" border=0 cellspacing="0" colspacing="0">
		<tr>
			<td align="center">
				<p style="font-size:16px; font-weight:bold;">Print enquiry report</p>
			</td>
			
		</tr>
	</table>

	<table width="100%" border=1 cellspacing="0" colspacing="0">
		<tr>
			<th align="center">Todays Date : <?php echo date('d-M-Y'); ?></th>
			<th> From Date : <?php echo $from; ?> </th>
			<th> To Date : <?php echo $to; ?> </th>
		</tr>
	</table>
	<br>

	<table width='100%' border=1 cellspacing="0" colspacing="0">
		<thead>
			<tr>
				<th>Sr.no</th>
				<th>Enq Code</th>
				<th>Date</th>
				<th>Customer</th>
				<th>Client Ref</th>
				<th>Enquiry Type</th>
				<th>created By</th>
			</tr>
		</thead>
		<tbody>
			<?php if (!empty($records)) : ?>
				<?php $i = 1;
				foreach ($records as $row) : ?>
					<tr>
						<td><?php echo $i;
							$i++; ?></td>
						<td>
							<?php echo $row->enquiry_id . '/'; ?>
							<?php echo $row->enquiry_code; ?><br>
							
							</a>
						</td>
						<td>
							<?php echo date('d-M-Y', strtotime($row->enq_date)); ?><br>

						</td>
						<td>
							<?php echo $row->cust_name; ?>
							</a>
						</td>
						<td><?php echo $row->client_ref; ?></td>
						 <td><?php
                  echo ($row->enq_type == 1) ? "Trading" : (($row->enq_type == 2) ? "Manufacturing" : "Machine Sales");
                   ?></td>
						 <td><?php echo $row->created_name; ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</body>

</html>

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
				<p style="font-size:16px; font-weight:bold;">Complaint report</p>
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

	<?php if ($rpt_type == 'Summary') { ?>
            
		<table width='100%' border=1 cellspacing="0" colspacing="0">
                <thead>
                  <tr>
                    <th>Sr. No</th>
              			<th>Complaint Code</th>
                    	<th>Project</th>
              			<th>Dates</th>
              			<th>Status</th>
              			<th>Total Cost</th>
                  </tr>
                </thead>
                <tbody>
                <?php $i=1;$totalCost = 0; foreach($records as $row) : $totalCost += ($row->mat_cost + $row->lab_cost);?>
                <tr>
                  <td><?php echo  $i; $i++;?></td>
                  <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$row->cmp_id.'';?>"><?php echo $row->cmp_code;?></a></td>
                  <td><?php echo $row->project_name; ?><br/><?php echo $row->description; ?></td>
                  <td>
                    Create Date: <?php echo date('d-M-Y',strtotime($row->cmp_date)); ?><br/>
                    Receive Date: <?php echo date('d-M-Y',strtotime($row->receive_date)); ?><br/>
                    Closing Date: <?php echo date('d-M-Y',strtotime($row->close_date)); ?><br/>
                  </td>
                  <td><?php echo $row->cmp_status; ?></td>
                  <td><?php echo number_format($row->mat_cost+$row->lab_cost,2); ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>

                <tfoot>
                <tr>
      <th colspan="5" style="text-align: right;">Total Cost</th>
      <th><?php echo number_format($totalCost,2); ?></th>
    </tr>
                </tfoot>
              </table>
            
            <?php } else { ?>
              
				<table width='100%' border=1 cellspacing="0" colspacing="0">
                <thead>
                  <tr>
                    <th>Sr. No</th>
              			<th>Complaint Code</th>
                    <th>Project</th>
              			<th>Details</th>
              			<th>Labour Cost</th>
              			<th>Materials</th>
                    <th>Material Cost</th>
                    <th>Total Cost</th>
                  </tr>
                </thead>
                <tbody>
                <?php 
                  $i = 1; 
                  $totalLabourCost = 0; 
                  $totalMaterialCost = 0; 
                  $totalCost = 0; 
                  foreach($records as $row) : 
                    $totalLabourCost += $row->expense; 
                    $totalMaterialCost += $row->total; 
                    $totalCost += $row->expense+$row->total;
                  ?>
                <tr>
                  <td><?php echo  $i; $i++;?></td>
                  <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$row->cmp_id.'';?>"><?php echo $row->cmp_code;?></a></td>
                  <td><?php echo $row->project_name; ?><br/><?php echo $row->description; ?></td>
                  <td>
                    Flat: <?php echo $row->flat_no; ?><br/>
                    Technician: <?php echo $row->user_name; ?><br/>
                    Visit Date: <?php echo date('d-M-Y',strtotime($row->visit_date)); ?><br/>
                    Hours: <?php echo $row->hours; ?><br/>
                  </td>
                  <td><?php echo number_format($row->expense,2); ?></td>
                  <td><?php echo $row->product_code; ?></td>
                  <td><?php echo number_format($row->total,2); ?></td>
                  <td><?php echo number_format($row->expense+$row->total,2); ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>

                <tfoot>
                <tr>
                  <th colspan="4" style="text-align: right;">Total</th>
                  <th><?php echo number_format($totalLabourCost,2); ?></th>
                  <th></th> <!-- No total for materials column here -->
                  <th><?php echo number_format($totalMaterialCost,2); ?></th>
                  <th><?php echo number_format($totalCost,2);?></th>
                </tr>
              </tfoot>
              </table>
           
            <?php } ?>
</body>

</html>

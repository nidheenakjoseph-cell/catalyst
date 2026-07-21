<?php
header("Content-type: application/octet-stream");
header("Content-Disposition:attachment;filename=Sales_Quotation_Report.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html>
<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr align="center">
    <td><h3>Sales Quotation Report</h3></td>
  </tr>
</table>
<table width="100%" border="1" cellspacing="0" cellpadding="3" style="font-size:12px;">
  <tr>
    <th>Sr. No</th>
    <th>Quotation Code</th>
    <th>Quotation Date</th>
    <th>Customer Name</th>
    <th>Grand Total</th>
    <th>Revision</th>
    <th>Created By</th>
  </tr>
  <?php $i = 1; foreach ($records as $row) : ?>
  <tr>
    <td><?php echo $i; $i++; ?></td>
    <td><?php echo $row->quotation_code; ?></td>
    <td><?php echo date('d-M-Y', strtotime($row->quotation_date)); ?></td>
    <td><?php echo $row->cust_name; ?></td>
    <td><?php echo $row->grand_total; ?></td>
    <td><?php echo $row->revision; ?></td>
    <td><?php echo $row->created_name; ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>

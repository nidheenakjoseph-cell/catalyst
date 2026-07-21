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
                <p style="font-size:16px; font-weight:bold;">Print Invoice Report</p>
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
                <th>Srn</th>
                <th>Invoice</th>
                <th>Quotation</th>
                <th>Customer</th>
                <th>Grand total</th>

            </tr>
        </thead>
        <tbody>
        <?php if (!empty($records)) : ?>
            <?php $i=1; $total_grand_total = 0; if(!empty($records)){ foreach($records as $row) : $total_grand_total += $row->grand_total;?>
                <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td>
                        <?php echo $row->invoice_code; ?><br>
                        <?php echo date('d-M-Y', strtotime($row->invoice_date)); ?>
                    </td>
                    <td>
                        <?php echo $row->quotation_code; ?><br>
                        <?php echo date('d-M-Y', strtotime($row->quotation_date)); ?>
                    </td>
                    <td><?php echo $row->cust_name; ?></td>
                    <td><?php echo $row->grand_total; ?></td>
                </tr>
                <?php endforeach; }?>
                    <tr>
                      <td colspan="4" style="text-align: right;"><strong>Total:</strong></td>
                      <td><?php echo number_format($total_grand_total, 2); ?></td>
                  </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>
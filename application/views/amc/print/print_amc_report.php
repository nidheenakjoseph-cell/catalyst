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
<style>
        @page {
            margin: 10mm 10mm 25mm 10mm;

            @bottom-right {
                content: "Page " counter(page) " of " counter(pages);
            }

            @bottom-left {
                content: "©<?php echo date('Y'); ?> For Catalyst Group, Designed and developed by Concepts 360 Plus";
            }
        }
    </style>
<body>
<header>
		<center>
		<img src="<?php echo base_url().'public/logo/Header.jpg'?>" alt='logo.png' width='1024px'>
		</center>
	</header>
	<table width="100%" border=0 cellspacing="0" colspacing="0" style="height:60px;">
		<tr >
			<td align="center" style="background:#76b3e7">
				<p style="font-size:16px; font-weight:bold;">AMC REPORT FROM <?php echo $from;?> TO <?php echo $to;?></p>
			</td>
			
		</tr>
		
	</table>
	<br>
    <br>
  
	<br>

	<table width='100%' border=1 cellspacing="0" colspacing="0">
		<thead>
		<tr>
                    <th>Sr. No</th>
                    <th>Invoice Date</th>
                    <th>AMC Code</th>
                    <th>AMC Start Date</th>
                    <th>AMC End Date</th>
                    <th>Customer Name</th>
					<th>Instalment</th>
                    <th>Payment Date</th>
                    <th>Amount</th>
                  </tr>
		</thead>
		<tbody>
                  <?php $i=1; if(!empty($amc_list)){foreach($amc_list as $row) :?>
                    <tr>
                    <td><?php echo  $i; $i++;?></td>
                    <td><?php echo date('d-M-Y',strtotime($row->invoice_date)); ?></td>
                    <td><?php echo $row->invoice_code; ?></td>
                    <td><?php echo date('d-M-Y',strtotime($row->amc_start_date)); ?></td>
                    <td><?php echo date('d-M-Y',strtotime($row->amc_end_date)); ?></td>
                    
                    <td><?php echo $row->cust_name; ?></td>
                    			
                    <td><?php echo $row->ins_name; ?></td>
                    <td><?php echo date('d-M-Y',strtotime($row->pay_date)); ?></td>
                    <td><?php echo $row->grand_total; ?></td>
                    
			
		            </tr>
                    <?php endforeach; }?>
                  </tbody>
	</table>
</body>

</html>

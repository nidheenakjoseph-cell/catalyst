<?php  $this->load->helper('menu_helper.php');
foreach($comapny_records as $row) {
	$company_name=$row->company_name;
	$company_address=$row->company_address;
	$company_city= $row->company_city;

	$company_pincode= $row->company_pincode;
	$company_country= $row->company_country;
	$company_email_id= $row->company_email_id;
	$company_telephone= $row->company_telephone;
	$company_website= $row->company_website;
	$company_TRN= $row->company_TRN;

}

$mis_cnt=0;
foreach($records1 as $row) {
	$invoice_code=$row->inv_code;
	$inv_date=date('d-M-Y',strtotime($row->inv_date));
	$customer_name=$row->cust_name;
	$trn_no=$row->trn_no;
	$warr_code = $row->warr_code;
	$warr_terms = nl2br($row->warr_terms);
	$warr_date = date('d-M-Y',strtotime($row->created_on));
}

?>


<html>
	<head>
		<title>
			Warranty Certificate
		</title>
        <style>
            .signature-box {
            width: 200px;
            height: 100px;
            border: 1px solid black;
            margin-top: 20px;
            }
            </style>
	</head>
	<body topmargin=0 style="margin-left: 5px; margin-top:5px; font-family:Arial;">
			<table cellpadding=0 border=0 width=95%>
			<tr>
				<td height=0 align="right" style='font-size:10px;'>Page 1 of 1</td>
			</tr>
			</table>
	<header>
	<center>
		<?php if ($cmp ==1) { ?>
			<img src="<?php echo base_url().'public/logo/Header.jpg'?>" alt='logo.png' width='1024px'>
		<?php } else { ?>
			<img src="<?php echo base_url().'public/logo/Header2.jpg'?>" alt='logo.png' width='1024px'>
		<?php } ?>
	</center>
	</header>
	<main>
		<center>
			<table cellpadding=10 border=0 width=95%>
				<tr><td width="15%">Reference No</td><td width="1%">:</td><td><?php echo $warr_code;?></td></tr>
				<tr><td>Date</td><td>:</td><td colspan=2><?php echo $warr_date;?></td></tr>
				<tr>
					<td bgcolor="blue" align="center" height='22px' colspan =3>
						<b><font color="#ffffff" face="Arial" style="font-size:30px;">WARRANTY CERTIFICATE</font></b>
					</td>
			</tr>
			</table>
			<table cellpadding=10 border=0 width=95%>
				<tr><td><span>Dear Valued Customer,</span></td></tr>
				<tr><td><span>The Warranty for the AC Units Supplied to <?php echo $customer_name; ?></span></td></tr>
				<tr><td><span>As per the details given in the table.</span></td></tr>
			</table>
			
			
			<table cellpadding=10 width=95% border = 1 style="border-collapse:collapse;">
				<thead>
				<tr>
					<th>Sl.No</th>
					<th>Invoice No & Date</th>
					<th>Description</th>
					<th>Quantity</th>
				</tr>
				</thead>
				<tbody>
					<?php $tc=count($records2); $i=1; 
					foreach($records2 as $tr) :?>
					<tr>
						<td><?php echo $i; $i++;?></td>
						<td><?php echo $invoice_code;?><br/><?php echo $inv_date;?></td>
						<td><?php echo $tr->prod_desc;?></td>
						<td><?php echo $tr->qty;?></td>
					</tr>
					<?php endforeach;?>
					
				</tbody>
			</table>

            <table style="width:100%;margin:5%; min-height:100px;">
                <tr><td colspan ="2"><b>The warranty will be provided as follows :</b></td></tr>
				<tr><td><?php echo $warr_terms; ?></td></tr>

            </table>
           
           <br/>
           
           <table  style="margin-top:5%;float:left; ">
                <tr><td>Yours Faithfully</td></tr>
				<?php if ($cmp ==1) { ?>
                <tr><td><b>For CATALYST AC UNITS FIX CONT</b></td></tr>
				<?php } else { ?>
					<tr><td><b>For CATALYST TECHNICAL SERVICES LLC</b></td></tr>
					<?php } ?>
                <tr><td>Authorized Signatory</td></tr>
                <tr><td><div style="height:100px;float:left;"></div></td></tr>
                <tr><td>Note : This letter is not valid unless signed by the signatory.</tr></tr>

            </table>
		</center>
	</main>
	<footer>  
	
		<img src="<?php echo base_url().'public/logo/Footer.jpg'?>" alt='Footer.jpg' width='100%'>
	</footer>
	</body>
</html>


<style>
      .pagenum:before { content: counter(page); }
	  footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  text-align: center; /* Optional: Center the content horizontally */
  background-color: #f0f0f0; /* Optional: Background color for the footer */
  padding: 10px 0; /* Optional: Padding around the content */
}
</style>




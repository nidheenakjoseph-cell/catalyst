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
	$project_name=$row->project_name;
	$enquiry_code=$row->jcode;
	$enquiry_date=date('d-M-Y',strtotime($row->card_date));
	$revision=$row->version;
	$project_start_date=date('d-M-Y',strtotime($row->job_start_date));
	$project_end_date=date('d-M-Y',strtotime($row->job_end_date));
	$quotation_date=date('d-M-Y',strtotime($row->quotation_date));
	//$quotation_date=date('d-M-Y',strtotime($row->revision_date?? ''));
	$quotation_code=$row->quotation_code;
	$customer_id=$row->customer_id;
	$customer_name=$row->cust_name;
	$job_nature=$row->job_nature;
	
}
$logo1=base_url().'public/logo/logo.jpg';
$print_header="";?>

<style>
@media print {
    body {
        margin: 0;
        padding: 0;
    }

    header, footer {
        position: fixed;
        width: 100%;
    }

    header {
        top: 0;
    }

    footer {
        bottom: 0;
    }

    main {
       margin-top: 100px;
    }
    img {
       /* max-width: 150%;
        height: auto;*/
    }
}
</style>

<html>
	<head>
		<title>
			Job Card
		</title>
	</head>
	<body topmargin=0 style="margin-left: 5px; margin-top:5px; font-family:Arial;">
		<center>
			<header>
			<table border=0 width=100%>
				<thead>
				<tr>
					<td>
						<img src="<?php echo base_url()?>public/logo/Header.jpg" alt="Header Image" width='100%' ></td>
					
				</tr>
				<tr>
					<td bgcolor="#160D9F" align="center" colspan='4'>
						<b><font color="#ffffff" style="font-size:30px;">JOB ORDER</font></b>
					</td>
				</tr>
				</thead>
			</table> 
			<main>
			<br/><br/>
			</header>
			<br/><br/><br/><br/><br/><br/>
			<table border=0 width=100%>
				
				<tr>
					<td  valign="top" align='left'>
					<table width=80% border=0 style="font-family:Arial; font-size: 17px; line-height: 1.2">
					<tr>
						<td><b>Customer Name</b></td><td>:</td>
						<td ><?php echo $customer_name;?></td>
					</tr>
					<tr>
						<td><b>
							Project Name</b>
						</td><td>:</td>
						<td >
							<?php echo $project_name;?>
						</td>
					</tr>

					<tr>
						<td>
							<b>Project Start Date</b>
						</td><td>:</td>
						<td >
							<?php echo $project_start_date;?>
						</td>
					</tr>

					<tr>
						<td width=150>
							<b>Project End Date</b>
						</td><td>:</td>
						<td >
							<?php echo $project_end_date;?>
						</td>
					</tr>
					<tr>
						<td width=150>
							<b>Nature of Job</b>
						</td><td>:</td>
						<td >
							<?php echo $job_nature;?>
						</td>
					</tr>
					</table>
					</td>
					<td valign="top" align="right">
						<table width=100% border=0 style="font-family:Arial; font-size: 17px; line-height: 1.2">
							<tr>
								<td width=30>
									
								</td>
								<td >
									<b>Quotation No</b>
								</td>
								<td>
									<b>:</b>
								</td>
								<td>
									<?php echo $quotation_code;?>
								</td>
							</tr>
							<tr>
								<td width=30>
									
								</td>
								<td >
									<b>Quotation Date</b>
								</td>
								<td>
									<b>:</b>
								</td>
								<td>
									<?php echo $quotation_date;?>
								</td>
							</tr>
							<tr>
								<td width=30>
									
								</td>
								<td >
									<b>Job Card No</b>
								</td>
								<td>
									<b>:</b>
								</td>
								<td>
									<?php echo $enquiry_code;?>	
								</td>
							</tr>
							<tr>
								<td width=30>
									
								</td>
								<td >
									<b>Dated</b>
								</td>
								<td>
									<b>:</b>
								</td>
								<td>
									<?php echo $enquiry_date;?>	
								</td>
							</tr>
							
						</table>
					</td>
				</tr>
				<br>
				<br>
			</table>	
			
			<table border=0 width=100%>
				<tr>
					<td colspan='2' align='center' style="font-size:24px;"><b><u>DETAILS</b></u></td>
				</tr>
			</table>
			
			<table border='1' width='100%' cellpadding='3' cellspacing=0>
				<thead>
					
					<tr style="font-family:Arial; font-size: 17px; font-weight: bold; text-align: center; border-right: 1px solid;">
						 <th>Sr.No</th>
						<th>Description</th>
						<th style="text-align:center;">Length</th>
						<th style="text-align:center;">Height</th>
						<th>Color</th>
						<th>Quantity</th>
						
					</tr>
				</thead>
				<tbody>
					<?php $i=1; foreach($records2 as $r1){?>
					<tr>			
						<td style="text-align:center;"><?php echo $i; ?></td>
						<td><?php echo $r1->prod_description;?></td>
						<td style="text-align:center;"><?php echo $r1->prod_length;?></td>
						<td style="text-align:center;"><?php echo $r1->prod_height;?></td>
						<td style="text-align:center;"><?php echo $r1->prod_color;?></td>
						<td style="text-align:center;"><?php echo $r1->prod_qty; ?></td>
					</tr>
				<?php $i++; }  ?>
					
				</tbody>
			</table>
			<br><br>
					<div>
						
					<table border='0' width='80%' cellpadding='3' cellspacing=0 style="float:left;page-break-inside: avoid;font-family:Arial; font-size: 11px;text-align: center;">
				<thead>
					<tr>
						<td align='left'><b>Prepared By</b> </td><td>:</td><td  width="30%" align="left"><?php echo $user_records[0]->user_name; ?></td><td width="50%" align="right">Accepted By:</td>
					</tr>
					
					<tr>
						<td align='left'><b>Mobile No:</b> </td><td>:</td><td align="left"><?php echo $user_records[0]->contact_no; ?></td>
					</tr>
					<tr>
						<td align='left'><b>Email:</b> </td><td>:</td><td align="left"><?php echo $user_records[0]->email_id; ?></td>
					</tr>
				</thead>
			</table>	
					</div>
			
			
			</main>
			 <footer>
			<table border=0 width=100% >
				<tr>
				<td>
						<img src="<?php echo base_url().'public/logo/Footer.jpg'?>" alt='logo.png' width='100%'>
					 </td> 
				</tr>
				
			</table>
			 </footer>
		</center>
	</body>
</html>








<style>
      .pagenum:before { content: counter(page); }
</style>




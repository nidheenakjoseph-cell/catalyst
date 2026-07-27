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
	// $enquiry_code=$row->enquiry_code;
	// $enquiry_date=date('d-M-Y',strtotime($row->enq_date));
	$revision=$row->revision;
	$quotation_date=date('d-M-Y',strtotime($row->quotation_date));
	$quotation_date=date('d-M-Y',strtotime($row->revision_date?? ''));
	$quotation_code=$row->quotation_code;
	$customer_id=$row->customer_id;
	$customer_name=$row->cust_name;
	$emirate = $row->emirate;
	$contact = $row->cust_phone;
	$cp_name=$row->cp_name;
	
	$cp_mobile=$row->cp_mobile;
	$cp_email=$row->cp_email;
	$sub_total=$row->sub_total;
	$vat_percent=$row->vat_percent;
	$vat_amt=$row->vat_amt;
	$discount_percent=$row->discount_percent;
	$discount=$row->discount;
	$grand_total=$row->grand_total;
	$payment_term=nl2br($row->payment_term);
	$del_term=nl2br($row->delivery_term);
		
	$billing_addr=$row->billing_addr;
	$billing_city=$row->billing_city;
	$billing_state=$row->billing_state;
	$billing_pincode=$row->billing_pincode;
	$billing_country= $row->billing_country;	
	$shipping_addr= $row->shipping_addr;
	$shipping_city= $row->shipping_city;
	$shipping_pincode= $row->shipping_pincode;
	$shipping_country= $row->shipping_country;	
	$remark=$row->remark;
	//$client_ref=$row->client_ref;
	$validity=$row->validity;
	$company_bank_name= $row->bank_name;
	$company_bank_account= $row->bank_account;
	$company_bank_branch= $row->bank_branch;
	$cust_trn = $row->trn_no;
	$bank_iban= $row->bank_iban;
	$bank_swift= $row->bank_swift;	
	$sales_person=$row->user_name;
	$sales_person_mob=$row->contact_no;
	$currabrev=$row->currabrev;
	$currency_rate=$row->currency_rate;
	
	
}
if($revision>0)
{
$revtext= 'Rev -'.$revision;
}
else
{ $revtext="";
 }
 
 

?>

<style>
@media print {
    body {
        margin: 0;
        padding: 0;
    }

    header {
        position: fixed;
        width: 100%;
    }

    header {
        top: 0;
    }

    .ftr {
        bottom: 0;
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
			Quotation
		</title>
	</head>
	<body style="margin-left: 5px; margin-top:5px; font-family:Arial; font-size:12px;">
		<center>
		<table border=0 width=100%>
				<thead>
				<tr>
					<td>
						<img src="<?php echo base_url()?>public/logo/Header.jpg" alt="Header Image" width='100%' ></td>
					
				</tr>
				</thead>
			</table> 
			<main>
			<table border='1' width='99%' style='border-collapse: collapse;font-family: Helvetica, sans-serif;font-size:12px;'>
				<tr>
					<td bgcolor="#160D9F" align="center" colspan='4'>
						<b><font color="#ffffff" style="font-size:30px;">SALES QUOTATION</font></b>
					</td>
				</tr>
			</table>
			<table  width='25%' cellpadding=4 style='font-size:12px;float:right; border:1px solid #ccc;font-family: Helvetica, sans-serif; margin-top:1%; margin-right:2%  '>
				<tr>
					<td>Quotation No</td><td>:</td><td><?php echo $quotation_code;?></td>
				</tr>
				<tr>
					<td>Date</td><td>:</td><td><?php echo $quotation_date;?></td>
				</tr>
			</table>
			
			<table  width='72%' cellpadding="2" style='border-collapse: collapse;font-family: Helvetica, sans-serif;float:left;margin-top:1%;font-size:12px;'>
			
				<tr>
					<td width="12%">Customer</td><td width="1%">:</td><td ><?php echo $customer_name;?></td>
				</tr>
				<tr>
					<td </td><td width="1%"></td><td><?php echo $emirate;?></td>
				</tr>
				<tr>
					<td ></td><td width="1%"></td><td><?php echo $contact;?></td>
				</tr>
				<tr>
					<td >Attn</td><td width="1%">:</td><td><?php echo $cp_name;?></td>
				</tr>
				<tr>
					<td >TRN</td><td width="1%">:</td><td ><?php echo $cust_trn;?></td>
				</tr>
				
				
				</table>
				
				<br/>
				<table border='1' width='98%' cellpadding="10" style='font-size: 10px; border-collapse: collapse;font-family: Arial, sans-serif;'>
						<thead>
							<th bgcolor='#BFC9CA'>#</th>
							<th bgcolor='#BFC9CA'>Description</th>
							<th bgcolor='#BFC9CA'>Length</th>
							<th bgcolor='#BFC9CA'>Height</th>	
							<th bgcolor='#BFC9CA'>Color</th>
							<th bgcolor='#BFC9CA'>Remarks</th>
							
							<th bgcolor='#BFC9CA'>Qty(Nos)</th>								
							<th style="text-align:right" bgcolor='#BFC9CA'>Rate</th>
							
							<th bgcolor='#BFC9CA'>Amount</th>
							<th bgcolor='#BFC9CA'>VAT(5%)</th> 
							<th bgcolor='#BFC9CA'>Total</th> 
							
						</thead>
						<tbody>
						<?php 
						
						$tc=count($records2); 
						$i=1;
						$tot=0;
						$vat=0;
						$vat_tot=0;
						$tot_dis=0;
						foreach($records2 as $tr) :
						//$net_rate = 0;
						?>
						<tr>
							<td><?php echo $i;$i++; ?></td>
							<td><?php echo $tr->product_code; ?></td>
							<td style="text-align:center;"><?php echo $tr->manf_length;?> </td>
							<td style="text-align:center;"><?php echo $tr->manf_height; ?></td>	
							<td><?php echo $tr->manf_color; ?></td>	
							<td><?php echo $tr->remarks; ?></td>
												
							<td style="text-align:center;"><?php echo $tr->quantity; ?></td>
                            <td  style="text-align:right;"><?php echo $tr->price; ?></td>
							
							<td  style="text-align:right;"><?php $tot+=($tr->quantity * $tr->price); echo number_format($tr->quantity * $tr->price,2); ?></td>
							<td  style="text-align:right;"><?php $vat+=($tot * 5/100); echo number_format($vat,2); ?></td>
							<td  style="text-align:right;"><?php $vat_tot+=($tot + $vat); echo number_format($vat_tot,2); ?></td>
                            
						</tr>
						<?php 
						endforeach;
						?>
						</tbody>
					</table>
					<?php if($tc < 10) {?>
						<br><br><br><br>
						<?php }?>
					
						<div <?php if($tc > 10) {echo 'style="page-break-before: always;"'; }?>>
						<table border='1'  width='98%' style='font-size: 12px; border-collapse: collapse;'>
							<tr>
								<td  width="25%"></td><td width="60%"><b>Total Gross Amount</b></td><td align="right"><b><?php echo 'AED '.number_format($tot, 2);?></td>
							</tr>
							<?php if($disc == 2) { ?>
							<tr>
							<td></td><td><b>Total Discount Amount</b> </td><td  align="right"><b><?php echo 'AED '.number_format($tot_dis+=$discount,2);?></b></td>
							</tr>
							<?php } ?>
							<tr>
								<td></td><td><b>Total taxable value</b> </td><td  align="right"><b><?php echo 'AED '.number_format($sub_total-$tot_dis,2);?></b></td>
							</tr>
							<tr>
								<td><b>VAT Amount Payable</b></td><td><?php echo convert_number_to_words($vat_amt); ?></td><td align="right"><b><?php echo 'AED '.number_format($vat_amt,2);?></b></td>
							</tr>
							<tr>
								<td><b>Total Amount Payable </b></td><td><?php echo convert_number_to_words($grand_total); ?></td><td align="right"><b><?php echo 'AED '.number_format($grand_total,2);?></b></td>
							</tr>
						</table>
					</div>
					<br><br>
					<div>
						<table border='1'  width='98%' style='font-size: 12px; border-collapse: collapse;page-break-inside: avoid;'>
							
							<tr>
								<td  width="25%">Delivery Terms</td><td><b> To be discussed</b></td>
							</tr>
							<tr>
								<td>Validity</td><td><b><?php echo $validity;?></b></td>
							</tr>
							<tr>
								<td>Payment Terms</td><td><b><?php echo $payment_term;?></b></td>
							</tr>
							
						</table>
					</div>
					<br><br>	
			
			<table border='0' width='80%' cellpadding='3' cellspacing=0 style="float:left;page-break-inside: avoid;font-family:Arial; font-size: 11px;text-align: center;">
				<thead>
					<tr>
						<td align='left'><b>Sales Engineer</b> </td><td>:</td><td  width="40%" align="left"><?php echo $user_records[0]->user_name; ?></td><td width="40%" align="right">Accepted By:</td>
					</tr>
					
					<tr>
						<td align='left'><b>Mobile No:</b> </td><td>:</td><td align="left"><?php echo $user_records[0]->contact_no; ?></td>
					</tr>
					<tr>
						<td align='left'><b>Email:</b> </td><td>:</td><td align="left"><?php echo $user_records[0]->email_id; ?></td>
					</tr>
				</thead>
			</table>

			<?php
			$quot_sigs = function_exists('get_digital_signatures') ? get_digital_signatures('quotation') : array();
			if (!empty($quot_sigs)) { ?>
				<div style="width: 100%; margin-top: 15px; float: left; page-break-inside: avoid;">
					<table border="0" width="100%" cellpadding="0" cellspacing="0">
						<tr>
							<td align="right">
								<div style="display: flex; justify-content: flex-end; gap: 30px;">
									<?php foreach ($quot_sigs as $sig) {
										$sig_binary = base64_decode(str_replace(" ", "+", $sig->signature_image));
									?>
										<div style="text-align: center; display: inline-block; margin-left: 20px;">
											<?php if (!empty($sig_binary)) { ?>
												<div style="margin-bottom: 5px;">
													<img src="data:image/png;base64,<?php echo base64_encode($sig_binary); ?>" style="max-height: 60px; max-width: 150px; object-fit: contain;">
												</div>
											<?php } ?>
											<div style="font-weight: bold; border-top: 1px dashed #666; padding-top: 4px; font-size: 11px;">
												<?php echo htmlspecialchars($sig->person_name); ?>
											</div>
											<div style="font-size: 10px; color: #555;">
												<?php echo htmlspecialchars($sig->designation); ?>
											</div>
										</div>
									<?php } ?>
								</div>
							</td>
						</tr>
					</table>
				</div>
			<?php } ?>
					
			</main> 
		
		</center>
		<footer style="bottom: 0;left: 0;right: 0;text-align: center; float:left;">
			 <table border=0 >
				<tr>
					<td>
						<img src="<?php echo base_url().'public/logo/Footer.jpg'?>" alt='logo.png' width='100%'>
					 </td> 
				</tr>
				
			</table> 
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
  padding: 10px 0; /* Optional: Padding around the content */}
</style>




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
	$enquiry_code=$row->enquiry_code;
	$enquiry_date=date('d-M-Y',strtotime($row->enq_date));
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
	$avail_term =nl2br($row->avail_term);
	$del_term=nl2br($row->delivery_term);
	$warranty = nl2br($row->warranty);	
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
	$client_ref=$row->client_ref;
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
	<body style="margin-left: 5px; margin-top:5px; font-family:Arial;">
		<center>
		<table border=0 width=100%>
				<thead>
				<tr>
					<td>
						<?php if($lhead==1){ ?>
							<img src="<?php echo base_url()?>public/logo/Header2.jpg" alt="Header Image" width='100%' ></td>
						<?php }else{ ?>
							<img src="<?php echo base_url()?>public/logo/Header.jpg" alt="Header Image" width='100%' ></td>
						<?php } ?>
						
					
				</tr>
				</thead>
			</table> 
			<main>
			
			<table border='1' width='100%' style='border-collapse: collapse;font-family: Helvetica, sans-serif;font-size:12px;'>
				<tr>
					<td bgcolor="#160D9F" align="center" colspan='4'>
						<b><font color="#ffffff" style="font-size:30px;">SALES QUOTATION</font></b>
					</td>
				</tr>
			</table>
			<table  width='35%' cellpadding=4 style='height:100px;font-size:12px;float:right; border:1px solid #ccc;font-family: Helvetica, sans-serif; margin-top:1%;  '>
				<tr>
					<td>Quotation No</td><td>:</td><td><?php echo $quotation_code;?></td>
				</tr>
				<tr>
					<td>Enquiry No</td><td>:</td><td><?php echo $enquiry_code;?></td>
				</tr>
				<tr>
					<td>Date</td><td>:</td><td><?php echo $quotation_date;?></td>
				</tr>
			</table>
			
			<table  width='62%' cellpadding="4" style='border:1px solid #ccc;min-height:100px;border-collapse: collapse;font-family: Helvetica, sans-serif;float:left;margin-top:1%;font-size:12px;'>
			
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
				<br/><br/><br/>
				<table border='1' width='100%' cellpadding="10" style='margin-top:25px;font-size: 12px; border-collapse: collapse;font-family: Arial, sans-serif;float:left;'>
						<thead>
							<th bgcolor='#BFC9CA'>#</th>
							<th bgcolor='#BFC9CA'>Brand</th>
							<th bgcolor='#BFC9CA'>Description</th>	
							<th bgcolor='#BFC9CA'>Tr</th>							
							<th bgcolor='#BFC9CA'>Qty</th>
							<th bgcolor='#BFC9CA'>Unit Price</th>
							
							<th bgcolor='#BFC9CA'>Subtotal</th>
							<th bgcolor='#BFC9CA'>Tax Rate</th>
						</thead>
						<tbody>
						<?php 
						$tc=count($records2); 
						$i=1;
						$tot=0;
						$tot_dis=0;
						foreach($records2 as $tr) :
						//$net_rate = 0;
						?>
						<tr>
							<td><?php echo $i;$i++; ?></td>
							<td><?php echo $tr->prod_brand; ?></td>
							<td><?php echo $tr->prod_type; ?><br/><?php echo $tr->prod_model; ?><br/></td>		
							<td><?php echo $tr->prod_capacity; ?></td>					
							<td><?php echo $tr->quantity; ?></td>
                            <td align="right"><?php echo number_format($tr->price,2); ?></td>
							<td align="right"><?php $tot+=($tr->quantity * $tr->price); echo number_format($tr->quantity * $tr->price,2); ?></td>
                            <td align="right"><?php echo $vat_percent.'%'; ?></td>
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
						<table border='1'  width='100%' style='font-size: 12px; border-collapse: collapse;margin-top:3%;float:left;'>
							<tr>
								<td  width="25%"></td><td width="50%"><b>Total Gross Amount</b></td><td align="right"><b><?php echo 'AED '.number_format($tot, 2);?></td>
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
								<td><b>VAT Amount Payable</b></td><td><?php echo 'AED '.convert_number_to_words($vat_amt); ?></td><td align="right"><b><?php echo 'AED '.number_format($vat_amt,2);?></b></td>
							</tr>
							<tr>
								<td><b>Total Amount Payable </b></td><td><?php echo 'AED '.convert_number_to_words($grand_total); ?></td><td align="right"><b><?php echo 'AED '.number_format($grand_total,2);?></b></td>
							</tr>
						</table>
					</div>
					<br><br>
					<div>
						<table border='1'  width='100%' style='font-size: 12px; border-collapse: collapse;margin-top:3%;float:left;'>
							<tr>
								<td width="20%">Validity </td><td><b><?php echo $validity;?></b></td>
							</tr>
							<tr>
								<td>Payment Terms </td><td><b><?php echo $payment_term;?></b></td>
							</tr>
							<tr>
								<td>Warranty</td>
								<td>
								<?php 
									if (!empty($warranty)) {
										echo $warranty;
									} else {
										echo "One year warranty for the whole unit and 5 years for the compressor.";
									}
								?>
								</td>
							</tr>
							<tr>
								<td>Availability</td><td><?php echo $avail_term;?></td>
							</tr>
						</table>
					</div>
					<br>
					
					<br>
					<div>
					<?php if($lhead==1){ ?>
						<table border=1 width='100%' style='font-size: 12px; border-collapse: collapse;'>
							<th colspan='2' align="left"><b>Bank Details:</b></th>
							<tr>
								<td width='20%'>Bank Name:</td><td>ABU DHABI COMMERCIAL BANK</td>
							</tr>
							<tr>
								<td width='20%'>Branch:</td><td>301/SHARJAH</td>
							</tr>
							<tr>
								<td >Account No:</td><td>12580692920001</td>
							</tr>
							<tr>
								<td>IBAN No:</td><td>AE 330030012580692920001</td>
							</tr>
							
						</table>
					<?php } else { ?>
						<table border=1 width='100%' style='font-size: 12px; border-collapse: collapse;'>
							<th colspan='2' align="left"><b>Bank Details:</b></th>
							<tr>
								<td width='20%'>Bank Name:</td><td>ABU DHABI COMMERCIAL BANK</td>
							</tr>
							<tr>
								<td width='20%'>Branch:</td><td>301/SHARJAH</td>
							</tr>
							<tr>
								<td >Account No:</td><td>11235730920001</td>
							</tr>
							<tr>
								<td>IBAN No:</td><td>AE 700030011235730920001</td>
							</tr>
							
						</table>
						<?php } ?>
					</div>
					<table style='width:100%;font-size: 12px; border-collapse: collapse;font-family: Arial, sans-serif;'>
						<tr><td><br/>We trust that you will find this quotation satisfactory.<br/>
						 Kindly request you to revert if you need any further information or clarification.<br/> Looking forward to receive your valuable order confirmation.</td></tr>
					</table>
					<br/>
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
			<footer style="bottom: 0;left: 0;right: 0;text-align: center; float:left;">
			 <table border=0 >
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
	  footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  text-align: center; /* Optional: Center the content horizontally */
  background-color: #f0f0f0; /* Optional: Background color for the footer */
  padding: 10px 0; /* Optional: Padding around the content */}
</style>




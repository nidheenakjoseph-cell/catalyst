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
 $tot_dis=0;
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
	<body style="font-family:Arial;">
		<center>
			
			<!-- <header>-->
			 <table border=0 width=100%>
				<thead>
				<tr>
					<td>
						<img src="<?php echo base_url()?>public/logo/Header.jpg" alt="Header Image" width='100%' ></td>
					
				</tr>
				</thead>
			</table> 
			<!--</header> -->
			<main>
			<table border='1' width='100%' style='border-collapse: collapse;font-family: Helvetica, sans-serif;font-size:12px;'>
				<tr>
					<td bgcolor="#160D9F" align="center" colspan='4'>
						<b><font color="#ffffff" style="font-size:30px;">SALES QUOTATION</font></b>
					</td>
				</tr>
			</table>
			<table  width='30%' cellpadding=4 style='font-size:12px;float:right; border:1px solid #ccc;font-family: Helvetica, sans-serif; margin-top:1%;  '>
				<tr>
					<td>Quotation No</td><td>:</td><td><?php echo $quotation_code;?></td>
				</tr>
				<tr>
					<td>Date</td><td>:</td><td><?php echo $quotation_date;?></td>
				</tr>
			</table>
			<br>
			<table  width='100%' cellpadding="2" style='border-collapse: collapse;font-family: Helvetica, sans-serif;float:left;margin-top:1%;font-size:12px;'>
			<tr> 
				<th align="left" colspan="3" style="background-color:#ccc;">Customer Details</th>
			</tr>
				<tr>
					<td width="5%">Company</td><td width="1%">:</td><td ><?php echo $customer_name;?></td>
				</tr>
				<tr>
					<td >Attn</td><td width="1%">:</td><td><?php echo $cp_name;?></td>
				</tr>
				<tr>
					<td >TRN</td><td width="1%">:</td><td ><?php echo $cust_trn;?></td>
				</tr>
				
				
				</table>
				<br/>
				<table border='1' width='100%' cellpadding="10" style='font-size: 12px; border-collapse: collapse;font-family: Arial, sans-serif;'>
						<thead>
							<th bgcolor='#BFC9CA'>#</th>
							<th bgcolor='#BFC9CA'>Code</th>
							<th bgcolor='#BFC9CA'>Description</th>
							
							<th bgcolor='#BFC9CA'>Qty</th>
							<th bgcolor='#BFC9CA'>Rate</th>
							<?php if($disc == 2) { ?><th bgcolor='#BFC9CA'>Discount</th>
							<th bgcolor='#BFC9CA'>Net Rate</th><?php } ?>
							<th bgcolor='#BFC9CA'>Total</th>
						</thead>
						<tbody>
						<?php 
						$tc=count($records2); 
						$i=1;
						$qty=0;
						$tot_bf_disc = 0;
						
						foreach($records2 as $tr) :
						$net_rate = 0;
						?>
						<tr>
							<td><?php echo $i;$i++; ?></td>
							<td><?php echo $tr->product_code; ?></td>
							<td><?php echo $tr->product_description; ?><br/>Remarks:<?php echo $tr->remarks; ?></td>
							<td><?php $qty += floatval($tr->quantity);echo $tr->quantity ?></td>
							<td><?php $tot_bf_disc += (floatval($tr->unit_price)*floatval($tr->quantity));echo $net_rate=$tr->unit_price; ?></td>
							<?php if($disc == 2) { ?><td><?php if($tr->dis_per > 0){$net_rate=$net_rate-($net_rate*($tr->dis_per/100));echo $tr->dis_per.'%';}  else if($tr->dis_val > 0){ $net_rate=$net_rate-$tr->dis_val;echo $tr->dis_val;}else{ echo 0;} ?></td>
							<td><?php $tot_dis=$tr->quantity*($tr->unit_price-$net_rate);echo $net_rate; ?></td><?php } ?>
							<td><?php echo $tr->total; ?></td>
						</tr>
						<?php 
						endforeach;
						?>		
						</tbody>
					</table>
					<br><br>
					
						
						<div>
						<table border='1'  width='100%' style='font-size: 12px; border-collapse: collapse;'>
							<tr>
								<td width="20%">Total Gross Amount</td><td align="right"><b><?php echo $sub_total;?></b></td>
							</tr>
							<?php if($disc == 2) { ?>
							<tr>
								<td>Total Discount Amount</td><td align="right"><b><?php echo $tot_dis+=$discount; ?></b></td>
							</tr>
							<?php } ?>
							<tr>
								<td>Total taxable value</td><td align="right"><b><?php echo $sub_total-$tot_dis;?></b></td>
							</tr>
							<tr>
								<td>VAT Amount Payable</td><td align="right"><b><?php echo $vat_amt;?></b></td>
							</tr>
							<tr>
								<td>Total Amount Payable</td><td align="right"><b><?php echo $grand_total;?></b></td>
							</tr>
						</table>
					</div>
					<br><br>
					<div>
					<table border='1'  width='100%' style='font-size: 12px; border-collapse: collapse;'>
							<tr>
								<td width="20%">Delivery Period</td><td><b></b></td>
							</tr>
							<tr>
								<td>Delivery Terms</td><td><b><?php echo $del_term;?></b></td>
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
					<div>
						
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
					</div>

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




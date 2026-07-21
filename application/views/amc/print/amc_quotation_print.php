<?php  $this->load->helper('menu_helper.php');
foreach($company_records as $row) {
	$company_name=$row->company_name;
	$company_address=$row->company_address;
	$company_city= $row->company_city;
	$company_country = $row->company_country;
	$company_pincode= $row->company_pincode;
	$company_country= $row->company_country;
	$company_email_id= $row->company_email_id;
	$company_telephone= $row->company_telephone;
	$company_website= $row->company_website;
	$company_TRN= $row->company_TRN;
	
}

$mis_cnt=0;
foreach($records1 as $row) {	
	$enquiry_code=$row->amc_enq_code;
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
	$cust_state = $row->billing_state;
	$cust_country = $row->billing_country;
	$sub_total=$row->sub_total;
	$vat_percent=$row->vat_percent;
	$vat_amt=$row->vat_amt;
	$discount_percent=$row->discount_percent;
	$discount=$row->discount;
	$grand_total=$row->grand_total;
	$payment_term=nl2br($row->payment_term);
	//$del_term=nl2br($row->delivery_term);
		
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
	$company_id=$row->comp_id;
	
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
			AMC Quotation
		</title>
			
	</head>
	<body style="font-family:Arial;">
		<center>
			<?php if ($l_head == '1') { ?>
			<!-- <header>-->
			 <table border=0 width=100%>
				<thead>
				<tr>
					
					<?php if($company_id==1){ ?>
						<td><img src="<?php echo base_url()?>public/logo/Header.jpg" alt="Header Image" width='100%' ></td>
						<?php }else{ ?>
							<img src="<?php echo base_url()?>public/logo/Header2.jpg" alt="Header Image" width='100%' ></td>
						<?php } ?>
					
				</tr>
				</thead>
			</table> 
			<?php }?>
			<!--</header> -->
			<main>
				
			<table border='1'  width='95%' style='border-collapse: collapse;font-family: Helvetica, sans-serif;'>
				<tr>
					<td bgcolor="#160D9F" align="center" colspan='4'>
						<b><font color="#ffffff" style="font-size:30px;">ANNUAL MAINTENANCE PROPOSAL</font></b>
					</td>
				</tr>
			</table>
			<br>
			<table  width='95%' cellpadding="2" style='font-size:13px;border-collapse: collapse;font-family: Helvetica, sans-serif;'>
				<tr><td  width='75%'><?php echo $quotation_code;?></td></tr>
				<tr><td  width='75%'><?php echo $quotation_date;?></td></tr>	
				<tr><td></td></tr>
				<tr><td  width='75%'><b><?php echo $customer_name;?></b></td></tr>
				<tr><td  width='75%'><b><?php echo $cust_state;?></b></td></tr>
				<tr><td  width='75%'><b><?php echo $cust_country;?></b></td></tr>
				<tr><td  width='75%'>Kind Attn:<?php echo $cp_name;?></td></tr>
				
				
				
				</table>
				<br/>


				<h4 align="center">Sub: - Quotation for Annual Maintenance Contract (AMC) of HVAC System </h4>
				<table style="font-size:12px;text-align:justify;">
				<tr><td>Dear Sir, <br>

Reference to the above subject, we are pleased to offer our specialized central air conditioning service scheme which have been carefully modulated with our long years of extensive experience in this field.  In addition, we are packing this offer with our assurance of the functionality of your A/C system, giving you our most comfortable around the clock immediate attendance.  Hoping that this will meet your approval in accordance with the following terms:
</td></tr>
				</table>

				<h5 align="left">EQUIPMENT SCHEDULE</h5>
				<table border='1' width='98%' cellpadding="10" style='font-size: 12px; border-collapse: collapse;font-family: Arial, sans-serif;'>
						<thead>
							<th bgcolor='#BFC9CA'>#</th>
							
							
							<th bgcolor='#BFC9CA'>Description</th>
							<th bgcolor='#BFC9CA'>Brand</th>
							 <th bgcolor='#BFC9CA'>Capacity-TR</th>
							<!--<th bgcolor='#BFC9CA'>Wid/Len x Ht(in mm)</th> -->
							<th bgcolor='#BFC9CA'>Qty</th>
							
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
							<td><?php echo $tr->product_id; ?></td>
							<td><?php echo $tr->brand; ?></td>
							<td><?php echo $tr->capacity; ?></td>
							<td><?php $qty += floatval($tr->quantity);echo $tr->quantity ?></td>
							
						</tr>
						<?php 
						endforeach;
						?>		
						</tbody>
					</table>
					<br><br>
					<div>
					
					<table  width='98%' cellpadding="2" style='font-size: 12px; border-collapse: collapse;page-break-inside: avoid;'>
						<tr>
							<th colspan="2" align="left">SERVICE SCHEME PLAN:</th>
						</tr>
						<tr>
							<td colspan="2" style="text-align:justify">
					<?php $i=1;
					foreach($records4 as $tr) :
						 echo $tr->service_details;  $i++; 
					endforeach;
					
					?>		</td>
						</th>
						<tr style="border:1px solid #ccc">
							<td><b>Sr.No</b></td><td><b>Scope of Work</b></td>
						</tr>
					<?php $i=1;
					foreach($records3 as $tr) :?>
						<tr style="border:1px solid #ccc"><td><?php echo $i; ?></td><td><?php echo $tr->scope_of_work; ?></td></tr>

						<?php $i++; 
					endforeach;
					
					?>		
					</table>
				</div>
						
					
				<br/><br/>
					<div>
						<table  width='95%' style='font-size: 12px; border-collapse: collapse;align:right;'>
						<tr><th align="left">PRICE:-</th></tr>
						<tr><td></td></tr>

							<tr>
								<td colspan ="2"><b>Total Price for the above scope of the work will be  
								<?php echo $grand_total;?>(Dhs. <?php echo convert_number_to_words($grand_total); ?>)
</b></td>
							</tr>
						</table>
					</div>
					<br/>
					<div>
						<table  width='95%' style='font-size: 12px; border-collapse: collapse;align:right;'>
						<tr><th align="left">PAYMENT TERMS:-</th></tr>
						<tr><td></td></tr>

							<tr>
								<td colspan ="2"><?php echo $payment_term;?></b></td>
							</tr>
						</table>
					</div>
					<br/>
					<div>
					<table  width='95%' style='font-size: 12px; border-collapse: collapse;align:right;'>
						<tr><th align="left">VALIDITY:-</th></tr>
						<tr><td></td></tr>

							<tr>
								<td colspan ="2"><?php echo $validity;?></b></td>
							</tr>
					</table><br></br>
					<table  width='95%' style='font-size: 12px; border-collapse: collapse;align:right;page-break-inside: avoid;'>
							<tr><td>We trust you will find our offer quite competitive and look forward for your valued   order earlier.</td></tr>

							<tr><td>Should you have any queries, please feel free to contact the undersigned.</td></tr>

							<tr><td height="150px;">Yours sincerely</td></tr>
							<tr><td>		
							<?php if($company_id==1){ ?>
								For Catalyst A/c Unit Fix Cont.<br>(Authorized Signatory)	</td></tr>
							<?php }else{?> 
							For Catalyst Technical Services L.L.C<br>(Authorized Signatory)	</td></tr>
							<?php } ?>
							<tr><td></td><td></td><td></td></tr>

						</table>
						
					</div>
					
					
					<footer> 
					<?php if ($l_head == '1') { ?>
			 <table border=0 class='ftr'>
				<tr>    
					
					<td><img  src="<?php echo base_url()?>public/logo/Footer.jpg" alt='logo.png' width='100%'></td>
				</tr>
				
			</table> 
			<?php }?>
			</footer>
			</main> 
			
			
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




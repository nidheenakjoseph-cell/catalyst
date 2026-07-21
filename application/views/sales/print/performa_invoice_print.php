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
	$invoice_type=$row->inv_type;
	$project_name=$row->project_name;
	$project_name=$row->project_name;
	$po_number=$row->po_number;
	$enq_type= $row->enq_type;
	//$po_date=date('d-M-Y',strtotime($row->po_date));
	$revision=$row->revision;
	$quotation_date=date('d-M-Y',strtotime($row->invoice_date));
	//$quotation_date=date('d-M-Y',strtotime($row->revision_date?? ''));
	$quotation_code=$row->invoice_code;
	$customer_id=$row->customer_id;
	$customer_name=$row->cust_name;
	$cp_name=$row->cp_name;
	$cp_mobile=$row->cp_mobile;
	$cp_email=$row->cp_email;
	$trn_no=$row->trn_no;
	$sub_total=$row->sub_total;
	$vat_percent=$row->vat_percent;
	$vat_amt=$row->vat_amt;
	$discount_percent=00;
	$discount=00;
	$grand_total=$row->grand_total;
	//$delivery_date=date('d-M-Y',strtotime($row->delivery_date));
	$payment_term1=$row->payment_term;
	$payment_term2='';
	$payment_term3='';	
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
	$client_ref='';
	$validity='';
	$company_bank_name= $row->bank_name;
	$company_bank_account= $row->bank_account;
	$company_bank_branch= $row->bank_branch;
	$bank_iban= $row->bank_iban;
	$bank_swift= $row->bank_swift;	
	$sales_person=$row->user_name;
	$sales_person_mob=$row->contact_no;
	$currabrev=$row->currabrev;
	$currency_rate=$row->currency_rate;
	$other1=$row->other1;
	$other1_amt=$row->other1_amt;
	$other2=$row->other2;
	$other2_amt=$row->other2_amt;
	$other3=$row->other3;
	$other3_amt=$row->other3_amt;
	$hs_code=$row->hs_code;	
	if($other1_amt>0) $mis_cnt=1;
	if($other2_amt>0) $mis_cnt=2;
	if($other3_amt>0) $mis_cnt=3;
	$stamp_image = $row->stamp_image;
}
if($revision>0)
{
$revtext= 'Rev -'.$revision;
//$quotation_date =$revision_date;
}
else
{ $revtext="";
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
			PROFORMA INVOICE
		</title>
	</head>
	<body topmargin=0 style="margin-left: 5px; margin-top:5px; font-family:Arial;">
		<center>
			<header>
			<table border=0 width=100%>
				<thead>
			

				<tr><td>
				<?php if($lhead==1){ ?>
							<img src="<?php echo base_url()?>public/logo/Header2.jpg" alt="Header Image" width='100%' ></td>
						<?php }else{ ?>
							<img src="<?php echo base_url()?>public/logo/Header.jpg" alt="Header Image" width='100%' ></td>
						<?php } ?>
						
				</td><tr>
				</thead>
			</table>
			</header>
			<main>
			<table border=0 width=99%>
				<tr style="height:100px">
					<td colspan='2' align='center' style="font-size:21px;"><b><u>PROFORMA INVOICE</b></u></td>
				</tr>
				<tr>
					<td  valign="top" align='left'>
					<table width=100% border=0 style="font-family:Arial; font-size: 12px; line-height: 1.2;">
						<tr>
						
						<td width=40>
							Consigneee
						</td><td>:</td>
						<td >
							<?php echo $cp_name;?>
						</td>
						</tr>
					<tr>
						<td width=40>
							M/s.
						</td><td>:</td>
						<td >
							<b><?php echo $customer_name;?></b>
						</td>
					</tr>
					<tr>
						<td width=40>
							Address
						</td><td>:</td>
						<td >
							<?php echo $billing_addr.' <br>'.$billing_city.' '.$billing_pincode.' '.$billing_country;?>
						</td>
					</tr>
					<tr>
						<td width=40>
							Phone
						</td><td>:</td>
						<td >
							<?php echo $cp_mobile;?>
						</td>
					</tr>
					<?php if($cp_email!=''){ ?>
					<tr>
						<td width=40>
							Email
						</td><td>:</td>
						<td >
							<?php echo $cp_email;?>
						</td>
					</tr>
					<?php } ?>

					<tr>
						<td width=40>
							TRN
						</td><td>:</td>
						<td >
							<?php echo $trn_no;?>
						</td>
					</tr>
					</table>
					</td>
					<td valign="top" align="right">
						<table width=70% border=0 style="font-family:Arial; font-size: 12px; line-height: 1.2;border:1px solid #ccc;">
							<tr>
								
								<td >
									<b>PI No</b>
								</td>
								<td>
									<b>:</b>
								</td>
								<td>
									<?php echo $quotation_code;?>
								</td>
							</tr>
							<tr>
								
								<td >
									<b>Date</b>
								</td>
								<td>
									<b>:</b>
								</td>
								<td>
									<?php echo $quotation_date;?>
								</td>
							</tr>
							
							
							
							<tr>
								
								<td >
									<b>Payment</b>
								</td>
								<td>
									<b>:</b>
								</td>
								<td>
									<?php echo $payment_term1;?>	
								</td>
							</tr>
							
						</table>
					</td>
				</tr>
				
				
				
			</table>
			
			<br/>
			<table border='1' width='98%' cellpadding='3' cellspacing=0>
				<thead>
					
					<tr style="font-family:Arial; font-size: 10px;  text-align: center;">
						<td width="5%">SL.NO</td>
						<td>ITEM</td>
						<td  width="25%">DESCRIPTION</td>
						<?php if($enq_type == 2) { ?>
						<td width="10%">LENGTH</td>
						<td width="10%">HEIGHT</td>
						<td width="10%">COLOR</td>
						<?php } ?>
						<td>QTY</td>
						<td width="10%">RATE</td>
						<td width="10%">TOTAL </td>
					</tr>
				</thead>
				<tbody style="font-family:Arial; font-size: 10px; ">
					<?php $i=1; foreach($records2 as $r) { ?>
					<tr>
						<td align="center"><?php echo $i; ?></td>
						<td  align="center"><?php echo $r->product_code; ?></td>
						<td><?php echo $r->item_desc; ?>
						</td>
						<?php if($enq_type == 2) { ?>
						<td  align="center"><?php echo $r->manf_length; ?>
						<td align="center"><?php echo $r->manf_height; ?>	
						<td><?php echo $r->manf_color	; ?>
						</td> <?php } ?>
						<td align="center"><?php echo $r->quantity; ?></td>
						<td align="center"><?php echo $r->price; ?></td>
						<td align="center"><?php echo $r->total; ?></td>
					</tr>
					<?php    $i++; } ?>
					
					<tr>
					<?php if($enq_type == 2) { ?>
						<td colspan="7" rowspan='4'>
					<?php }else{ ?>
						<td colspan="4" rowspan='4'>
					<?php } ?>
					
						<table width='100%'  style="font-family:Arial; font-size: 12px; ">
						<tr>
						<td colspan='3'><b>Amount Chargeable(in words): </b><?php if($grand_total>0)  echo $currabrev.' '.convert_number_to_words($grand_total);?></td>
						</tr>
						<tr>
						<td colspan='3'></td>
						</tr>
						<tr>
						<td colspan='3'><b>VAT Amount(in words):</b><?php if($vat_amt>0) echo $currabrev.' '.convert_number_to_words($vat_amt);?></td>
						</tr>
						<tr>
						<td colspan='3'></td>
						</tr>
						<tr>
						<td colspan='3' style='font-size:12px;'></td>
						</tr>
						<?php if($lhead==1){ ?>
							<tr>
								<td>Bank Name:</td><td>ABU DHABI COMMERCIAL BANK</td>
							</tr>
							<tr>
								<td>Branch:</td><td>301/SHARJAH</td>
							</tr>
							<tr>
								<td>Account No:</td><td>12580692920001</td>
							</tr>
							<tr>
								<td>IBAN No:</td><td>AE 330030012580692920001</td>
							</tr>
						<?php } else{ ?>
							<tr>
								<td width='20%'>Bank Name:</td><td>RAK BANK</td>
							</tr>
							<tr>
								<td width='20%'>Branch:</td><td><?php echo $company_bank_branch; ?></td>
							</tr>
							<tr>
								<td >Account No:</td><td>0242010243001</td>
							</tr>
							<tr>
								<td>IBAN No:</td><td>AE 450400000242010243001</td>
							</tr>
						<?php }?>
						</table>
						</td>
						<td align="left">TOTAL (AED)</td>
						<td align="center">
							<?php echo $sub_total; ?>
						</td>
					</tr>
					<?php if($discount>0) { ?>
					<tr height="40px">
						<td  align="left">DISCOUNT (AED)</td>
						<td align="center">
							<?php echo $discount;?>
						</td>
					</tr>
					<tr>
						<td  align="left">TOTAL BEFORE VAT(AED)</td>
						<td align="center">
							<?php echo sprintf("%.2f", $sub_total-$discount); ?>
						</td>
					</tr>
					<?php } ?>
					<tr>
						<td  align="left">VAT<?php echo intval($vat_percent); ?>%</td>
						<td align="center">
							<?php echo sprintf("%.2f",$vat_amt); ?>
						</td>
					</tr>
					<tr>
						<td  align="left">GRAND TOTAL (AED)</td>
						<td align="center">
							<?php echo $grand_total; ?>
						</td>
					</tr>
				</tbody>
			</table>
			<br>	
			<table border='0' width='95%' cellpadding='0' cellspacing=0 style="font-family:Arial; font-size: 11px; font-weight: bold; text-align: justify; margin:auto; ">
				
					<tr style="height:100px">
						<td>Please note that this invoice will be considered valid unless the company is notified in writing to the contrary within 7 days from the invoice. The prices mentioned above are for one time use and invoicing purpose only.  The above prices are subject to change in any future transactions.</td>
					</tr>
			</table>
			<table border='0' width='90%' cellpadding='0' cellspacing=0 style="font-family:Arial; font-size: 11px; font-weight: bold; text-align: center; margin:auto; ">
				<thead>
					<tr style="height:100px">
						<td colspan="3"></td>
					</tr>
					<tr height="50px" >
						
						<td align="left" width='60%'>
						Prepared By: <?php echo $user_records[0]->user_name; ?>
						</td>
						<?php if($lhead==1){ ?>
							<td align='center'><b>For Catalyst Technical Services</b> </td>
						<?php } else {?>
							<td align='center'><b>For Catalyst A/C Units Fix Cont.</b> </td>
						<?php } ?>
						
						<td></td>
					</tr>
					<tr>
						<td width='60%' align="left">Mobile Number: <?php echo $user_records[0]->contact_no; ?></td>
						<td align='right'>
						</td>
						<td></td>
					</tr>
					<tr height="50px" style="font-family:Arial; font-size: 11px; font-weight: bold; text-align: center; ">
						<td width='60%' align="left">Email ID: <?php echo $user_records[0]->email_id; ?></td>
						<td align='center'>Authorized Signatory</td>
						<td></td>
					</tr>
				</thead>
			</table>
			</main>
			 <footer>
			 <table border=0 width=100% >
				<tr>
					<td align='center'><img  src="<?php echo base_url().'public/logo/Footer.jpg'?>" alt='logo.png' width="100%"></td>
				</tr>
				
			</table>
			 </footer>
		</center>
	</body>
</html>








<style>
      .pagenum:before { content: counter(page); }
</style>




<?php  
$this->load->helper('menu_helper.php');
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
	$po_number=$row->po_number;
	$revision=$row->revision;
	$quotation_date=date('d-M-Y',strtotime($row->invoice_date));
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
	$payment_term1=$row->payment_term;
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
	$company_bank_name= $row->bank_name;
	$company_bank_account= $row->bank_account;
	$company_bank_branch= $row->bank_branch;
	$bank_iban= $row->bank_iban;
	$bank_swift= $row->bank_swift;	
	$sales_person=$row->user_name;
	$sales_person_mob=$row->contact_no;
	$currabrev=$row->currabrev;
	$currency_rate=$row->currency_rate;
	$hs_code=$row->hs_code;	
	$stamp_image = $row->stamp_image;
}
$revtext = ($revision > 0) ? 'Rev -'.$revision : "";
$print_header = base_url().'public/logo/Header.jpg';
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>TAX INVOICE - <?php echo $quotation_code; ?></title>
	<style>
		/* Base Typography & Defaults */
		body {
			font-family: 'Arial', sans-serif;
			font-size: 13px;
			color: #333;
			line-height: 1.4;
			margin: 0;
			padding: 0;
		}
		.invoice-container {
			max-width: 800px;
			margin: 0 auto;
			padding: 20px;
		}
		
		/* Layout Structural Elements */
		.invoice-title {
			text-align: center;
			font-size: 24px;
			font-weight: bold;
			letter-spacing: 1px;
			margin: 20px 0;
			text-transform: uppercase;
		}
		.meta-table-container {
			display: table;
			width: 99%;
			margin-bottom: 25px;
			border-collapse: collapse;
		}
		.meta-block {
			display: table-cell;
			width: 50%;
			border: 1px solid #bbb;
			padding: 12px;
			vertical-align: top;
		}
		.meta-block table {
			width: 100%;
			border-collapse: collapse;
		}
		.meta-block td {
			padding: 4px 2px;
			vertical-align: top;
		}

		/* Items Table Structuring */
		.items-table {
			width: 99%;
			border-collapse: collapse;
			margin-top: 15px;
		}
		.items-table th {
			background-color: #f5f5f5;
			font-weight: bold;
			font-size: 12px;
			text-transform: uppercase;
			border: 1px solid #999;
			padding: 8px 5px;
			text-align: center;
		}
		.items-table td {
			border: 1px solid #999;
			padding: 8px 6px;
		}
		
		/* Financial Breakdown Area */
		.financial-summary-table {
			width: 100%;
			border-collapse: collapse;
		}
		.financial-summary-table td {
			border: none;
			padding: 3px 0;
		}
		.bank-details-box {
			font-size: 11px;
			line-height: 1.4;
		}
		.bank-details-box td {
			padding: 2px 4px;
		}

		/* Signature block layout */
		.signature-container {
			width: 100%;
			margin-top: 40px;
			page-break-inside: avoid;
		}

		/* Print Layout Engine */
		@media print {
			body {
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}
			header {
				position: fixed;
				top: 0;
				left: 0;
				right: 0;
				height: 120px;
			}
			footer {
				position: fixed;
				bottom: 0;
				left: 0;
				right: 0;
				height: 60px;
			}
			main {
				margin-top: 130px;
				margin-bottom: 70px;
			}
			.invoice-container {
				max-width: 100%;
				padding: 0;
			}
			.page-break-avoid {
				page-break-inside: avoid;
			}
		}
	</style>
</head>
<body>

<div class="invoice-container">
	<header>
		<table width="100%" cellspacing="0" cellpadding="0" border="0">
			<tr>
				<td>
					<?php if($lhead == 1){ ?>
						<img src="<?php echo base_url(); ?>public/logo/Header2.jpg" alt="Header Image" style="width:100%; display:block;">
					<?php } else { ?>
						<img src="<?php echo base_url(); ?>public/logo/Header.jpg" alt="Header Image" style="width:100%; display:block;">
					<?php } ?>
				</td>
			</tr>
		</table>
	</header>

	<main>
		<div class="invoice-title">Tax Invoice</div>

		<div class="meta-table-container">
			<div class="meta-block" style="border-right: none;">
				<table>
					<tr>
						<td width="25%"><b>Consignee</b></td>
						<td width="3%">:</td>
						<td><b><?php echo $customer_name; ?></b></td>
					</tr>
					<tr>
						<td></td>
						<td></td>
						<td style="color:#555; font-size:12px;">
							<?php echo $billing_addr; ?><br>
							<?php echo $billing_city.' '.$billing_pincode.', '.$billing_country; ?>
						</td>
					</tr>
					<tr>
						<td><b>TEL</b></td>
						<td>:</td>
						<td><?php echo $cp_mobile; ?></td>
					</tr>
					<?php if(!empty($cp_email)){ ?>
					<tr>
						<td><b>Email</b></td>
						<td>:</td>
						<td><?php echo $cp_email; ?></td>
					</tr>
					<?php } ?>
					<tr>
						<td><b>TRN</b></td>
						<td>:</td>
						<td><b><?php echo $trn_no; ?></b></td>
					</tr>
				</table>
			</div>

			<div class="meta-block">
				<table>
					<tr>
						<td width="40%"><b>Voucher No</b></td>
						<td width="5%">:</td>
						<td><b><?php echo $quotation_code; ?></b></td>
					</tr>
					<tr>
						<td><b>Date</b></td>
						<td>:</td>
						<td><?php echo $quotation_date; ?></td>
					</tr>
					<tr>
						<td><b>PO Number</b></td>
						<td>:</td>
						<td><?php echo $po_number; ?></td>
					</tr>
					<tr>
						<td><b>Payment Term</b></td>
						<td>:</td>
						<td><?php echo $payment_term1; ?></td>
					</tr>
					<tr>
						<td><b>Job No</b></td>
						<td>:</td>
						<td><?php echo $hs_code; ?></td>
					</tr>
				</table>
			</div>
		</div>

		<div style="margin-bottom: 20px; font-size:14px; padding-left: 5px;">
			<b>Kind Attention:</b> <?php echo $cp_name; ?>
		</div>

		<table class="items-table">
			<thead>
				<tr>
					<th width="6%">SL.NO</th>
					<th width="44%">DESCRIPTION</th>
					<th width="8%">QTY</th>
					<th width="12%">UNIT PRICE</th>
					<th width="8%">PER</th>
					<th width="10%">DISC(%)</th>
					<th width="12%">TOTAL PRICE</th>
				</tr>
			</thead>
			<tbody>
				<?php $i=1; foreach($records2 as $r) { ?>
				<tr>
					<td align="center"><?php echo $i; ?></td>
					<td><?php echo $r->item_desc; ?></td>
					<td align="center"><?php echo $r->quantity; ?></td>
					<td align="right" style="padding-right:8px;"><?php echo number_format((float)$r->price, 2, '.', ''); ?></td>
					<td align="center"><?php echo $r->unit; ?></td>
					<td align="center"><?php echo $r->dis_per; ?></td>
					<td align="right" style="padding-right:8px;"><?php echo number_format((float)$r->total, 2, '.', ''); ?></td>
				</tr>
				<?php $i++; } ?>
				
				<tr class="page-break-avoid">
					<td colspan="5" valign="top" style="padding: 10px;">
						<table class="bank-details-box" width="100%">
							<tr><td colspan="2"><b>Amount Chargeable (in words):</b></td></tr>
							<tr><td colspan="2" style="padding-bottom: 8px; text-transform: capitalize; color:#444;"><?php if($grand_total>0) echo $currabrev.' '.convert_number_to_words($grand_total);?></td></tr>
							
							<tr><td colspan="2"><b>VAT Amount (in words):</b></td></tr>
							<tr><td colspan="2" style="padding-bottom: 12px; text-transform: capitalize; color:#444;"><?php if($vat_amt>0) echo $currabrev.' '.convert_number_to_words($vat_amt);?></td></tr>
							
							<?php if($lhead==1){ ?>
								<tr><td width="22%"><b>Bank Name:</b></td><td>ABU DHABI COMMERCIAL BANK</td></tr>
								<tr><td><b>Branch:</b></td><td>301/SHARJAH</td></tr>
								<tr><td><b>Account No:</b></td><td>12580692920001</td></tr>
								<tr><td><b>IBAN No:</b></td><td>AE 330030012580692920001</td></tr>
							<?php } else{ ?>
								<tr><td width="22%"><b>Bank Name:</b></td><td>RAK BANK</td></tr>
								<tr><td><b>Branch:</b></td><td><?php echo $company_bank_branch; ?></td></tr>
								<tr><td><b>Account No:</b></td><td>0242010243001</td></tr>
								<tr><td><b>IBAN No:</b></td><td>AE 450400000242010243001</td></tr>
							<?php }?>
						</table>
					</td>
					
					<td colspan="2" valign="top" style="padding:0;">
						<table class="financial-summary-table" width="100%">
							<tr style="border-bottom: 1px solid #999;">
								<td align="right" style="padding: 8px 5px; font-size:11px;"><b>TOTAL (AED):</b></td>
								<td align="right" width="45%" style="padding: 8px; font-weight: bold;"><?php echo number_format((float)$sub_total, 2, '.', ''); ?></td>
							</tr>
							<?php if($discount > 0) { ?>
							<tr style="border-bottom: 1px solid #999;">
								<td align="right" style="padding: 6px 5px; font-size:11px;">Discount (AED):</td>
								<td align="right" style="padding:6px 8px;"><?php echo number_format((float)$discount, 2, '.', ''); ?></td>
							</tr>
							<tr style="border-bottom: 1px solid #999;">
								<td align="right" style="padding: 6px 5px; font-size:11px;">Before VAT (AED):</td>
								<td align="right" style="padding:6px 8px;"><?php echo number_format((float)($sub_total - $discount), 2, '.', ''); ?></td>
							</tr>
							<?php } ?>
							<tr style="border-bottom: 1px solid #999;">
								<td align="right" style="padding: 6px 5px; font-size:11px;"><b>VAT <?php echo intval($vat_percent); ?>%:</b></td>
								<td align="right" style="padding:6px 8px;"><?php echo number_format((float)$vat_amt, 2, '.', ''); ?></td>
							</tr>
							<tr style="background-color: #f9f9f9;">
								<td align="right" style="padding: 10px 5px; font-size:12px; color:#000;"><b>GRAND TOTAL:</b></td>
								<td align="right" style="padding:10px 8px; font-size:14px; font-weight: bold; color:#000;"><?php echo $currabrev.' '.number_format((float)$grand_total, 2, '.', ''); ?></td>
							</tr>
						</table>
					</td>
				</tr>
			</tbody>
		</table>

		<table class="signature-container" border="0">
			<tr>
				<td width="55%"></td>
				<td align="center" style="font-size: 13px;">
					<p style="margin: 0 0 50px 0;"><b>For Catalyst A/C Units Fix Cont.</b></p>
					<div style="border-top: 1px dashed #666; width: 180px; margin: 0 auto;"></div>
					<p style="margin: 5px 0 0 0; font-size: 11px; color: #555;">Authorized Signatory</p>
				</td>
			</tr>
		</table>
	</main>

	<footer>
		<table width="100%" cellspacing="0" cellpadding="0" border="0">
			<tr>
				<td align="center">
					<img src="<?php echo base_url().'public/logo/Footer.jpg'?>" alt="Footer Image" style="width:100%; display:block;">
				</td>
			</tr>
		</table>
	</footer>
</div>

</body>
</html>
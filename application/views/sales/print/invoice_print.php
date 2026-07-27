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
	$discount_percent=$row->discount_percent;
	$discount=$row->discount_amt;
	$grand_total=$row->grand_total;
	$other1=$row->other1;
	$other1_amt=$row->other1_amt;
	$other2=$row->other2;
	$other2_amt=$row->other2_amt;
	$other3=$row->other3;
	$other3_amt=$row->other3_amt;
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
$revtext = ($revision > 0) ? ' Rev-' . $revision : '';
$signatory = ($lhead == 1) ? 'For Catalyst Technical Services L.L.C' : 'For Catalyst A/C Units Fix Cont.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>TAX INVOICE - <?php echo $quotation_code; ?></title>
	<style>
		@page {
			size: A4;
			margin: 8mm 10mm;
		}
		* { box-sizing: border-box; }
		body {
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
			color: #222;
			line-height: 1.35;
			margin: 0;
			padding: 0;
			background: #fff;
		}
		.invoice-wrap {
			width: 100%;
			max-width: 210mm;
			margin: 0 auto;
			padding: 0;
		}
		.doc-header img,
		.doc-footer img {
			width: 100%;
			height: auto;
			display: block;
		}
		.doc-header {
			margin-bottom: 6px;
		}
		.doc-footer {
			margin-top: 16px;
		}
		.invoice-title {
			text-align: center;
			font-size: 18px;
			font-weight: bold;
			letter-spacing: 0.5px;
			margin: 8px 0 12px;
			text-transform: uppercase;
		}
		.meta-table {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 10px;
			table-layout: fixed;
		}
		.meta-table > tbody > tr > td {
			width: 50%;
			vertical-align: top;
			border: 1px solid #999;
			padding: 8px 10px;
		}
		.meta-table > tbody > tr > td + td {
			border-left: none;
		}
		.field-table {
			width: 100%;
			border-collapse: collapse;
		}
		.field-table td {
			padding: 2px 0;
			vertical-align: top;
			font-size: 12px;
		}
		.field-table .lbl {
			width: 88px;
			font-weight: bold;
			white-space: nowrap;
		}
		.field-table .sep {
			width: 10px;
			text-align: center;
		}
		.field-table .val {
			word-wrap: break-word;
		}
		.attention-line {
			margin: 0 0 8px;
			font-size: 12px;
			padding: 0 2px;
		}
		.items-table {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 0;
		}
		.items-table th {
			background: #f0f0f0;
			font-weight: bold;
			font-size: 11px;
			text-transform: uppercase;
			border: 1px solid #999;
			padding: 6px 4px;
			text-align: center;
		}
		.items-table td {
			border: 1px solid #999;
			padding: 5px 6px;
			font-size: 12px;
			vertical-align: top;
		}
		.items-table .num { text-align: right; white-space: nowrap; }
		.items-table .ctr { text-align: center; }
		.summary-row td {
			vertical-align: top;
			padding: 8px;
		}
		.bank-details-box {
			font-size: 11px;
			line-height: 1.45;
		}
		.bank-details-box td {
			padding: 1px 0;
			vertical-align: top;
		}
		.bank-details-box .bank-lbl {
			width: 78px;
			font-weight: bold;
			white-space: nowrap;
		}
		.words-block {
			margin-bottom: 8px;
		}
		.words-block b { display: block; margin-bottom: 2px; }
		.financial-summary-table {
			width: 100%;
			border-collapse: collapse;
		}
		.financial-summary-table td {
			padding: 5px 6px;
			border-bottom: 1px solid #ccc;
			font-size: 11px;
		}
		.financial-summary-table .lbl-col {
			text-align: right;
			width: 58%;
		}
		.financial-summary-table .amt-col {
			text-align: right;
			font-weight: 600;
			white-space: nowrap;
		}
		.financial-summary-table .grand-row td {
			background: #f5f5f5;
			font-size: 12px;
			font-weight: bold;
			border-bottom: 1px solid #999;
			padding: 7px 6px;
		}
		.signature-block {
			width: 100%;
			margin-top: 18px;
			page-break-inside: avoid;
		}
		.signature-block td {
			vertical-align: bottom;
			padding: 0;
		}
		.sign-box {
			width: 220px;
			margin-left: auto;
			text-align: center;
			font-size: 12px;
		}
		.sign-box .company-name {
			margin: 0 0 28px;
			font-weight: bold;
		}
		.sign-box .sign-line {
			border-top: 1px dashed #666;
			padding-top: 4px;
			font-size: 10px;
			color: #555;
		}
		@media print {
			body {
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}
			.invoice-wrap {
				max-width: none;
			}
			.items-table th {
				background: #f0f0f0 !important;
			}
			.page-break-avoid {
				page-break-inside: avoid;
			}
		}
		@media screen {
			body {
				padding: 12px;
				background: #e9ecef;
			}
			.invoice-wrap {
				background: #fff;
				padding: 16px;
				box-shadow: 0 1px 4px rgba(0,0,0,.12);
			}
		}
	</style>
</head>
<body>

<div class="invoice-wrap">
	<div class="doc-header">
		<?php if($lhead == 1){ ?>
			<img src="<?php echo base_url(); ?>public/logo/Header2.jpg" alt="Header">
		<?php } else { ?>
			<img src="<?php echo base_url(); ?>public/logo/Header.jpg" alt="Header">
		<?php } ?>
	</div>

	<div class="invoice-title">Tax Invoice<?php echo $revtext; ?></div>

	<table class="meta-table">
		<tr>
			<td>
				<table class="field-table">
					<tr>
						<td class="lbl">Consignee</td>
						<td class="sep">:</td>
						<td class="val"><b><?php echo htmlspecialchars($customer_name); ?></b></td>
					</tr>
					<tr>
						<td class="lbl">Address</td>
						<td class="sep">:</td>
						<td class="val">
							<?php echo htmlspecialchars($billing_addr); ?><br>
							<?php echo htmlspecialchars(trim($billing_city.' '.$billing_pincode)); ?><?php if($billing_country) echo ', '.htmlspecialchars($billing_country); ?>
						</td>
					</tr>
					<tr>
						<td class="lbl">Tel</td>
						<td class="sep">:</td>
						<td class="val"><?php echo htmlspecialchars($cp_mobile); ?></td>
					</tr>
					<?php if(!empty($cp_email)){ ?>
					<tr>
						<td class="lbl">Email</td>
						<td class="sep">:</td>
						<td class="val"><?php echo htmlspecialchars($cp_email); ?></td>
					</tr>
					<?php } ?>
					<tr>
						<td class="lbl">TRN</td>
						<td class="sep">:</td>
						<td class="val"><b><?php echo htmlspecialchars($trn_no); ?></b></td>
					</tr>
				</table>
			</td>
			<td>
				<table class="field-table">
					<tr>
						<td class="lbl">Voucher No</td>
						<td class="sep">:</td>
						<td class="val"><b><?php echo htmlspecialchars($quotation_code); ?></b></td>
					</tr>
					<tr>
						<td class="lbl">Date</td>
						<td class="sep">:</td>
						<td class="val"><?php echo $quotation_date; ?></td>
					</tr>
					<tr>
						<td class="lbl">PO Number</td>
						<td class="sep">:</td>
						<td class="val"><?php echo htmlspecialchars($po_number); ?></td>
					</tr>
					<tr>
						<td class="lbl">Payment Term</td>
						<td class="sep">:</td>
						<td class="val"><?php echo htmlspecialchars($payment_term1); ?></td>
					</tr>
					<tr>
						<td class="lbl">Job No</td>
						<td class="sep">:</td>
						<td class="val"><?php echo htmlspecialchars($hs_code); ?></td>
					</tr>
				</table>
			</td>
		</tr>
	</table>

	<p class="attention-line"><b>Kind Attention:</b> <?php echo htmlspecialchars($cp_name); ?></p>

	<table class="items-table">
		<thead>
			<tr>
				<th style="width:5%;">Sl</th>
				<th style="width:38%;">Description</th>
				<th style="width:7%;">Qty</th>
				<th style="width:12%;">Unit Price</th>
				<th style="width:7%;">Per</th>
				<th style="width:8%;">Disc(%)</th>
				<th style="width:13%;">Total</th>
			</tr>
		</thead>
		<tbody>
			<?php $i=1; foreach($records2 as $r) { ?>
			<tr>
				<td class="ctr"><?php echo $i; ?></td>
				<td><?php echo htmlspecialchars($r->item_desc); ?></td>
				<td class="ctr"><?php echo $r->quantity; ?></td>
				<td class="num"><?php echo number_format((float)$r->price, 2, '.', ''); ?></td>
				<td class="ctr"><?php echo htmlspecialchars($r->unit); ?></td>
				<td class="ctr"><?php echo $r->dis_per; ?></td>
				<td class="num"><?php echo number_format((float)$r->total, 2, '.', ''); ?></td>
			</tr>
			<?php $i++; } ?>

			<tr class="page-break-avoid summary-row">
				<td colspan="5">
					<div class="words-block">
						<b>Amount Chargeable (in words)</b>
						<?php if($grand_total>0) echo htmlspecialchars($currabrev.' '.convert_number_to_words($grand_total)); ?>
					</div>
					<div class="words-block">
						<b>VAT Amount (in words)</b>
						<?php if($vat_amt>0) echo htmlspecialchars($currabrev.' '.convert_number_to_words($vat_amt)); ?>
					</div>
					<table class="bank-details-box" width="100%">
						<?php if($lhead==1){ ?>
						<tr><td class="bank-lbl">Bank Name</td><td>: ABU DHABI COMMERCIAL BANK</td></tr>
						<tr><td class="bank-lbl">Branch</td><td>: 301/SHARJAH</td></tr>
						<tr><td class="bank-lbl">Account No</td><td>: 12580692920001</td></tr>
						<tr><td class="bank-lbl">IBAN No</td><td>: AE 330030012580692920001</td></tr>
						<?php } else { ?>
						<tr><td class="bank-lbl">Bank Name</td><td>: RAK BANK</td></tr>
						<tr><td class="bank-lbl">Branch</td><td>: <?php echo htmlspecialchars($company_bank_branch); ?></td></tr>
						<tr><td class="bank-lbl">Account No</td><td>: 0242010243001</td></tr>
						<tr><td class="bank-lbl">IBAN No</td><td>: AE 450400000242010243001</td></tr>
						<?php } ?>
					</table>
				</td>
				<td colspan="2" style="padding:0;">
					<table class="financial-summary-table">
						<tr>
							<td class="lbl-col"><b>Sub Total (<?php echo htmlspecialchars($currabrev ?: 'AED'); ?>)</b></td>
							<td class="amt-col"><?php echo number_format((float)$sub_total, 2, '.', ''); ?></td>
						</tr>
						<?php if($discount > 0) { ?>
						<tr>
							<td class="lbl-col">Discount</td>
							<td class="amt-col"><?php echo number_format((float)$discount, 2, '.', ''); ?></td>
						</tr>
						<tr>
							<td class="lbl-col">Before VAT</td>
							<td class="amt-col"><?php echo number_format((float)($sub_total - $discount), 2, '.', ''); ?></td>
						</tr>
						<?php } ?>
						<tr>
							<td class="lbl-col"><b>VAT <?php echo intval($vat_percent); ?>%</b></td>
							<td class="amt-col"><?php echo number_format((float)$vat_amt, 2, '.', ''); ?></td>
						</tr>
						<?php if($other1_amt > 0) { ?>
						<tr>
							<td class="lbl-col"><?php echo htmlspecialchars($other1); ?></td>
							<td class="amt-col"><?php echo number_format((float)$other1_amt, 2, '.', ''); ?></td>
						</tr>
						<?php } ?>
						<?php if($other2_amt > 0) { ?>
						<tr>
							<td class="lbl-col"><?php echo htmlspecialchars($other2); ?></td>
							<td class="amt-col"><?php echo number_format((float)$other2_amt, 2, '.', ''); ?></td>
						</tr>
						<?php } ?>
						<?php if($other3_amt > 0) { ?>
						<tr>
							<td class="lbl-col"><?php echo htmlspecialchars($other3); ?></td>
							<td class="amt-col"><?php echo number_format((float)$other3_amt, 2, '.', ''); ?></td>
						</tr>
						<?php } ?>
						<tr class="grand-row">
							<td class="lbl-col">GRAND TOTAL</td>
							<td class="amt-col"><?php echo htmlspecialchars($currabrev ?: 'AED').' '.number_format((float)$grand_total, 2, '.', ''); ?></td>
						</tr>
					</table>
				</td>
			</tr>
		</tbody>
	</table>

	<?php
	$inv_sigs = function_exists('get_digital_signatures') ? get_digital_signatures('invoice') : array();
	?>
	<table class="signature-block" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td width="40%">&nbsp;</td>
			<td align="right">
				<?php if (!empty($inv_sigs)) { ?>
					<div style="display: flex; justify-content: flex-end; gap: 30px; margin-top: 10px;">
						<?php foreach ($inv_sigs as $sig) {
							$sig_binary = base64_decode(str_replace(" ", "+", $sig->signature_image));
						?>
							<div class="sign-box" style="margin-left: 15px; display: inline-block;">
								<?php if (!empty($sig_binary)) { ?>
									<div style="margin-bottom: 5px;">
										<img src="data:image/png;base64,<?php echo base64_encode($sig_binary); ?>" style="max-height: 60px; max-width: 150px; object-fit: contain;">
									</div>
								<?php } ?>
								<p class="company-name" style="margin: 0; font-size: 11px; font-weight: bold;"><?php echo htmlspecialchars($sig->person_name); ?></p>
								<div class="sign-line" style="font-size: 10px; color: #555;"><?php echo htmlspecialchars($sig->designation); ?></div>
							</div>
						<?php } ?>
					</div>
				<?php } else { ?>
					<div class="sign-box">
						<p class="company-name"><?php echo $signatory; ?></p>
						<div class="sign-line">Authorized Signatory</div>
					</div>
				<?php } ?>
			</td>
		</tr>
	</table>

	<div class="doc-footer">
		<img src="<?php echo base_url().'public/logo/Footer.jpg'; ?>" alt="Footer">
	</div>
</div>

</body>
</html>

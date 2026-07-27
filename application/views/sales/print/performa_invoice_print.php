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

foreach($records1 as $row) {
	$invoice_type=$row->inv_type;
	$project_name=$row->project_name;
	$po_number=$row->po_number;
	$enq_type= $row->enq_type;
	$revision=$row->revision;
	$quotation_date=date('d-M-Y',strtotime($row->invoice_date));
	$quotation_code=$row->invoice_code;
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
	$payment_term1=$row->payment_term;
	$billing_addr=$row->billing_addr;
	$billing_city=$row->billing_city;
	$billing_pincode=$row->billing_pincode;
	$billing_country= $row->billing_country;
	$company_bank_branch= $row->bank_branch;
	$currabrev=$row->currabrev;
	$other1=$row->other1;
	$other1_amt=$row->other1_amt;
	$other2=$row->other2;
	$other2_amt=$row->other2_amt;
	$other3=$row->other3;
	$other3_amt=$row->other3_amt;
	$hs_code=$row->hs_code;
	$stamp_image = $row->stamp_image;
}
$summary_rows = 3;
if($discount > 0) $summary_rows += 2;
if($other1_amt > 0) $summary_rows++;
if($other2_amt > 0) $summary_rows++;
if($other3_amt > 0) $summary_rows++;
$revtext = ($revision > 0) ? ' Rev-' . $revision : '';
$signatory = ($lhead == 1) ? 'For Catalyst Technical Services' : 'For Catalyst A/C Units Fix Cont.';
$summary_colspan = ($enq_type == 2) ? 7 : 4;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>PROFORMA INVOICE - <?php echo $quotation_code; ?></title>
	<style>
		@page { size: A4; margin: 8mm 10mm; }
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
		}
		.doc-header img, .doc-footer img {
			width: 100%;
			height: auto;
			display: block;
		}
		.doc-header { margin-bottom: 6px; }
		.doc-footer { margin-top: 14px; }
		.invoice-title {
			text-align: center;
			font-size: 18px;
			font-weight: bold;
			margin: 8px 0 12px;
			text-decoration: underline;
			text-transform: uppercase;
		}
		.meta-table {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 10px;
			table-layout: fixed;
		}
		.meta-table > tbody > tr > td {
			vertical-align: top;
			border: 1px solid #999;
			padding: 8px 10px;
		}
		.meta-table .consignee-col { width: 58%; border-right: none; }
		.meta-table .invoice-col { width: 42%; }
		.field-table { width: 100%; border-collapse: collapse; }
		.field-table td {
			padding: 2px 0;
			vertical-align: top;
			font-size: 12px;
		}
		.field-table .lbl { width: 82px; font-weight: bold; white-space: nowrap; }
		.field-table .sep { width: 10px; text-align: center; }
		.items-table {
			width: 100%;
			border-collapse: collapse;
		}
		.items-table th {
			background: #f0f0f0;
			font-size: 10px;
			font-weight: bold;
			text-align: center;
			border: 1px solid #999;
			padding: 6px 4px;
		}
		.items-table td {
			border: 1px solid #999;
			padding: 5px 4px;
			font-size: 11px;
			vertical-align: top;
		}
		.items-table .ctr { text-align: center; }
		.items-table .num { text-align: right; white-space: nowrap; }
		.items-table .lbl-col { text-align: left; font-weight: normal; }
		.items-table .grand-row td { font-weight: bold; background: #f5f5f5; }
		.bank-inner { font-size: 11px; line-height: 1.45; }
		.bank-inner td { padding: 1px 0; border: none; vertical-align: top; }
		.bank-inner .bank-lbl { width: 72px; font-weight: bold; }
		.words-line { margin-bottom: 6px; }
		.note-block {
			margin: 12px 0 8px;
			font-size: 10px;
			font-weight: bold;
			text-align: justify;
			line-height: 1.4;
		}
		.footer-info {
			width: 100%;
			border-collapse: collapse;
			margin-top: 10px;
			font-size: 11px;
			page-break-inside: avoid;
		}
		.footer-info td { padding: 3px 4px; vertical-align: top; }
		@media print {
			body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
			.invoice-wrap { max-width: none; }
			.items-table th { background: #f0f0f0 !important; }
		}
		@media screen {
			body { padding: 12px; background: #e9ecef; }
			.invoice-wrap { background: #fff; padding: 16px; box-shadow: 0 1px 4px rgba(0,0,0,.12); }
		}
	</style>
</head>
<body>

<div class="invoice-wrap">
	<div class="doc-header">
		<?php if($lhead==1){ ?>
			<img src="<?php echo base_url(); ?>public/logo/Header2.jpg" alt="Header">
		<?php } else { ?>
			<img src="<?php echo base_url(); ?>public/logo/Header.jpg" alt="Header">
		<?php } ?>
	</div>

	<div class="invoice-title">Proforma Invoice<?php echo $revtext; ?></div>

	<table class="meta-table">
		<tr>
			<td class="consignee-col">
				<table class="field-table">
					<tr>
						<td class="lbl">Consignee</td>
						<td class="sep">:</td>
						<td><b><?php echo htmlspecialchars($customer_name); ?></b></td>
					</tr>
					<tr>
						<td class="lbl">Contact</td>
						<td class="sep">:</td>
						<td><?php echo htmlspecialchars($cp_name); ?></td>
					</tr>
					<tr>
						<td class="lbl">Address</td>
						<td class="sep">:</td>
						<td>
							<?php echo htmlspecialchars($billing_addr); ?><br>
							<?php echo htmlspecialchars(trim($billing_city.' '.$billing_pincode)); ?><?php if($billing_country) echo ', '.htmlspecialchars($billing_country); ?>
						</td>
					</tr>
					<tr>
						<td class="lbl">Phone</td>
						<td class="sep">:</td>
						<td><?php echo htmlspecialchars($cp_mobile); ?></td>
					</tr>
					<?php if($cp_email!=''){ ?>
					<tr>
						<td class="lbl">Email</td>
						<td class="sep">:</td>
						<td><?php echo htmlspecialchars($cp_email); ?></td>
					</tr>
					<?php } ?>
					<tr>
						<td class="lbl">TRN</td>
						<td class="sep">:</td>
						<td><?php echo htmlspecialchars($trn_no); ?></td>
					</tr>
				</table>
			</td>
			<td class="invoice-col">
				<table class="field-table">
					<tr>
						<td class="lbl">PI No</td>
						<td class="sep">:</td>
						<td><b><?php echo htmlspecialchars($quotation_code); ?></b></td>
					</tr>
					<tr>
						<td class="lbl">Date</td>
						<td class="sep">:</td>
						<td><?php echo $quotation_date; ?></td>
					</tr>
					<tr>
						<td class="lbl">Payment</td>
						<td class="sep">:</td>
						<td><?php echo htmlspecialchars($payment_term1); ?></td>
					</tr>
					<?php if(!empty($po_number)) { ?>
					<tr>
						<td class="lbl">PO No</td>
						<td class="sep">:</td>
						<td><?php echo htmlspecialchars($po_number); ?></td>
					</tr>
					<?php } ?>
				</table>
			</td>
		</tr>
	</table>

	<table class="items-table">
		<thead>
			<tr>
				<th style="width:4%;">Sl</th>
				<th style="width:10%;">Item</th>
				<th>Description</th>
				<?php if($enq_type == 2) { ?>
				<th style="width:8%;">Length</th>
				<th style="width:8%;">Height</th>
				<th style="width:8%;">Color</th>
				<?php } ?>
				<th style="width:7%;">Qty</th>
				<th style="width:10%;">Rate</th>
				<th style="width:11%;">Total</th>
			</tr>
		</thead>
		<tbody>
			<?php $i=1; foreach($records2 as $r) { ?>
			<tr>
				<td class="ctr"><?php echo $i; ?></td>
				<td class="ctr"><?php echo htmlspecialchars($r->product_code); ?></td>
				<td><?php echo htmlspecialchars($r->item_desc); ?></td>
				<?php if($enq_type == 2) { ?>
				<td class="ctr"><?php echo htmlspecialchars($r->manf_length); ?></td>
				<td class="ctr"><?php echo htmlspecialchars($r->manf_height); ?></td>
				<td class="ctr"><?php echo htmlspecialchars($r->manf_color); ?></td>
				<?php } ?>
				<td class="ctr"><?php echo $r->quantity; ?></td>
				<td class="num"><?php echo number_format((float)$r->price, 2, '.', ''); ?></td>
				<td class="num"><?php echo number_format((float)$r->total, 2, '.', ''); ?></td>
			</tr>
			<?php $i++; } ?>

			<tr>
				<td colspan="<?php echo $summary_colspan; ?>" rowspan="<?php echo $summary_rows; ?>" style="padding:8px; vertical-align:top;">
					<div class="words-line"><b>Amount Chargeable (in words):</b> <?php if($grand_total>0) echo htmlspecialchars($currabrev.' '.convert_number_to_words($grand_total)); ?></div>
					<div class="words-line"><b>VAT Amount (in words):</b> <?php if($vat_amt>0) echo htmlspecialchars($currabrev.' '.convert_number_to_words($vat_amt)); ?></div>
					<table class="bank-inner" width="100%">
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
				<td class="lbl-col">Sub Total (AED)</td>
				<td class="num"><?php echo number_format((float)$sub_total, 2, '.', ''); ?></td>
			</tr>
			<?php if($discount>0) { ?>
			<tr>
				<td class="lbl-col">Discount (AED)</td>
				<td class="num"><?php echo number_format((float)$discount, 2, '.', ''); ?></td>
			</tr>
			<tr>
				<td class="lbl-col">Before VAT (AED)</td>
				<td class="num"><?php echo number_format((float)($sub_total-$discount), 2, '.', ''); ?></td>
			</tr>
			<?php } ?>
			<tr>
				<td class="lbl-col">VAT <?php echo intval($vat_percent); ?>%</td>
				<td class="num"><?php echo number_format((float)$vat_amt, 2, '.', ''); ?></td>
			</tr>
			<?php if($other1_amt > 0) { ?>
			<tr>
				<td class="lbl-col"><?php echo htmlspecialchars($other1); ?></td>
				<td class="num"><?php echo number_format((float)$other1_amt, 2, '.', ''); ?></td>
			</tr>
			<?php } ?>
			<?php if($other2_amt > 0) { ?>
			<tr>
				<td class="lbl-col"><?php echo htmlspecialchars($other2); ?></td>
				<td class="num"><?php echo number_format((float)$other2_amt, 2, '.', ''); ?></td>
			</tr>
			<?php } ?>
			<?php if($other3_amt > 0) { ?>
			<tr>
				<td class="lbl-col"><?php echo htmlspecialchars($other3); ?></td>
				<td class="num"><?php echo number_format((float)$other3_amt, 2, '.', ''); ?></td>
			</tr>
			<?php } ?>
			<tr class="grand-row">
				<td class="lbl-col">GRAND TOTAL (AED)</td>
				<td class="num"><?php echo number_format((float)$grand_total, 2, '.', ''); ?></td>
			</tr>
		</tbody>
	</table>

	<div class="note-block">
		Please note that this invoice will be considered valid unless the company is notified in writing to the contrary within 7 days from the invoice. The prices mentioned above are for one time use and invoicing purpose only. The above prices are subject to change in any future transactions.
	</div>

	<?php
	$inv_sigs = function_exists('get_digital_signatures') ? get_digital_signatures('invoice') : array();
	?>
	<table class="footer-info" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td width="40%" style="vertical-align:bottom;">
				<b>Prepared By:</b> <?php echo htmlspecialchars($user_records[0]->user_name); ?><br>
				<b>Mobile:</b> <?php echo htmlspecialchars($user_records[0]->contact_no); ?><br>
				<b>Email:</b> <?php echo htmlspecialchars($user_records[0]->email_id); ?>
			</td>
			<td width="60%" align="right" style="vertical-align:bottom;">
				<?php if (!empty($inv_sigs)) { ?>
					<div style="display: flex; justify-content: flex-end; gap: 20px;">
						<?php foreach ($inv_sigs as $sig) {
							$sig_binary = base64_decode(str_replace(" ", "+", $sig->signature_image));
						?>
							<div style="text-align: center; display: inline-block; margin-left: 15px;">
								<?php if (!empty($sig_binary)) { ?>
									<div style="margin-bottom: 5px;">
										<img src="data:image/png;base64,<?php echo base64_encode($sig_binary); ?>" style="max-height: 60px; max-width: 150px; object-fit: contain;">
									</div>
								<?php } ?>
								<b style="font-size: 11px;"><?php echo htmlspecialchars($sig->person_name); ?></b><br>
								<span style="display:inline-block; border-top:1px dashed #666; width:140px; padding-top:4px; font-size:10px; color:#555;"><?php echo htmlspecialchars($sig->designation); ?></span>
							</div>
						<?php } ?>
					</div>
				<?php } else { ?>
					<b><?php echo $signatory; ?></b><br><br>
					<span style="display:inline-block; border-top:1px dashed #666; width:180px; padding-top:4px; font-size:10px;">Authorized Signatory</span>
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

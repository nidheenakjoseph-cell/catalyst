<?php $this->load->helper('menu_helper.php');
foreach ($comapny_records as $row) {
	$company_name = $row->company_name;
	$company_address = $row->company_address;
	$company_city = $row->company_city;

	$company_pincode = $row->company_pincode;
	$company_country = $row->company_country;
	$company_email_id = $row->company_email_id;
	$company_telephone = $row->company_telephone;
	$company_website = $row->company_website;
	$company_TRN = $row->company_TRN;
}

$mis_cnt = 0;
foreach ($records1 as $row) {
	$invoice_code = $row->inv_code;
	$inv_date = date('d-M-Y', strtotime($row->inv_date));
	$customer_name = $row->cust_name;
	$trn_no = $row->trn_no;
	$warr_code = $row->warr_code;
	$warr_terms = nl2br($row->warr_terms);
	$warr_date = date('d-M-Y', strtotime($row->created_on));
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

<body style="margin:20px;font-family:Arial, Helvetica, sans-serif;font-size:14px;">
<table cellpadding=0 border=0 width=95%>
	<tr>
		<td height=0 align="right" style='font-size:10px;'>Page 1 of 1</td>
	</tr>
</table>
<header>
	<center>
		<?php if ($cmp == 1) { ?>
			<img src="<?php echo base_url() . 'public/logo/Header.jpg' ?>" alt="logo" style="width:100%;max-width:1024px;">
		<?php } else { ?>
			<img src="<?php echo base_url() . 'public/logo/Header2.jpg' ?>" alt="logo" style="width:100%;max-width:1024px;">
		<?php } ?>
	</center>
</header>
<main class="page-content">
	<center>
		<table style="width:95%;margin:20px auto;border-collapse:collapse;">

			<tr>
				<td style="width:170px;"><b>Reference No</b></td>
				<td style="width:20px;">:</td>
				<td><?php echo $warr_code; ?></td>
			</tr>

			<tr>
				<td><b>Date</b></td>
				<td>:</td>
				<td><?php echo $warr_date; ?></td>
			</tr>

			<tr>
				<td colspan="3"
					style="background:#0A4F9D;
               color:white;
               text-align:center;
               padding:15px;">

					<h2 style="margin:0;">
						WARRANTY CERTIFICATE
					</h2>

				</td>
			</tr>

		</table>
		<table style="width:95%;margin:20px auto;line-height:26px;">

			<tr>
				<td>
					Dear Valued Customer,
				</td>
			</tr>

			<tr>
				<td>
					The warranty for the AC Units supplied to
					<b><?php echo $customer_name; ?></b>
					is provided as per the details below.
				</td>
			</tr>

		</table>

		<table class="item-table">
			<thead>
				<tr>
					<th>Sl.No</th>
					<th>Invoice No & Date</th>
					<th>Description</th>
					<th>Quantity</th>
				</tr>
			</thead>
			<tbody>
				<?php $tc = count($records2);
				$i = 1;
				foreach ($records2 as $tr) : ?>
					<tr>
						<td><?php echo $i;
							$i++; ?></td>
						<td><?php echo $invoice_code; ?><br /><?php echo $inv_date; ?></td>
						<td><?php echo $tr->prod_desc; ?></td>
						<td><?php echo $tr->qty; ?></td>
					</tr>
				<?php endforeach; ?>

			</tbody>
		</table>

		<table style="width:95%;margin:30px auto;">

			<tr>
				<td>
					<strong>The warranty will be provided as follows:</strong>
				</td>
			</tr>

			<tr>
				<td style="padding-top:15px;line-height:24px;">
					<?php echo $warr_terms; ?>
				</td>
			</tr>

		</table>

		<br />

		<br />

		<table style="width:95%;margin:40px auto 0;">
			<tr>
    <td colspan="10" style="padding-top:20px;">
        Yours Faithfully,
    </td>
</tr>

<tr>
    <td colspan="10" style="padding-top:5px;padding-bottom:25px;font-size:18px;font-weight:bold;color:#0A4F9D;">
        <?php
        if($cmp==1){
            echo "For CATALYST AC UNITS FIX CONT";
        }else{
            echo "For CATALYST TECHNICAL SERVICES LLC";
        }
        ?>
    </td>
</tr>
<?php
$warr_sigs = function_exists('get_digital_signatures') ? get_digital_signatures('warranty') : array();

$detect_sig_mime = function ($binary) {
    if (empty($binary)) return 'image/png';
    if (substr($binary,0,8)==="\x89PNG\r\n\x1a\n") return 'image/png';
    if (substr($binary,0,3)==='GIF') return 'image/gif';
    if (substr($binary,0,2)==="\xFF\xD8") return 'image/jpeg';
    if (substr($binary,0,4)==='RIFF' && substr($binary,8,4)==='WEBP') return 'image/webp';
    return 'image/png';
};

if(!empty($warr_sigs)){ ?>

<tr>
    <td colspan="10">

        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>

            <?php foreach($warr_sigs as $sig){

                $sig_binary=@base64_decode(str_replace(" ","+",$sig->signature_image),true);
                $sig_image_data=($sig_binary!==false)?$sig_binary:'';
                $sig_mime=$detect_sig_mime($sig_image_data);
            ?>

                <td align="center" style="width:220px; padding:15px; vertical-align:bottom;">

                    <?php if(!empty($sig_image_data)){ ?>

                        <img
                            src="data:<?php echo $sig_mime;?>;base64,<?php echo base64_encode($sig_image_data);?>"
                            style="height:70px; width:auto;">

                    <?php } ?>

                    <br>

                    <div style="border-top:1px solid #555; margin-top:8px;"></div>

                    <div style="font-weight:bold; padding-top:5px;">
                        <?php echo htmlspecialchars($sig->person_name);?>
                    </div>

                    <div style="font-size:12px;color:#666;">
                        <?php echo htmlspecialchars($sig->designation);?>
                    </div>

                </td>

            <?php } ?>

            </tr>
        </table>

    </td>
</tr>

<?php } else { ?>

<tr>
<td>
<div style="height:80px;">
Authorized Signatory
</div>
</td>
</tr>

<?php } ?>
		<tr>
<td colspan="10" style="padding-top:25px;border-top:1px solid #ddd;font-size:12px;color:#666;">
<strong>Note:</strong> This warranty certificate is valid only when duly signed by the authorized signatory.
</td>
</tr>

		</table>
	</center>
</main>
<div style="height:160px;"></div>
<footer>
	<img src="<?php echo base_url() . 'public/logo/Footer.jpg'; ?>" alt="Footer">
</footer>
</body>

</html>


<style>
	.pagenum:before {
		content: counter(page);
	}

	.page-content {
		padding-bottom: 170px;
	}

	footer {
		position: fixed;
		left: 0;
		right: 0;
		bottom: 0;
		height: 110px;
		background: white;
		text-align: center;
	}

	footer img {
		width: 100%;
		height: auto;
	}

	.item-table {
		width: 95%;
		margin: 20px auto;
		border-collapse: collapse;
		font-size: 13px;
	}

	.item-table th {
		background: #0A4F9D;
		color: white;
		border: 1px solid black;
		padding: 10px;
	}

	.item-table td {
		border: 1px solid black;
		padding: 8px;
		vertical-align: top;
	}

	.signature-section{
		page-break-inside: avoid;
	}
</style>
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
    $enq_type= $row->enq_type;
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
    $hs_code=$row->hs_code; 
    $other1_amt=$row->other1_amt;
    $other2_amt=$row->other2_amt;
    $other3_amt=$row->other3_amt;
    if($other1_amt>0) $mis_cnt=1;
    if($other2_amt>0) $mis_cnt=2;
    if($other3_amt>0) $mis_cnt=3;
    $stamp_image = $row->stamp_image;
}

$revtext = ($revision > 0) ? 'Rev -' . $revision : "";
$print_header = base_url().'public/logo/Header.jpg';
?>
<!DOCTYPE html>
<html>
<head>
    <title>DELIVERY NOTE</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            font-size: 14px;
            line-height: 1.4;
        }
        .container {
            width: 95%;
            margin: 0 auto;
            max-width: 1200px;
        }
        header {
            width: 100%;
            margin-bottom: 20px;
        }
        header img, footer img {
            width: 100%;
            height: auto;
            display: block;
        }
        .doc-title {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 15px 0 25px 0;
            color: #111;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .meta-table > tbody > tr > td {
            width: 50%;
            vertical-align: top;
            border: 1px solid #ddd;
            padding: 12px;
            background: #fafafa;
        }
        .inner-table {
            width: 100%;
            border-collapse: collapse;
        }
        .inner-table td {
            padding: 4px 2px;
            vertical-align: top;
        }
        .attention-block {
            font-size: 15px;
            margin: 20px 0;
            padding-left: 10px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 40px;
        }
        .items-table th {
            background-color: #f2f2f2;
            color: #000;
            font-weight: bold;
            text-align: center;
            padding: 10px 8px;
            border: 1px solid #ccc;
            font-size: 13px;
        }
        .items-table td {
            padding: 10px 8px;
            border: 1px solid #ddd;
            font-size: 13px;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .sign-table td {
            padding: 8px;
            font-size: 12px;
        }
        .sign-title {
            font-size: 13px;
            font-weight: bold;
        }
        
        footer {
            width: 100%;
            margin-top: 40px;
        }

        @media print {
            body { margin: 0; padding: 0; }
            header { position: fixed; top: 0; left: 0; right: 0; }
            footer { position: fixed; bottom: 0; left: 0; right: 0; }
            main { margin-top: 140px; margin-bottom: 120px; }
            .pagenum:before { content: counter(page); }
            .items-table th { background-color: #f2f2f2 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <?php if(isset($lhead) && $lhead == 1){ ?>
                <img src="<?php echo base_url(); ?>public/logo/Header2.jpg" alt="Header Image">
            <?php } else { ?>
                <img src="<?php echo base_url(); ?>public/logo/Header.jpg" alt="Header Image">
            <?php } ?>
        </header>

        <main>
            <div class="doc-title">Delivery Note <?php echo $revtext; ?></div>
            
            <table class="meta-table">
                <tbody>
                    <tr>
                        <td>
                            <table class="inner-table">
                                <tr>
                                    <td style="width: 25%;"><b>Customer</b></td>
                                    <td style="width: 5%;">:</td>
                                    <td><b><?php echo $customer_name; ?></b></td>
                                </tr>
                                <tr>
                                    <td><b>Address</b></td>
                                    <td>:</td>
                                    <td><?php echo $billing_addr.'<br>'.$billing_city.' '.$billing_pincode.' '.$billing_country;?></td>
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
                                    <td><?php echo $trn_no; ?></td>
                                </tr>
                            </table>
                        </td>
                        <td>
                            <table class="inner-table">
                                <tr>
                                    <td style="width: 35%;"><b>Voucher No</b></td>
                                    <td style="width: 5%;">:</td>
                                    <td><?php echo $quotation_code; ?></td>
                                </tr>
                                <tr>
                                    <td><b>Date</b></td>
                                    <td>:</td>
                                    <td><?php echo $quotation_date; ?></td>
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
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="attention-block">
                <b>Kind Attention: <?php echo $cp_name; ?></b>
            </div>

            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">Sl.No</th>
                        <th class="text-left">Description</th>
                        <?php if($enq_type == 2) { ?>
                            <th style="width: 12%;">Length</th>
                            <th style="width: 12%;">Height</th>
                            <th style="width: 12%;">Color</th>
                        <?php } ?>
                        <th style="width: 12%;">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach($records2 as $r) { ?>
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td><?php echo $r->item_desc; ?></td>
                        <?php if($enq_type == 2) { ?>
                            <td class="text-center"><?php echo $r->manf_length; ?></td>
                            <td class="text-center"><?php echo $r->manf_height; ?></td>
                            <td class="text-center"><?php echo $r->manf_color; ?></td>
                        <?php } ?>
                        <td class="text-center"><b><?php echo $r->quantity; ?></b></td>
                    </tr>
                    <?php $i++; } ?>
                </tbody>
            </table>

            <table class="sign-table">
                <tbody>
                    <tr>
                        <td style="width: 50%;" class="text-left sign-title">Received By</td>
                        <td class="text-center sign-title">
                            <?php if(isset($lhead) && $lhead == 1){
                                echo "Catalyst Technical Services L.L.C";
                            } else { 
                                echo "For Catalyst A/C Units Fix Cont.";
                            } ?>
                        </td>
                    </tr>
                    <tr style="height: 45px;">
                        <td class="text-left" style="vertical-align: bottom; color: #555;"><?php echo $customer_name; ?></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="text-left" style="border-top: 1px dashed #999; width: 40%; padding-top: 5px;">Authorized Signatory</td>
                        <td class="text-center" style="border-top: 1px dashed #999; width: 40%; padding-top: 5px; margin-left: auto; margin-right: auto;">Authorized Signatory</td>
                    </tr>
                </tbody>
            </table>
        </main>

        <footer>
            <img src="<?php echo base_url().'public/logo/Footer.jpg'?>" alt="Footer Image">
        </footer>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Quotation Report</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size:12px;
            margin:20px;
        }

        h3{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid #000;
        }

        th, td{
            padding:6px;
            text-align:left;
        }

        .no-print{
            margin-bottom:15px;
        }

        @media print{
            .no-print{
                display:none;
            }
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>

</head>

<body>

<div class="no-print">
    <button onclick="window.print();">🖨 Print</button>
</div>

<h3>Sales Quotation Report</h3>

<table>
    <tr>
        <th>Sr. No</th>
        <th>Quotation Code</th>
        <th>Quotation Date</th>
        <th>Customer Name</th>
        <th>Grand Total</th>
        <th>Revision</th>
        <th>Created By</th>
    </tr>

    <?php $i = 1; foreach ($records as $row) : ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row->quotation_code; ?></td>
        <td><?php echo date('d-M-Y', strtotime($row->quotation_date)); ?></td>
        <td><?php echo $row->cust_name; ?></td>
        <td style="text-align:right;"><?php echo number_format($row->grand_total,2); ?></td>
        <td><?php echo $row->revision; ?></td>
        <td><?php echo $row->created_name; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
<script>
window.onload = function () {
    setTimeout(function () {
        window.print();
    }, 300);
};
</script>
<!-- <script>
window.onload = function () {
    window.print();
};

window.onafterprint = function () {
    window.close();
};
</script> -->
<div class="card-body">
    <form id="main" method="post" action="<?php echo base_url() . 'index.php/'; ?>Setup/view_all_notification_list" class="form-horizontal" autocomplete="off" name="question" id="question" enctype="multipart/form-data">
        <div class="form-group row">
            <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">FROM <span style="color: red;"> * </span></label>
            <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
                <div class="input-group date datepicker1">
                    <input type="text" class="form-control form-control-sm datepicker1" id="from" name="from" value="<?php echo $from; ?>">
                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
            <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">To <span style="color: red;"> * </span></label>
            <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
                <div class="input-group date datepicker1">
                    <input type="text" class="form-control form-control-sm datepicker1" id="to" name="to" value="<?php echo $to; ?>">
                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>


        <div class="col-sm-3">
            <table width='100%'>
                <tr>
                    <td>
                        <input type="submit" id="view" name="go" value="Go" class="btn btn-sm btn-primary m-b-0" />
    </form>
    </td>
    <td>&nbsp;</td>
    <td>
        <form target="_blank" action="<?php echo base_url() . 'index.php/'; ?>Setup/print_notification_report" id="ques1" method="post" name="ques1">
            <input type="hidden" id="from" name="from" value="<?php echo $from; ?>">
            <input type="hidden" id="to" name="to" value="<?php echo $to; ?>">
            <input tabindex="6" type="submit" id="print" value="Print" class="btn btn-warning btn-sm" />
        </form>
    </td>
    <td>&nbsp;</td>
    <td>
        <form action="<?php echo base_url() . 'index.php/'; ?>Setup/export_notification_report" id="ques1" method="post" name="ques1">
            <input type="hidden" id="from" name="from" value="<?php echo $from; ?>">
            <input type="hidden" id="to" name="to" value="<?php echo $to; ?>">
            <input tabindex="7" type="submit" id="export" value="Export to excel" class="btn btn-warning btn-sm" />
        </form>
    </td>
    </th>
    </table>
</div>
</div>


<div class="dt-responsive table-responsive">
    <table id="datatable" class="table table-striped" data-toggle="data-table">
        <thead>
            <tr>
                <th>Sr.no</th>
                <th>Msg_id</th>
                <th>Ref_id</th>
                <th>Message</th>
                <th>Msg_date</th>
                <th>Read_date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($records)) : ?>
                <?php $i = 1;
                foreach ($records as $row) : ?>
                    <tr>
                        <td><?php echo $i;
                            $i++; ?></td>
                        <td><?php echo $row->msg_id; ?></td>
                        <td><?php echo $row->ref_id; ?></td>
                        <td><?php echo $row->message; ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row->msg_date)); ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row->read_date)); ?></td>

                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

        </tbody>

    </table>
    </table>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
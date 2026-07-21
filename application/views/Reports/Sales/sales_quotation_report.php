<div class="page-body">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header table-card-header">
         
        </div>
        <div class="card-block">
          <form class="form-horizontal" action="<?php echo base_url().'index.php/'; ?>Reports/get_sales_quotation_report" id="question" method="post" name="question" >
            <div class="form-group row">
              <label class="col-xs-6 col-sm-1 col-md-1 col-lg-1 col-form-label">From <span style="color: red;"> * </span></label>
              <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
               
                  <input tabindex="1" type="date" class="form-control date_today" id="from" name="from" value="<?php echo $from; ?>" required autocomplete="off">
                  
                
              </div>

              <label class="col-xs-6 col-sm-1 col-md-1 col-lg-1 col-form-label">To <span style="color: red;"> * </span></label>
              <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
                
                  <input tabindex="2" type="date" class="form-control date_today" id="to" name="to" value="<?php echo $to; ?>" required autocomplete="off">
                  
               
              </div>

              <label class="col-xs-1 col-sm-1 col-md-1 col-lg-2 col-form-label">Customer</label>
              <div class="col-sm-3">
                <select tabindex="3" name="customer_id" id="customer_id" class="form-control select2" tabindex="3">
                  <option value="">Please select</option>
                  <?php foreach($customer_list as $g) {?>
                    <option <?php if($customer_id==$g->customer_id) echo 'selected'; ?> value="<?php echo $g->customer_id ?>"><?php echo $g->cust_name;?> </option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="form-group row">
              <label class="col-xs-1 col-sm-1 col-md-1 col-lg-1 col-form-label">Quote</label>
              <div class="col-sm-3">
                <select tabindex="4" name="quotation_id" id="quotation_id" class="form-control select2">
                  <option value="">Please Select</option>
                  <?php foreach($sale_quotation_records as $row) { ?>
                    <option <?php if($quotation_id==$row->quote_id) echo 'selected'; ?> value="<?php echo $row->quote_id;?>"><?php echo $row->quotation_code.' / '.date('d-m-Y', strtotime($row->quotation_date));?></option>
                  <?php } ?>
                </select>
              </div>

              <label class="col-xs-6 col-sm-1 col-md-1 col-lg-1 col-form-label">Status</label>
              <div class="col-sm-2">
                <select tabindex="5" name="status" id="status" class="form-control select2" tabindex="4">
                  <option value="" >Please Select</option>
                  <option <?php if($status == '1') echo 'selected'; ?> value="1">Approved</option>
                  <option <?php if($status == '0') echo 'selected'; ?> value="0">Not Approved</option>
                </select>

                  </div>

                  <label class="col-xs-6 col-sm-1 col-md-1 col-lg-1 col-form-label">Type</label>
              <div class="col-sm-2">
                <select tabindex="5" name="enq_type" id="enq_type" class="form-control select2" tabindex="4">
                  <option value="" >Please Select</option>
                  <option <?php if($enq_type == '1') echo 'selected'; ?> value="1">Trading</option>
                  <option <?php if($enq_type == '2') echo 'selected'; ?> value="2">Manufacturing</option>
                  <option <?php if($enq_type == '3') echo 'selected'; ?> value="3">Machine Sales</option>

                </select>
              </div>
                  </div>
<div class="form-group row">
              <div class="col-sm-2">
                <table>
                  <tr>
                    <td>
                      <input tabindex="6" type="submit" id="view" name="go" value="Go" class="btn btn-sm btn-primary m-b-0" />
                    </form>
                  </td>
                  <td>&nbsp;</td>
                  <td>
                    <form target="_blank" action="<?php echo base_url().'index.php/'; ?>Reports/print_sales_quotation_report" id="ques1" method="post" name="ques1" >
                      <input type="hidden" name="from" value="<?php echo $from; ?>" />
                      <input type="hidden" name="to" value="<?php echo $to; ?>" />
                      <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>" />
                      <input type="hidden" name="status" value="<?php echo $status; ?>" />
                      <input type="hidden" name="quotation_id" value="<?php echo $quotation_id; ?>" />
                      <input type="submit" id="print" value="Print" class="btn btn-warning btn-sm" tabindex="7"/>
                    </form></td>
                    <td>&nbsp;</td>
                    <td>
                      <form action="<?php echo base_url().'index.php/'; ?>Reports/export_sales_quotation_report" id="ques1" method="post" name="ques1" >
                        <input type="hidden" name="from" value="<?php echo $from; ?>" />
                        <input type="hidden" name="to" value="<?php echo $to; ?>" />
                        <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>" />
                        <input type="hidden" name="status" value="<?php echo $status; ?>" />
                        <input type="hidden" name="quotation_id" value="<?php echo $quotation_id; ?>" />
                        <input type="submit" id="export" value="Export to excel" class="btn btn-warning btn-sm" tabindex="8" />
                      </form>
                    </td>
                  </tr>
                </table>
              </div>
            </div>

            <div class="dt-responsive table-responsive">
              <table id="basic-btn" class="table table-striped table-bordered nowrap">
                <thead>
                  <tr>
                    <th>Sr. No</th>
                    <th>Quotation Code</th>
                    <th>Quotation Date</th>
                    <th>Customer Name</th>
                   
                    <th>Grand Total</th>
                    <th>Revision</th>
                    <th>Created By</th>
                  </tr>
                </thead>

                <tbody>
                  <?php $i=1; foreach($records as $row) :?>
                    <tr>
                      <td><?php echo  $i; $i++;?></td>
                      <td><a target='_blank' href="<?php echo base_url().'index.php/Sales/edit_quotation/'.$row->quote_id.'/'.$row->revision;?>"><?php echo $row->quotation_code; ?></a></td>
                      <td><?php echo date('d-M-Y',strtotime($row->quotation_date)); ?></td>
                      <td>
                        <a target='blank' title="customer details" href="<?php echo base_url().'index.php/Setup/edit_customer/'.$row->customer_id ?>">
                          <b><?php echo $row->cust_name; ?></b>
                        </a>
                      </td>
                      
                      <td><?php echo $row->grand_total; ?></td>
                      <td>
                        <?php  $ev=$row->revision;
                        for($k=1; $k <= $ev; $k++)
                        {?>
                          <u><a href="<?php echo base_url().'index.php/Sales/edit_quotation/'.$row->quote_id.'/'.$k.'/0';?>" title="View Revision" >Revision <?php echo $k; ?></a></u><br>
                        <?php }
                        ?>
                      </td>
                      <td><?php echo $row->created_name; ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>

                <!-- <tfoot>
                  <tr>
                    <th>Sr. No</th>
                    <th>Quotation Code</th>
                    <th>Quotation Date</th>
                    <th>Customer Name</th>
                    
                    <th>Grand Total</th>
                    <th>Revision</th>
                    <th>Created By</th>
                  </tr>
                </tfoot> -->
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

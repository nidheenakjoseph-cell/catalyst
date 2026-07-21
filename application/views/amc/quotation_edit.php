<?php $this->load->helper('stock_helper.php');?>

<div class="card-body">

<?php 
foreach($records1 as $row) { ?> 
    <form onsubmit="return check_selected_age();" id="main" method="post" action="<?php echo base_url().'index.php/'; ?>AMC/update_quotation_data" autocomplete="off" enctype="multipart/form-data">
        <div class="form-group row">
            <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Quotation date</label>
            <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2" role='group'>
                <div class="input-group date ">                           
                        <input type="text" class="form-control form-control-sm " id="qdate" name="qdate" value="<?php echo date('d-m-Y',strtotime($row->quotation_date))?>" required tabindex='1' readonly>
                    </div>
                     </div>

                <label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Quotation Code:</label>
                <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
                  <input type="text" name="qcode" id="qcode" class="form-control form-control-sm bg-soft-gray"  readonly tabindex='2' value="<?php echo $row->quotation_code; ?>">
                  <input type="hidden" name="qid" id="qid"  value="<?php echo $row->quote_id; ?>">
             </div>
                <label class="col-xs-12 col-sm-1 col-md-2 col-lg-2 col-form-label">Revision:<?php echo $row->revision; ?></label>
        </div>
        <div class="form-group row">
                 <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Revision date</label>
                     <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3" role='group'>
                <div class="input-group date datepicker1">                            
                        <input type="text" class="form-control form-control-sm datepicker1" id="rev_date" name="rev_date" value="<?php echo date('d-m-Y',strtotime($row->revision_date))?>" required tabindex='2'>
                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                    </div>
                     </div>
                     <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label">Project Name</label>
            <div class="col-xs-12 col-sm-9 col-md-4 col-lg-4">
              <input type="text" class="form-control form-control-sm" id="project_name" name="project_name" value="<?php echo $row->project_name;?>" required tabindex='2'>
            </div>
        </div>
        <div class="form-group row" >
            <div class="col-md-12">
            <div class="dt-responsive">
            <table class='bg-soft-primary' width='100%' cellspacing="0" colspacing="0" border='1' style="font-size:12px;font-weight:bold;">
            <tr>
                    <th  style="background-color:#cccccc!important;">Enquiry Code</th>
                    <th  style="background-color:#cccccc!important;">Enquiry Date</th>
                    <th  style="background-color:#cccccc!important;">Customer</th>
                </tr>
                <tr>
                    <th><input type="text" id='enquiry_code' name='enquiry_code' value='<?php echo $row->amc_enq_code;?>'></th>
                    <th><input type="text" id='enq_date' class="form-control" value="<?php echo $row->enq_date;?>" readonly="TRUE"></th>                    
                    <th >
                        <input type="text" id='cust_name' name='cust_name' value="<?php echo $row->cust_name;?>" >
                        <input type="hidden" id='customer_id' name='customer_id' value="<?php echo $row->customer_id;?>" > 
                    </th>
                </tr>
            </table>
            </div>
        </div>
        </div>
        
        <div class="form-group row" >
        <table id="tab_logic">
        <thead>
        <tr>
            <th width='30%'>Description</th>    
            <th width='20%'>Brand</th>     
            <th width='10%'>Capacity</th>     
            <th width='10%'>Qty</th>  
            <th width='10%'>Rate</th>  
            <th width='20%'>Total</th>           
            <th></th>
        </tr>
        </thead>
            <tbody id="mytbbody">
        <?php $i=0;
        foreach($records2 as $r) { ?>
        <tr id="addr<?php echo $i;?>" >
            <td width='30%'>
                <input type="text" name ="product_id[]" id = "product_id<?php echo $i;?>" class="form-control form-control-sm" value ="<?php echo $r->product_id; ?>"/>
            </td>   
            <td>
                <input type="text" name ="brand[]" id = "brand<?php echo $i;?>" class="form-control form-control-sm" value ="<?php echo $r->brand; ?>"/>
            </td>
            <td width='10%'>    
                <input type="text" name ="capacity[]" id = "capacity<?php echo $i;?>" class="form-control form-control-sm" value ="<?php echo $r->capacity; ?>"/>
            </td>
            <td>
                <input type="number" name="qty[]" id="qty<?php echo $i;?>" data-index="<?php echo $i;?>" class="form-control form-control-sm qty" value="<?php echo $r->quantity;?>">
            </td>
            <td width='10%'>
                <input type="number" step='0.01' name="price[]" id="price<?php echo $i;?>" data-index="<?php echo $i;?>" class="form-control form-control-sm price" required value="<?php echo $r->price; ?>">
            </td>
            <td width='20%'>
                <input type="text" name="total[]" id="total<?php echo $i;?>" value="<?php echo $r->total;?>" class="form-control bg-soft-gray form-control-sm subItemAmt" readonly required>
                <input type="hidden"  name="trans_id[]" value="<?php echo $r->trans_id;?>" >
                <input type="hidden"  name="append_id[]" value="<?php echo $i;?>" >
        </td>
        <td>
                <a id='delete_row' title="Delete" onclick='remove_row("<?php echo $i;?>")' class="btn btn-xs bg-orange remove1"><span class="fa fa-trash"></span></a>
            </td>
        </tr>
        
        <?php  $i++; } ?> 
        <tr id='addr<?php echo $i; ?>'></tr>
        </tbody>
    </table>
    </div>
    
    <div class="form-group row">
            <label class="col-xs-12 col-sm-3 col-md-1 col-lg-1 col-form-label">SubTot</label>
            <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
                 <input type="text" id='sub_total' name='sub_total' readonly class="form-control form-control-sm bg-soft-gray" value="<?php echo $row->sub_total;?>" >
            </div>
            <label class="col-xs-12 col-sm-1 col-md-1 col-lg-1 col-form-label">Dis.%:</label>
                <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
                  <input type="number" name="discount" id="discount" class="form-control form-control-sm"  onkeyup="calculate_grand_total()"  value="<?php echo $row->discount_percent;?>">
              </div>
                <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
                  <input type="number" step="0.01" name="discount_amt" id="discount_amt" class="form-control form-control-sm"  onkeyup="calculate_grand_total()" value="<?php echo $row->discount;?>" tabindex=8>
             </div>
                 
            <label class="col-xs-12 col-sm-2 col-md-2  col-lg-2 col-form-label">Total before VAT</label>
            <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
               <input type="text" id='total_before_vat' name='total_before_vat' readonly class="form-control form-control-sm bg-soft-gray" value="<?php echo ($row->sub_total - $row->discount);?>" >
              </div>
        </div>
        <hr class='bg-primary'></hr>
        <div class="form-group row">
            <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">VAT <span id='vatperid'><?php echo $row->vat_percent?></span> 
        <input type='checkbox' id='vatbox' value='1' <?php if($row->vat_percent>0) echo 'checked'; ?>  onclick='check_vat_option()' /></label>
            <div class="col-xs-12 col-sm-9 col-md-2 col-lg-2">
              <input type="text" id='vat_amt' name='vat_amt' class="form-control form-control-sm bg-soft-gray" readonly value="<?php echo $row->vat_amt;?>">
                  <input type="hidden" id='vat_percent' name='vat_percent'  value="<?php echo $row->vat_percent;?>" >
                  <input type="hidden" id='vat_percent1' name='vat_percent1' value="<?php echo isset($vat_percent) ? $vat_percent : 0;?>" >
              </div>
              
        
            <label class="col-xs-12 col-sm-2 col-md-2 col-lg-2 col-form-label"> Currency Rate <span style="color: red;"> * </span></label>
            <div class="col-xs-12 col-sm-2 col-md-2 col-lg-1">
                <select tabindex="13" class="form-select form-control-sm select2" id="currency_id" name="currency_id" onchange="get_currency_conversion()" style='width:175px'>
                
                <?php foreach($currency_list as $s) {?>
                  <option <?php if($s->id==$row->currency_id) echo 'selected'; ?> value="<?php echo $s->id.'@'.$s->rate.'@'.$s->currabrev; ?>"><?php echo $s->country.' '.$s->currabrev;?></option>
                <?php } ?>
              </select>
                <input type="hidden" id='cid' name='cid' value="<?php echo $row->currency_id;?>">
                <input type="hidden" id='crate' name='crate' class="form-control form-control-sm bg-soft-gray" readonly value="<?php echo $row->currency_rate;?>">
              </div>
            <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Grand Total <span id='currabrev'></span><span style="color: red;"> * </span></label>
            <div class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
              <input type="text" id='grand_total' name='grand_total' readonly class="form-control form-control-sm bg-soft-gray"  value="<?php echo $row->grand_total;?>" required>
              </div>
        </div>

        <div class="form-group row">
    
            <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Service Scheme Plan:</label>
                <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
                <select tabindex="1" class="form-select form-control-sm select2" id="service_scheme" name="service_scheme" >
                <option value="">Select</option>
                <?php foreach($service_scheme_records as $s) {?>
                  <option  <?php if($s->scheme_name==$row->service_scheme) echo 'selected'; ?> value="<?php echo $s->scheme_name?>"><?php echo $s->scheme_name;?></option>
                <?php } ?>
                  </select>
                
               </div>
           
        </div>
        <hr>
        <div class="form-group row">
        <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Select Scope of Work:</label>
        <div class="col-xs-12 col-sm-9 col-md-8 col-lg-8">
        <select tabindex="1" class="form-select form-control-sm select2" id="scope_work" name="scope_work" >
        <option value="">Select</option>
        <?php foreach($scope_records as $s) {?>
            <option <?php if($s->category==$row->scope_work) echo 'selected'; ?> value="<?php echo $s->category?>"><?php echo $s->category;?></option>
        <?php } ?>
            </select>
        
        </div>

           
        </div>
        
        <hr>
        <div class="form-group row">
                <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Validity:</label>
                <div class="col-xs-12 col-sm-9 col-md-8 col-lg-3">
                   <input type="text" name="validity" id="validity" class="form-control form-control-sm"    value='<?php echo $row->validity;?>' >
               </div>
        
           <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Payment Term:</label>
            <div class="col-xs-12 col-sm-9 col-md-8 col-lg-3">
            <select name="term1" class="form-select form-control-sm select2">
                <?php foreach($payment_terms as $s) {?>
                  <option <?php if($s->payment_term==$row->payment_term) echo 'selected'; ?> value="<?php echo htmlspecialchars($s->payment_term, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($s->payment_term, ENT_QUOTES, 'UTF-8'); ?></option>
                <?php } ?>
            </select>
             </div>
        </div>
        <div class="form-group row">
        <label class="col-xs-12 col-sm-3 col-md-2 col-lg-2 col-form-label">Select Company</label>
                <div class="col-xs-12 col-sm-9 col-md-2 col-lg-3">
                  <select tabindex="2" class="form-select form-control-sm select2" id="cmp_id" name="cmp_id">
                        
                        <option value="<?php echo $row->comp_id; ?>"><?php if($row->comp_id =="1"){echo "Catalyst A/C Units Fix. Cont.";}elseif($row->comp_id =="2"){echo "⁠Catalyst Technical Services LLC";}else{echo "Select";} ?></option>
                    
                        <option value="1">Catalyst A/C Units Fix. Cont.</option>
                        <option value="2">⁠Catalyst Technical Services LLC</option>
                  </select>
               </div>
        </div>
    
        
        <h6>Contact Person Details</h6>
        <div class="form-group row">
            <label class="col-sm-1 control-label">CP Name:</label>
            <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
            <input id="cp_name" name="cp_name" tabindex="28" type="text" class="form-control col-sm-2 form-control-sm" value="<?php echo $row->cp_name;?>"/>
            </div>
            <label class="col-sm-1 control-label">Mobile:</label>
             <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
            <input  id="cp_mobile" name="cp_mobile" tabindex="29" type="text" class="form-control col-sm-2 form-control-sm" value="<?php echo $row->cp_mobile;?>"/>
            </div>
            <label class="col-sm-1 control-label">CP Email:</label>
             <div class="col-xs-12 col-sm-9 col-md-3 col-lg-3">
            <input id="cp_email" name="cp_email" tabindex="30" type="email" class="form-control col-sm-2 form-control-sm" value="<?php echo $row->cp_email;?>"/>
            </div>
        </div>  
        
           <?php if($row->status==1) echo "<b>This Quotation is cancelled, cant Edit now.</b>"; else {?>
        <div class="form-group row">
        <label class="col-sm-1"></label>
        <input type="hidden"  name="enq_id" id="enq_id" value="<?php echo $row->enq_master_id;?>" >
        <input type="hidden"  name="quote_id" value="<?php echo $row->quote_id;?>" >
        <input type="hidden"  name="revision" value="<?php echo $row->revision;?>" >
        <?php if($edit_flag==1){?>
        <div class="col-sm-8">
        <button type="submit"  tabindex="31"  id="add" class="btn btn-primary m-b-0">Update Quotation</button>
            <button type="reset"  id='reset' class="btn btn-primary m-b-0">Reset</button>
            <button class="btn btn-primary m-b-0" onclick="goBack()">Back</button>
        </div>
        <?php } ?>
        </div>
        <?php } ?>
        </form>

<?php } ?>
        </div>
    </div>
</div>


<script>
$(document).ready(function(){
    // Set starting counter cleanly based on existing PHP rows
  

    $("#delete_row").click(function(){
         if(i>1){
             $("#addr"+(i-1)).html('');
             i--;
         }
    });
     
   

    // FIXED: Upgraded dynamic listener logic using explicit data attributes
    // Paste this inside your $(document).ready(function(){ ... }) block:
$(document).on('keyup change', '.qty, .price', function () {

    var row = $(this).closest('tr');

    var qty = parseFloat(row.find('.qty').val()) || 0;
    var price = parseFloat(row.find('.price').val()) || 0;

    row.find('.subItemAmt').val((qty * price).toFixed(2));

    calculate_grand_total();
});
});   

function remove_row(append_id)
{         
    $('#addr'+append_id).attr("id","addr"+append_id+"x");
    $('#addr'+append_id+"x").remove();
    calculate_grand_total();
}
function remove_product_div(append_id)
{         
    $('#product_div'+append_id).remove();
    calculate_grand_total();
}
function remove_subrow(div_id,append_id)
{        
    var x= div_id+'_ptr'+append_id;
    $('#'+x).remove();
    calculate_grand_total();
}
function add_nxt_row(div_id, append_id)
{
    const myArray = div_id.split("d");
    var one= myArray[0];
    var two= myArray[1];
    var pcode = parseFloat($('#row_id_'+div_id).val());
    var k = parseFloat(pcode);
    var m = parseFloat(k+1);
    var tmp =div_id+'_ptr'+k;
    var tmp2 ='mybody_'+div_id;
    var tmp3 =div_id+'_ptr'+m;
  
     $('#'+tmp).html("<td><textarea name='sub_details"+two+"[]' id='sub_details"+div_id+k+"' class='form-control form-control-sm' ></textarea><input type='hidden' name='qty"+two+"[]' id='qty"+div_id+k+"' tabindex='10' class='form-control form-control-sm' value='1'></td><td  align='center'><a title='Delete' onclick=remove_subrow('"+div_id+"','"+k+"') class='btn btn-xs bg-orange remove1'><span class='fa fa-trash'></span></a></td>");
      $('#'+tmp).after("<tr id='"+tmp3+"'></tr>");
      $('#row_id_'+div_id).val(m);
}

function get_enquiry_items_list()
{
    var enq_id=$("#enq_id").val();
    var rev_version=1;  
    $.ajax({
        type: "POST",
        url:"<?php echo base_url()?>index.php/Ajax/get_enquiry_items_for_quote",
        data: {enq_id:enq_id, rev_version:1} ,
        success: function(msg){         
            document.getElementById('item_list_id').innerHTML=msg;
        }
    });
}

function calculate_total(append_id)
{
    var priceElement = document.getElementById("price"+append_id);
    var qtyElement = document.getElementById("qty"+append_id);
    
    var price = (priceElement) ? parseFloat(priceElement.value) || 0 : 0;
    var quantity = (qtyElement) ? parseFloat(qtyElement.value) || 0 : 0;
    
    var total = price * quantity; 
    
    if(document.getElementById("total"+append_id)) {
        document.getElementById("total"+append_id).value = parseFloat(total).toFixed(2);
    }
    calculate_grand_total();
}

function calculate_grand_total()
{
    var i_value = 0; 
    var i_total = 0;
    
    // Sum up all sub-items safely
    $('.subItemAmt').each(function() {
        i_value = $(this).val();
        if(i_value == '' || isNaN(i_value))
             i_value = 0;
        else
            i_total += parseFloat(i_value);
    });

    // Safe Check: sub_total
    var subTotalEl = document.getElementById("sub_total");
    if(subTotalEl) { subTotalEl.value = parseFloat(i_total).toFixed(2); }

    // Safe Check: discount calculations
    var discount = 0;
    
    
    var discountPer = parseFloat($("#discount").val()) || 0;
	var discountAmt = parseFloat($("#discount_amt").val()) || 0;

	if(discountPer > 0){
		discount = i_total * discountPer / 100;
		$("#discount_amt").val(discount.toFixed(2));
	}else{
		discount = discountAmt;
	}
     
    var total_before_vat = i_total - discount;
    
    // Safe Check: total_before_vat
    var totalBeforeVatEl = document.getElementById("total_before_vat");
    if(totalBeforeVatEl) { totalBeforeVatEl.value = parseFloat(total_before_vat).toFixed(2); }

    // Safe Check: VAT percent & calculations
    var vatPercentEl = document.getElementById("vat_percent");
    var vatAmtEl = document.getElementById("vat_amt");
    var vat_percent = vatPercentEl ? parseFloat(vatPercentEl.value) || 0 : 0;
    var calVatAmt = parseFloat(total_before_vat * (vat_percent / 100)) || 0;
    
    if(vatAmtEl) { vatAmtEl.value = parseFloat(calVatAmt).toFixed(2); }
    
    // Safe Check: Grand Total
    var grand_total = parseFloat(calVatAmt + total_before_vat);
    var grandTotalEl = document.getElementById("grand_total");
    if(grandTotalEl) { grandTotalEl.value = parseFloat(grand_total).toFixed(2); }
}

function check_vat_option()
{
    var checkBox = document.getElementById("vatbox");   
    var vat_percent=document.getElementById("vat_percent1").value;
    if (checkBox.checked == true){
        $("#vat_percent").val(vat_percent); 
        document.getElementById('vatperid').innerHTML=vat_percent+' %';
        calculate_grand_total();
    } else {
        $("#vat_percent").val(0);
        document.getElementById('vatperid').innerHTML=0.00+' %';
        document.getElementById("vat_amt").value=0.00;  
        calculate_grand_total();
    }
}

function calculate_discount(event,append_id){
    var total=0;
    var new_tot=0;
    if(event.target.id == "dis_per"+append_id){
        var dis_per = event.target.value;
        if( !isNaN(dis_per) && dis_per > 0 ){
            document.getElementById("dis_val"+append_id).value = 0;
            var price = parseFloat(document.getElementById("price"+append_id).value) || 0;
            var quantity = parseFloat(document.getElementById("qty"+append_id).value) || 0;
            var total = price*quantity;
            new_tot = total - ((dis_per/100)*total);
            document.getElementById("dis_val"+append_id).value = ((dis_per/100)*total).toFixed(2);
            document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
        } else {
            calculate_total(append_id);
        }
    }
    else if(event.target.id == "dis_val"+append_id){
        var dis_val = event.target.value;
        if(!isNaN(dis_val) && dis_val != 0){
            document.getElementById("dis_per"+append_id).value = '';
            var price = parseFloat(document.getElementById("price"+append_id).value) || 0;
            var quantity = parseFloat(document.getElementById("qty"+append_id).value) || 0;
            var total = price*quantity;
            new_tot = total - dis_val;
            document.getElementById("total"+append_id).value=parseFloat(new_tot).toFixed(2);
        } else {
            calculate_total(append_id);
        }
    }
    calculate_grand_total();
}
</script>
<div class="card-body">
          
           
    <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Setup/update_agreement_data" autocomplete="off">
    <?php  foreach($records as $row) :?>
        <div class="form-group row">
        <label class="col-sm-2 col-form-label">Agreement Name <span style="color: red;"> * </span></label>
            <div class="col-sm-4">
                <input type="text" class="form-control" name="agr_name" id="agr_name" value="<?php echo $row->category; ?>" required>
            </div>
        </div>

        <div class="form-group row">
        <label class="col-sm-2 col-form-label">Agreement Details <span style="color: red;"> * </span></label>
            <div class="col-sm-4">
                <textarea class="form-control" id="agr_details" name="agr_details"  placeholder="Enter each condition in double quotes, separated by Comma" required></textarea>
            </div>
        </div>
        <?php endforeach; ?>
        <div class="form-group row">
        <label class="col-sm-2"></label>
            <div class="col-sm-4">
            <button type="submit" id="add" class="btn btn-primary m-b-0">Save</button>
            <button type="reset" class="btn btn-primary m-l-50">Reset</button>
            </div>
        </div>
    </form>

					

        </div>
    </div>
</div>
</div>
</div>
</div>
         

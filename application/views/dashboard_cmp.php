   
         <!-- Nav Header Component Start -->
          <div class="iq-navbar-header" style="height:90px;">
              <div class="container-fluid iq-container">
                  <div class="row">
                      <div class="col-md-12" style="text-align:center">
                          <h3 style="color:blue">Complaints Register</h3> 
                        
                      </div>
                  </div>
              </div>
              <div class="iq-header-img">
                 
              </div>
          </div>          <!-- Nav Header Component End -->
        <!--Nav End-->
      </div>
      <div class="container-fluid ">
<div class="row">
   
  
       
  <div class="col-md-12 col-lg-12">
           
            <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
               
               <div class="p-0 card-body">
               
                  <div class="mt-4 table-responsive">
                  <div class="row mb-3">
                  <div class="col-md-2" style="margin-left:2%">
                     
                     <input type="date" id="filter-date" class="form-control form-control-sm">
                  </div>
               </div>
                     <table id="basic-table" class="table mb-0 table-striped" role="grid" style="font-size:12px;">
                        <thead>
                           <tr>
                              <th>Sr.No</th>
                              <th>Code</th>
                              <th>Date</th>
                              <th>Building</th>
                              <th>Flat</th>
                              <th>Location</th>
                              <th>Staff</th>
                              <th>Time</th>
                              <th>Attended on</th>
                              <th>Work</th>
                              <th>Parts</th>
                              <th>Status</th>
                           </tr>
                        </thead>
                        <tbody id="complaint-table-body">
                        <?php $i=1;foreach($cmp_list as $r):?>
                           <tr>
                              <td><?php echo $i;?></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_code; ?></a></td>
                               <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_date; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->project_name; ?></a> </td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->flat_no; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->location; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->user_name; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_eqp_type; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                             
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_status; ?></a></td>
                           </tr>
                           <?php $i++; endforeach; ?> 
                        </tbody>
                     </table>
                  </div>
               </div>
               <div class="grid-cols-6 d-grid gap-card">
                     <a class="p-2 btn btn-primary text-uppercase" href="<?php echo base_url().'index.php/'; ?>AMC/add_complaint">NEW COMPLAINT</a>
                     
                  </div>
            </div>
         </div>
      
       
      </div>
   </div>
   
</div>
      </div>
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
      <script>
         $('#filter-date').on('change', function () {
            let selectedDate = $(this).val();

            $.ajax({
               url: "<?php echo base_url('index.php/AMC/filter_by_date'); ?>",
               method: "POST",
               data: { date: selectedDate },
               success: function (data) {
                     $('#complaint-table-body').html(data);
               }
            });
         });
      </script>
   

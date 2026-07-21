   
         <!-- Nav Header Component Start -->
          <div class="iq-navbar-header" style="height:80px;">
              <div class="container-fluid iq-container">
                  <div class="row">
                      <div class="col-md-12">
                          <div class="flex-wrap d-flex justify-content-between align-items-center">
                             <!-- <div>
                                  <h6>Hello Devs!</h6>
                                  <p>We are on a mission to help developers like you build successful projects for FREE.</p>
                              </div>-->
                              <!--<div>
                                  <a href="" class="btn btn-link btn-soft-light">
                                      <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11.8251 15.2171H12.1748C14.0987 15.2171 15.731 13.985 16.3054 12.2764C16.3887 12.0276 16.1979 11.7713 15.9334 11.7713H14.8562C14.5133 11.7713 14.2362 11.4977 14.2362 11.16C14.2362 10.8213 14.5133 10.5467 14.8562 10.5467H15.9005C16.2463 10.5467 16.5263 10.2703 16.5263 9.92875C16.5263 9.58722 16.2463 9.31075 15.9005 9.31075H14.8562C14.5133 9.31075 14.2362 9.03619 14.2362 8.69849C14.2362 8.35984 14.5133 8.08528 14.8562 8.08528H15.9005C16.2463 8.08528 16.5263 7.8088 16.5263 7.46728C16.5263 7.12575 16.2463 6.84928 15.9005 6.84928H14.8562C14.5133 6.84928 14.2362 6.57472 14.2362 6.23606C14.2362 5.89837 14.5133 5.62381 14.8562 5.62381H15.9886C16.2483 5.62381 16.4343 5.3789 16.3645 5.13113C15.8501 3.32401 14.1694 2 12.1748 2H11.8251C9.42172 2 7.47363 3.92287 7.47363 6.29729V10.9198C7.47363 13.2933 9.42172 15.2171 11.8251 15.2171Z" fill="currentColor"></path>
                                          <path opacity="0.4" d="M19.5313 9.82568C18.9966 9.82568 18.5626 10.2533 18.5626 10.7823C18.5626 14.3554 15.6186 17.2627 12.0005 17.2627C8.38136 17.2627 5.43743 14.3554 5.43743 10.7823C5.43743 10.2533 5.00345 9.82568 4.46872 9.82568C3.93398 9.82568 3.5 10.2533 3.5 10.7823C3.5 15.0873 6.79945 18.6413 11.0318 19.1186V21.0434C11.0318 21.5715 11.4648 22.0001 12.0005 22.0001C12.5352 22.0001 12.9692 21.5715 12.9692 21.0434V19.1186C17.2006 18.6413 20.5 15.0873 20.5 10.7823C20.5 10.2533 20.066 9.82568 19.5313 9.82568Z" fill="currentColor"></path>
                                      </svg>
                                      Announcements
                                  </a>
                              </div>-->
                          </div>
                      </div>
                  </div>
              </div>
              <div class="iq-header-img">
                  <img src="<?php echo base_url()?>public/assets/images/dashboard/top-header.png" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
              </div>
          </div>          <!-- Nav Header Component End -->
        <!--Nav End-->
      </div>
      <div class="conatiner-fluid content-inner mt-n5 py-0">
<div class="row">
   <div class="col-md-12 col-lg-12">
      <div class="row row-cols-1">
         <div class="overflow-hidden d-slider1 ">
            <ul  class="p-0 m-0 mb-2 swiper-wrapper list-inline">
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="700">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-01" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="90" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <a href="<?php echo base_url().'index.php/Users/view_custome_list/'?>">
                              <p  class="mb-2">Total Customers</p>
                              <h4 class="counter"><?php echo $cust_num['cust_num']; ?></h4>
                           </a>
                        </div>
                     </div>
                  </div>
               </li>
                <?php if($dept_id == 3) { ?>
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="800">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-02" class="text-center circle-progress-01 circle-progress circle-progress-info" data-min-value="0" data-max-value="100" data-value="80" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24" viewBox="0 0 24 24">
                              <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">Active AMC</p>
                           <h4 class="counter"><?php echo $amc_num['amc_count'];?></h4>
                        </div>
                     </div>
                  </div>
               </li>
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="900">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-03" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="70" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24" viewBox="0 0 24 24">
                              <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">Complaints Received</p>
                           <h4 class="counter"><?php echo $cmp_num['cmp_count'];?></h4>
                        </div>
                     </div>
                  </div>
               </li>
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1000">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-04" class="text-center circle-progress-01 circle-progress circle-progress-info" data-min-value="0" data-max-value="100" data-value="60" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24px"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">Complaints Closed</p>
                           <h4 class="counter"><?php echo $cmp_close_num['cmp_close_count'];?></h4>
                        </div>
                     </div>
                  </div>
               </li>
              <?php } ?>
           
            </ul>
            <div class="swiper-button swiper-button-next"></div>
            <div class="swiper-button swiper-button-prev"></div>
         </div>
      </div>
   </div>
   <div class="col-md-12 col-lg-8">
      <div class="row">
         <!-- <div class="col-md-12">
            <div class="card" data-aos="fade-up" data-aos-delay="800">
               <div class="flex-wrap card-header d-flex justify-content-between align-items-center">
                  <div class="header-title">
                     <h4 class="card-title">$855.8K</h4>
                     <p class="mb-0">Gross Sales</p>          
                  </div>
                  <div class="d-flex align-items-center align-self-center">
                     <div class="d-flex align-items-center text-primary">
                        <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                           <g>
                              <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                           </g>
                        </svg>
                        <div class="ms-2">
                           <span class="text-gray">Sales</span>
                        </div>
                     </div>
                     <div class="d-flex align-items-center ms-3 text-info">
                        <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                           <g>
                              <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                           </g>
                        </svg>
                        <div class="ms-2">
                           <span class="text-gray">Cost</span>
                        </div>
                     </div>
                  </div>
                  <div class="dropdown">
                     <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton22" data-bs-toggle="dropdown" aria-expanded="false">
                     This Week
                     </a>
                     <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton22">
                        <li><a class="dropdown-item" href="#">This Week</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                     </ul>
                  </div>
               </div>
               <div class="card-body">
                  <div id="d-main" class="d-main"></div>
               </div>
            </div>
         </div>
       -->
       <?php if($dept_id == 1) { ?>
  <div class="col-md-12 col-lg-12">
  <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
     <div class="flex-wrap card-header d-flex justify-content-between">
        <div class="header-title">
           <h5 class="mb-2 card-title">Approved Quotations</h5>
                  
        </div>
     </div>
     <div class="p-0 card-body">
        <div class="mt-4 table-responsive">
           <table id="basic-table" class="table mb-0 table-striped" role="grid" style="font-size:12px;">
              <thead>
                 <tr>
                    <th>Quotation Code</th>
                    <th>Quotation Date</th>
                    <th>Customer</th>
                    <th>Amount</th>
                 </tr>
              </thead>
              <tbody>
              <?php foreach($quot_records as $r):?>
                 <tr>
                    <td><?php echo $r->quotation_code; ?></td>
                    <td><?php echo $r->quotation_date; ?> </td>
                    <td><?php echo $r->cust_name; ?></td>
                    <td><?php echo $r->grand_total; ?></td>
                 </tr>
                 <?php endforeach; ?> 
              </tbody>
           </table>
        </div>
     </div>
  </div>
</div>
 <?php      }elseif($dept_id==3){ ?>
  <div class="col-md-12 col-lg-12">
            <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
               <div class="flex-wrap card-header d-flex justify-content-between">
                  <div class="header-title">
                     <h5 class="mb-2 card-title">AMC Expires in next 100 days</h5>
                            
                  </div>
               </div>
               <div class="p-0 card-body">
                  <div class="mt-4 table-responsive">
                     <table id="basic-table" class="table mb-0 table-striped" role="grid" style="font-size:12px;">
                        <thead>
                           <tr>
                              <th>PROJECT</th>
                              <th>AMC START</th>
                              <th>AMC END</th>
                              <th>AMOUNT</th>
                           </tr>
                        </thead>
                        <tbody>
                        <?php foreach($amc_list as $r):?>
                           <tr>
                              <td><?php echo $r->project_name; ?></td>
                              <td><?php echo $r->amc_start_date; ?> </td>
                              <td><?php echo $r->amc_end_date; ?></td>
                              <td><?php echo $r->grand_total; ?></td>
                           </tr>
                           <?php endforeach; ?> 
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
            <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
               <div class="flex-wrap card-header d-flex justify-content-between">
                  <div class="header-title">
                     <h5 class="mb-2 card-title">Open Complaints</h5>
                            
                  </div>
               </div>
               <div class="p-0 card-body">
                  <div class="mt-4 table-responsive">
                     <table id="basic-table" class="table mb-0 table-striped" role="grid" style="font-size:12px;">
                        <thead>
                           <tr>
                              <th>Sr.No</th>
                              <th>Code</th>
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
                        <tbody>
                        <?php $i=1;foreach($cmp_list as $r):?>
                           <tr>
                              <td><?php echo $i;?></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_code; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->project_name; ?></a> </td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->flat_no; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->location; ?></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
                             
                              <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_status; ?></a></td>
                           </tr>
                           <?php $i++; endforeach; ?> 
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      <?php  } ?>
       
      </div>
   </div>
   <div class="col-md-12 col-lg-4">
      <div class="row">
         <div class="col-md-12 col-lg-12">
            <div class="card credit-card-widget" data-aos="fade-up" data-aos-delay="900">
               <div class="pb-4 border-0 card-header">
                  <div class="p-4 border border-white rounded primary-gradient-card">
                     <div class="d-flex justify-content-between align-items-center">
                       
                        <div class="master-card-content">
                          
                              Total enquiries: <?php echo ($dept_id == 1) ? $sales_enq_count : $amc_enq_count; ?><br/>
                              Total Quotation: <?php echo ($dept_id == 1) ? $sales_quote_count : $amc_quote_count; ?>
                          
                        </div>
                     </div>
                     
                    
                  </div>
               </div>
               <div class="card-body">
                 <?php if($dept_id == 3) { ?>
                  <div class="grid-cols-2 d-grid gap-card">
                     <a class="p-2 btn btn-primary text-uppercase" href="<?php echo base_url().'index.php/'; ?>AMC/add_complaint">NEW COMPLAINT</a>
                     <a class="p-2 btn btn-info text-uppercase" href="<?php echo base_url().'index.php/'; ?>AMC/add_enquiry">NEW AMC ENQUIRY</a>
                     
                  </div>
                <?php }else {?>
                   <div class="grid-cols-2 d-grid gap-card">
                     <a class="p-2 btn btn-primary text-uppercase" href="<?php echo base_url().'index.php/'; ?>Sales/add_enquiry">NEW ENQUIRY</a>
                     
                  </div>
                  <?php } ?>
               </div>
            </div>
           
         </div>
       
      </div>
   </div> 
</div>
      </div>
  
   

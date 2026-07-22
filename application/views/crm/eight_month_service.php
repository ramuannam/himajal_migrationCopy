
            <!--/ Page Header End -->  
            <!--================================-->
            <!-- Page Inner Start -->
            <!--================================-->
            <div class="page-inner">
               <!--================================-->
               <!-- Main Wrapper Start -->
               <!--================================-->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">All Customer Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Customer Details</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 All Customer Details
                              </h4>
                           </div>
                <div class="card-body">
                  <h4 class="card-title"></h4>


                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>ID</th>
                          <th>Name</th>
                          <th>Phone No.</th>
                          <th>Product Barcode</th>
                          <th>Product Name</th>
                          <th>Purchase Date</th>
                          <th>State</th>
                          <th>City</th>
                          <th>Town</th>
                          <th>Address</th>
                          <th>Distributor</th>
                          <!-- <th>Action</th> -->
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($data as $data ) { ?>
                        <tr>
                          <?php 
                            date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                            $now = date('Y-m-d');
                            if ($data->cus_pro_purchase) {
                               $fourstart = date("Y-m-d ", strtotime('+240 days', strtotime($data->cus_pro_purchase)));
                                $fourend = date("Y-m-d ", strtotime('+246 days', strtotime($data->cus_pro_purchase)));
                            } else {
                               $fourstart = date('01-01-1970');
                                $fourend = date('01-01-1970');
                            }
                          ?>
                          <!-- <?= $fourstart ?> -->
                          <?php if ($now > $fourstart && $now < $fourend): ?>
                          <td><?= $data->cus_id ?> </td>
                          <td><?= $data->cus_name ?> </td>
                          <td><?= $data->cus_phone ?></td>
                          <td><?= $data->cus_pro_barcode ?></td>
                          <td><?= $data->cus_pro_name ?></td>
                          <td><?= $data->cus_pro_purchase ?></td>
                          <td><?= $data->state_name ?></td>
                          <td><?= $data->city_name ?></td>
                          <td><?= $data->town_name ?></td>
                          <td><?= $data->cus_address ?></td>
                          <td><?= $data->deal_company ?></td>
                          <!-- <td>
                              <div class="btn-group dropdown">
                                <button type="button" class="btn btn-success dropdown-toggle btn-xs" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Manage
                                </button>
                                <?php if ($this->session->userdata('emp_role') == 7): ?>
                                  <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?= base_url('crm/edit_customer/'.$data->cus_id)?>">
                                      <i class="fa fa-history fa-fw"></i>Edit Details </a>
                                    <a class="dropdown-item" href="<?= base_url('crm/add_complaint/'.$data->cus_id)?>">
                                      <i class="fa fa-reply fa-fw"></i>Add Complaint</a>
                                  </div>
                                <?php else: ?>
                                  
                                <?php endif ?>
                                
                              </div>
                          </td> -->
                          <?php else: ?>
                            
                          <?php endif ?>
                        </tr>
                        <?php } ?>

                        <tr>
                          <td colspan="12"></td>
                        </tr>
                        <?php foreach ($dataamc as $data ) { ?>
                        <tr>
                          <?php 
                          date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                          $now = date('Y-m-d');

                          if ($data->amc_startdate) {
                             $fourstart = date("Y-m-d ", strtotime('+240 days', strtotime($data->amc_startdate)));
                             $fourend = date("Y-m-d ", strtotime('+246 days', strtotime($data->amc_startdate)));
                          } else {
                             $fourstart = date('01-01-1970');
                             $fourend = date('01-01-1970');
                          }
                          ?>
                          <?php if ($now > $fourstart && $now < $fourend): ?>
                          <td><?= $data->cus_id ?> </td>
                          <td><?= $data->cus_name ?> </td>
                          <td><?= $data->cus_phone ?></td>
                          <td><?= $data->cus_pro_barcode ?></td>
                          <td><?= $data->cus_pro_name ?></td>
                          <td><?= $data->cus_pro_purchase ?></td>
                          <td><?= $data->state_name ?></td>
                          <td><?= $data->city_name ?></td>
                          <td><?= $data->town_name ?></td>
                          <td><?= $data->cus_address ?></td>
                          <td><?= $data->deal_company ?></td>
                          <!-- <td>
                              <div class="btn-group dropdown">
                                <button type="button" class="btn btn-success dropdown-toggle btn-xs" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Manage
                                </button>
                                <?php if ($this->session->userdata('emp_role') == 7): ?>
                                  <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?= base_url('crm/edit_customer/'.$data->cus_id)?>">
                                      <i class="fa fa-history fa-fw"></i>Edit Details </a>
                                    <a class="dropdown-item" href="<?= base_url('crm/add_complaint/'.$data->cus_id)?>">
                                      <i class="fa fa-reply fa-fw"></i>Add Complaint</a>
                                  </div>
                                <?php else: ?>
                                  
                                <?php endif ?>
                                
                              </div>
                          </td> -->
                          <?php else: ?>
                            
                          <?php endif ?>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
                        </div>
                     </div>
                     <!--/ Basic Table End -->
                               
                  </div>
               </div>
               <!--/ Main Wrapper End -->
            </div>
            <!--/ Page Inner End -->
            <!--================================-->
            <!-- Page Footer Start -->	
            <!--================================-->
            <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2023 | All rights reserved.</p>
                  </div>
               </div>
            </footer>
            <!--/ Page Footer End -->		
         </div>
         <!--/ Page Content End -->
      </div>
      <!--/ Page Container End -->
      <!--================================-->
      <!-- Scroll To Top Start-->
      <!--================================-->	
      <a href="" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
      <!--/ Scroll To Top End -->
      <!--================================-->
      <!--================================-->
      <!-- Setting Sidebar Start -->
      <!--================================-->	  
      
      <!--/ Demo Sidebar End  -->
      <!-- Footer Script -->
      <!--================================-->
      <script src="<?= base_url('')?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url('')?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url('')?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/pace/pace.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/countup/counterup.min.js"></script>      
      <script src="<?= base_url('')?>assets/plugins/waypoints/waypoints.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/irregular-data-series.js"></script>
      <script src="<?= base_url('')?>assets/plugins/google-chart/google-chart.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.pie.js"></script>
      <script src="<?= base_url('')?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
      <script src="<?= base_url('')?>assets/js/dashboard/analytics-dashboard-init.js"></script>
      <script src="<?= base_url('')?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url('')?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url('')?>assets/js/app.js"></script>
      <script src="<?= base_url('')?>assets/js/custom.js"></script>
      
      
     

      <script type="text/javascript">
          var load_flag = 0;
          loadMore(load_flag);
          function loadMore(start) {
              jQuery.ajax({
                  url:"<?php echo base_url(); ?>sales/view_my_trasnport",
                  data:'start='+start,
                  type:'post',
                  success : function (result) {
                      jQuery('#block').append(result);
                       load_flag+=40;
                  }
              });   
          }
          jQuery(document).ready(function(){

              jQuery(window).scroll(function(){
                  if(jQuery(window).scrollTop() >= jQuery(document).height() - jQuery(window).height())
                  {
                      loadMore(load_flag);

                  }
              });
          });
      </script>

   </body>
</html>
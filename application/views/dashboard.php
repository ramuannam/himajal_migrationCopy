<!DOCTYPE html>
<html lang="zxx">
   <head>
      <!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="keyword" content="">
      <meta name="author"  content=""/>
      <!-- Page Title -->
      <title>Himajal</title>
      <!-- Main CSS -->			
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/bootstrap/css/bootstrap.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/font-awesome/css/font-awesome.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/flag-icon/flag-icon.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/simple-line-icons/css/simple-line-icons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/ionicons/css/ionicons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/toastr/toastr.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/app.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/style.min.css"/>
      <!-- Favicon -->	
      <link rel="icon" href="<?= base_url('')?>assets/images/favicon.ico" type="image/x-icon">
      <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="http://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="http://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body>
      <!--================================-->
      <!-- Page Container Start -->
      <!--================================-->
      <div class="page-container">
         <!--================================-->
         <!-- Page Sidebar Start -->
         <!--================================-->
         <?php include('includes/sidebar-dispatch.php') ?>
         <!--/ Page Sidebar End -->
         <!--================================-->
         <!-- Page Content Start -->
         <!--================================-->
         <div class="page-content">
            <!--================================-->
            <!-- Page Header Start -->
            <!--================================-->
            <?php include('includes/header-dispatch.php') ?>
            <!--/ Page Header End -->  
            <!--================================-->
            <!-- Page Inner Start -->
            <!--================================-->
            <div class="page-inner">
               <!-- Main Wrapper -->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Website Analytics</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="index.html"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>">Dashboard</a>
                        <span class="breadcrumb-item active">Website Analytics</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->	  
                  <!--================================-->
                  <!-- Audience Metrics Start -->
                  <!--================================-->
                  <div class="row row-xs clearfix">
                     <div class="col-lg-12 col-xl-12 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Orders Metrics
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#audienceMetrics" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="collapse show" id="audienceMetrics">
                              <div class="card-body pd-t-0 pd-b-20">
                                 <div class="row row-xs clearfix">
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">New Pickup Orders</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= abs($order_count) ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>New Pick Up Orders</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-md-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Active Orders</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $active_order_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Active Orders</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-md-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Cancelled Orders</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $cancel ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Cancelled Orders</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">DC Prints</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $dc_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Delivery Chalan Prints</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Complete Orders</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $order_complete_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Orders Completed</div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- <div class="col-xl-4 mg-t-10 mg-lg-t-0">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Sessions By Channel
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#sessionsChannel" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="sessionsChannel">
                              <div class="clearfix">
                                 <div id="sessionsDeviceDonut" style="height: 220px"></div>
                              </div>
                           </div>
                        </div>
                     </div> -->
                     <!-- <div class="col-xl-4 mg-t-10 mg-lg-t-0">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Financial Year
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#sessionsChannel" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="">
                              <div class="clearfix">
                                 Current Financial Year Dates
                                 <br><br>
                                 Start Date : <b><?= $session->fy_start_date ?></b> <br>
                                 End Date : <b><?= $session->fy_end_date ?></b> 
                                 <br><br>
                                 Change Financial Year<br><br>
                                 <?php echo form_open_multipart('common/change_financial_year') ?> 
                                 <div class="row">
                                    
                                    <div class="col-12 col-md-12">
                                       <select class="form-control" name="year" style="width: 100%;">
                                          <option value="">Select Year</option>
                                          <option value="2019">2019-2020</option>
                                          <option value="2020">2020-2021</option>
                                          <option value="2021">2021-2022</option>
                                          <option value="2022">2022-2023</option>
                                          <option value="2023">2023-2024</option>
                                          <option value="2024">2024-2025</option>
                                       </select>
                                    </div>
                                    <div class="col-12 col-md-12 mt-3">
                                       <button class="btn btn-custom-primary">Change Year</button>
                                    </div>
                                    
                                 </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div> -->
                  </div>
                  <!--/ Audience Metrics End -->			  
                  <!--================================-->
                  <!-- Behavior/Conversions Start -->
                  <!--================================-->
                  
                  <!--/ Behavior/Conversions End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Social Traffic Start -->
                     <!--================================-->
                     <div class="col-sm-12 col-xl-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Traffic Sources
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#trafficSources" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body pd-0 collapse show" id="trafficSources">
                              <div class="table-responsive" >
                                 <table class="table table-hover my-0">
                                    <thead class="tx-10 tx-uppercase">
                                       <tr>
                                         <th>ID</th>
                                         <th>Action</th>
                                         <th>View</th>
                                         <th>Source</th>
                                         <th>Delivery Date</th>
                                         <th>Consignee</th>
                                         <th>Mobile</th>
                                         <th>Address</th>
                                         <th>State</th>
                                         <th>Pincode</th>
                                       </tr>
                                    </thead>
                                    <tbody id="block">
                                   
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-12 col-xl-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Active Orders
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#socialTraffic" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body pd-0 collapse show" id="socialTraffic">
                              <div class="table-responsive">
                                 <table class="table table-hover my-0">
                                    <thead class="tx-10 tx-uppercase">
                                       <tr>
                                         <th>ID</th>
                                         <th>Action</th>
                                         <th>View</th>
                                         <th>Source</th>
                                         <th>Delivery Date</th>
                                         <th>Consignee</th>
                                         <th>Mobile</th>
                                         <th>Address</th>
                                         <th>State</th>
                                         <th>Pincode</th>
                                       </tr>
                                    </thead>
                                    <tbody id="block1">
                                   
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/ Social Traffic End -->	
                     <!--================================-->
                     <!--  Start -->
                     <!--================================-->
                     
                     <!--/  End -->				 
                  </div>
                  
                  <!--/  Visitors By Country End -->
               </div>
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
                  url:"<?php echo base_url(); ?>dispatch/view_trasnport_pick_list",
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
      <script type="text/javascript">

          var load_flag = 0;
          loadMore(load_flag);
          function loadMore(start) {
              jQuery.ajax({
                  url:"<?php echo base_url(); ?>dispatch/view_trasnport_pick_list_active",
                  data:'start='+start,
                  type:'post',
                  success : function (result) {
                      jQuery('#block1').append(result);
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
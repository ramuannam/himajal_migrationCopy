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
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
               <!--================================-->
               <!-- Main Wrapper Start -->
               <!--================================-->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Search Order</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Search Order</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  <div class="row row-xs clearfix">
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Order Actions
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse1">
                              <?php echo form_open('dispatch/search_transport') ?> 

                                <p class="card-description">
                                  Order Details
                                </p>
                                <div class="row">
                                  <div class="col-md-12">
                                    <div class="form-group row">
                                      <label class="col-sm-3 col-form-label">Order ID</label>
                                      <div class="col-sm-9">
                                        <?php echo form_input(['name' => 'query' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Enter barcode" , 'value' => set_value('query')  ]) ?>
                                        
                                      </div>
                                    </div>
                                  </div>
                                </div>
                               
                                
                                <button type="submit" class="btn btn-success mr-2">Submit</button>

                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Orders
                              </h4>
                           </div>
                           <div class="card-body collapse show" style="overflow-x:scroll;">
                              <table class="table table-responsive-sm">
                                 <thead>
                                    <tr>
                                      <th>ID</th>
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
                                 <tbody>
                                    <?php foreach ($transport as $data): ?>
                                       <tr>
                                          <?php 
                                               date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                                               $year = date('y', strtotime($data->t_datetime));
                                               $month = date('m', strtotime($data->t_datetime));
                                               if ($month == '01' || $month == '02' || $month == '03') {
                                                $quater = '4';
                                               } elseif ($month == '04' || $month == '05' || $month == '06') {
                                                $quater = '1';
                                               } elseif ($month == '07' || $month == '08' || $month == '09') {
                                                $quater = '2';
                                               } elseif ($month == '07' || $month == '08' || $month == '09') {
                                                $quater = '3';
                                               }
                                            ?>
                                                                               
                                          <td>PI<?= $year?><?= $quater ?><?= $data->trans_id ?></td>
                                          
                                          <td><a href="<?= base_url("dispatch/view_transport_single/".$data->trans_id) ?>" class="btn btn-sm btn-primary me-3" >View</a></td>
                                          <td><?= $data->emp_name ?></td>
                                          <td><?= date("d-m-Y", strtotime($data->t_date)) ?></td>
                                          <?php 
                                          if ($data->t_consignee == '0' && $data->t_dis =="0" ) {  ?>
                                             <td><b>SP - </b> <?= $data->sp_company ?></td>
                                                <td><?= $data->sp_phone ?></td>
                                                <td><?=  $data->sp_address ?></td>
                                                <td></td>';
                                                <td><?= $data->sp_pincode ?></td>
                                          <?php } elseif ($data->t_consignee == '0' && $data->t_sp =="0") { ?>
                                             <td><b>DIS - </b><?= $data->deal_company ?></td>
                                                <td> <?= $data->deal_phone ?></td>
                                                <td><?= $data->deal_address ?></td>
                                                <td></td>
                                                <td><?= $data->deal_pincode ?></td>
                                            <?php } else { ?> 
                                                <td><?= $data->t_consignee ?></td>
                                                <td><?= $data->t_consignee_mobile ?></td>
                                                <td><?= $data->t_address ?></td>
                                                <td><?= $data->state_name ?></td>
                                                <td><?= $data->t_pincode ?></td>
                                            <?php } ?>
                                       </tr> 
                                    <?php endforeach ?>
                                   
                                 </tbody>
                              </table>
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
      
      
     

      

   </body>
</html>
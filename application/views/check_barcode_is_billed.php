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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Check Barcode Status</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Check Barcode Status</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <?php if ( $error = $this->session->flashdata('message')): ?>
                                 <div class="alert alert-success text-center">
                                   <?= $error ?>
                                 </div>
                              <?php endif; ?>
                              <?php if ( $error = $this->session->flashdata('error')): ?>
                                 <div class="alert alert-danger text-center">
                                   <?= $error ?>
                                 </div>
                              <?php endif; ?>

                           <div class="card-body collapse show" id="collapse1">
                              <div class="form-layout form-layout-1">
                                 <div class="row">
                      <div class="col-md-6">
                        <?php echo form_open('dispatch/check_pro_barcode_is_billed') ?>
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Product Barcode</label>
                          <div class="col-sm-9">
                             <?php echo form_input(['name' => 'pro_bar' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Barcode" , 'value' => set_value('pro_bar')  ]) ?>
                          </div>
                        </div>
                        <div class="form-group row">
                          <div class="col-sm-9">
                            <button type="submit" class="btn btn-success mr-2">Submit</button>
                          </div>
                        </div>
                        </form>
                      </div>  
                      <div class="col-md-6">
                        <?php echo form_open('dispatch/check_spare_barcode_is_billed') ?>
                        <div class="form-group row">
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'spare_bar' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Check Spare Barcode" , 'value' => set_value('spare_bar')  ]) ?>
                          </div>
                        </div>
                        <div class="form-group row">
                          <div class="col-sm-9">
                            <button type="submit" class="btn btn-success mr-2">Submit</button>
                          </div>
                        </div>
                        </form>
                      </div>                                          
                    </div>
                    
                    <?php if ($bar): ?>
                    <div class="table-responsive">
                      <table id="myTable" class="table table-striped">
                        <thead>
                          <tr>
                            
                            <th>Dispatch ID</th>
                            <th>Barcode ID</th>
                            <th>Barcode</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Consignor</th>
                            <th>Consignee</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>State</th>
                            <th>Pincode</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                           
                            <td><?= $bar->bi_bill_id ?> </td>
                            <td><?= $bar->bar_id ?></td>
                            <td><?= $bar->bar_barcode ?></td>
                            <td><?= $bar->t_date ?></td>
                            <td><?= $bar->t_from ?></td>
                            <td><?= $bar->t_to ?></td>
                            <td><?= $bar->t_consignor ?></td>
                            <?php if ($bar->t_consignee == '0' && $bar->t_dis =="0" ){ ?>  <!-- Service Provider -->
                              <td><b>SP - </b><?= $bar->sp_company ?></td>
                              <td><?= $bar->sp_phone ?></td>
                              <td><?= $bar->sp_address ?></td>
                              <td></td>
                              <td><?= $bar->sp_pincode ?></td>
                            <?php } elseif ($bar->t_consignee == '0' && $bar->t_sp =="0") { ?>  <!-- Distributor -->
                              <td><b>DIS - </b><?= $bar->deal_company ?></td>
                              <td><?= $bar->deal_phone ?></td>
                              <td><?= $bar->deal_address ?></td>
                              <td></td>
                              <td><?= $bar->deal_pincode ?></td>
                            <?php } else { ?> <!-- Service Provider -->
                              <td><?= $bar->t_consignee ?></td>
                              <td><?= $bar->t_consignee_mobile ?></td>
                              <td><?= $bar->t_address ?></td>
                              <td><?= $bar->state_name ?></td>
                              <td><?= $bar->t_pincode ?></td>  
                            <?php } ?>
                            
                          </tr>
                        </tbody>
                      </table>
                    </div>                      
                    <?php else: ?>
                      No Record Found
                    <?php endif ?>


                    <?php if ($bar_spare): ?>
                    <div class="table-responsive">
                      <table id="myTable" class="table table-striped">
                        <thead>
                          <tr>
                            
                            <th>Dispatch ID</th>
                            <th>Barcode ID</th>
                            <th>Barcode</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Consignor</th>
                            <th>Consignee</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>State</th>
                            <th>Pincode</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                           
                            <td><?= $bar_spare->bis_bill_id ?> </td>
                            <td><?= $bar_spare->bs_id ?></td>
                            <td><?= $bar_spare->bs_barcode ?></td>
                            <td><?= $bar_spare->t_date ?></td>
                            <td><?= $bar_spare->t_from ?></td>
                            <td><?= $bar_spare->t_to ?></td>
                            <td><?= $bar_spare->t_consignor ?></td>
                            <?php if ($bar_spare->t_consignee == '0' && $bar_spare->t_dis =="0" ){ ?>  <!-- Service Provider -->
                              <td><b>SP - </b><?= $bar_spare->sp_company ?></td>
                              <td><?= $bar_spare->sp_phone ?></td>
                              <td><?= $bar_spare->sp_address ?></td>
                              <td></td>
                              <td><?= $bar_spare->sp_pincode ?></td>
                            <?php } elseif ($bar_spare->t_consignee == '0' && $bar_spare->t_sp =="0") { ?>  <!-- Distributor -->
                              <td><b>DIS - </b><?= $bar_spare->deal_company ?></td>
                              <td><?= $bar_spare->deal_phone ?></td>
                              <td><?= $bar_spare->deal_address ?></td>
                              <td></td>
                              <td><?= $bar_spare->deal_pincode ?></td>
                            <?php } else { ?> <!-- Service Provider -->
                              <td><?= $bar_spare->t_consignee ?></td>
                              <td><?= $bar_spare->t_consignee_mobile ?></td>
                              <td><?= $bar_spare->t_address ?></td>
                              <td><?= $bar_spare->state_name ?></td>
                              <td><?= $bar_spare->t_pincode ?></td>  
                            <?php } ?>
                            
                          </tr>
                        </tbody>
                      </table>
                    </div>                      
                    <?php else: ?>
                      No Record Found
                    <?php endif ?>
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
      


   </body>
</html>
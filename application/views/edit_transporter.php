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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Edit Transporter</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Edit Transporter</span>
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
                                 Edit Transporter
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
                           <?php echo form_open_multipart('common/update_transporter/'.$transporter->trpo_id) ?> 
                           <div class="card-body collapse show" id="collapse1">
                              <div class="form-layout form-layout-1">
                                 <div class="row mg-b-25">
                                    <div class="col-lg-4">
                                       <div class="form-group">
                                          <label class="form-control-label active">Name: <span class="tx-danger">*</span></label>
                                           <?php echo form_input(['name' => 'name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Transporter Name" , 'value' => set_value('name', $transporter->trpo_name)  ]) ?>
                                       </div>
                                    </div>
                                    <!-- col-4 -->
                                    <div class="col-lg-4">
                                       <div class="form-group">
                                          <label class="form-control-label active">Phone: <span class="tx-danger">*</span></label>
                                          <?php echo form_input(['name' => 'phone' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Phone Number" , 'value' => set_value('phone', $transporter->trpo_phone)  ]) ?>
                                       </div>
                                    </div>
                                    <!-- col-4 -->
                                    <div class="col-lg-4">
                                       <div class="form-group">
                                          <label class="form-control-label active">Email address: <span class="tx-danger">*</span></label>
                                          <?php echo form_input(['name' => 'email' , 'type' => 'email' , 'class' => 'form-control'  ,'placeholder' => "Email ID" , 'value' => set_value('email', $transporter->trpo_email)  ]) ?>
                                       </div>
                                    </div>
                                    <!-- col-4 -->
                                    <div class="col-lg-8">
                                       <div class="form-group mg-b-10-force">
                                          <label class="form-control-label active">Mail Address: <span class="tx-danger">*</span></label>
                                          <?php echo form_input(['name' => 'address' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Full Address" , 'value' => set_value('address', $transporter->trpo_address)  ]) ?>
                                       </div>
                                    </div>
                                    <!-- col-8 -->
                                    <div class="col-lg-4">
                                       <div class="form-group mg-b-10-force">
                                          <label class="form-control-label">State <span class="tx-danger">*</span></label>
                                          <select class="form-control" name="state">
                                             <option value="<?= $transporter->state_id ?>"><?= $transporter->state_name ?></option>
                                             <option value="">Select State</option>
                                             <?php foreach ($state as $data): ?>
                                               <option value="<?= $data->state_id ?>"><?= ucfirst($data->state_name) ?></option>  
                                             <?php endforeach ?>
                                           </select> 
                                       </div>
                                    </div>
                                    <!-- col-4 -->
                                    <div class="col-lg-4">
                                       <div class="form-group">
                                          <label class="form-control-label active">Pincode <span class="tx-danger">*</span></label>
                                          <?php echo form_input(['name' => 'pincode' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode' , $transporter->trpo_pincode)  ]) ?>
                                       </div>
                                    </div>
                                    <!-- col-4 -->
                                 </div>
                                 <!-- row -->
                                 <div class="form-layout-footer">
                                    <button class="btn btn-custom-primary">Submit Form</button>
                                    <button class="btn btn-secondary">Cancel</button>
                                 </div>
                                 <!-- form-layout-footer -->
                              </div>
                           </div>
                           </form>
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
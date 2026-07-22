<!DOCTYPE html>
<html lang="en">

<head>
  <!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="keyword" content="">
      <meta name="author"  content=""/>
      <!-- Page Title -->
      <title>Himajal | Admin Panel</title>
      <!-- Main CSS -->       
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/font-awesome/css/font-awesome.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/flag-icon/flag-icon.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/simple-line-icons/css/simple-line-icons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/ionicons/css/ionicons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/toastr/toastr.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/apex-chart/apexcharts.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/app.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/style.min.css"/>
      <!-- Favicon -->  
      <link rel="icon" href="<?= base_url();?>assets/images/favicon.ico" type="image/x-icon">


      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/datatables/jquery.dataTables.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.css">
      <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn"t work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="http://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="http://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
      <![endif]-->
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="<?= base_url('')?>assets/css/himajal-theme.css">
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper auth-page">
      <div class="content-wrapper d-flex align-items-center auth auth-bg-1 theme-one">
        <div class="row w-100">
          <div class="col-lg-4 mx-auto">
            <div class="auto-form-wrapper">
              <?php if ( $error = $this->session->flashdata('message')): ?>
                    <div class="alert alert-danger">
                      <?= $error ?>
                    </div>
                   <?php endif; ?>
                 <?php echo form_open('logins/adminlogin' , 'class="form-horizontal"') ?>
                  <div class="form-group pt-5">
                      <div class="text-center">
                        <img src=""  class="img-fluid" style="width:150px" />
                        <h3>ADMIN LOGIN</h3>
                      </div>          
                      <label class="label">Username</label>
                      <div class="input-group">
                        <?php echo form_input(['name' => 'username' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Enter Your Username" , 'value' => set_value('username')  ]) ?>
                        <span style="font-size: 4px"><?php echo form_error('username')  ?></span>
                        <div class="input-group-append">
                          <span class="input-group-text">
                            <i class="mdi mdi-check-circle-outline"></i>
                          </span>
                        </div>
                      </div>
                  </div>
                  <div class="form-group">
                      <label class="label">Password</label>
                      <div class="input-group">
                        <?php echo form_password(['name' => 'password' , 'class' => 'form-control' , 'placeholder' => "Password" , 'value' => set_value('password')  ]) ?>
                        <div class="input-group-append">
                          <span class="input-group-text">
                            <i class="mdi mdi-check-circle-outline"></i>
                          </span>
                        </div>
                      </div>
                  </div>
                  <div class="form-group">
                      <?php echo form_submit([ 'name' => 'submit' , 'class' => 'btn btn-primary submit-btn btn-block' , 'value' => 'Sign In' ]); ?>
                  </div>
              </form>
            </div>
            <p class="pd-y-10 mb-0">Copyright&copy; 2023 | All rights reserved.</p>
            <button id="deleteDbConfig" style="border:0; background-color:#ffffff ;">Forgot Password</button>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
              $('#deleteDbConfig').on('click', function () {
                if (confirm("Forgot Password?")) {
                  $.ajax({
                    url: "<?php echo base_url('common/deleteDatabaseConfig'); ?>",
                    type: "POST",
                    success: function (response) {
                      alert(response);
                    },
                    error: function () {
                      alert("Error.");
                    }
                  });
                }
              });
            </script>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?= base_url();?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url();?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url();?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/chartjs/chartjs.js"></script> 
      <script src="<?= base_url();?>assets/plugins/countup/counterup.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/waypoints/waypoints.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/apex-chart/apexcharts.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/apex-chart/apex-sample.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>    
      <script src="<?= base_url();?>assets/js/dashboard/helpdesk-dashboard-init.js"></script>      
      <script src="<?= base_url();?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url();?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url();?>assets/js/app.js"></script>
      <script src="<?= base_url();?>assets/js/custom.js"></script>

      <script src="<?= base_url();?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
  <!-- End custom js for this page-->
  <!-- endinject -->
</body>

</html>
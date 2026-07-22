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
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.css">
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Barcode</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Barcodes</span>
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
                                 Unbilled barcodes of - <?php foreach ($product as $data) { ?> <?= $data->pro_name ?> <?php break; } ?>
                              </h4>
                           </div>
                           <div class="card-body">
                  <h4 class="card-title"></h4>


                  <div class="table-responsive">
                    <table id="" class="table table-striped">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Barcode</th>
                          <th>Creation Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($product as $data) { ?> 
                        <tr>
                          <td><?= $data->bar_id ?></td>
                          <td><?= $data->bar_barcode ?></td>
                          <td><?= date('d M Y' ,  strtotime($data->bar_datetime)) ?></td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>

                  </form>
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
                  url:"<?php echo base_url(); ?>stock/view_barcode_product_data",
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
  $(document).ready(function () {
    $("#ckbCheckAll").click(function () {
        $(".delete_checkbox").prop('checked', $(this).prop('checked'));
    });
});
</script>

   </body>
</html>
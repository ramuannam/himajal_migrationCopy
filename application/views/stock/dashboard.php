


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
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>">Dashboard</a>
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
                                 Data Metrics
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
                                          <span class="tx-uppercase tx-10 mg-b-10">Spares</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $sp_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Total Number of Spares</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-md-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Poducts</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $pro_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Total Number of Products</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Vendors</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $vendor_total ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Total Vendors</div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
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
                                 Spare Balance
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
                                          <th>Spare Name</th>
                                          <th class="text-right">Total Stock Invert</th>
                                          <th class="text-right">Good Stock</th>
                                          <th class="text-right">Damaged</th>
                                          <th class="text-right">Damaged Returned</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($spare_stock as $sp_stock ): ?>
                                       <tr>
                                          <td><a href=""><?= $sp_stock->spare_name ?></a></td>
                                          <td class="text-right"><?= $sp_stock->st_add_quantity ?></td>
                                          <td class="text-right"><?= $sp_stock->st_add_good ?></td>
                                          <td class="text-right"><?= $sp_stock->st_add_damage ?><small> <i class="fa fa-arrow-up text-success ml-1"></i> </small></td>
                                          <td class="text-right"><?= $sp_stock->st_add_damage_return_quantity ?></td>
                                       </tr>
                                       <?php endforeach ?>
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
                     <div class="col-sm-12 col-xl-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Product Balance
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
                                          <th>Product Name</th>
                                          <th class="text-left">Code</th>
                                          <th class="text-right">Quantity Issued</th>
                                          <th class="text-right">Barcode Produced</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($product_stock as $pro ) { ?>
                                       <tr>
                                          <?php $cc2 = $this->adminmodel->check_product_barcode_created($pro->pro_id);?>
                                          <td><a href=""><?= $pro->pro_name ?></a></td>
                                          <td class="text-left"><?= $pro->pro_code ?></td>
                                          <td class="text-right"><?= $pro->pro_st_pro_quan  ?></td>
                                          <td class="text-right"><?= $pro->pro_st_pro_quan ?><small><i class="fa fa-arrow-up text-success ml-1"></i> </small></td>
                                          <td class="text-right"></td>
                                       </tr>
                                       <?php } ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/  End -->        
                  </div>
                  
                  <!--/  Visitors By Country End -->
               </div>
            </div>
      <!--/ Page Container End -->
      <!--================================-->
      <!-- Scroll To Top Start-->
      <!--================================--> 
      <a href="" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
      <!--/ Scroll To Top End -->
      <!--================================-->
      <!-- Setting Sidebar Start -->
      <!--================================-->   
      
      <!--/ Setting Sidebar End  -->      
      <!--================================-->
      <!-- Demo Sidebar Start -->
      <!--================================-->   
      
      <!--/ Demo Sidebar End  -->
      <!--================================-->
      <!-- Footer Script -->
      <!--================================-->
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

      <script type="text/javascript">
         // Hoverable DataTable  
          $('#myTable').DataTable({
            language: {
              searchPlaceholder: 'Search...',
              sSearch: ''
            },
            dom: 'Bfrtip',
           buttons: [
               'copy', 'csv', 'excel', 'print'
           ]

           });
      </script>
      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
  <!-- End custom js for this page-->
</body>

</html>
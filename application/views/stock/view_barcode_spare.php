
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
                                 My Orders
                              </h4>
                           </div>
                           <div class="card-body">
                  <h4 class="card-title"></h4>

                  
                  <?php echo form_open('stock/view_barcode_single_spare_clubed') ?>
                  <div class="row">
                    <div class="col-6 col-md-2 pb-2">
                      <button type="submit" name="read_all" id="read_all" class="btn btn-success btn-sm">Print Barcodes of selected</button>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table id="" class="table table-striped">
                      <thead>
                        <tr>
                          <th><input type="checkbox" id="ckbCheckAll" /></th>
                          <th>Bar ID</th>
                          <th>Spare Code</th>
                          <th>Spare Name</th>
                          <!-- <th>Status</th> -->
                          <th>Qrcode</th>
                          
                          <th>Code</th>
                          <th>Print</th>
                          <!-- <th>Action</th>  -->
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($spare_barcode as $data) { ?> 
                        <tr>
                          <td><input type="checkbox" class="delete_checkbox form-check-label" name="bs_id[]" value="<?= $data->bs_id ?>" /></td>
                          <td><?= $data->bs_id ?></td>
                          <td><?= $data->spare_code ?></td>
                          <td><?= $data->spare_name ?></td> 
                          <!-- <td><?php if ($data->bs_used == '1') { ?>
                              USED
                              <?php } else { ?>
                              <a href="<?= base_url('stock/make_barcode_used/'.$data->bs_id)?>">NOT USED</a>
                              <?php }  ?></td> -->
                          <td>
                            <?php 
                              $barcode_create = $data->bs_barcode; // membuat code barcode yang nilainya 123456789

                              //settingang pada barcode 
                              $params['data'] = $barcode_create;
                              $params['level'] = 'H';
                              $params['size'] =5;

                              $params['savename'] = FCPATH . "assets/qrcode/".$barcode_create.".png";
                              $this->ciqrcode->generate($params); ?>

                             <img src="<?= base_url().'assets/qrcode/'.$data->bs_barcode.'.png' ?>" style="border-radius: 0; height: 100%; width: auto" >

                             </td>

                            <td><?= $data->bs_barcode ?></td>
                            <td>
                              <a href="<?= base_url('stock/view_barcode_single_spare/'.$data->bs_id)?>" class="btn btn-sm btn-info">View Barcodes</a>
                            </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                    <p><?php echo $this->pagination->create_links(); ?></p>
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
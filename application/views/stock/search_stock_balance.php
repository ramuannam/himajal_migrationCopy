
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Stock Balance</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Stock Balance</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Search
                              </h4>
                           </div>
                           <div class="card-body">
                                <?php echo form_open('stock/search_spare_stock') ?>                                 
                                <div class="row">
                                  <div class="col-md-6">
                                    <div class="form-group row">
                                      <label class="col-sm-3 col-form-label">Search Spare</label>
                                      <div class="col-sm-9">
                                        <?php echo form_input(['name' => 'query' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Search Spare" , 'value' => set_value('query')  ]) ?>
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
                                 My Orders
                              </h4>
                           </div>
                           <div class="card-body collapse show" style="overflow-x:scroll;">
                              <table class="table table-responsive-sm">
                                 <thead>
                                    <tr>
                                      <!-- <th>Edit</th> -->
                                      <th>Spare Detail</th>
                                      <th>Opening Stock</th>
                                      <th>Total Stock Invert</th>
                                      <th>Good Stock Balance</th>
                                      <th>Damaged In</th>
                                      <th>Damaged Returned</th>
                                      <th>Issued for Production </th>
                                      <th>Barcodes Produced</th> 
                                      <th>Closing Stock</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php foreach ($query as $spare): ?>
                                       <?php 
                                          $session = $this->adminmodel->view_financial_year();
                                          $check = $this->adminmodel->view_spare_stock_is_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
                                          $stock = $this->adminmodel->total_spare_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date); 
                                          $rnd = $this->adminmodel->total_spares_used_in_products_between_dates($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
                                          $spare_barcodes = $this->adminmodel->stock_used_for_barcodes_between_dates($spare->spare_id, $session->fy_start_date, $session->fy_end_date);

                                          $stock_opening = $this->adminmodel->total_spare_added_before($spare->spare_id, $session->fy_start_date, $session->fy_end_date); 
                                          $stock_used_before = $this->adminmodel->total_spares_used_in_products_between_dates_opening($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
                                          $stock_used_for_barcodes = $this->adminmodel->stock_used_for_barcodes_date_opening($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
                                          $openingStock = $stock_opening->st_add_good - ($stock_used_before->sii_quantity + $stock_used_for_barcodes->ssbi_quantity);
                                       ?>
                                       <tr>
                                          <td> <p class="tx-dark mg-b-0"><a href="" class="tx-dark mg-b-0 tx-semibold">#<?=$spare->spare_id?></a> | <?= $spare->spare_name ?></p>
                                             <span class="tx-12 mg-b-0 tx-gray-500">Spare Code: <?= $spare->spare_code ?></span>
                                          </td>
                                          <td><?= $openingStock ?></td>
                                          <?php if ($check > 0) {  ?>
                                             <td><?= $stock->st_add_quantity ?></td>
                                          <?php } else { ?>
                                             <td>NA</td>
                                          <?php } ?>


                                          <?php if ($check > 0) {  ?>
                                             <td><?= $stock->st_add_good ?></td>
                                          <?php } else { ?>
                                             <td>NA</td>
                                          <?php } ?>


                                          <?php if ($check > 0) {  ?>
                                             <td><?= $stock->st_add_damage ?></td>
                                          <?php } else { ?>
                                             <td>NA</td>
                                          <?php } ?>


                                          <?php if ($check > 0) {  ?>
                                             <td><?= $stock->st_add_damage_return_quantity ?></td>
                                          <?php } else { ?>
                                             <td>NA</td>
                                          <?php } ?>

                                          <?php if ($rnd) {   ?>
                                             <td><?= $rnd->sii_quantity ?></td>
                                          <?php } else { ?>
                                             <td>NA</td>
                                          <?php } ?>
                                          <td><?= $spare_barcodes->ssbi_quantity ?></td>
                                          <td><?= $closingStock = $openingStock + $stock->st_add_good - $rnd->sii_quantity - $spare_barcodes->ssbi_quantity; ?></td>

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
      
      <script type="text/javascript">
          var load_flag = 0;
          loadMore(load_flag);
          function loadMore(start) {
              jQuery.ajax({
                  url:"<?php echo base_url(); ?>stock/search_spare_stock_data",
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
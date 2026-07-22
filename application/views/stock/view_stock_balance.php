<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                                 Stock Balance 
                              </h4>
                              <div class="">
                                 <a  href="<?= base_url('stock/view_remaining_stock_spares_excel') ?>"  class="btn btn-sm btn-primary me-3">Export Excel</a>
                              </div>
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
                                 <tbody id="itemsContainer">
                                    
                                   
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
        var offset = 0;
        var limit = 10;
        var loading = false;

        function loadItems() {
            if (loading) return;
            loading = true;
            $.ajax({
                url: "<?php echo base_url('stock/view_remaining_stock_spares_data'); ?>/" + offset + "/" + limit,
                method: "GET",
                dataType: "html",
                success: function (data) {
                    if (data.trim() != "") {
                        $("#itemsContainer").append(data);
                        offset += limit;
                        loading = false;
                    }
                }
            });
        }

        $(document).ready(function () {
            loadItems();

            $(window).scroll(function () {
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
                    loadItems();
                }
            });
        });
    </script>
   
     

      

   </body>
</html>
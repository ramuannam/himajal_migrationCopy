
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Search Barcode</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Search Barcodes</span>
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
                                 Barcodes
                              </h4>
                           </div>
                           <div class="card-body">
                              <h4 class="card-title"></h4>
                              
                              <p class="card-description">
                                </p>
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
                                <?php echo form_open('stock/search_barcode_result') ?> 

                                <p class="card-description">
                                  Barcode Details
                                </p>
                                <div class="row">
                                  <div class="col-md-12">
                                    <div class="form-group row">
                                      <label class="col-sm-3 col-form-label">Date of Leave</label>
                                      <div class="col-sm-9">
                                        <?php echo form_input(['name' => 'barcode' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Enter barcode" , 'value' => set_value('barcode')  ]) ?>
                                        
                                      </div>
                                    </div>
                                  </div>
                                </div>
                               
                                
                                <button type="submit" class="btn btn-success mr-2">Submit</button>

                              </form>
                              <br><br>
                              <h4>Product Bar Codes</h4>
                              <h6>Barcode Details  </h6>
                              
                             
                              <div class="table-responsive">
                                <table id="myTable" class="table table-striped">
                                  <thead>
                                    <tr>
                                      <th>Barcode ID</th>
                                      <th>Product Code</th>
                                      <th>Product Name</th>
                                      <th>Qrcode</th>
                                      <th>Code</th>
                                     <!--  <th>Status</th> -->
                                      <th>Action</th> 
                                      <th>Delete</th> 
                                      <th>Status</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php if ($barcode == '0'): ?>
                                      <p></p>  
                                    <?php else: ?>
                                    <?php foreach ($barcode as $data) { ?> 
                                    <tr>
                                      <td><?= $data->bar_id ?></td>
                                      <td><?= $data->pro_code ?></td>
                                      <td><?= $data->pro_name ?></td> 
                                      <td>
                                        <?php 
                                          $barcode_create= $data->bar_barcode; // membuat code barcode yang nilainya 123456789

                                          //settingang pada barcode 
                                          $params['data'] = $barcode_create;
                                          $params['level'] = 'H';
                                          $params['size'] =5;

                                          $params['savename'] = FCPATH . "assets/qrcode/".$barcode_create.".png";
                                          $this->ciqrcode->generate($params); ?>

                                         <img src="<?= base_url().'assets/qrcode/'.$data->bar_barcode.'.png' ?>" style="border-radius: 0; height: 100%; width: auto" >

                                         </td>

                                        <td><?= $data->bar_barcode ?></td>
                                        <!-- <td><?php if ($data->bar_used == '1') { ?>
                                          USED
                                          <?php } else { ?>
                                          <a href="<?= base_url('stock/make_barcode_used_product/'.$data->bar_id)?>">NOT USED</a>
                                          <?php }  ?></td> -->
                                      <td>
                                          <?php $check = $this->adminmodel->check_spare_barcode($data->bar_id);                                   
                                            if ($check) { ?>
                                              <a href="<?= base_url('stock/view_barcode_single_product/'.$data->bar_id)?>" class="btn btn-sm btn-success ">View Barcodes Product</a>
                                              <a href="<?= base_url('stock/view_barcode_single_product_spares/'.$data->bar_id)?>" class="btn btn-sm btn-success">View Barcodes Spare</a>
                                            <?php } else { ?>
                                              <a href="<?= base_url('stock/view_barcode_single_product/'.$data->bar_id)?>" class="btn btn-sm btn-success">View Barcodes Product</a>
                                              <a href="<?= base_url('common/create_barcode_product_spear/'.$data->bar_id)?>" class="btn btn-sm btn-warning">Create Spare Barcodes</a>
                                            <?php } ?>
                                      </td>

                                      <td>
                                        <!-- <a href="<?= base_url('stock/delete_barcode/'.$data->bar_id)?>" class="btn btn-sm btn-danger">Delete Barcode</a> -->N.A.
                                      </td>
                                      <td>
                                        <?php if ($data->bar_status == 0): ?>
                                          <a href="<?= base_url('stock/activate_barcode/'.$data->bar_id)?>" class="btn btn-sm btn-warning" target="_blank">Inactive</a>                              
                                        <?php else: ?>
                                          <a href="<?= base_url('stock/deactivate_barcode/'.$data->bar_id)?>" class="btn btn-sm btn-success" target="_blank">Active</a>
                                        <?php endif ?>
                                      </td>
                                    </tr>
                                    <?php } ?>
                                    <?php endif ?>
                                    
                                  </tbody>
                                </table>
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

   </body>
</html>
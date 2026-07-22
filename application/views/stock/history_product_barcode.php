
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Search Barcode Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Search Barcode Details</span>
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
                                <?php echo form_open('stock/search_history_barcode_product') ?> 

                                <p class="card-description">
                                  Barcode Details
                                </p>
                                <div class="row">
                                  <div class="col-md-12">
                                    <div class="form-group row">
                                      <label class="col-sm-3 col-form-label">Search</label>
                                      <div class="col-sm-9">
                                        <?php echo form_input(['name' => 'barcode' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Enter barcode" , 'value' => set_value('barcode')  ]) ?>
                                        
                                      </div>
                                    </div>
                                  </div>
                                </div>
                               
                                
                                <button type="submit" class="btn btn-success mr-2">Submit</button>

                              </form>
                              <br><br>
                              <h4>Product Barcodes</h4>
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
                                      <th>Source</th> 
                                      <th>Bill  ID</th>
                                      <th>Bill To</th> 
                                      <th>Customer ID</th> 
                                      <th>Customer Name</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php if ($barcode == '0'): ?>
                                      <p></p>  
                                    <?php else: ?>
                                    
                                    <tr>
                                      <?php if ($barcode): ?>
                                      <td><?= $barcode->bar_id ?></td>
                                      <td><?= $barcode->pro_code ?></td>
                                      <td><?= $barcode->pro_name ?></td> 
                                      <td>
                                        <?php 
                                          $barcode_create= $barcode->bar_barcode; // membuat code barcode yang nilainya 123456789

                                          //settingang pada barcode 
                                          $params['data'] = $barcode_create;
                                          $params['level'] = 'H';
                                          $params['size'] =5;

                                          $params['savename'] = FCPATH . "assets/qrcode/".$barcode_create.".png";
                                          $this->ciqrcode->generate($params); ?>

                                         <img src="<?= base_url().'assets/qrcode/'.$barcode->bar_barcode.'.png' ?>" style="border-radius: 0; height: 100%; width: auto" >

                                         </td>

                                        <td><?= $barcode->bar_barcode ?></td>
                                        <!-- <td><?php if ($barcode->bar_used == '1') { ?>
                                          USED
                                          <?php } else { ?>
                                          <a href="<?= base_url('stock/make_barcode_used_product/'.$barcode->bar_id)?>">NOT USED</a>
                                          <?php }  ?></td> -->
                                      <?php else: ?>
                                      <td colspan="5">NO DATA</td>  
                                      <?php endif ?>

                                      <td>
                                        <?php if ($source): ?>
                                            <?= $source->emp_name ?>
                                          <?php else: ?>
                                            Not Billed
                                        <?php endif ?>
                                        
                                      </td>

                                      <td>
                                          <?php if ($transport): ?>
                                            <?= $transport->trans_id ?>  
                                          <?php else: ?>
                                            Not Billed
                                          <?php endif ?>
                                      </td>
                                      <td></td>
                                      <td>
                                          <?php if ($transport): ?>
                                             <?php if ($transport->t_consignee == '0' && $transport->t_dis =="0" ){ ?> <!-- Service Provider -->
                                              <b><?= $transport->sp_company?></b><br>
                                              Address - <?= $transport->sp_address ?><br>
                                              Pincode - <?=  $transport->sp_pincode ?><br>
                                              Mobile - <?= $transport->sp_phone ?><br>
                                              GST - <?= $transport->sp_gst ?>
                                                
                                            <?php } elseif ($transport->t_consignee == '0' && $transport->t_sp =="0") { ?>  <!-- Distributor -->
                                              <b><?= $transport->deal_company?></b><br>
                                              Address - <?= $transport->deal_address?><br>
                                              Mobile - <?= $transport->deal_phone?><br>
                                              Pincode - <?=  $transport->deal_pincode?><br>
                                              GST - <?= $transport->deal_gst ?>

                                            <?php } else { ?> <!-- Service Provider -->
                                              <b><?= $transport->t_consignee?></b><br>
                                              Address - <?= $transport->t_address?><br>
                                              <!-- State - <?= $transport->state_name?><br> -->
                                              Pincode - <?=  $transport->t_pincode?><br>
                                              Mobile - <?= $transport->t_consignee_mobile?><br>
                                            <?php } ?>
                                            Punch Date - <b><?= date('d-m-Y', strtotime($transport->t_datetime)) ?></b><br>
                                            <?php if ($transport->t_actual_dispatch_date != '0000-00-00') { ?>
                                              Dispatch Date - <b><?= date('d-m-Y', strtotime($transport->t_actual_dispatch_date)) ?></b>
                                            <?php }  ?>  
                                          <?php else: ?>
                                            Not Billed
                                          <?php endif ?>
                                      </td>
                                      <td>
                                        <?php if ($customer): ?>
                                          <?= $customer->cus_id ?>  
                                        <?php else: ?>
                                          No Customer
                                        <?php endif ?>
                                      </td>

                                      <td>
                                        <?php if ($customer): ?>
                                          <?= $customer->cus_name ?>  
                                        <?php else: ?>
                                          No Customer
                                        <?php endif ?>
                                      </td>
                                    </tr>
                                    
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
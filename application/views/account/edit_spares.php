
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Edit spare details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('account/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Edit spare details</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Edit spare details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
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
                   <?php echo form_open('common/update_spares') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <?= form_hidden('spare_id' , $spare_single->spare_id) ?>
                        <label for="exampleInputName1">Spare Code</label>
                        <?php echo form_input(['name' => 'spare_code' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Spare Code" , 'value' => set_value('spare_code' , $spare_single->spare_code)  ]) ?>
                        <p><?php echo form_error('spare_code') ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Spare Name</label>
                        <?php echo form_input(['name' => 'spare_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Spare Part Name" , 'value' => set_value('spare_name' , $spare_single->spare_name)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Spare Price</label>
                        <?php echo form_input(['name' => 'spare_price' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Spare price in ruppees" , 'value' => set_value('spare_price' , $spare_single->spare_price)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Spare Distributor Price</label>
                        <?php echo form_input(['name' => 'spare_dis_price' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Spare price in ruppees" , 'value' => set_value('spare_dis_price', $spare_single->spare_dealer_price)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Spare Channel Partner Price</label>
                        <?php echo form_input(['name' => 'spare_service_price' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Spare price in ruppees" , 'value' => set_value('spare_service_price', $spare_single->spare_service_charge)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Min Balance Quantity</label>
                        <?php echo form_input(['name' => 'min_bal' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Min Balance Quantity" , 'value' => set_value('min_bal', $spare_single->spare_min_count)  ]) ?>
                      </div>
                    </div> 
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Select Spare Type</label>
                        <select class="form-control" name="s_type">
                          <?php if ($spare_single->spare_type == '1'): ?>
                            <option value="1">Filter</option>
                          <?php elseif ($spare_single->spare_type == '2'): ?>
                             <option value="2">Electric</option>
                          <?php endif ?>
                          <option value="">Select Spare Type</option>
                          <option value="1">Filter</option>
                          <option value="2">Electric</option>
                        </select>
                      </div>
                    </div> 
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">HSN/SAC</label>
                        <?php echo form_input(['name' => 'hsn' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "HSN / SAC" , 'value' => set_value('hsn', $spare_single->spare_hsn)  ]) ?>
                      </div>
                    </div> -->
                 </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Spare Description</label>
                        <?php echo form_textarea(['name' => 'spare_desc' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Spare description" , 'value' => set_value('spare_desc' , $spare_single->spare_desc)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Update</button>
                  </form> 
                </div>
              </div>
            </div>
          </div>
          
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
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
</body>

</html>
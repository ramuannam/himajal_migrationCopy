


      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add Stock</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add Stock</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Stock Details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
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
                    <?php echo form_open('stock/add_stock_spare') ?> 
                    
                    
                    <p class="card-description">
                      <b></b>
                    </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Vendor Name</label>
                          <div class="col-sm-9">
                            <select class="form-control" name="vendor" >
                                <option value="">Select Vendor</option>
                                <?php foreach ($vendor as $data): ?>
                                <option value="<?= $data->vendor_id ?>"><?= ucfirst($data->vendor_company) ?></option>
                                <?php endforeach ?>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Date</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'date' , 'type' => 'date', 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Date" , 'value' => set_value('date')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">LR No.</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'lr' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "LR Number" , 'value' => set_value('lr')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Invoice No.</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'invoice' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Invoice No." , 'value' => set_value('invoice')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Transporter</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'transport' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Transport" , 'value' => set_value('transport')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Spare Name</label>
                          <div class="col-sm-9">
                            <select class="form-control" name="spare" required="">
                                <option value="">Select Spare </option>
                                <?php foreach ($spares as $data): ?>
                                <option value="<?= $data->spare_id ?>"><?= ucfirst($data->spare_name)?> -<?= $data->spare_code ?></option>
                                <?php endforeach ?>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Firm Name</label>
                          <div class="col-sm-9">
                            <select class="form-control" name="firm" required="">
                                <option value="">Select Firm </option>
                                <?php foreach ($factory as $data): ?>
                                <option value="<?= $data->fac_id ?>"><?= ucfirst($data->fac_name) ?></option>
                                <?php endforeach ?>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-2 col-form-label">Quantity</label>
                          <div class="col-sm-6">
                            <?php echo form_input(['name' => 'quantity' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Quantity" , 'value' => set_value('quantity')  ]) ?>
                          </div>
                          <div class="col-sm-2">
                            <select name="unit" class="form-control">
                                <option>Select Unit</option>
                                <?php foreach ($unit as $unit) { ?>
                                  <option value="<?= $unit->unit_id?>"><?= $unit->unit_name?></option>  
                                <?php } ?>
                                
                            </select>
                          </div>
                          <div class="col-sm-2">
                            <p>Unit Not Present</p>
                            <p><a href="<?= base_url('stock/add_unit')?>" data-toggle="modal" data-target="#myModal1">Click here to add</a></p>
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
          
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
         <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2021 | All rights reserved.</p>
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
  <!-- End custom js for this page-->
</body>

</html>
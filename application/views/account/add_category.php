


      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add Product Category</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('account/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Product Category</span>
                     </div>
                  </div>
          
                    <div class="row">
                      <div class="col-md-12 grid-margin stretch-card">
                          <div class="card">
                            <div class="card-header">
                              <h4 class="card-header-title">
                                Add Product Category
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                            </div>
                            <div class="card-body">
                              <h4 class="card-title"> </h4>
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
                              <p class="card-description">
                                </p>
                               <?php echo form_open('common/add_category') ?> 
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label for="exampleInputEmail3">Add Category</label>
                                    <input name="cat_name" type="text" class="form-control" placeholder="Add Category Name" required="required">
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label for="exampleInputEmail3">Filter Warranty</label>
                                    <?php echo form_input(['name' => 'filter' , 'type' => 'number' , 'class' => 'form-control'  ,'placeholder' => "Filter Warrenty In Months" , 'value' => set_value('filter')  ]) ?>
                                    <!-- <select class="form-control" required="required" name="filter">
                                      <option value="">Select Warrenty</option>
                                      <option value="0">0</option>
                                      <option value="1">1 month</option>
                                      <option value="2">2 month</option>
                                      <option value="3">3 month</option>
                                      <option value="4">4 month</option>
                                      <option value="5">5 month</option>
                                      <option value="6">6 month</option>
                                      <option value="7">7 month</option>
                                      <option value="8">8 month</option>
                                      <option value="9">9 month</option>
                                      <option value="10">10 month</option>
                                      <option value="11">11 month</option>
                                      <option value="12">12 month</option>
                                    </select> -->
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label for="exampleInputEmail3">Electric Warranty</label>
                                    <?php echo form_input(['name' => 'electric' , 'type' => 'number' , 'class' => 'form-control'  ,'placeholder' => "Electric Warrenty In Months" , 'value' => set_value('electric')  ]) ?>
                                    <!-- <select class="form-control" required="required" name="electric">
                                      <option value="">Select Warrenty</option>
                                      <option value="0">0</option>
                                      <option value="1">1 month</option>
                                      <option value="2">2 month</option>
                                      <option value="3">3 month</option>
                                      <option value="4">4 month</option>
                                      <option value="5">5 month</option>
                                      <option value="6">6 month</option>
                                      <option value="7">7 month</option>
                                      <option value="8">8 month</option>
                                      <option value="9">9 month</option>
                                      <option value="10">10 month</option>
                                      <option value="11">11 month</option>
                                      <option value="12">12 month</option>
                                    </select> -->
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label for="exampleInputEmail3">Category Description</label>
                                    <?php echo form_input(['name' => 'desc' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Category Description" , 'value' => set_value('desc')  ]) ?>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label for="exampleInputEmail3">Category Service Charge</label>
                                    <?php echo form_input(['name' => 'service_charge', 'required'=> '' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Service Charge" , 'value' => set_value('service_charge')  ]) ?>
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
  <!-- End custom js for this page-->
</body>

</html>
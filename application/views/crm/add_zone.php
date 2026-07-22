
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add Sale Zone </h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add Sale Zone </span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Add Sale Zone 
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
                  <?php echo form_open('common/add_zone') ?> 
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Add Zone</label>
                        <input name="zone" type="text" class="form-control" placeholder="Add Zone Name" required="required">
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form> 
                </div>
              </div>
            </div>

            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                              <h4 class="card-header-title">
                                Add City 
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
                   <?php echo form_open('common/add_city') ?> 
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Select State</label>
                        <select name="state" class="form-control form-control-lg"  >
                          <option value="0">Select a State</option>
                            <?php 
                              foreach($state as $state)
                              { 
                                echo '<option value="'.$state->state_id.'">'.ucfirst($state->state_name).'</option>';
                              }
                            ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Add City</label>
                        <input name="city" type="text" class="form-control" placeholder="Add City Name" required="required">
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form> 
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                              <h4 class="card-header-title">
                                Add State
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
                  <?php echo form_open('common/add_state') ?> 
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Add State</label>
                        <input name="state" type="text" class="form-control" placeholder="Add State Name" required="required">
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form> 
                </div>
              </div>
            </div>

            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                              <h4 class="card-header-title">
                                Add Town / District 
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                   <?php echo form_open('common/add_town') ?> 
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Select State</label>
                        <select name="state" class="form-control form-control-lg"  >
                          <option value="0">Select a State</option>
                            <?php 
                              foreach($state1 as $state)
                              { 
                                echo '<option value="'.$state->state_id.'">'.ucfirst($state->state_name).'</option>';
                              }
                            ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Add Town / District</label>
                        <input name="town" type="text" class="form-control" placeholder="Add Town / District Name" required="required">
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
</body>

</html>
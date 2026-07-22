
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">View Dealer / Distributor / OEM Data</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="#"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Dealer / Distributor / OEM Data</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Dealer / Distributor / OEM Data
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
                  <div class="row">
                    <div class="col-md-6">
                     <h4 class="card-title"></h4>
                      
                    </div>
                  </div>
                  
                  <hr>
                  <p class="card-description">
                    <b>Personal Info</b>
                  </p>
                  <?php echo form_open_multipart('common/add_dealer') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Company Name - <b><?= ucfirst($dealer->deal_company)?></b></label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Email ID - <b><?= $dealer->deal_email?></b></label>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Primary Phone- - <b><?= $dealer->deal_phone?></b></label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Secondary Phone - <b><?= $dealer->deal_phone2?></b></label>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Contact Person - <b><?= $dealer->deal_contact_name?></b> </label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">GST Number - <b><?= $dealer->deal_gst?></b></label>
                      </div>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-12">
                      <p class="card-description">
                        <b>Address Details</b>
                      </p>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address - <b><?= $dealer->deal_address?></b></label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode - <b><?= $dealer->deal_pincode?></b></label>
                      </div>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Zones</label>
                      </div>
                      </div>
                      <?php foreach ($zone as $zone) { ?>
                      <div class="col-md-4">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="zone[]" value="<?= $zone->dz_zone_id ?>" checked class="form-check-input"> <?= $zone->zone_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                  </div>

                  <hr>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">State</label>
                      </div>
                      </div>
                      <?php foreach ($state as $state) { ?>
                      <div class="col-md-4">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="state[]" checked="" value="<?= $state->ds_state_id ?>" class="form-check-input"> <?= $state->state_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                  </div>

                  <hr>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Select City</label>
                      </div>
                      </div>
                      <?php foreach ($city as $city) { ?>
                      <div class="col-md-4">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="city[]" checked="" value="<?= $city->dc_city_id ?>" class="form-check-input"> <?= $city->city_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                  </div>

                  <hr>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Select Town</label>
                      </div>
                      </div>
                      <?php foreach ($town as $town) { ?>
                      <div class="col-md-4">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="town[]" checked="" value="<?= $town->dt_town_id ?>" class="form-check-input"> <?= $town->town_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                  </div>
                  
                  <hr>
                  <p class="card-description">
                      <b>Account Details</b>
                    </p>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Bank Name - <b><?= $dealer->deal_bank?></b></label>                       
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Account Number - <b><?= $dealer->deal_account_no?></b></label>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Benefeciary Name - <b><?= $dealer->deal_bene_name?></b></label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">IFSC Code - <b><?= $dealer->deal_ifsc_code?></b></label>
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
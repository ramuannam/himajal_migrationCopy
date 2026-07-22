
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Edit Service Provider Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Service Provider Details</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Enter the details of the data collected in the below mentioned form.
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
                  <h4 class="card-title"></h4>
                  <?php echo form_open_multipart('common/update_service_provider') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <?php echo form_hidden('sp_id', $service_provider->sp_id)?>
                        <label for="exampleInputName1">Company Name</label>
                        <?php echo form_input(['name' => 'firm_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add Company/Firm Name" , 'value' => set_value('firm_name', $service_provider->sp_company)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Owner Name</label>
                        <?php echo form_input(['name' => 'own_name' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Add Owner/Contact person Name" , 'value' => set_value('own_name', $service_provider->sp_contact_name)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">GST</label>
                        <?php echo form_input(['name' => 'gst' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add client GST number" , 'value' => set_value('gst', $service_provider->sp_gst)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Username</label>
                        <?php echo form_input(['name' => 'username' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Add Username", 'required' => '' , 'value' => set_value('username', $service_provider->sp_username)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Password</label>
                        <?php echo form_input(['name' => 'pass' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add password" , 'value' => set_value('pass', $service_provider->sp_pass)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Phone Number</label>
                        <?php echo form_input(['name' => 'phone' , 'type' => 'text' , 'class' => 'form-control','placeholder' => "Add Phone Number" , 'value' => set_value('phone', $service_provider->sp_phone )  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Seconadary Number</label>
                        <?php echo form_input(['name' => 'phone1' , 'type' => 'text' , 'class' => 'form-control','placeholder' => "Add Seconadary Number" , 'value' => set_value('phone1', $service_provider->sp_phone2 )  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Email ID</label>
                        <?php echo form_input(['name' => 'email' , 'type' => 'email' , 'class' => 'form-control','placeholder' => "Add Email Address" , 'value' => set_value('email', $service_provider->sp_email)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address</label>
                        <?php echo form_input(['name' => 'address' , 'type' => 'text' , 'class' => 'form-control','placeholder' => "Add Address" , 'value' => set_value('address' , $service_provider->sp_address)  ]) ?>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode</label>
                         <?php echo form_input(['name' => 'pincode' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode' , $service_provider->sp_pincode)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Start Date</label>
                        <?php echo form_input(['name' => 'startdate' , 'type' => 'date' , 'class' => 'form-control','placeholder' => "Add Start Date" , 'value' => set_value('startdate', $service_provider->sp_start_date)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">DOB</label>
                        <?php echo form_input(['name' => 'dob' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Add client GST number" , 'value' => set_value('dob', $service_provider->sp_dob)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Anniversary</label>
                        <?php echo form_input(['name' => 'ani' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Add password" , 'value' => set_value('ani', $service_provider->sp_ani)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-2">
                      <p class="card-description">
                        <b>Address Details</b>
                      </p>
                    </div>
                    <div class="col-md-10">
                      <span class="card-description" style="font-size: 12px">
                        * If any detail not found click to add.
                      </span>
                      <a href="" class="btn btn-xs btn-rounded btn-success" data-toggle="modal" data-target="#myModalzone">
                          <i class="mdi mdi-plus"></i> Add Zone
                      </a>
                      <a href="" class="btn btn-xs btn-rounded btn-info" data-toggle="modal" data-target="#myModalstate">
                          <i class="mdi mdi-plus"></i> Add State
                      </a>
                      <a href="" class="btn btn-xs btn-rounded btn-primary" data-toggle="modal" data-target="#myModalstate">
                          <i class="mdi mdi-plus"></i> Add District
                      </a>
                      <a href="" class="btn btn-xs btn-rounded btn-warning" data-toggle="modal" data-target="#myModalstate">
                          <i class="mdi mdi-plus"></i> Add Town
                      </a>
                      
                    </div>
                  </div>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Selected Zone</label>
                      </div>
                      </div>
                      <?php foreach ($zone as $zone) { ?>
                      <div class="col-md-3 col-10">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="zone[]" checked="" value="<?= $zone->zone_id ?>" class="form-check-input"> <?= $zone->zone_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-check-flat">
                          <a href="<?= base_url('common/delete_single_zone_from_single_sp/'.$zone->sz_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
                        </div>
                      </div>
                      <?php } ?>
                  </div>

                  <hr>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Selected State</label>
                      </div>
                      </div>
                      <?php foreach ($state as $state) { ?>
                      <div class="col-md-3 col-10">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="state[]" checked="" value="<?= $state->state_id ?>" class="form-check-input"> <?= $state->state_name ?>
                            </label> 
                          </div>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-check-flat">
                          <a href="<?= base_url('common/delete_single_state_from_single_sp/'.$state->ss_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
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
                      <div class="col-md-3 col-10">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="city[]" checked="" value="<?= $city->city_id ?>" class="form-check-input"> <?= $city->city_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-check-flat">
                          <a href="<?= base_url('common/delete_single_city_from_single_sp/'.$city->sc_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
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
                      <div class="col-md-3 col-10">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="town[]" checked="" value="<?= $town->town_id ?>" class="form-check-input"> <?= $town->town_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-check-flat">
                          <a href="<?= base_url('common/delete_single_town_from_single_sp/'.$town->st_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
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
                        <label for="exampleInputCity1">Bank Name</label>
                        <?php echo form_input(['name' => 'bank' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Bank Name" , 'value' => set_value('bank', $service_provider->sp_bank)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Account Number</label>
                         <?php echo form_input(['name' => 'account' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Account Number" , 'value' => set_value('account', $service_provider->sp_account_no)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Benefeciary  Name</label>
                        <?php echo form_input(['name' => 'bene' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Benefeciary Name" , 'value' => set_value('bene', $service_provider->sp_bene_name)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">IFSC Code</label>
                         <?php echo form_input(['name' => 'ifsc' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "IFSC Code" , 'value' => set_value('ifsc', $service_provider->sp_ifsc_code)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Remark</label>
                        <?php echo form_textarea(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control','placeholder' => "Add remark if any" , 'value' => set_value('remark', $service_provider->sp_remark)  ]) ?>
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
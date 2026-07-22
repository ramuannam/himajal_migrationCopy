
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add New Service Provider</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add New Service Provider Data</span>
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
                  <?php echo form_open_multipart('common/add_service_provider') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Company Name</label>
                        <?php echo form_input(['name' => 'firm_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add Company/Firm Name" , 'value' => set_value('firm_name')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Owner Name</label>
                        <?php echo form_input(['name' => 'own_name' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Add Owner/Contact person Name" , 'value' => set_value('own_name')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">GST</label>
                        <?php echo form_input(['name' => 'gst' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Add client GST number" , 'value' => set_value('gst')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Username</label>
                        <?php echo form_input(['name' => 'username' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Add Username", 'required' => '' , 'value' => set_value('username')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Password</label>
                        <?php echo form_input(['name' => 'pass' , 'type' => 'password' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add password" , 'value' => set_value('pass')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Phone Number</label>
                        <?php echo form_input(['name' => 'phone' , 'type' => 'text' , 'class' => 'form-control', 'required' => '', 'placeholder' => "Add Phone Number" , 'value' => set_value('phone')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Seconadary Number</label>
                        <?php echo form_input(['name' => 'phone1' , 'type' => 'text' , 'class' => 'form-control','placeholder' => "Add Seconadary Number" , 'value' => set_value('phone1')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Email ID</label>
                        <?php echo form_input(['name' => 'email' , 'type' => 'email' , 'class' => 'form-control', 'required' => '','placeholder' => "Add Email Address" , 'value' => set_value('email')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address</label>
                        <?php echo form_input(['name' => 'address' , 'type' => 'text' , 'class' => 'form-control','placeholder' => "Add Address" , 'value' => set_value('address')  ]) ?>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode</label>
                         <?php echo form_input(['name' => 'pincode' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Start Date</label>
                        <?php echo form_input(['name' => 'startdate' , 'type' => 'date' , 'class' => 'form-control','placeholder' => "Add Start Date" , 'value' => set_value('startdate')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">DOB</label>
                        <?php echo form_input(['name' => 'dob' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Add client GST number" , 'value' => set_value('dob')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Anniversary</label>
                        <?php echo form_input(['name' => 'ani' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Add password" , 'value' => set_value('ani')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <hr>
                  <p class="card-description">
                      <b>Account Details</b>
                    </p>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Bank Name</label>
                        <?php echo form_input(['name' => 'bank' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Bank Name" , 'value' => set_value('bank')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Account Number</label>
                         <?php echo form_input(['name' => 'account' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Account Number" , 'value' => set_value('account')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Benefeciary  Name</label>
                        <?php echo form_input(['name' => 'bene' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Benefeciary Name" , 'value' => set_value('bene')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">IFSC Code</label>
                         <?php echo form_input(['name' => 'ifsc' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "IFSC Code" , 'value' => set_value('ifsc')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Remark</label>
                        <?php echo form_textarea(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control','placeholder' => "Add remark if any" , 'value' => set_value('remark')  ]) ?>
                      </div>
                    </div>
                  </div>
                  

                  <hr>
                  <p class="card-description">
                      <b>Area Details</b>
                  </p>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Select Zone</label>
                      </div>
                      </div>
                      <?php foreach ($zone as $zone) { ?>
                      <div class="col-md-4">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="zone[]" value="<?= $zone->zone_id ?>" class="form-check-input"> <?= $zone->zone_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">State</label>
                        <select name="state[]" id="state" class="form-control form-control-lg" >
                          <option value="0">Select State</option>
                            <?php 
                              foreach($state as $state)
                              { 
                                echo '<option value="'.$state->state_id.'">'.$state->state_name.'</option>';
                              }
                            ?>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row"> 
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">City / District</label>
                        <select name="city[]"  id="city" class="form-control form-control-lg" multiple="" >
                          <option value="0">Select City</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Town</label>
                        <select name="town[]" id="town" class="form-control form-control-lg"  multiple="">
                          <option value="0">Select Town</option>
                        </select>
                      </div>
                    </div>                    
                  </div>

                  <!-- <hr>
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
                              <input type="checkbox" name="city[]" value="<?= $city->city_id ?>" class="form-check-input"> <?= $city->city_name ?>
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
                              <input type="checkbox" name="town[]" value="<?= $town->town_id ?>" class="form-check-input"> <?= $town->town_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                  </div> -->
                  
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
  <script>
  $(document).ready(function(){
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      url:"<?php echo base_url(); ?>crm/fetch_city_ajax",
      method:"POST",
      data:{state_id:state_id},
      success:function(data)
      {
       $('#city').html(data);
      }
     });
    }
    else
    {
     $('#city').html('<option value="">Select City</option>');
    }
   });
   x
  });
</script>
<script>
  $(document).ready(function(){
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      url:"<?php echo base_url(); ?>crm/fetch_town_ajax",
      method:"POST",
      data:{state_id:state_id},
      success:function(data)
      {
       $('#town').html(data);
      }
     });
    }
    else
    {
     $('#town').html('<option value="">Select Town</option>');
    }
   });
   x
  });
</script>

<script>
  $(document).ready(function(){
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      url:"<?php echo base_url(); ?>crm/fetch_sp_ajax",
      method:"POST",
      data:{state_id:state_id},
      success:function(data)
      {
       $('#service_pro').html(data);
      }
     });
    }
    else
    {
     $('#service_pro').html('<option value="">Select Service Provider1</option>');
    }
   });
   x
  });
</script>
</body>

</html>
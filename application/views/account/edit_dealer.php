
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Edit Dealer / Distributor / OEM Data</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="#"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Edit Dealer / Distributor / OEM Data</span>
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
                  <?php echo form_open_multipart('common/update_dealer') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Select Distributor / Dealer</label>
                        <select class="form-control" name="typeof">
                          <?php if ($dealer->deal_type == '1'): ?>
                            <option value="1">Distributor</option>
                          <?php elseif ($dealer->deal_type == '2'): ?>
                            <option value="2">Dealer</option>
                          <?php elseif ($dealer->deal_type == '3'): ?>
                            <option value="3">OEM</option>
                          <?php endif ?>
                          <option value="">Change </option>
                          <option value="1">Distributor</option>
                          <option value="2">Dealer</option>
                          <option value="3">OEM</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <p class="card-description">
                    <b>Personal Info</b>
                  </p>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Company Name</label>
                        <?= form_hidden('deal_id' , $dealer->deal_id) ?>
                        <?php echo form_input(['name' => 'company',  'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Company / Firm name" , 'value' => set_value('company' , $dealer->deal_company)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Email ID</label>
                        <?php echo form_input(['name' => 'email' , 'type' => 'email' , 'class' => 'form-control' , 'required' => '' , 'placeholder' => "Email ID" , 'value' => set_value('email' , $dealer->deal_email)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Primary Phone</label>
                        <?php echo form_input(['name' => 'phone1' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Primary Contact Number" , 'value' => set_value('phone1', $dealer->deal_phone)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Secondary Phone</label>
                        <?php echo form_input(['name' => 'phone2' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Secondary Phone" , 'value' => set_value('phone2' ,  $dealer->deal_phone2)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Contact Person</label>
                        <?php echo form_input(['name' => 'contactp' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Contact Person Name" , 'value' => set_value('contactp' , $dealer->deal_contact_name)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">GST Number</label>
                        <?php echo form_input(['name' => 'gst' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Contact GST Number" , 'value' => set_value('gst' , $dealer->deal_gst)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Set Password</label>
                        <?php echo form_input(['name' => 'pass' , 'type' => 'password' , 'class' => 'form-control', 'required' => '' ,'placeholder' => "Enter Password" , 'value' => set_value('pass' , $dealer->deal_pass)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">DOB</label>
                        <?php echo form_input(['name' => 'dob' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Add client GST number" , 'value' => set_value('dob',  $dealer->deal_dob)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Anniversary</label>
                        <?php echo form_input(['name' => 'ani' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Add password" , 'value' => set_value('ani', $dealer->deal_ani)  ]) ?>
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
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address</label>
                        <?php echo form_input(['name' => 'address' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Address" , 'value' => set_value('address', $dealer->deal_address)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode</label>
                         <?php echo form_input(['name' => 'pincode' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode', $dealer->deal_pincode)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <hr>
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
                          <a href="<?= base_url('common/delete_single_zone_from_single_dealer/'.$zone->dz_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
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
                          <a href="<?= base_url('common/delete_single_state_from_single_dealer/'.$state->ds_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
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
                          <a href="<?= base_url('common/delete_single_city_from_single_dealer/'.$city->dc_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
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
                          <a href="<?= base_url('common/delete_single_town_from_single_sp/'.$town->dt_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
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
                        <?php echo form_input(['name' => 'bank' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Bank Name" , 'value' => set_value('bank', $dealer->deal_bank)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Account Number</label>
                         <?php echo form_input(['name' => 'account' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Account Number" , 'value' => set_value('account', $dealer->deal_account_no)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Benefeciary  Name</label>
                        <?php echo form_input(['name' => 'bene' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Benefeciary Name" , 'value' => set_value('bene' , $dealer->deal_bene_name)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">IFSC Code</label>
                         <?php echo form_input(['name' => 'ifsc' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "IFSC Code" , 'value' => set_value('ifsc' , $dealer->deal_ifsc_code)  ]) ?>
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

  <div id="myModalzone" class="modal fade modal-xl" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        
        <div class="modal-body">
                  <?php echo form_open_multipart('common/update_dealer_zone') ?> 
                  <?= form_hidden('deal_id', $dealer->deal_id) ?>
                  <p class="card-description">
                      <b>Area Details</b>
                  </p>
                  <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Select Zone</label>
                      </div>
                      </div>
                      <?php foreach ($add_zone as $zone) { ?>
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
                  <button type="submit" class="btn btn-success mr-2">Update</button>
                  </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>

  <div id="myModalstate" class="modal fade modal-xl" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        
        <div class="modal-body">
                  <?php echo form_open_multipart('common/update_dealer_state_city_town') ?> 
                  <?= form_hidden('deal_id', $dealer->deal_id) ?>
                  <p class="card-description">
                      <b>Area Details</b>
                  </p>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">State</label>
                        <select name="state[]" id="state" class="form-control form-control-lg" >
                          <option value="">Select State</option>
                            <?php 
                              foreach($add_state as $state)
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
                  <button type="submit" class="btn btn-success mr-2">Update</button>
                  </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>
  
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
</body>

</html>
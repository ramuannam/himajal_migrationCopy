      <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
      <link rel="stylesheet" href="<?= base_url()?>assets/select/docsupport/prism.css">
      <link rel="stylesheet" href="<?= base_url()?>assets/select/chosen.css">
      <script type="text/javascript">    
      function changetextbox() {  
        if (document.getElementById("bill_to").value === "1")  
        {      
          document.getElementById("barcode").disabled = '';
          document.getElementById("diff_pro").disabled = 'true'; 
        } else if (document.getElementById("bill_to").value === "2") {  
          document.getElementById("barcode").disabled = 'true';
          document.getElementById("diff_pro").disabled = '';
        }   
      } 
      </script>
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add New Customer Data</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add New Customer Data</span>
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
                                    <p class="card-description">
                    <b>Personal Info</b>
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
                  <?php echo form_open_multipart('common/add_customer') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Phone</label>
                        <input name="own_phone" type="text"  class="form-control" placeholder="Phone Number" required="" pattern="[1-9]{1}[0-9]{9}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Purchase Date</label>
                        <input name="purchase_date" type="date" class="form-control no-future-date" placeholder="Purchase Date" >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Complaint Date</label>
                        <input name="complaint_date" type="date" class="form-control last-3-days" placeholder="Complaint Date" required="" >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Name</label>
                        <input name="own_name" type="text" class="form-control" placeholder="Name" required="">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Email address</label>
                        <input name="own_email" type="email" class="form-control" placeholder="Email">
                      </div>
                    </div> -->
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Select Customer</label>
                        <select class="form-control" onchange="changetextbox();" name="bill_to" id="bill_to" required="">
                              <option value="">Select Customer</option>
                              <option value="1">Himajal Customer</option>
                              <option value="2">Other Customer</option>
                            </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product For AMC</label>
                        <?php echo form_input(['name' => 'pro_name1', 'id' => 'diff_pro' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "OTHER BRAND" , 'disabled' => '' , 'value' => 'OTHER BRAND'  ]) ?>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                     <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Product Bar Code </label>
                        <!-- <select class="chosen-select form-control" name="barcode" id="barcode" tabindex="2">
                          <option value="">Select Barcode</option>
                          <?php foreach ($get_barcodes as $bar): ?>
                            <option value="<?= $bar->bar_barcode ?>"><?= $bar->bar_barcode ?></option>  
                          <?php endforeach ?>
                        </select> -->
                        <select class="form-control" name="barcode" id="barcode" tabindex="2">
                          <option value="">Select Barcode</option>
                          <?php foreach ($get_barcodes as $bar): ?>
                            <option value="<?= $bar->bar_barcode ?>"><?= $bar->bar_barcode ?></option>  
                          <?php endforeach ?>
                        </select>
                        <!-- <?php echo form_input(['name' => 'barcode' ,'id' => '' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'disabled' => '' ,'placeholder' => "Product Barcode" , 'value' => set_value('barcode')  ]) ?> -->
                      </div>
                    </div>
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Name</label>
                        <?php echo form_input(['name' => 'pro_name' ,'id' => 'pro_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '', 'disabled' => '' ,'placeholder' => "Product Name" , 'value' => set_value('pro_name')  ]) ?>
                      </div>
                    </div> -->
                  </div>
                  <div class="row">
                    
                    
                  </div>

                  <!-- <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Date Of Birth</label>
                        <?php echo form_input(['name' => 'dob' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "Date of birth" , 'value' => set_value('dob')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Anniversary</label>
                        <?php echo form_input(['name' => 'ani' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "Anniversary" , 'value' => set_value('ani')  ]) ?>
                      </div>
                    </div>
                  </div> -->
                  <hr>
                  <div class="row">
                    <div class="col-2">
                      <p class="card-description">
                        <b>Address Details</b>
                      </p>
                    </div>
                    <!-- <div class="col-md-10">
                      <span class="card-description" style="font-size: 12px">
                        * If any detail not found click to add.
                      </span>
                      <a href="<?= base_url('crm/add_zone') ?><?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-success">
                          <i class="mdi mdi-plus"></i> Add Zone
                      </a>
                      <a href="<?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-primary">
                          <i class="mdi mdi-plus"></i> Add District
                      </a>
                      <a href="<?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-warning">
                          <i class="mdi mdi-plus"></i> Add Town
                      </a>
                      <a href="<?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-info">
                          <i class="mdi mdi-plus"></i> Add State
                      </a>
                    </div> -->
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address</label>
                        <input name="lead_address" type="text" class="form-control" placeholder="Full Address" required="" >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode</label>
                         <?php echo form_input(['name' => 'pincode' , 'type' => 'text' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label class="col-9" for="exampleInputCity1">Zone</label>
                        
                        <select name="zone" class="form-control form-control-lg"  >
                          <option value="0">Select a Zone</option>
                            <?php 
                              foreach($zone as $zone)
                              { 
                                echo '<option value="'.$zone->zone_id.'">'.$zone->zone_name.'</option>';
                              }
                            ?>
                        </select>
                      </div>
                    </div> -->
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">State</label>
                        <select name="state" id="state" class="form-control form-control-lg"  >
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
                    
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">City / District</label>
                        <select name="city"  id="city" class="form-control form-control-lg"  >
                          <option value="0">Select City</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Town</label>
                        <select name="town" id="town" class="form-control form-control-lg"  >
                          <option value="0">Select Town</option>
                        </select>
                      </div>
                    </div>
                    
                  </div>
                  <hr>
                  <p class="card-description">
                      <b>Service Details</b>
                    </p>
                  
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Service Provider Name</label>
                        <select name="service_pro"  id="service_pro" class="form-control form-control-lg"  required="">
                          <option value="0">Select Service Provider</option>
                          <?php foreach ($service_provider as $data): ?>
                            <option value="<?= $data->sp_id?>"><?= ucfirst($data->sp_company)?></option>
                          <?php endforeach ?>
                        </select>
                      </div>
                    </div>
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Technician Name</label>
                         <?php echo form_input(['name' => 'technician' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "" , 'value' => set_value('technician')  ]) ?>
                      </div>
                    </div> -->
                  </div>
                  <!-- <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Distributor Name</label>
                        <select name="dealer"  id="dealer" class="form-control form-control-lg"  >
                          <option value="">Select Distributor</option>
                          <?php foreach ($distri as $data): ?>
                            <option value="<?= $data->deal_id?>"><?= ucfirst($data->deal_company)?></option>
                          <?php endforeach ?>
                        </select>                      
                      </div>
                    </div>
                  </div> -->
                  <div class="row pl-3">
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Installation</label>
                         <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="installation" value="Installation" class="form-check-input" required=""> Installation
                            <i class="input-helper"></i></label>
                          </div>
                      </div>
                    </div> -->
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Complaint</label>
                        <div class="form-group">
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="1" value="Installation" required> Installation
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="1" value="Electrical"> Electrical Problem
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="2" value="Leakage"> Leakage Issue
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="3" value="Filter Problem"> Filter Problem
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="4" value="Machine Stop"> Machine Stop
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="5" value="other"> Others
                            <i class="input-helper"></i></label>
                          </div>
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

      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
      <!-- End custom js for this page-->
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

      <script src="<?= base_url()?>assets/select/chosen.jquery.js" type="text/javascript"></script>
      <script src="<?= base_url()?>assets/select/docsupport/prism.js" type="text/javascript" charset="utf-8"></script>
      <script src="<?= base_url()?>assets/select/docsupport/init.js" type="text/javascript" charset="utf-8"></script>

      <script>
  const today = new Date().toISOString().split('T')[0];

  document.querySelectorAll('.no-future-date').forEach(input => {
    input.max = today;
  });
</script>

<script>
  const todays = new Date();
  const maxDate = todays.toISOString().split('T')[0];

  const minDateObj = new Date();
  minDateObj.setDate(todays.getDate() - 3); // last 3 days incl. today
  const minDate = minDateObj.toISOString().split('T')[0];

  document.querySelectorAll('.last-3-days').forEach(input => {
    input.min = minDate;
    input.max = maxDate;
  });
</script>


</body>
</html>
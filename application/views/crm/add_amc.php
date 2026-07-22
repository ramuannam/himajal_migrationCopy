
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add New AMC Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add New AMC</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Enter AMC Details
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
                  <?php echo form_open_multipart('common/add_amc') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Select Customer</label>
                        <select class="form-control" required="" name="customer">
                          <option value="">Select Customer</option>
                          <?php foreach ($customer as $data): ?>
                            <option value="<?= $data->cus_id ?>"><?= $data->cus_id ?> - <?= $data->cus_name ?></option>  
                          <?php endforeach ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">AMC Start Date</label>
                        <input name="amc_date" type="date" class="form-control last-3-days" placeholder="AMC Date" >
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">AMC Value</label>
                        <select class="form-control" required="" name="plan">
                          <option value="">Select AMC</option>
                          <?php foreach ($ap as $ap): ?>
                            <option value="<?= $ap->ap_name ?>"><?= $ap->ap_name ?></option>
                          <?php endforeach ?>
                          <!-- <option value="1">Plan 1 - 999</option>
                          <option value="2">Plan 2 - 4999</option> -->
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Machine Name </label>
                        <?php echo form_input(['name' => 'machine' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Machine Details" , 'value' => set_value('machine')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Machine Details <a href="" data-toggle="modal" data-target="#m_modal_1">Add Item</a> | <a href="" data-toggle="modal" data-target="#m_modal_2">View Item</a> </label>
                        <?php foreach ($amc_items as $data): ?>
                        <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="amc_item[]" value="<?= $data->ait_id?>" class="form-check-input"> <?= $data->ait_name ?>
                            <i class="input-helper"></i></label>
                        </div>  
                        <?php endforeach ?>
                        
                        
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

<script>
  const today = new Date();
  const maxDate = today.toISOString().split('T')[0];

  const minDateObj = new Date();
  minDateObj.setDate(today.getDate() - 3); // last 3 days incl. today
  const minDate = minDateObj.toISOString().split('T')[0];

  document.querySelectorAll('.last-3-days').forEach(input => {
    input.min = minDate;
    input.max = maxDate;
  });
</script>


</body>

</html>
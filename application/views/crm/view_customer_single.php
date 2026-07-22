
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">View Customer Data</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">VIew Customer Data</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                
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
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <?= form_hidden('cus_id', $cus->cus_id ) ?>
                        <label for="exampleInputPassword4">Phone - <?= $cus->cus_phone ?></label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Purchase Date - <?= $cus->cus_pro_purchase ?></label>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Name - <?= $cus->cus_name ?></label>
                        
                      </div>
                    </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Product Bar Code - <?= $cus->cus_pro_barcode ?></label>
                        
                      </div>
                    </div>
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Email address</label>
                        <?php echo form_input(['name' => 'own_email' , 'type' => 'email' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Email" , 'value' => set_value('own_email', $cus->cus_email)  ]) ?>
                      </div>
                    </div> -->
                  </div>
                  <div class="row">
                    
                    
                  </div>

                  <hr>
                  <div class="row">
                    <div class="col-12">
                      <p class="card-description">
                        <b>Change Barcode </b>
                      </p>
                      <?php echo form_open('common/change_customer_barcode/'.$cus->cus_id) ?> 
                                      <div class="row">
                                        <div class="col-md-5">
                                          <select class="form-control" name="barcode" id="barcode" tabindex="2">
                                            <option value="">Select Barcode</option>
                                            <?php foreach ($get_barcodes as $bar): ?>
                                              <option value="<?= $bar->bar_barcode ?>"><?= $bar->bar_barcode ?></option>  
                                            <?php endforeach ?>
                                          </select>
                                        </div>
                                        <div class="col-md-5">
                                          <?php echo form_input(['name' => 'remark', 'required' => '' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Remark" , 'value' => set_value('remark')  ]) ?>
                                        </div>
                                        <div class="col-md-2">
                                          <button type="submit" class="btn btn-success mr-2">Submit</button>
                                        </div>
                                      </div>
                                      
                                  </form>
                    </div>
                  </div>

                  <hr>
                  <div class="row">
                    <div class="col-12">
                      <?php $changed_bar = $this->adminmodel->view_changed_barcodes_of_customer($cus->cus_id);  ?>
                                      


                    <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th> Old Barcode</th>
                          <th>Changed To</th>
                          <th>Remark</th>
                          <th>Changed On</th>                         
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($changed_bar as $cb): ?>
                          <tr>
                            <td><?= $cb->cb_old_bar ?></td>
                            <td><?= $cb->cb_new_bar ?></td>
                            <td><?= $cb->cb_remark ?></td>
                            <td><?= $cb->cb_change_date ?></td>
                          </tr>
                        <?php endforeach ?>
                      </tbody>
                    </table>
                  </div>


                    </div>
                  </div>
                  
                  
                  <!-- <hr>
                  <p class="card-description">
                      <b>Service Details</b>
                    </p>
                  
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Distributor Name</label>
                        <select name="dealer"  id="dealer" class="form-control form-control-lg"  >
                          <option value="<?= $cus->deal_id ?>"><?= $cus->deal_company?></option>
                          <option value="">Select Distributor</option>
                          <?php foreach ($distri as $data): ?>
                            <option value="<?= $data->deal_id?>"><?= ucfirst($data->deal_company)?></option>
                          <?php endforeach ?>
                        </select>                      
                      </div>
                    </div>
                  </div> -->
                 
                  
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
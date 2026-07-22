
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Edit Customer Complaint</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Edit Customer Complaint</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Edit Customer Complaint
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
                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-6">
                            <p class="card-description">Customer Name - <b><?= $cus->cus_name?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Phone - <b><?= $cus->cus_name?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Email - <b><?= $cus->cus_email?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Address - <b><?= $cus->cus_address?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Pincode - <b><?= $cus->cus_pincode?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Product Code - <b><?= $cus->cus_pro_barcode?></b></p>
                          </div>
                        </div>
                      </div>                      
                    </div>
                    <h4 class="card-title">Companints / Grievances</h4>
                    <?php echo form_open('crm/edit_complaint_details') ?> 

                    <p class="card-description">
                      Change Customer Complaint/Grievance Details
                    </p>
                    <p class="card-description">Complaint - <b><?= $comp->cus_gri_grievance ?></b></p>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <?= form_hidden('cus_gri_id', $comp->cus_gri_id) ?>
                          <label class="col-sm-3 col-form-label">Change Service Provider</label>
                          <div class="col-sm-9">
                            <select class="form-control" name="service_provider" required="">
                              <option value="<?= $comp->sp_id ?>"><?= ucfirst($comp->sp_contact_name)?> (<?= $comp->sp_company ?>)</option>
                              <option value="">Change Service Provider </option>
                              <?php foreach ($service_provider as $data) { ?>
                                <option value="<?= $data->sp_id?>"><?= ucfirst($data->sp_contact_name)?> (<?= $data->sp_company?>) </option>
                              <?php } ?>
                            </select>
                            
                          </div>
                        </div>
                      </div>
                      <!-- <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputCity1">Complaint</label>
                          <div class="form-group">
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
                      <div class="col-md-8">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Complaint / Grievance Remark</label>
                          <div class="col-sm-9">
                            <?php echo form_textarea(['name' => 'grievance' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add complaint / grievance" , 'value' => set_value('grievance')  ]) ?>
                            
                          </div>
                        </div>
                      </div> -->
                      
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
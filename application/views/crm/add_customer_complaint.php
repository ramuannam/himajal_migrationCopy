<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
 
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Customer Complaint</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Register Customer Complaint</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Register Customer Complaint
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
                    <?php echo form_open('crm/add_complaint_details') ?> 

                    <p class="card-description">
                      Add Customer Complaint/Grievance Details
                    </p>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <?= form_hidden('cus_id', $cus_id) ?>

                          <!-- <label class="col-sm-3 col-form-label">Assign Service Provider</label>
                          <div class="col-sm-3">
                            <select class="form-control" name="service_provider" required="">
                              <option value="">Select Service Provider </option>
                              <?php foreach ($service_provider as $data) { ?>
                                <option value="<?= $data->sp_id?>"><?= ucfirst($data->sp_contact_name)?> (<?= $data->sp_company?>) </option>
                              <?php } ?>
                            </select>
                            
                          </div> -->
                          <label class="col-sm-3 col-form-label">Complaint Date</label>
                          <div class="col-sm-3">
                            <?php echo form_input(['name' => 'comp_date','min' => '', 'max' => '' ,  'id' => 'txtDate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => 'comp_date'  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                      <div class="form-group">
                        <label for="exampleInputCity1">Complaint</label>
                        <div class="form-group">
                          <?php foreach ($cct as $cct): ?>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="<?= $cct->cct_id ?>" value="<?= $cct->cct_name ?>"><?= $cct->cct_name ?>
                            <i class="input-helper"></i></label>
                          </div>
                          <?php endforeach ?>
                          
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
        // Function to get the date of 3 days ago
        function getThreeDaysAgo() {
            const today = new Date();
            today.setDate(today.getDate() - 8);
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, '0');
            const day = today.getDate().toString().padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Set the 'min' attribute of the date input to three days ago
        document.getElementById('txtDate').min = getThreeDaysAgo();

        // Set the 'max' attribute of the date input to today
        document.getElementById('txtDate').max = new Date().toISOString().split('T')[0];
    </script>
</body>

</html>
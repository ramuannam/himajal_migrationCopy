
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">All Service Provider</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">All Service Provider</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                List of all registered service providers.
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
                  <p class="card-description">
                    
                  </p>
                  <div class="collapse show" id="">
                              <div class="card-body pd-t-0 pd-b-20">
                                <?php echo form_open_multipart('crm/view_complaint_between_dates_of_service_provider') ?> 
                                <div class="row row-xs clearfix">
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">Select Service Provider</label>
                                       <select name="service_pro"  id="service_pro" class="form-control form-control-lg"  required="">
                                        <option value="0">Select Service Provider</option>
                                        <?php foreach ($service_provider as $data): ?>
                                          <option value="<?= $data->sp_id?>"><?= ucfirst($data->sp_company)?></option>
                                        <?php endforeach ?>
                                       </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">Start Date</label>
                                       <?php echo form_input(['name' => 'sdate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('sdate')  ]) ?>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">End Date</label>
                                       <?php echo form_input(['name' => 'edate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('edate')  ]) ?>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <button type="submit" class="btn btn-success mr-2">Search</button>
                                    </div>
                                 </div>
                                 </form>
                              </div>
                  </div>
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Status</th>
                          <th>Company Name</th>
                          <th>Username</th>
                          <th>Contact Person</th>
                          <th>Open Complaints</th>
                          <th>Closed Complaints</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($service_provider as $data ) { ?>
                        <tr>
                          
                          <td><?= $data->sp_id ?></td>
                          <td>
                            <?php if ($data->sp_status) { ?>
                              <label class='badge badge-success'>Active</label>
                            <?php }else {  ?>
                              <label class='badge badge-warning'>Inactive</label>
                            <?php } ?>
                          </td>
                          <td><?= $data->sp_company ?> </td>
                          <td><?= $data->sp_username  ?> </td>
                          <td><?= $data->sp_contact_name ?> </td>
                          <td>
                            <?php 
                                $session = $this->adminmodel->view_financial_year();
                                $d = $this->db->select('* ')
                                       ->from('cus_grievance')
                                       ->where('cus_gri_service_pro' , $data->sp_id)
                                       ->where('cus_gri_status_service' , '0')
                                       ->where('cus_gri_date >=', $session->fy_start_date)
                                       ->where('cus_gri_date <=', $session->fy_end_date)   
                                       ->where('cus_gri_cancel' , '1') 
                                       ->get();

                                  $open = $d->num_rows();
                            ?>
                            <?= $open ?>
                          </td>
                          <td>
                            <?php 
                                $session = $this->adminmodel->view_financial_year();
                                $d = $this->db->select('* ')
                                       ->from('cus_grievance')
                                       ->where('cus_gri_service_pro' , $data->sp_id)
                                       ->where('cus_gri_status_service' , '1')
                                       ->where('cus_gri_date >=', $session->fy_start_date)
                                       ->where('cus_gri_date <=', $session->fy_end_date)    
                                       ->get();

                                  $close = $d->num_rows();
                            ?>
                            <?= $close ?>
                          </td>                          
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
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
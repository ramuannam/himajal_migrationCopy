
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
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          <th>Action</th>
                          <th>ID</th>
                          <th>Status</th>
                          <th>Company Name</th>
                          <th>Username</th>
                          <th>Contact Person</th>
                          <th>Phone Number</th>
                          <th>Secondary Number</th>
                          <th>Email</th>
                          <th>Address</th>
                          <th>Pincode</th>
                          <th>Date Added</th>
                          <th>Remarks</th>
                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($service_provider as $data ) { ?>
                        <tr>
                          <td>
                            <?php $emp_role = $this->session->userdata('emp_role'); 
                              if ($emp_role == 3) { ?>
                              Not Allowed
                            <?php } else { ?>
                              <div class="btn-group ">
                                       <div class="btn-group">
                                          <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Manage</button>
                                          <div class="dropdown-menu">
                                             <a class="dropdown-item tx-13" href="<?= base_url('crm/edit_service_provider/'.$data->sp_id)?>">
                                    Edit Details </a>
                                  <?php if ($data->sp_status == '1') { ?>
                                     <a class="dropdown-item tx-13" href="<?= base_url('crm/inactive_service_provider/'.$data->sp_id)?>">
                                      Make Inactive</a>
                                  <?php } else { ?>
                                      <a class="dropdown-item tx-13" href="<?= base_url('crm/activate_service_provider/'.$data->sp_id)?>">
                                      Activate</a>
                                  <?php } ?> 
                                          </div>
                                       </div>
                                    </div>
                          <?php } ?>
                              
                          </td>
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
                          <td><?= $data->sp_phone ?></td>
                          <td><?= $data->sp_phone2?></td>
                          <td><?= $data->sp_email ?></td>
                          <td><?= $data->sp_address ?></td>
                          <td><?= $data->sp_pincode ?></td>
                          <td><?= $data->sp_start_date ?></td>
                          <td><?= $data->sp_remark ?></td>                          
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
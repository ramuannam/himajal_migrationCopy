
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">View Leads</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Leads</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Leads Details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>Lead ID</th>
                          <th>Name</th>
                          <th>Cont. No.</th>
                          <th>Email</th>
                          <th>Demo Status</th>
                          <th>Demo Remark</th>
                          <th>Lead Status</th>
                          <th>Close Reason</th>
                          <th>Address</th>
                          <th>State</th>
                          <th>City</th>
                          <th>Town</th>
                          <th>Lead Source</th>
                          <th>Lead For Product</th>
                          <th>Using Water Purifier</th>
                          <th>Old Brand</th>
                          <th>Lead type</th>
                          <th>Lead Date</th>
                          <!-- <th>Follow Up Date</th> -->
                          <th>Remark</th>
                          <th>Action</th>                         
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($data as $data ) { ?>
                        <tr>
                         
                          <td><?= $data->lead_id ?> </td>
                          <td><?= $data->own_name ?> </td>
                          <td><?= $data->own_phone ?></td>
                          <td><?= $data->own_email ?></td>
                          <td>
                            <?php if ($data->lead_demo_done == '0'): ?>
                              <?php if ($data->lead_send_assign == '0'): ?>
                                <span class="btn btn-sm btn-warning me-3">DEMO Not Initiated</span> 
                              <?php else: ?>
                                <span class="btn btn-sm btn-pink me-3">DEMO Requested</span>
                              <?php endif ?> 
                            <?php else: ?>
                              <span class="btn btn-sm btn-success me-3">DEMO Complete</span>
                            <?php endif ?>
                          </td>
                          <td><?= $data->lead_demo_remark ?></td>
                          <td>
                            <?php if ($data->lead_closed == '1'): ?>
                                <span class="btn btn-sm btn-danger me-3">Lead Closed</span> 
                            <?php else: ?>
                                <?php $check_if_cus = $this->adminmodel->view_customer_by_lead($data->lead_id) ?>
                                <?php if ($data->lead_sale_done == '1'): ?>
                                  <span class="btn btn-sm btn-success me-3">
                                    Sale Done
                                    <?php if ($check_if_cus): ?>
                                      Customer ID - <?= $check_if_cus->cus_id ?>
                                    <?php endif ?>
                                  </span>
                                <?php else: ?>
                                  <span class="btn btn-sm btn-success me-3">Open</span>
                                <?php endif ?>
                              
                            <?php endif ?>
                          </td>
                          <td><?= $data->lead_close_remark ?></td>
                          <td><?= $data->lead_address ?> - <?= $data->lead_pincode ?></td>
                          <td><?= $data->state_name ?></td>
                          <td><?= $data->city_name ?></td>
                          <td><?= $data->town_name ?></td>
                          <td><?= $data->lead_source ?></td>
                          <td><?= $data->lead_pro_name ?></td>
                          <td><?= $data->lead_using_ro ?></td>
                          <td><?= $data->lead_old_brand ?></td>
                          <td><?= $data->lead_type ?></td>
                          <td><?= $data->lead_date ?></td>
                          <!-- <td><?= $data->lead_followup_date ?></td> -->
                          <td><?= $data->lead_remark ?></td>
                          <td>
                              <div class="btn-group ">
                                <div class="btn-group">
                                  <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Manage</button>
                                  <div class="dropdown-menu">
                                    <!-- <?php if ($data->lead_send_assign == '1' && $data->lead_demo_done == '1'): ?>
                                      <a class="dropdown-item tx-13" href="#">Demo Already Assigned</a>
                                    <?php endif ?> -->
                                    
                                    <a class="dropdown-item tx-13" href="<?= base_url('assign/lead_status/'.$data->lead_id)?>">View Status</a>
                                  </div>
                                </div>
                              </div>
                              <!-- <div class="btn-group ">
                                <button type="button" class="btn btn-success dropdown-toggle btn-xs" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Manage
                                </button>
                                <div class="dropdown-menu">
                                  <a class="dropdown-item" href="<?= base_url('crm/add_action/'.$data->lead_id)?>">
                                    <i class="fa fa-history fa-fw"></i>Add Follow Up</a>
                                  <div class="dropdown-divider"></div>
                                  <a class="dropdown-item" href="<?= base_url('crm/lead_status/'.$data->lead_id)?>">
                                    <i class="fa fa-check text-success fa-fw"></i>View Status</a>
                                  <a class="dropdown-item" href="<?= base_url('crm/add_lead_as_customer/'.$data->lead_id)?>">
                                    <i class="fa fa-check text-success fa-fw"></i>Convert As Customer</a>
                                  <a class="dropdown-item" href="<?= base_url('crm/delete_lead/'.$data->lead_id)?>" onClick = 'return doconfirm();'>
                                    <i class="fa fa-check text-success fa-fw"></i>Delete Lead</a>
                                </div>
                              </div> -->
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
            order: [[0, 'desc']],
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
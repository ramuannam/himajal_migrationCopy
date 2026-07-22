
            <!--/ Page Header End -->  
            <!--================================-->
            <!-- Page Inner Start -->
            <!--================================-->
            <div class="page-inner">
               <!--================================-->
               <!-- Main Wrapper Start -->
               <!--================================-->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Employee</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('hr/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="#">Tables</a>
                        <span class="breadcrumb-item active">View Employee</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Order Return
                              </h4>
                           </div>
                           <div class="card-body collapse show" style="overflow-x:scroll;">
                              <table id="myTable" class="table table-responsive-sm">
                                 <thead>
                                    <tr>
                                      <th>Emp.ID.</th>                          
                                      <th>Username</th>
                                      <th>Name</th>
                                      <th>Email</th>
                                      <th>Profile</th>
                                      <th>Access As</th>
                                      <!-- <th>Address</th> -->
                                      <!-- <th>View</th> -->
                                      <th>Action</th>
                                      <!-- <th>Upload Document</th> -->
                                      <th>Status</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                   <?php foreach ($emp_all as $data ) { ?>
                        <tr>
                          <td class="py-1"><?= $data->emp_id ?></td>
                          <td><?= $data->emp_username ?> </td>
                          <td><?= $data->emp_name ?> </td>
                          <td><?= $data->emp_email ?></td>
                          <td><?= $data->emp_designation?></td>
                          <td><?= $data->job_profile_name?></td>
                          <td>
                            <?php if ($this->session->userdata('emp_role') == 4): ?>
                              <a href="<?= base_url('hr/view_emp_edit/'.$data->emp_id) ?>" class="btn btn-primary btn-xs">Edit</a>
                            <?php else: ?>
                              <a href="<?= base_url('hr/view_emp_edit/'.$data->emp_id) ?>" class="btn btn-primary btn-xs">Edit</a>
                            <?php endif ?>
                            
                          </td>
                          <!-- <td>
                            <?php if ($this->session->userdata('emp_role') == 4): ?>
                              <?php echo form_open('hr/upload_document') ?> 
                              <?php echo form_hidden('single_id' , $data->emp_id ) ?>
                              <button type="submit" class="btn btn-success btn-xs">Upload</button>
                            </form>
                            <?php else: ?>
                              <p>DOCUMENT</p>
                            <?php endif ?>
                            
                          </td> -->
                          <td>
                            <?php if ($data->emp_status == '1') { ?>
                              <a href="<?= base_url('hr/inactivate_emp/'.$data->emp_id) ?>" class="btn btn-success btn-xs">Active</a>
                            <?php } elseif($data->emp_status == '0') { ?>
                              <a href="<?= base_url('hr/activate_emp/'.$data->emp_id) ?>" class="btn btn-danger btn-xs">Inactive</a>
                            <?php } ?>
                            
                          </td>
                        </tr>
                        <?php } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <!--/ Basic Table End -->
                               
                  </div>
               </div>
               <!--/ Main Wrapper End -->
            </div>
            <!--/ Page Inner End -->
            <!--================================-->
            <!-- Page Footer Start -->  
            <!--================================-->
            <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2019 | All rights reserved. | Created By <a href="http://themeforest.net/user/colorlibcode" target="_blank">ColorlibCode</a></p>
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
      <!--================================-->
      <!-- Setting Sidebar Start -->
      <!--================================-->   
      
      <!--/ Demo Sidebar End  -->
      <!-- Footer Script -->
      <!--================================-->
      <script src="<?= base_url('')?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url('')?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url('')?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/pace/pace.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/countup/counterup.min.js"></script>      
      <script src="<?= base_url('')?>assets/plugins/waypoints/waypoints.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/irregular-data-series.js"></script>
      <script src="<?= base_url('')?>assets/plugins/google-chart/google-chart.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.pie.js"></script>
      <script src="<?= base_url('')?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
      <script src="<?= base_url('')?>assets/js/dashboard/analytics-dashboard-init.js"></script>
      <script src="<?= base_url('')?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url('')?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url('')?>assets/js/app.js"></script>
      <script src="<?= base_url('')?>assets/js/custom.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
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

   </body>
</html>
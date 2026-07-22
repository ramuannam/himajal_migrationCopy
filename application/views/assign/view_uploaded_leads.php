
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
                          <th>Lead Source</th>
                          <th>Ad Name</th>
                          <th>Name</th>
                          <th>Cont. No.</th>
                          <th>Email</th>
                          <th>Last Follow Up</th>
                          <th>Demo Status</th>
                          <th>Demo Remark</th>
                          <th>Lead Status</th>
                          <th>Close Reason</th>
                          <!-- <th>Address</th>
                          <th>State</th>
                          <th>City</th>
                          <th>Town</th> -->
                          
                          <th>Lead For Product</th>
                          <th>Using Water Purifier</th>
                          <th>Old Brand</th>
                          <th>Lead type</th>
                          <th>Lead Date</th>
                          <th>Lead Source</th>
                          <th>Remark</th>                       
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($leads as $data ) { ?>
                        <tr>
                          <td><?= $data->lead_id ?> </td>
                          <td>
                            <?php if ($data->lead_emp_id): ?>
                                <?= $data->lead_emp_id ?>    
                            <?php else: ?>
                              <?php echo form_open('assign/assign_cre') ?>
                              <?php echo form_hidden('lead_id',$data->lead_id ) ?>
                                <div style="width: 200px;">
                                  <div style="float: left; width: 100px;">
                                    <select class="form-control" name="cre" required="">
                                      <option value="">Assign CRE</option>
                                      <?php foreach ($cre as $cred): ?>
                                        <option value="<?= $cred->emp_id ?>"><?= $cred->emp_name ?></option>
                                      <?php endforeach ?>
                                    </select>  
                                  </div>
                                  <div style="float: left; width: 100px; padding: 2px;">
                                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                                  </div>                                  
                                </div>
                              </form>
                            <?php endif ?>
                          </td>
                          <td><?= $data->lead_adname ?></td>
                          <td><?= $data->own_name ?> </td>
                          <td><?= $data->own_phone ?><br>
                              <?php if ($data->own_phone2): ?>
                              Secondary No: <?= $data->own_phone2 ?>
                              <?php endif ?>
                          </td>
                          <td><?= $data->own_email ?></td>
                          <td>
                            <?php $lastfollow = $this->adminmodel->get_last_followup_of_lead($data->lead_id);  ?>
                            <?php if ($lastfollow): ?>
                              <?= date('d-m-Y', strtotime($lastfollow->action_date)) ?>
                            <?php else: ?>
                              <span style="color: red;">No Follow Ups</span>  
                            <?php endif ?>
                            
                          </td>
                          <td>
                            <?php if ($data->lead_demo_done == '0'): ?>
                              <?php if ($data->lead_send_assign == '0'): ?>
                                <span class="btn btn-sm btn-warning me-3">DEMO Not Initiated</span> 
                              <?php else: ?>
                                <span class="btn btn-sm btn-pink me-3">DEMO Requested</span>
                              <?php endif ?> 
                            <?php elseif ($data->lead_demo_done == '1'): ?>
                              <span class="btn btn-sm btn-success me-3">DEMO Complete</span>
                            <?php else: ?>
                              <span class="btn btn-sm btn-danger me-3">DEMO Cancelled</span>
                            <?php endif ?>
                          </td>
                          <td><?= $data->lead_demo_remark ?></td>
                          <td></td>
                          <td><?= $data->lead_close_remark ?></td>
                          <!-- <td><?= $data->lead_address ?> - <?= $data->lead_pincode ?></td>
                          <td><?= $data->state_name ?></td>
                          <td><?= $data->city_name ?></td>
                          <td><?= $data->town_name ?></td> -->
                          
                          <td><?= $data->lead_pro_name ?></td>
                          <td><?= $data->lead_using_ro ?></td>
                          <td><?= $data->lead_old_brand ?></td>
                          <td><?= $data->lead_type ?></td>
                          <td><?= $data->lead_date ?></td>
                          <td><?= $data->lead_source ?></td>
                          
                          <td><?= $data->lead_remark ?></td>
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
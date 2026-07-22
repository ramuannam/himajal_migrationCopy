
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
                          
                          <th>Not ID | Lead ID</th>
                          <th>Name</th>
                          <th>Cont. No.</th>
                          <th>Email</th>
                          <th>CRE</th>
                          <th>Current Demo Provider</th>
                          <th>Previous Changes</th>
                          <th>Edit</th>
                          <th>Demo Status</th>
                          <th>Demo Remark</th>
                          <th>Postponed</th>
                          <th>Postpone Reason</th>
                          <th>Assign To</th>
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
                          <th>Follow Up Date</th>
                          <th>Time</th>  
                          <th>Remark</th>                   
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($data as $data ) { ?>
                        <tr>
                         
                          <td><?= $data->action_id ?> | <?= $data->lead_id ?> </td>
                          <td><?= $data->own_name ?> </td>
                          <td><?= $data->own_phone ?></td>
                          <td><?= $data->own_email ?></td>
                          <td>
                            <?php $cre = $this->adminmodel->view_single_emp($data->action_creator) ?>
                            <?= $cre->emp_name ?>
                          </td>
                          <td>
                            <?php $demo = $this->adminmodel->view_single_emp($data->action_receiver) ?>
                            <?= $demo->emp_name ?>
                          </td>
                          <td>
                            <?php $changed = $this->adminmodel->view_lead_action_emp($data->action_id) ?>
                            <?php foreach ($changed as $change ): ?>
                                <?= $change->emp_name ?> <br> 
                            <?php endforeach ?>
                          </td>
                          <td>
                            <?php if ($data->lead_demo_done == '1'): ?>
                              <a href="#" class="btn btn-sm btn-info">Demo Complete</a>
                            <?php else: ?>
                              <a href="<?= base_url("assign/edit_action_emp/".$data->action_id) ?>" class="btn btn-sm btn-warning">Edit</a>
                            <?php endif ?>
                            
                          </td>
                          <td>
                            <!-- <?php if ($data->lead_demo_done == '0'): ?>
                              <?php if ($data->lead_send_assign == '0'): ?>
                                <span class="btn btn-sm btn-warning me-3">DEMO Not Initiated</span> 
                              <?php else: ?>
                                <span class="btn btn-sm btn-pink me-3">DEMO Requested</span>
                              <?php endif ?> 
                            <?php else: ?>
                              <span class="btn btn-sm btn-success me-3">DEMO Complete</span>
                            <?php endif ?> -->
                            <?php if ($data->action_status == '0'): ?>
                              <a href="#" class="btn btn-warning">Not Complete</a>  
                            <?php else: ?>
                              <a href="#" class="btn btn-success">Completed</a>  
                            <?php endif ?>
                          </td>
                          <td><?= $data->lead_demo_remark ?></td>
                          <td>
                            <?php if ($data->lead_demo_done == '1'): ?>
                              <a href="#" class="btn btn-danger btn-sm">Postpone NA</a>
                            <?php else: ?>
                              <?php if ($data->action_postpone == 0) { ?> 
                                    <a href="" data-toggle="modal" data-target="#exampleModal1<?= $data->action_id  ?>" class="btn btn-danger btn-sm">Postpone</a>
                                 <?php } else { ?>
                                    <a href="" data-toggle="modal" data-target="#exampleModal1<?= $data->action_id  ?>" class="btn btn-sm btn-warning">Postponed Again</a>
                              <?php } ?>
                            <?php endif ?>
                            
                          </td>
                          <td>
                                  <?php if ($data->action_postpone == 1) : ?>
                                      <?php $postpone_data = $this->adminmodel->view_action_postpone_of_action($data->action_id);  ?>
                                      <?php foreach ($postpone_data as $pd): ?>
                                        <p class="mb-0">Postpone By - <?= $pd->emp_name ?> | Reason - <?= $pd->lap_reason ?> | New Date - <?= $pd->lap_date ?> | Postponed On - <?= $pd->lap_datetime ?> </p>  
                                      <?php endforeach ?>
                                  <?php else: ?>
                                      
                                  <?php endif ?>
                          </td>
                          <td>
                            <?php $assign = $this->adminmodel->view_single_emp($data->action_receiver) ?>
                            <?= $assign->emp_name ?>
                          </td>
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
                          <td><?= $data->action_date ?></td>
                          <td><?= $data->action_time ?></td>
                          <td><?= $data->action_text ?></td>
                              <div class="modal fade" id="exampleModal1<?= $data->action_id  ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                  <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                      <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Add Reason</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                          <span aria-hidden="true">&times;</span>
                                                        </button>
                                                      </div>
                                                      <div class="modal-body">
                                                            <div class="row">
                                                              <div class="col-md-12">
                                                                  <?php echo form_open_multipart('common/add_demo_postpone_reason/'.$data->action_id ) ?>
                                                                      
                                                                      <div class="form-group row">
                                                                        <label class="col-sm-12 col-form-label">Postpone New Date</label>
                                                                        <div class="col-sm-12">
                                                                          <?php echo form_input(['name' => 'date' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Postpone Date" , 'value' => set_value('date')  ]) ?>
                                                                        </div>
                                                                      </div>
                                                                      
                                                                      <div class="form-group row">
                                                                        <label class="col-sm-12 col-form-label">Postpone Reason</label>
                                                                        <div class="col-sm-12">
                                                                          <?php echo form_input(['name' => 'reason' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Postpone Reason" , 'value' => set_value('reason')  ]) ?>
                                                                        </div>
                                                                      </div>
                                                                  
                                                                  <div class="form-group row">
                                                                    <div class="col-sm-9"> 
                                                                    <button class="btn btn-danger">Submit</button>
                                                                    </div>
                                                                  </div>
                                                                  </form>
                                                              </div>
                                                            </div>
                                                            
                                                      </div>
                                                      <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                      </div>
                                                    </div>
                                                  </div>
                        </div>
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

      <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
    $('#myTable').DataTable( {
      "lengthMenu": [[ 50, 100, -1], [50, 100, "All"]],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]

    } );
} );
  </script>
      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
</body>

</html>

      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20"> Lead Follow Ups </h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active"> Lead Follow Up</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Lead Follow Up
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
                          <th>ID</th>
                          <th>Action</th>
                          <th>Client Name</th>                          
                          <th>Address</th>
                          <th>Phone</th>
                          <th>Source</th>
                          <th>Notification</th>
                          <th>Action</th>
                          <th>Remark For</th>
                          <th>Meet/Call Date</th>
                          <th>Meet/Call Time</th>
                          <th>Demo Remark</th>
                          
                        </tr>
                      </thead>
                        <?php foreach ($remark as $not ) { ?>
                          
                              <tr>
                                <td><?= $not->action_id ?></td>
                                <td>
                                 
                                    <!-- <a href="<?= base_url('cre/complete_lead_action/'.$not->action_id) ?>" class="btn btn-warning"  data-toggle="modal" data-target="#exampleModal<?= $not->action_id ?>">Complete</a>  -->
                                    <div class="btn-group ">
                                      <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Manage</button>
                                        <div class="dropdown-menu">

                                          
                                            <!-- <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModal2<?= $not->action_id ?>">Update Status</a> -->
                                         

                                          <a class="dropdown-item tx-13" href="<?= base_url('cre/lead_status/'.$not->lead_id)?>">View Status</a>
                                          <?php if ($not->lead_closed == '1'): ?>
                                            <a class="dropdown-item tx-13" href="#">Lead Closed</a>
                                            <?php if ($not->action_status == '0'): ?>
                                              <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModal2<?= $not->action_id ?>">Update Status</a>
                                            <?php endif ?>
                                          <?php else: ?>

                                              <?php if ($not->action_status == '0'): ?>
                                                <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModal2<?= $not->action_id ?>">Update and Close</a>
                                                <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModalcon<?= $not->action_id ?>">Update and Convert to Customer</a>
                                                <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModal3<?= $not->action_id ?>">Update and Add Follow</a>
                                              <?php else: ?>
                                               <!--  <a class="dropdown-item tx-13" href="<?= base_url('cre/add_action/'.$not->lead_id)?>">Follow</a> -->
                                              <?php endif ?>
                                              
                                              <!-- <?php if ($not->lead_send_assign == '1'): ?>
                                                <?php if ($not->lead_demo_done == '1'): ?>
                                                  <a class="dropdown-item tx-13" href="#">Demo Completed</a>
                                                <?php else: ?>
                                                  <a class="dropdown-item tx-13" href="#">In Assign Panel</a>
                                                <?php endif ?>
                                              <?php else: ?>
                                                  <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModal1<?= $not->lead_id ?>">Send To Assign</a>
                                              <?php endif ?>
                                              
                                              <?php if ($not->action_status == '0'): ?>
                                                <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModal2<?= $not->action_id ?>">Update Status</a>
                                              <?php else: ?>
                                                <a class="dropdown-item tx-13" href="<?= base_url('cre/add_action/'.$not->lead_id)?>">Follow</a>
                                              <?php endif ?>
                                              
                                              
                                              <?php if ($not->lead_convert_customer == '1'): ?>
                                                <a class="dropdown-item tx-13" href="#">Converted To Customer</a>
                                              <?php else: ?>
                                                <a class="dropdown-item tx-13" href="<?= base_url('cre/add_transport_of_lead/'.$not->lead_id)?>">Convert To Customer</a>
                                              <?php endif ?>
                                              
                                              <a class="dropdown-item tx-13" href="" data-toggle="modal" data-target="#exampleModal<?= $not->lead_id ?>">Close Lead</a> -->

                                          <?php endif ?>
                                        </div>
                                        
                                      </div>
                                    </div>
                                    <!-- <a href="<?= base_url('cre/complete_lead_action_follow_up/'.$not->action_id) ?>" class="btn btn-warning">Complete</a> -->  
                                  
                                </td>
                                <td><?= $not->own_name ?> | Lead ID - <?= $not->lead_id ?> </td>
                                <td><?= $not->lead_address ?></td>
                                <td><?= $not->own_phone ?></td>
                                <td><?= $not->lead_source ?></td>
                                <td><?= $not->action_text ?></td>
                                <td><?= $not->action_type ?></td>
                                <td><?= $not->emp_name ?></td>
                                <td><?= $not->action_date ?></td>
                                <td><?= $not->action_time ?></td>
                                <td><?= $not->lead_demo_remark ?></td>
                                
                              <div class="modal fade" id="exampleModal<?= $not->lead_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalLabel">Add Remark</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                          <div class="row">
                                            <div class="col-md-12">
                                                <?php echo form_open_multipart('cre/close_lead/'.$not->lead_id) ?>
                                                <div class="form-group row">
                                                  <div class="col-sm-9"> 
                                                  <select class="form-control" name="close_reason" required="">
                                                    <option value="">Select Closing Reason</option>
                                                    <?php foreach ($reason as $rea): ?>
                                                      <option value="<?= $rea->cr_name?>"><?= $rea->cr_name ?></option>
                                                    <?php endforeach ?>
                                                  </select>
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
                              <div class="modal fade" id="exampleModal1<?= $not->lead_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalLabel">Send to Assign</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                          <div class="row">
                                            <div class="col-md-12">
                                                <?php echo form_open_multipart('cre/send_to_assign/'.$not->lead_id) ?>
                                                <div class="row">
                                                  <div class="col-md-6">
                                                    <div class="form-group row">
                                                      <?php echo form_hidden('action_id', $not->action_id) ?>
                                                      <?php echo form_hidden('lead_id', $not->lead_id) ?>
                                                      <?= form_hidden('action', 'Assign For Demo') ?>
                                                      <label class="col-sm-12 col-form-label">Remark</label>
                                                      <div class="col-sm-12">
                                                        <?php echo form_input(['name' => 'message' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('message')  ]) ?>
                                                      </div>
                                                    </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                    <div class="form-group row">
                                                      <label class="col-sm-12 col-form-label">Call/Meeting Date</label>
                                                      <div class="col-sm-12">
                                                        <input id="dateField" name="date" type="date" min="2014-01-01" class="form-control" required="" />
                                                      </div>
                                                    </div>
                                                  </div>
                                                </div>
                                                <div class="row">
                                                  <div class="col-md-6">
                                                    <div class="form-group row">
                                                      <label class="col-sm-12 col-form-label">Call/Meeting Timings</label>
                                                      <div class="col-sm-12">
                                                        <?php echo form_input(['name' => 'timing' , 'type' => 'time' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Meeting Time" , 'value' => set_value('timing')  ]) ?>
                                                      </div>
                                                    </div>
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
                              <div class="modal fade" id="exampleModal2<?= $not->action_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalLabel">Add Remark</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                          <div class="row">
                                            <div class="col-md-12">
                                                <?php echo form_open_multipart('cre/complete_lead_action_follow_up/'.$not->action_id) ?>
                                                <div class="form-group row">
                                                  <div class="col-sm-9"> 
                                                  <?php echo form_input(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('remark')  ]) ?> 
                                                  </div>
                                                </div>
                                                <div class="form-group row">
                                                  <div class="col-sm-9"> 
                                                  <select class="form-control" name="close_reason" required="">
                                                    <option value="">Select Closing Reason</option>
                                                    <?php foreach ($reason as $rea): ?>
                                                      <option value="<?= $rea->cr_name?>"><?= $rea->cr_name ?></option>
                                                    <?php endforeach ?>
                                                  </select>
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

                              <div class="modal fade" id="exampleModalcon<?= $not->action_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalLabel">Add Remark</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                          <div class="row">
                                            <div class="col-md-12">
                                                <?php echo form_open_multipart('cre/complete_lead_action_follow_up_and_convert_to_cus/'.$not->action_id) ?>
                                                <div class="form-group row">
                                                  <div class="col-sm-9"> 
                                                  <?php echo form_input(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('remark')  ]) ?> 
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

                              <div class="modal fade" id="exampleModal3<?= $not->action_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="exampleModalLabel">Update and Add Follow</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                          <div class="row">
                                            <div class="col-md-12">
                                                <?php echo form_open_multipart('common/adding_action_and_lead_action_follow_up/'.$not->action_id) ?>

                                            <div class="row">
                                              <div class="col-md-12">
                                                <div class="form-group row">
                                                  <label class="col-sm-3 col-form-label">Action Type</label>
                                                  <div class="col-sm-9">
                                                    <?php echo form_input(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('remark')  ]) ?> 
                                                  </div>
                                                </div>
                                              </div>
                                            </div>

                                            <?php echo form_hidden('lead_id', $not->lead_id) ?>
                                            <p class="card-description">
                                              Create New Action notification for the emp
                                            </p>
                                            <div class="row">
                                              <div class="col-md-12">
                                                <div class="form-group row">
                                                  <label class="col-sm-3 col-form-label">Action Type</label>
                                                  <div class="col-sm-9">
                                                    <select name="action" class="form-control">
                                                      <option value="Call">Call</option>
                                                    </select>
                                                  </div>
                                                </div>
                                              </div>
                                              <?php $emp_id = $this->session->userdata('emp_id');  ?>
                                              <?= form_hidden('receiver', $emp_id) ?>
                                            </div>
                                            
                                            <div class="row">
                                              <div class="col-md-12">
                                                <div class="form-group row">
                                                  <label class="col-sm-3 col-form-label">Remark</label>
                                                  <div class="col-sm-9">
                                                    <?php echo form_input(['name' => 'message' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('message')  ]) ?>
                                                  </div>
                                                </div>
                                              </div>
                                              <div class="col-md-12">
                                                <div class="form-group row">
                                                  <label class="col-sm-3 col-form-label">Call/Meeting Date</label>
                                                  <div class="col-sm-9">
                                                    <input id="dateField" name="date" type="date" min="2014-01-01" class="form-control" required="" />
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="row">
                                              <div class="col-md-12">
                                                <div class="form-group row">
                                                  <label class="col-sm-3 col-form-label">Call/Meeting Timings</label>
                                                  <div class="col-sm-9">
                                                    <?php echo form_input(['name' => 'timing' , 'type' => 'time' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Meeting Time" , 'value' => set_value('timing')  ]) ?>
                                                  </div>
                                                </div>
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
                          
                        <?php } ?>
                        
                      <tbody>
                        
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
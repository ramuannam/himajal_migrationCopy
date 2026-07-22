
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add New Lead Shaur </h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add New Lead</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Enter Lead Details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  <p class="card-description">
                    <b>Personal Info</b>
                  </p>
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
                    <?php echo form_open('common/adding_action') ?> 
                    <?php echo form_hidden('lead_id', $lead_id) ?>
                    <p class="card-description">
                      Create notification for the emp
                    </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Action Type</label>
                          <div class="col-sm-9">
                            <select name="action" class="form-control">
                              <option value="Call">Call</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <?= form_hidden('receiver', $emp->emp_id) ?>
                    </div>
                    
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Remark</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'message' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('message')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Call/Meeting Date</label>
                          <div class="col-sm-9">
                            <input id="dateField" name="date" type="date" min="2014-01-01" class="form-control" required="" />
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Call/Meeting Timings</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'timing' , 'type' => 'time' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Meeting Time" , 'value' => set_value('timing')  ]) ?>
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
          <div class="row" style="margin-top:10px">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Lead Status
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  
                  <p class="card-description">
                    
                  </p>
                  <div class="row">
                    <div class="col-6">
                      <p class="card-description">Client Name - <?= $status->own_name?></p>
                    </div>
                    <div class="col-6">
                      <p class="card-description">Client Address - <?= $status->lead_address?></p>
                    </div>
                    <div class="col-6">
                      <p class="card-description">Pincode - <?= $status->lead_address?></p>
                    </div>
                    <div class="col-6">
                      <p class="card-description">Pincode - <?= $status->lead_pincode?></p>
                    </div>
                    <div class="col-6">
                      <p class="card-description">State - <?= $status->state_name?></p>
                    </div>
                    <div class="col-6">
                      <p class="card-description">City - <?= $status->city_name?></p>
                    </div>
                    <div class="col-6">
                      <p class="card-description">Town - <?= $status->town_name?></p>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-6">
                      <p class="card-description">Phone Number - <?= $status->own_phone?></p>
                    </div>
                    <div class="col-6">
                      <p class="card-description">Email - <?= $status->own_email?></p>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          <!-- <th>Client Name</th>                          
                          <th>Address</th>
                          <th>Phone</th> -->
                          <th>Notification</th>
                          <th>Action</th>
                          <th>Follow Up For</th>
                          <th>Meet/Call Date</th>
                          <th>Meet/Call Time</th>
                          <th>Remark</th>
                          <th>Created On</th>
                          <th>Assign On</th>
                          <th>Completed On</th>
                          <th>Feedback</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                        <?php foreach ($remark as $not ) { ?>
                        <tr>
                          <!-- <td><?= $not->own_name ?></td>
                          <td><?= $not->lead_address ?></td> 
                          <td><?= $not->own_phone ?></td>-->
                          <td><?= $not->action_text ?></td>
                          <td><?= $not->action_type?></td>
                          <td><?= $not->emp_name ?></td>
                          <td><?= $not->action_date ?></td>
                          <td><?= $not->action_time ?></td>
                          <td><?= $not->action_text ?></td>
                          <td>
                            <?php if ($not->action_creation_time): ?>
                              <?= date('d-m-Y', strtotime($not->action_creation_time)) ?>
                            <?php else: ?>
                              NA  
                            <?php endif ?>
                          </td>
                          <td>
                            <?php if ($not->action_assign_time): ?>
                              <?= date('d-m-Y', strtotime($not->action_assign_time))  ?>    
                            <?php else: ?>
                              NA
                            <?php endif ?>
                          </td>
                          <td>
                            <?php if ($not->action_complete_time): ?>
                              <?= date('d-m-Y', strtotime($not->action_complete_time)) ?>
                            <?php else: ?>
                              NA
                            <?php endif ?>
                          </td>
                          <td><?= $not->action_reply_remark ?></td>
                          <td>
                            <?php if ($not->action_status == '0'): ?>
                              <a href="#" class="btn btn-warning">Not Complete</a>  
                            <?php else: ?>
                              <a href="#" class="btn btn-success">Completed</a>  
                            <?php endif ?>
                          </td>

                        </tr>
                        <?php } ?>
                        
                      <tbody>
                        
                    </table>
                  </div>
                  
                  
                </div>
              </div>
            </div>
          </div>
          <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Lead Source</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <?php echo form_open('common/add_lead_source') ?> 

                    <p class="card-description">
                     Add Lead Source
                    </p>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Lead Source</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'lead_source' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Lead Source" , 'value' => set_value('lead_source')  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                   
                    
                    <button type="submit" class="btn btn-success mr-2">Submit</button>

                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Lead Sources</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                    <p class="card-description">
                     Manage Lead Source
                    </p>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-6 col-form-label">Lead Source</label>
                          <label class="col-sm-6 col-form-label">Action</label>
                        </div>
                        <?php foreach ($source as $data): ?>
                          <div class="form-group row">
                            <label class="col-sm-6 col-form-label"><?= $data->ls_name?></label>
                            <label class="col-sm-6 col-form-label"><a href="<?= base_url('common/delete_lead_source/'.$data->ls_id) ?>" class="btn-xs btn-danger p-2">X</a></label>
                          </div>
                        <?php endforeach ?>

                      </div>
                    </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
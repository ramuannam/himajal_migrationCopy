<!-- partial -->
<div class="page-inner">
   <!-- Main Wrapper -->
   <div id="main-wrapper">

      <!-- Page Header -->
      <div class="pageheader pd-t-25 pd-b-35">
         <div class="pd-t-5 pd-b-5">
            <h1 class="pd-0 mg-0 tx-20">Lead Follow Ups</h1>
         </div>
         <div class="breadcrumb pd-0 mg-0">
            <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>">
               <i class="icon ion-ios-home-outline"></i> Home
            </a>
            <span class="breadcrumb-item active">Lead Follow Up</span>
         </div>
      </div>
      <!-- /Page Header -->

      <!-- Main Card Row -->
      <div class="row">
         <div class="col-md-12 grid-margin stretch-card">
            <div class="card">

               <!-- Card Header -->
               <div class="card-header">
                  <h4 class="card-header-title">Lead Follow Up</h4>
                  <div class="card-header-btn">
                     <a href="javascript:void(0)" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true">
                        <i class="ion-ios-arrow-down"></i>
                     </a>
                     <a href="javascript:void(0)" data-toggle="refresh" class="btn card-refresh">
                        <i class="ion-android-refresh"></i>
                     </a>
                     <a href="javascript:void(0)" data-toggle="expand" class="btn card-expand">
                        <i class="ion-android-expand"></i>
                     </a>
                     <a href="javascript:void(0)" data-toggle="remove" class="btn card-remove">
                        <i class="ion-android-close"></i>
                     </a>
                  </div>
               </div>
               <!-- /Card Header -->

               <!-- Card Body -->
               <div class="card-body">
                  <div class="table-responsive">
                     <table id="myTable" class="table table-striped">

                        <!-- ✅ FIX 1: Proper thead -->
                        <thead>
                           <tr>
                              <th>Lead ID</th>
                              <th>Client Name</th>
                              <th>Address</th>
                              <th>Phone</th>
                              <th>Lead Created By</th>
                              <th>Demo Given By</th>
                              <th>Notification</th>
                              <th>Action</th>
                              <th>Remark For</th>
                              <th>Meet/Call Date</th>
                              <th>Meet/Call Time</th>
                              <th>Demo Remark</th>
                              <th>Postpone Data</th>
                              <th>Action</th>
                           </tr>
                        </thead>

                        <!-- ✅ FIX 2: tbody wraps all rows correctly -->
                        <tbody>
                           <?php foreach ($remark as $not): ?>
                           <tr>
                              <td><?= $not->lead_id ?></td>
                              <td><?= $not->own_name ?></td>
                              <td><?= $not->lead_address ?></td>
                              <td><?= $not->own_phone ?></td>
                              <td>
                                 <?php $emp = $this->adminmodel->view_single_emp($not->lead_emp_id); ?>
                                 <?= $emp->emp_name ?>
                              </td>
                              <td><?= $not->emp_name ?></td>
                              <td><?= $not->action_text ?></td>
                              <td><?= $not->action_type ?></td>
                              <td><?= $not->emp_name ?></td>
                              <td><?= $not->action_date ?></td>
                              <td><?= $not->action_time ?></td>
                              <td><?= $not->lead_demo_remark ?></td>

                              <!-- Postpone Data Column -->
                              <td>
                                 <?php if ($not->action_postpone == 1): ?>
                                    <?php $postpone_data = $this->adminmodel->view_action_postpone_of_action($not->action_id); ?>
                                    <?php foreach ($postpone_data as $pd): ?>
                                       <p class="mb-0">
                                          Postpone By - <?= $pd->emp_name ?> |
                                          Reason - <?= $pd->lap_reason ?> |
                                          New Date - <?= $pd->lap_date ?> |
                                          Postponed On - <?= $pd->lap_datetime ?>
                                       </p>
                                    <?php endforeach; ?>
                                 <?php endif; ?>
                              </td>

                              <!-- Action Buttons Column -->
                              <!-- ✅ FIX 3: href="javascript:void(0)" prevents page reload -->
                              <td>
                                 <?php if ($not->action_status == '0'): ?>
                                    <a href="javascript:void(0)"
                                       class="btn btn-warning btn-sm"
                                       data-toggle="modal"
                                       data-target="#completeModal<?= $not->action_id ?>">
                                       Complete
                                    </a>
                                 <?php else: ?>
                                    <a href="javascript:void(0)" class="btn btn-success btn-sm">Completed</a>
                                 <?php endif; ?>

                                 <?php if ($not->action_postpone == 0): ?>
                                    <a href="javascript:void(0)"
                                       data-toggle="modal"
                                       data-target="#postponeModal<?= $not->action_id ?>"
                                       class="btn btn-danger btn-sm">
                                       Postpone
                                    </a>
                                 <?php else: ?>
                                    <a href="javascript:void(0)"
                                       data-toggle="modal"
                                       data-target="#postponeModal<?= $not->action_id ?>"
                                       class="btn btn-warning btn-sm">
                                       Postponed Again
                                    </a>
                                 <?php endif; ?>
                              </td>
                           </tr>
                           <?php endforeach; ?>
                        </tbody>
                        <!-- ✅ tbody correctly closed before </table> -->

                     </table>
                  </div>
                  <!-- /table-responsive -->
               </div>
               <!-- /Card Body -->

            </div>
         </div>
      </div>
      <!-- /Main Card Row -->


      <!-- ============================================================ -->
      <!-- ✅ FIX 4: ALL MODALS ARE OUTSIDE THE TABLE                   -->
      <!--    Placing modals inside <table> breaks iOS Safari / iPhone  -->
      <!-- ============================================================ -->

      <?php foreach ($remark as $not): ?>

         <!-- Complete / Add Remark Modal -->
         <div class="modal fade" id="completeModal<?= $not->action_id ?>" tabindex="-1" role="dialog" aria-labelledby="completeModalLabel<?= $not->action_id ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
               <div class="modal-content">

                  <div class="modal-header">
                     <h5 class="modal-title" id="completeModalLabel<?= $not->action_id ?>">Add Remark</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>

                  <div class="modal-body">
                     <div class="row">
                        <div class="col-md-12">

                           <?php echo form_open('cre/complete_lead_action_demo/' . $not->action_id); ?>

                              <!-- Remark Field -->
                              <div class="form-group row">
                                 <div class="col-sm-9">
                                    <?php echo form_input([
                                       'name'        => 'remark',
                                       'type'        => 'text',
                                       'class'       => 'form-control',
                                       'required'    => '',
                                       'placeholder' => 'Remark',
                                       'value'       => set_value('remark'),
                                    ]); ?>
                                 </div>
                              </div>

                              <hr>
                              <h5>Enter Details</h5>

                              <!-- Tank Capacity & Time to Fill Tank -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>TANK CAPACITY (LITRES)</label>
                                    <?php echo form_input([
                                       'name'        => 'tank_capacity',
                                       'type'        => 'number',
                                       'class'       => 'form-control',
                                       'required'    => '',
                                       'placeholder' => 'TANK CAPACITY',
                                       'value'       => set_value('tank_capacity'),
                                    ]); ?>
                                 </div>
                                 <div class="col-sm-6">
                                    <label>TIME TAKEN TO FILL TANK (MINUTES)</label>
                                    <?php echo form_input([
                                       'name'        => 'time_taken_tank',
                                       'type'        => 'number',
                                       'class'       => 'form-control',
                                       'required'    => '',
                                       'placeholder' => 'TIME TAKEN TO FILL TANK',
                                       'value'       => set_value('time_taken_tank'),
                                    ]); ?>
                                 </div>
                              </div>

                              <!-- Time to Fill Bucket & Sump Motor -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>TIME TAKEN TO FILL BUCKET (MINUTES)</label>
                                    <?php echo form_input([
                                       'name'        => 'time_taken_bucket',
                                       'type'        => 'number',
                                       'class'       => 'form-control',
                                       'placeholder' => 'TIME TAKEN TO FILL BUCKET',
                                       'value'       => set_value('time_taken_bucket'),
                                    ]); ?>
                                 </div>
                                 <div class="col-sm-6">
                                    <label>SUMP MOTOR CAPACITY (HP)</label>
                                    <?php echo form_input([
                                       'name'        => 'sump_motor',
                                       'type'        => 'number',
                                       'class'       => 'form-control',
                                       'required'    => '',
                                       'placeholder' => 'SUMP MOTOR CAPACITY',
                                       'value'       => set_value('sump_motor'),
                                    ]); ?>
                                 </div>
                              </div>

                              <!-- Pipe Line Size & TDS -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>PIPE LINE SIZE</label>
                                    <select class="form-control" name="pipe_line" required>
                                       <option value="">SELECT PIPE LINE SIZE</option>
                                       <option value="0.5 INCH">0.5 INCH</option>
                                       <option value="1 INCH">1 INCH</option>
                                       <option value="1.25 INCH">1.25 INCH</option>
                                       <option value="1.5 INCH">1.5 INCH</option>
                                       <option value="2 INCH">2 INCH</option>
                                       <option value="3 INCH">3 INCH</option>
                                    </select>
                                 </div>
                                 <div class="col-sm-6">
                                    <label>TDS (PPM)</label>
                                    <?php echo form_input([
                                       'name'        => 'tds',
                                       'type'        => 'number',
                                       'class'       => 'form-control',
                                       'required'    => '',
                                       'placeholder' => 'TDS',
                                       'value'       => set_value('tds'),
                                    ]); ?>
                                 </div>
                              </div>

                              <!-- Iron Content & Water Testing -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>IRON CONTENT</label>
                                    <select class="form-control" name="iron_content">
                                       <option value="">SELECT IRON CONTENT</option>
                                       <option value="VISIBLE">VISIBLE</option>
                                       <option value="NOT VISIBLE">NOT VISIBLE</option>
                                    </select>
                                 </div>
                                 <div class="col-sm-6">
                                    <label>WATER TESTING NEED</label>
                                    <select class="form-control" name="water_testing" required>
                                       <option value="">SELECT WATER TESTING NEED</option>
                                       <option value="NEEDED">NEEDED</option>
                                       <option value="NOT NEEDED">NOT NEEDED</option>
                                    </select>
                                 </div>
                              </div>

                              <!-- Power Connection & Fitting -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>POWER CONNECTION AVAILABLE AT INSTALLATION PLACE</label>
                                    <select class="form-control" name="power_connection" required>
                                       <option value="">PLEASE SELECT</option>
                                       <option value="YES">YES</option>
                                       <option value="NO">NO</option>
                                    </select>
                                 </div>
                                 <div class="col-sm-6">
                                    <label>FITTING</label>
                                    <select class="form-control" name="fitting" required>
                                       <option value="">PLEASE SELECT</option>
                                       <option value="OVERHEAD">OVERHEAD</option>
                                       <option value="NEAR SUMP">NEAR SUMP</option>
                                    </select>
                                 </div>
                              </div>

                              <!-- Dust in Water & Color of Water -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>DUST IN WATER</label>
                                    <select class="form-control" name="dust" required>
                                       <option value="">PLEASE SELECT</option>
                                       <option value="NOT VISIBLE">NOT VISIBLE</option>
                                       <option value="LIGHT">LIGHT</option>
                                       <option value="HEAVY">HEAVY</option>
                                    </select>
                                 </div>
                                 <div class="col-sm-6">
                                    <label>COLOR OF WATER</label>
                                    <?php echo form_input([
                                       'name'        => 'color_of_water',
                                       'type'        => 'text',
                                       'class'       => 'form-control',
                                       'placeholder' => 'COLOR OF WATER',
                                       'value'       => set_value('color_of_water'),
                                    ]); ?>
                                 </div>
                              </div>

                              <!-- Smell & Construction -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>SMELL IN WATER</label>
                                    <select class="form-control" name="smell">
                                       <option value="">PLEASE SELECT</option>
                                       <option value="YES">YES</option>
                                       <option value="NO">NO</option>
                                    </select>
                                 </div>
                                 <div class="col-sm-6">
                                    <label>CONSTRUCTION</label>
                                    <select class="form-control" name="construction">
                                       <option value="">PLEASE SELECT</option>
                                       <option value="UNDER">UNDER</option>
                                       <option value="FINISHED">FINISHED</option>
                                    </select>
                                 </div>
                              </div>

                              <!-- Motor -->
                              <div class="form-group row">
                                 <div class="col-sm-6">
                                    <label>MOTOR</label>
                                    <select class="form-control" name="motor">
                                       <option value="">PLEASE SELECT</option>
                                       <option value="INSTALLED">INSTALLED</option>
                                       <option value="NOT INSTALLED">NOT INSTALLED</option>
                                    </select>
                                 </div>
                              </div>

                              <!-- Submit -->
                              <div class="form-group row">
                                 <div class="col-sm-9">
                                    <button type="submit" class="btn btn-danger">Submit</button>
                                 </div>
                              </div>

                           </form>

                        </div>
                     </div>
                  </div><!-- /modal-body -->

                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>

               </div>
            </div>
         </div>
         <!-- /Complete Modal -->


         <!-- Postpone Modal -->
         <!-- ✅ FIX 5: Renamed ID to "postponeModal" to avoid conflict with global modals -->
         <div class="modal fade" id="postponeModal<?= $not->action_id ?>" tabindex="-1" role="dialog" aria-labelledby="postponeModalLabel<?= $not->action_id ?>" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">

                  <div class="modal-header">
                     <h5 class="modal-title" id="postponeModalLabel<?= $not->action_id ?>">Add Reason</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>

                  <div class="modal-body">
                     <div class="row">
                        <div class="col-md-12">

                           <?php echo form_open_multipart('common/add_demo_postpone_reason/' . $not->action_id); ?>

                              <div class="form-group row">
                                 <label class="col-sm-12 col-form-label">Postpone New Date</label>
                                 <div class="col-sm-12">
                                    <?php echo form_input([
                                       'name'        => 'date',
                                       'type'        => 'date',
                                       'class'       => 'form-control',
                                       'required'    => '',
                                       'placeholder' => 'Postpone Date',
                                       'value'       => set_value('date'),
                                    ]); ?>
                                 </div>
                              </div>

                              <div class="form-group row">
                                 <label class="col-sm-12 col-form-label">Postpone Reason</label>
                                 <div class="col-sm-12">
                                    <?php echo form_input([
                                       'name'        => 'reason',
                                       'type'        => 'text',
                                       'class'       => 'form-control',
                                       'required'    => '',
                                       'placeholder' => 'Postpone Reason',
                                       'value'       => set_value('reason'),
                                    ]); ?>
                                 </div>
                              </div>

                              <div class="form-group row">
                                 <div class="col-sm-9">
                                    <button type="submit" class="btn btn-danger">Submit</button>
                                 </div>
                              </div>

                           </form>

                        </div>
                     </div>
                  </div><!-- /modal-body -->

                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>

               </div>
            </div>
         </div>
         <!-- /Postpone Modal -->

      <?php endforeach; ?>
      <!-- ✅ End of modals loop -->


      <!-- ============================================================ -->
      <!-- Global Modals (Lead Source)                                   -->
      <!-- ✅ FIX 6: Renamed IDs to avoid clash with loop modal IDs     -->
      <!-- ============================================================ -->

      <!-- Add Lead Source Modal -->
      <div class="modal fade" id="addLeadSourceModal" tabindex="-1" role="dialog" aria-labelledby="addLeadSourceModalLabel" aria-hidden="true">
         <div class="modal-dialog" role="document">
            <div class="modal-content">

               <div class="modal-header">
                  <h5 class="modal-title" id="addLeadSourceModalLabel">Lead Source</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                  </button>
               </div>

               <div class="modal-body">
                  <?php echo form_open('common/add_lead_source'); ?>

                     <p class="card-description">Add Lead Source</p>
                     <div class="row">
                        <div class="col-md-12">
                           <div class="form-group row">
                              <label class="col-sm-3 col-form-label">Lead Source</label>
                              <div class="col-sm-9">
                                 <?php echo form_input([
                                    'name'        => 'lead_source',
                                    'type'        => 'text',
                                    'class'       => 'form-control',
                                    'required'    => '',
                                    'placeholder' => 'Lead Source',
                                    'value'       => set_value('lead_source'),
                                 ]); ?>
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
      <!-- /Add Lead Source Modal -->


      <!-- Manage Lead Sources Modal -->
      <div class="modal fade" id="manageLeadSourceModal" tabindex="-1" role="dialog" aria-labelledby="manageLeadSourceModalLabel" aria-hidden="true">
         <div class="modal-dialog" role="document">
            <div class="modal-content">

               <div class="modal-header">
                  <h5 class="modal-title" id="manageLeadSourceModalLabel">Lead Sources</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                  </button>
               </div>

               <div class="modal-body">
                  <p class="card-description">Manage Lead Source</p>
                  <div class="row">
                     <div class="col-md-12">
                        <div class="form-group row">
                           <label class="col-sm-6 col-form-label">Lead Source</label>
                           <label class="col-sm-6 col-form-label">Action</label>
                        </div>
                        <?php foreach ($source as $data): ?>
                           <div class="form-group row">
                              <label class="col-sm-6 col-form-label"><?= $data->ls_name ?></label>
                              <label class="col-sm-6 col-form-label">
                                 <a href="<?= base_url('common/delete_lead_source/' . $data->ls_id) ?>"
                                    class="btn btn-danger btn-xs p-2">X</a>
                              </label>
                           </div>
                        <?php endforeach; ?>
                     </div>
                  </div>
               </div>

               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
               </div>

            </div>
         </div>
      </div>
      <!-- /Manage Lead Sources Modal -->

   </div>
   <!-- /Main Wrapper -->

   <!-- Footer -->
   <footer class="page-footer">
      <div class="pd-t-4 pd-b-0 pd-x-20">
         <div class="tx-10 tx-uppercase">
            <p class="pd-y-10 mb-0">Copyright &copy; 2021 | All rights reserved.</p>
         </div>
      </div>
   </footer>
   <!-- /Footer -->

</div>
<!-- /page-inner -->

<!-- Scroll To Top -->
<a href="javascript:void(0)" data-click="scroll-top" class="btn-scroll-top fade">
   <i class="fa fa-arrow-up"></i>
</a>
<!-- /Scroll To Top -->


<!-- ================================================================== -->
<!-- Scripts                                                              -->
<!-- ================================================================== -->
<script src="<?= base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/jquery-ui/jquery-ui.js"></script>
<script src="<?= base_url(); ?>assets/plugins/popper/popper.js"></script>
<script src="<?= base_url(); ?>assets/plugins/feather-icon/feather.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/chartjs/chartjs.js"></script>
<script src="<?= base_url(); ?>assets/plugins/countup/counterup.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/waypoints/waypoints.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/apex-chart/apexcharts.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/apex-chart/apex-sample.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
<script src="<?= base_url(); ?>assets/js/dashboard/helpdesk-dashboard-init.js"></script>
<script src="<?= base_url(); ?>assets/js/jquery.slimscroll.min.js"></script>
<script src="<?= base_url(); ?>assets/js/highlight.min.js"></script>
<script src="<?= base_url(); ?>assets/js/app.js"></script>
<script src="<?= base_url(); ?>assets/js/custom.js"></script>

<!-- DataTables Core -->
<script src="<?= base_url(); ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
<script src="<?= base_url(); ?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>

<!-- ✅ FIX 7: DataTables Buttons extension scripts (were missing) -->
<script src="<?= base_url(); ?>assets/plugins/datatables/buttons/dataTables.buttons.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/datatables/buttons/buttons.html5.min.js"></script>
<script src="<?= base_url(); ?>assets/plugins/datatables/buttons/buttons.print.min.js"></script>

<!-- Modal plugins -->
<script src="<?= base_url(); ?>assets/plugins/modal/bootbox.js"></script>
<script src="<?= base_url(); ?>assets/plugins/modal/ui-modals.js"></script>

<script type="text/javascript">

   // DataTable Init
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

   // ✅ FIX 8: iOS Safari / iPhone Bootstrap modal fix
   // iOS requires cursor:pointer on body to register tap events on modal triggers
   $('body').css('cursor', 'pointer');

   // Ensure modal backdrop tap closes modal on iOS
   $(document).on('show.bs.modal', '.modal', function () {
      $('body').css('cursor', 'pointer');
   });

   // Fix: prevent scroll lock issues on iPhone when modal closes
   $(document).on('hidden.bs.modal', '.modal', function () {
      if ($('.modal:visible').length === 0) {
         $('body').removeClass('modal-open');
         $('.modal-backdrop').remove();
      }
   });

</script>

</body>
</html>
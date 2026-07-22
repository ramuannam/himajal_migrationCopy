

<div class="page-inner">
  <div id="main-wrapper">

    <!-- Page Header -->
    <div class="pageheader pd-t-25 pd-b-35">
      <div class="pd-t-5 pd-b-5">
        <h1 class="pd-0 mg-0 tx-20">View Leads</h1>
      </div>
      <div class="breadcrumb pd-0 mg-0">
        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>">
          <i class="icon ion-ios-home-outline"></i> Home
        </a>
        <span class="breadcrumb-item active">Leads</span>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">

          <!-- Card Header -->
          <div class="card-header">
            <h4 class="card-header-title">Leads Details</h4>
            <div class="card-header-btn">
              <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true">
                <i class="ion-ios-arrow-down"></i>
              </a>
              <a href="" data-toggle="refresh"  class="btn card-refresh"><i class="ion-android-refresh"></i></a>
              <a href="" data-toggle="expand"   class="btn card-expand"><i class="ion-android-expand"></i></a>
              <a href="" data-toggle="remove"   class="btn card-remove"><i class="ion-android-close"></i></a>
            </div>
          </div>

          <!-- Card Body -->
          <div class="card-body">

            <!-- Flash messages -->
            <?php if ($msg = $this->session->flashdata('message')): ?>
              <div class="alert alert-success text-center"><?= $msg ?></div>
            <?php endif ?>
            <?php if ($err = $this->session->flashdata('error')): ?>
              <div class="alert alert-danger text-center"><?= $err ?></div>
            <?php endif ?>

            <!-- Table -->
            <div class="table-responsive">
              <table id="myTable" class="table table-striped">
                <thead>
                  <tr>
                    <th>Lead ID</th>
                    <th>Action</th>
                    <th>Name</th>
                    <th>Cont. No.</th>
                    <th>Email</th>
                    <th>Last Follow Up</th>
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
                    <th>Lead Type</th>
                    <th>Lead Date</th>
                    <th>Remark</th>
                  </tr>
                </thead>
                <tbody>

                  <?php foreach ($data as $lead): ?>

                    <?php
                      // ── O(1) lookups – no DB calls ──────────────────────
                      $check_if_cus    = $customer_map[$lead->lead_id]  ?? null;
                      $check_transport = $transport_map[$lead->lead_id] ?? null;
                      $lastfollow      = $followup_map[$lead->lead_id]  ?? null;
                    ?>
                    <?php if ($lastfollow): ?>

                    <?php else: ?>
                     <?php if(($lead->lead_closed == '1') || ($lead->lead_sale_done == '1')): ?>
                       
                     <?php else: ?>  
                      <tr>
                        <!-- Lead ID -->
                        <td><?= $lead->lead_id ?></td>

                        <!-- Action Dropdown -->
                        <td>
                          <div class="btn-group">
                            <button type="button"
                                    class="btn btn-info dropdown-toggle"
                                    data-toggle="dropdown"
                                    aria-expanded="false">
                              Manage
                            </button>
                            <div class="dropdown-menu">

                              <a class="dropdown-item tx-13"
                                 href="<?= base_url('cre/lead_status/' . $lead->lead_id) ?>">
                                View Status
                              </a>

                              <?php if ($lead->lead_convert_customer == '1'
                                     && $lead->lead_sale_done == '1'
                                     && $lead->lead_closed != '1'): ?>
                                <?php if (!$check_transport): ?>
                                  <a class="dropdown-item tx-13"
                                     href="<?= base_url('cre/add_transport_of_lead/' . $lead->lead_id) ?>">
                                    Convert To Customer
                                  </a>
                                <?php endif ?>
                              <?php endif ?>

                              <?php if ($lead->lead_convert_customer != '1'
                                     && $lead->lead_sale_done != '1'
                                     && $lead->lead_closed != '1'): ?>
                                <a class="dropdown-item tx-13"
                                   href="<?= base_url('cre/add_action/' . $lead->lead_id) ?>">
                                  Add Follow Up
                                </a>
                                <a class="dropdown-item tx-13"
                                   href="<?= base_url('cre/add_transport_of_lead/' . $lead->lead_id) ?>">
                                  Convert To Customer
                                </a>
                                <a class="dropdown-item tx-13"
                                   href="#"
                                   data-toggle="modal"
                                   data-target="#modalClose<?= $lead->lead_id ?>">
                                  Close Lead
                                </a>
                              <?php endif ?>

                              <?php if ($lead->lead_send_assign == '1'): ?>
                                <?php if ($lead->lead_demo_done == '1'): ?>
                                  <a class="dropdown-item tx-13" href="#">Demo Completed</a>
                                <?php else: ?>
                                  <a class="dropdown-item tx-13" href="#">In Assign Panel</a>
                                <?php endif ?>
                              <?php else: ?>
                                <?php if ($lead->lead_convert_customer != '1'
                                       && $lead->lead_sale_done != '1'
                                       && $lead->lead_closed != '1'): ?>
                                  <a class="dropdown-item tx-13"
                                     href="#"
                                     data-toggle="modal"
                                     data-target="#modalAssign<?= $lead->lead_id ?>">
                                    Send To Assign
                                  </a>
                                  <a class="dropdown-item tx-13"
                                     href="#"
                                     data-toggle="modal"
                                     data-target="#modalSelfDemo<?= $lead->lead_id ?>">
                                    Self Demo
                                  </a>
                                <?php endif ?>
                              <?php endif ?>

                              <a class="dropdown-item tx-13"
                                 href="<?= base_url('cre/edit_lead/' . $lead->lead_id) ?>">
                                Edit Lead
                              </a>

                            </div><!-- /.dropdown-menu -->
                          </div><!-- /.btn-group -->


                          <!-- ── Modal: Close Lead ──────────────────────────── -->
                          <div class="modal fade" id="modalClose<?= $lead->lead_id ?>"
                               tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Close Lead</h5>
                                  <button type="button" class="close" data-dismiss="modal">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <?php echo form_open_multipart('cre/close_lead_data/' . $lead->lead_id) ?>
                                    <div class="form-group row">
                                      <div class="col-sm-9">
                                        <select class="form-control" name="close_reason" required="">
                                          <option value="">Select Closing Reason</option>
                                          <?php foreach ($reason as $rea): ?>
                                            <option value="<?= $rea->cr_name ?>"><?= $rea->cr_name ?></option>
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
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>

                          <!-- ── Modal: Send To Assign ──────────────────────── -->
                          <div class="modal fade" id="modalAssign<?= $lead->lead_id ?>"
                               tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Send To Assign – Add Remark</h5>
                                  <button type="button" class="close" data-dismiss="modal">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <?php echo form_open_multipart('cre/send_to_assign/' . $lead->lead_id) ?>
                                    <?php echo form_hidden('lead_id', $lead->lead_id) ?>
                                    <?= form_hidden('action', 'Assign For Demo') ?>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group row">
                                          <label class="col-sm-12 col-form-label">Remark</label>
                                          <div class="col-sm-12">
                                            <?php echo form_input([
                                              'name'        => 'message',
                                              'type'        => 'text',
                                              'class'       => 'form-control',
                                              'required'    => '',
                                              'placeholder' => 'Remark',
                                              'value'       => set_value('message'),
                                            ]) ?>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group row">
                                          <label class="col-sm-12 col-form-label">Call/Meeting Date</label>
                                          <div class="col-sm-12">
                                            <input name="date" type="date" min="2014-01-01"
                                                   class="form-control" required="">
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group row">
                                          <label class="col-sm-12 col-form-label">Call/Meeting Timings</label>
                                          <div class="col-sm-12">
                                            <?php echo form_input([
                                              'name'        => 'timing',
                                              'type'        => 'time',
                                              'class'       => 'form-control',
                                              'required'    => '',
                                              'placeholder' => 'Meeting Time',
                                              'value'       => set_value('timing'),
                                            ]) ?>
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
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>

                          <!-- ── Modal: Self Demo ───────────────────────────── -->
                          <div class="modal fade" id="modalSelfDemo<?= $lead->lead_id ?>"
                               tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Self Demo – Add Remark</h5>
                                  <button type="button" class="close" data-dismiss="modal">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <?php echo form_open_multipart('cre/send_to_assign_self_demo/' . $lead->lead_id) ?>
                                    <?php echo form_hidden('lead_id', $lead->lead_id) ?>
                                    <?= form_hidden('action', 'Assign For Demo') ?>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group row">
                                          <label class="col-sm-12 col-form-label">Remark</label>
                                          <div class="col-sm-12">
                                            <?php echo form_input([
                                              'name'        => 'message',
                                              'type'        => 'text',
                                              'class'       => 'form-control',
                                              'required'    => '',
                                              'placeholder' => 'Remark',
                                              'value'       => set_value('message'),
                                            ]) ?>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group row">
                                          <label class="col-sm-12 col-form-label">Call/Meeting Date</label>
                                          <div class="col-sm-12">
                                            <input name="date" type="date" min="2014-01-01"
                                                   class="form-control" required="">
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group row">
                                          <label class="col-sm-12 col-form-label">Call/Meeting Timings</label>
                                          <div class="col-sm-12">
                                            <?php echo form_input([
                                              'name'        => 'timing',
                                              'type'        => 'time',
                                              'class'       => 'form-control',
                                              'required'    => '',
                                              'placeholder' => 'Meeting Time',
                                              'value'       => set_value('timing'),
                                            ]) ?>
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
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>

                        </td><!-- /Action -->

                        <!-- Lead Data Columns -->
                        <td><?= $lead->own_name ?></td>

                        <td>
                          <?= $lead->own_phone ?>
                          <?php if ($lead->own_phone2): ?>
                            <br>Secondary No: <?= $lead->own_phone2 ?>
                          <?php endif ?>
                        </td>

                        <td><?= $lead->own_email ?></td>

                        <!-- Last Follow Up – array lookup, zero DB call -->
                        <td>
                          <?php if ($lastfollow): ?>
                            <?= date('d-m-Y', strtotime($lastfollow->action_date)) ?>
                          <?php else: ?>
                            <span style="color:red;">No Follow Ups</span>
                          <?php endif ?>
                        </td>

                        <!-- Demo Status -->
                        <td>
                          <?php if ($lead->lead_demo_done == '0'): ?>
                            <?php if ($lead->lead_send_assign == '0'): ?>
                              <span class="btn btn-sm btn-warning">DEMO Not Initiated</span>
                            <?php else: ?>
                              <span class="btn btn-sm btn-pink">DEMO Requested</span>
                            <?php endif ?>
                          <?php elseif ($lead->lead_demo_done == '1'): ?>
                            <span class="btn btn-sm btn-success">DEMO Complete</span>
                          <?php else: ?>
                            <span class="btn btn-sm btn-danger">DEMO Cancelled</span>
                          <?php endif ?>
                        </td>

                        <td><?= $lead->lead_demo_remark ?></td>

                        <!-- Lead Status – array lookup, zero DB call -->
                        <td>
                          <?php if ($lead->lead_closed == '1'): ?>
                            <span class="btn btn-sm btn-danger">Lead Closed</span>
                          <?php elseif ($lead->lead_sale_done == '1'): ?>
                            <a href="<?= base_url('cre/mark_sale_done/' . $lead->lead_id) ?>"
                               class="btn btn-sm btn-success text-white">
                              Sale Done
                              <?php if ($check_transport): ?>
                                | Trans ID – <?= $check_transport->trans_id ?>
                              <?php endif ?>
                            </a>
                          <?php elseif ($lead->lead_convert_customer == '1'): ?>
                            <a href="<?= base_url('cre/mark_sale_done/' . $lead->lead_id) ?>"
                               class="btn btn-sm btn-success">
                              Sale Done
                              <?php if ($check_if_cus): ?>
                                &nbsp;| Customer ID – <?= $check_if_cus->cus_id ?>
                              <?php endif ?>
                            </a>
                          <?php else: ?>
                            <span class="btn btn-sm btn-success">Open</span>
                          <?php endif ?>
                        </td>

                        <td><?= $lead->lead_close_remark ?></td>
                        <td><?= $lead->lead_address ?> – <?= $lead->lead_pincode ?></td>
                        <td><?= $lead->state_name ?></td>
                        <td><?= $lead->city_name ?></td>
                        <td><?= $lead->town_name ?></td>
                        <td><?= $lead->lead_source ?></td>
                        <td><?= $lead->lead_pro_name ?></td>
                        <td><?= $lead->lead_using_ro ?></td>
                        <td><?= $lead->lead_old_brand ?></td>
                        <td><?= $lead->lead_type ?></td>
                        <td><?= $lead->lead_date ?></td>
                        <td><?= $lead->lead_remark ?></td>

                      </tr>
                      <?php endif ?>
                    <?php endif ?>  

                  <?php endforeach ?>

                </tbody>
              </table>
            </div><!-- /.table-responsive -->

          </div><!-- /.card-body -->
        </div><!-- /.card -->
      </div>
    </div><!-- /.row -->

  </div><!-- /#main-wrapper -->

  <footer class="page-footer">
    <div class="pd-t-4 pd-b-0 pd-x-20">
      <div class="tx-10 tx-uppercase">
        <p class="pd-y-10 mb-0">Copyright &copy; 2021 | All rights reserved.</p>
      </div>
    </div>
  </footer>

</div><!-- /.page-inner -->

<a href="" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

<!-- Scripts -->
<script src="<?= base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery-ui.js"></script>
<script src="<?= base_url() ?>assets/plugins/popper/popper.js"></script>
<script src="<?= base_url() ?>assets/plugins/feather-icon/feather.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/chartjs/chartjs.js"></script>
<script src="<?= base_url() ?>assets/plugins/countup/counterup.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/waypoints/waypoints.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/apex-chart/apexcharts.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/apex-chart/apex-sample.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
<script src="<?= base_url() ?>assets/js/dashboard/helpdesk-dashboard-init.js"></script>
<script src="<?= base_url() ?>assets/js/jquery.slimscroll.min.js"></script>
<script src="<?= base_url() ?>assets/js/highlight.min.js"></script>
<script src="<?= base_url() ?>assets/js/app.js"></script>
<script src="<?= base_url() ?>assets/js/custom.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/modal/bootbox.js"></script>
<script src="<?= base_url() ?>assets/plugins/modal/ui-modals.js"></script>

<script>
  $('#myTable').DataTable({
    language : { searchPlaceholder: 'Search...', sSearch: '' },
    order    : [[0, 'desc']],
    dom      : 'Bfrtip',
    buttons  : ['copy', 'csv', 'excel', 'print'],

    // ── Performance: only render visible rows ──────────────────────────
    deferRender : true,    // build DOM nodes only for visible rows
    pageLength  : 25,      // show 25 rows by default instead of all

    // ── Column widths: prevent layout thrash on large tables ───────────
    autoWidth : false,
  });
</script>

</body>
</html>
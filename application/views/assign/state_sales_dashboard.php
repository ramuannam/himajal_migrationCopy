
      <div class="page-inner">
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
            <div class="pd-t-5 pd-b-5">
              <h1 class="pd-0 mg-0 tx-20">State-wise Sales Dashboard</h1>
            </div>
            <div class="breadcrumb pd-0 mg-0">
              <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
              <span class="breadcrumb-item active">State-wise Sales Dashboard</span>
            </div>
          </div>

          <?php
            $india_states = array(
              'Andhra Pradesh',
              'Arunachal Pradesh',
              'Assam',
              'Bihar',
              'Chhattisgarh',
              'Goa',
              'Gujarat',
              'Haryana',
              'Himachal Pradesh',
              'Jharkhand',
              'Karnataka',
              'Kerala',
              'Madhya Pradesh',
              'Maharashtra',
              'Manipur',
              'Meghalaya',
              'Mizoram',
              'Nagaland',
              'Odisha',
              'Punjab',
              'Rajasthan',
              'Sikkim',
              'Tamil Nadu',
              'Telangana',
              'Tripura',
              'Uttar Pradesh',
              'Uttarakhand',
              'West Bengal',
              'Andaman and Nicobar Islands',
              'Chandigarh',
              'Dadra and Nagar Haveli and Daman and Diu',
              'Delhi',
              'Jammu & Kashmir',
              'Ladakh',
              'Lakshadweep',
              'Puducherry'
            );

            $state_options = array();
            if (!empty($state)) {
              foreach ($state as $state_row) {
                $state_options[strtolower(trim($state_row->state_name))] = $state_row;
              }
            }

            $summary = isset($dashboard_summary) ? $dashboard_summary : array();
            $summary_defaults = array(
              'total_leads' => 0,
              'not_accepted' => 0,
              'demo_visited' => 0,
              'demo_pending' => 0,
              'closed' => 0,
              'sale_done' => 0,
              'no_follow_up' => 0,
            );
            $summary = array_merge($summary_defaults, $summary);
          ?>

          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-header-title">Filter State Sales Analytics</h4>
                  <div class="card-header-btn">
                    <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#stateDashboardFilter" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                    <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                    <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                  </div>
                </div>
                <div class="collapse show" id="stateDashboardFilter">
                  <div class="card-body">
                    <?php echo form_open_multipart('assign/state_sales_dashboard_data') ?>
                    <div class="row">
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Select State / Union Territory</label>
                          <select class="form-control" name="state" required="">
                            <option value="all" <?= $selected_state == 'all' ? 'selected' : '' ?>>All States - Source wise Leads</option>
                            <option value="all_state" <?= $selected_state == 'all_state' ? 'selected' : '' ?>>All States - State wise Leads</option>
                            <?php foreach ($india_states as $state_name_option): ?>
                              <?php
                                $matched_state = isset($state_options[strtolower($state_name_option)]) ? $state_options[strtolower($state_name_option)] : null;
                                $option_value = $matched_state ? $matched_state->state_id : 'name:'.$state_name_option;
                              ?>
                              <option value="<?= htmlspecialchars($option_value) ?>" <?= (string) $selected_state === (string) $option_value ? 'selected' : '' ?>>
                                <?= htmlspecialchars($state_name_option) ?>
                              </option>
                            <?php endforeach ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Start Date</label>
                          <?php echo form_input(array('name' => 'sdate', 'type' => 'date', 'class' => 'form-control', 'required' => '', 'value' => set_value('sdate', $sdate))) ?>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>End Date</label>
                          <?php echo form_input(array('name' => 'edate', 'type' => 'date', 'class' => 'form-control', 'required' => '', 'max' => date('Y-m-d'), 'value' => set_value('edate', $edate))) ?>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>&nbsp;</label>
                          <button type="submit" class="btn btn-success btn-block">Submit</button>
                        </div>
                      </div>
                    </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row row-xs mb-3">
            <div class="col-6 col-md-3 mb-3">
              <div class="card h-100">
                <div class="card-body">
                  <span class="tx-uppercase tx-10 tx-gray-500">State</span>
                  <h3 class="tx-18 mg-b-0 tx-rubik tx-dark"><?= htmlspecialchars($state_name) ?></h3>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
              <div class="card h-100">
                <div class="card-body">
                  <span class="tx-uppercase tx-10 tx-gray-500">Total Leads</span>
                  <h3 class="tx-24 mg-b-0 tx-rubik tx-dark"><?= number_format($summary['total_leads']) ?></h3>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
              <div class="card h-100">
                <div class="card-body">
                  <span class="tx-uppercase tx-10 tx-gray-500">Sale Done</span>
                  <h3 class="tx-24 mg-b-0 tx-rubik text-success"><?= number_format($summary['sale_done']) ?></h3>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
              <div class="card h-100">
                <div class="card-body">
                  <span class="tx-uppercase tx-10 tx-gray-500">No Follow Up</span>
                  <h3 class="tx-24 mg-b-0 tx-rubik text-danger"><?= number_format($summary['no_follow_up']) ?></h3>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-header-title">
                    <?= htmlspecialchars(isset($dashboard_title) ? $dashboard_title : 'Lead Source Analytics') ?>
                    <small class="text-muted d-block mt-1"><?= date('d-M-Y', strtotime($sdate)) ?> to <?= date('d-M-Y', strtotime($edate)) ?></small>
                  </h4>
                  <div class="card-header-btn">
                    <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#stateDashboardTable" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                    <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                  </div>
                </div>
                <div class="collapse show" id="stateDashboardTable">
                  <div class="card-body">
                    <style>
                      .state-sales-table-wrap {
                        max-height: 70vh;
                        overflow: auto;
                      }
                      .state-sales-table-wrap thead th {
                        position: sticky;
                        top: 0;
                        z-index: 5;
                        background: #f8f9fa;
                        box-shadow: 0 2px 2px rgba(0, 0, 0, 0.04);
                      }
                    </style>
                    <div class="table-responsive state-sales-table-wrap">
                      <table id="myTable" class="table table-striped table-bordered">
                        <thead>
                          <tr>
                            <th><?= htmlspecialchars(isset($dashboard_first_column) ? $dashboard_first_column : 'Lead Source') ?></th>
                            <th>Total Leads</th>
                            <th>Not Accepted</th>
                            <th>Demo Visited</th>
                            <th>Demo Pending</th>
                            <th>Closed</th>
                            <th>Sale Done</th>
                            <th>Follow Up 1</th>
                            <th>Follow Up 2</th>
                            <th>Follow Up 3</th>
                            <th>Follow Up 4</th>
                            <th>Follow Up 5</th>
                            <th>Follow Up 6</th>
                            <th>Follow Up &gt;6</th>
                            <th>No Follow Up</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php if (!empty($dashboard_rows)): ?>
                            <?php foreach ($dashboard_rows as $row): ?>
                              <tr>
                                <td><?= htmlspecialchars($row->lead_source) ?></td>
                                <td><?= number_format($row->total_leads) ?></td>
                                <td><?= number_format($row->not_accepted) ?></td>
                                <td><?= number_format($row->demo_visited) ?></td>
                                <td><?= number_format($row->demo_pending) ?></td>
                                <td><?= number_format($row->closed) ?></td>
                                <td><?= number_format($row->sale_done) ?></td>
                                <td><?= number_format($row->follow_up_1) ?></td>
                                <td><?= number_format($row->follow_up_2) ?></td>
                                <td><?= number_format($row->follow_up_3) ?></td>
                                <td><?= number_format($row->follow_up_4) ?></td>
                                <td><?= number_format($row->follow_up_5) ?></td>
                                <td><?= number_format($row->follow_up_6) ?></td>
                                <td><?= number_format($row->follow_up_more_than_6) ?></td>
                                <td><?= number_format($row->no_follow_up) ?></td>
                              </tr>
                            <?php endforeach ?>
                          <?php endif ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <th>Grand Total</th>
                            <th><?= number_format($summary['total_leads']) ?></th>
                            <th><?= number_format($summary['not_accepted']) ?></th>
                            <th><?= number_format($summary['demo_visited']) ?></th>
                            <th><?= number_format($summary['demo_pending']) ?></th>
                            <th><?= number_format($summary['closed']) ?></th>
                            <th><?= number_format($summary['sale_done']) ?></th>
                            <th colspan="7"></th>
                            <th><?= number_format($summary['no_follow_up']) ?></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
        <footer class="page-footer">
          <div class="pd-t-4 pd-b-0 pd-x-20">
            <div class="tx-10 tx-uppercase">
              <p class="pd-y-10 mb-0">Copyright&copy; 2021 | All rights reserved.</p>
            </div>
          </div>
        </footer>
      </div>
      </div>

      <a href="" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

      <script src="<?= base_url('')?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url('')?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url('')?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/pace/pace.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/countup/counterup.min.js"></script>
      <script src="<?= base_url('')?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url('')?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url('')?>assets/js/app.js"></script>
      <script src="<?= base_url('')?>assets/js/custom.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
      <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
      <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
      <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
      <script type="text/javascript">
        $(document).ready(function() {
          var exportTitle = 'State-wise Sales Dashboard';
          var exportContext = 'Report: <?= addslashes($state_name) ?> | Date Range: <?= date('d-M-Y', strtotime($sdate)) ?> to <?= date('d-M-Y', strtotime($edate)) ?>';
          var exportFilename = 'state-wise-sales-dashboard-<?= preg_replace('/[^A-Za-z0-9]+/', '-', strtolower($state_name)) ?>-<?= $sdate ?>-to-<?= $edate ?>';

          $('#myTable').DataTable({
            "lengthMenu": [[50, 100, -1], [50, 100, "All"]],
            dom: 'Bfrtip',
            order: [[1, 'desc'], [0, 'asc']],
            buttons: [
              {
                extend: 'copy',
                title: exportTitle,
                messageTop: exportContext,
                footer: true
              },
              {
                extend: 'csv',
                title: exportTitle,
                messageTop: exportContext,
                filename: exportFilename,
                footer: true
              },
              {
                extend: 'excel',
                title: exportTitle,
                messageTop: exportContext,
                filename: exportFilename,
                footer: true
              },
              {
                extend: 'pdf',
                title: exportTitle,
                messageTop: exportContext,
                filename: exportFilename,
                footer: true
              },
              {
                extend: 'print',
                title: exportTitle,
                messageTop: '<strong>' + exportContext + '</strong>',
                footer: true
              }
            ]
          });
        });
      </script>
   </body>
</html>

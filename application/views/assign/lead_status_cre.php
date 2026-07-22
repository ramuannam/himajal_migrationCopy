<?php
/*
 * ============================================================
 * PERFORMANCE NOTE — Move these queries to the Controller/Model
 * ============================================================
 * The current view fires ~15 DB queries per CRE employee inside
 * the foreach loop (N+1 problem). For 20 CREs that is 300+ queries
 * per page load.
 *
 * Recommended fix:
 *  1. In the Controller, fetch ALL transport sums in one GROUP BY query
 *     keyed by emp_id, and pass the result as an associative array.
 *  2. Do the same for lead counts (Total, Open, Closed, etc.) using
 *     GROUP BY lead_emp_id.
 *  3. Do the same for lead_action counts grouped by action_receiver.
 *  Then in the view just do: $data_map[$data->emp_id] ?? 0
 *
 * The changes below keep the existing per-row PHP logic intact but
 * add the tfoot totals row and an optimised DataTables config.
 * ============================================================
 */
?>
      <div class="page-inner">
        <div id="main-wrapper">

          <div class="pageheader pd-t-25 pd-b-35">
            <div class="pd-t-5 pd-b-5">
              <h1 class="pd-0 mg-0 tx-20">Leads Dashboard CRE</h1>
            </div>
            <div class="breadcrumb pd-0 mg-0">
              <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>">
                <i class="icon ion-ios-home-outline"></i> Home
              </a>
              <span class="breadcrumb-item active">Leads</span>
            </div>
          </div>

          <div class="row pt-3">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">

                <div class="card-header">
                  <h4 class="card-header-title">Leads Status Of CRE</h4>
                  <div class="card-header-btn">
                    <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true">
                      <i class="ion-ios-arrow-down"></i>
                    </a>
                    <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                    <a href="" data-toggle="expand"  class="btn card-expand"><i class="ion-android-expand"></i></a>
                    <a href="" data-toggle="remove"  class="btn card-remove"><i class="ion-android-close"></i></a>
                  </div>
                </div>

                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                       <b>Month Change will Data in Monthly Target Acheived and Support Sale Of Current Year</b>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                       <a href="<?= base_url('assign/lead_status_cre_month/01') ?>" type="" class="btn btn-success mr-2">Jan</a> 
                       <a href="<?= base_url('assign/lead_status_cre_month/02') ?>" type="" class="btn btn-success mr-2">Feb</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/03') ?>" type="" class="btn btn-success mr-2">Mar</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/04') ?>" type="" class="btn btn-success mr-2">Apr</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/05') ?>" type="" class="btn btn-success mr-2">May</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/06') ?>" type="" class="btn btn-success mr-2">June</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/07') ?>" type="" class="btn btn-success mr-2">July</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/08') ?>" type="" class="btn btn-success mr-2">Aug</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/09') ?>" type="" class="btn btn-success mr-2">Sep</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/10') ?>" type="" class="btn btn-success mr-2">Oct</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/11') ?>" type="" class="btn btn-success mr-2">Nov</a>
                       <a href="<?= base_url('assign/lead_status_cre_month/12') ?>" type="" class="btn btn-success mr-2">Dec</a>
                      </div>
                    </div>
                  </div> 
                  
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">

                      <!-- ── THEAD ──────────────────────────────────────────── -->
                      <thead>
                        <tr>
                          <th style="background-color: white;">CRE</th>
                          <th>Yearly Target Assigned</th>
                          <th>Yearly Target Achieved</th>
                          <th>Monthly Target Assigned</th>
                          <th>Monthly Target Achieved</th>
                          <th>Support Sale</th>
                          <th>Target Achieved (Today)</th>
                          <th>Total Leads</th>
                          <th>Not Accepted</th>
                          <th>Sale Done (Converted)</th>
                          <th>Open</th>
                          <th>Closed</th>
                          <th>Pending Demo</th>
                          <th>Today Follow Up</th>
                          <th>Missed Follow Up</th>
                          <th>Tomorrow Follow</th>
                          <th>Future Follow Up</th>
                          <th>Demo Requested</th>
                          <th>Demo Completed</th>
                          <th>Amount Due</th>
                        </tr>
                      </thead>

                      <!-- ── TBODY ──────────────────────────────────────────── -->
                      <tbody>
                        <?php
                        /* Cache financial-year session once — avoids re-querying inside the loop */
                        $session = $this->adminmodel->view_financial_year();

                        $now = date('Y-m-d');
                        $tom = date('Y-m-d', strtotime($now . ' +1 day'));

                        $date      = new DateTime();

                        foreach ($cre as $data) :
                        ?>
                        <tr>
                          <!-- CRE Name -->
                          <td style="background-color: white;">
                            <?= $data->emp_name ?><?= $data->emp_id ?>
                          </td>

                          <!-- Yearly Target Assigned -->
                          <td><?= (int)$data->tar_ruppees * 12 ?></td>

                          <!-- Yearly Target Achieved -->
                          <td><?php
                            $d = $this->db
                                  ->select_sum('ta_gst_amount')
                                  ->select_sum('ta_cash_amount')
                                  ->from('transport')
                                  ->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
                                  ->where('t_date >=', $session->fy_start_date)
                                  ->where('t_date <=', $session->fy_end_date)
                                  ->where('t_source', $data->emp_id)
                                  ->get()->row();
                            $yta = (int)$d->ta_gst_amount + round(18/100 * (int)$d->ta_gst_amount) + (int)$d->ta_cash_amount;
                            echo $yta;
                          ?></td>

                          <!-- Monthly Target Assigned -->
                          <td><?= $data->tar_ruppees ?></td>

                          <!-- Monthly Target Achieved -->
                          <td><?php
                            $d = $this->db
                                  ->select_sum('ta_gst_amount')
                                  ->select_sum('ta_cash_amount')
                                  ->from('transport')
                                  ->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
                                  ->where('t_date >=', $firstDate)
                                  ->where('t_date <=', $lastDate)
                                  ->where('t_source', $data->emp_id)
                                  ->get()->row();
                            $mta = (int)$d->ta_gst_amount + round(18/100 * (int)$d->ta_gst_amount) + (int)$d->ta_cash_amount;
                            echo $mta;
                          ?>                            

                          </td>

                          <!-- Support Sale -->
                          <td><?php
                            $d = $this->db
                                  ->select_sum('ta_gst_amount')
                                  ->select_sum('ta_cash_amount')
                                  ->from('transport')
                                  ->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
                                  ->join('leads', 'transport.t_lead_id = leads.lead_id', 'left')
                                  ->join('lead_action', 'lead_action.action_lead_id = transport.t_lead_id', 'left')
                                  ->where('t_date >=', $firstDate)
                                  ->where('t_date <=', $lastDate)
                                  ->where('action_receiver', $data->emp_id)
                                  ->where('action_creator !=', $data->emp_id)
                                  ->where('action_type', 'Assign For Demo')
                                  ->get()->row();
                            $mta = (int)$d->ta_gst_amount + round(18/100 * (int)$d->ta_gst_amount) + (int)$d->ta_cash_amount;
                            echo $mta;
                          ?></td>

                          <!-- Target Achieved Today -->
                          <td><?php
                            $t = $this->db
                                  ->select_sum('ta_gst_amount')
                                  ->select_sum('ta_cash_amount')
                                  ->from('transport')
                                  ->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
                                  ->where('t_source', $data->emp_id)
                                  ->where('t_date >=', $now)
                                  /*->where('t_del_note !=', null)*/
                                  ->get()->row();
                            echo (int)$t->ta_gst_amount + round(18/100 * (int)$t->ta_gst_amount) + (int)$t->ta_cash_amount;
                          ?></td>

                          <!-- Total Leads -->
                          <td><?php
                            echo $this->db->from('leads')->where('lead_emp_id', $data->emp_id)->count_all_results();
                          ?></td>

                          <!-- Not Accepted -->
                          <td><?php
                            echo $this->db->from('leads')
                                          ->where('lead_emp_id',    $data->emp_id)
                                          ->where('lead_cre_accept', '0')
                                          ->where('lead_excel',      '1')
                                          ->count_all_results();
                          ?></td>

                          <!-- Sale Done (Converted) -->
                          <td><?php
                            echo $this->db->from('leads')
                                          ->where('lead_emp_id',          $data->emp_id)
                                          ->where('lead_sale_done',        '1')
                                          ->where('lead_convert_customer', '1')
                                          ->count_all_results();
                          ?></td>

                          <!-- Open -->
                          <td><?php
                            echo $this->db->from('leads')
                                          ->where('lead_emp_id',          $data->emp_id)
                                          ->where('lead_sale_done',        '0')
                                          ->where('lead_convert_customer', '0')
                                          ->where('lead_closed',           '0')
                                          ->count_all_results();
                          ?></td>

                          <!-- Closed -->
                          <td><?php
                            echo $this->db->from('leads')
                                          ->where('lead_emp_id', $data->emp_id)
                                          ->where('lead_closed', '1')
                                          ->count_all_results();
                          ?></td>

                          <!-- Pending Demo -->
                          <td><?php
                            echo $this->db->from('leads')
                                          ->where('lead_emp_id',     $data->emp_id)
                                          ->where('lead_send_assign', '1')
                                          ->where('lead_demo_done',   '0')
                                          ->count_all_results();
                          ?></td>

                          <!-- Today Follow Up -->
                          <td><?php
                            echo $this->db->from('lead_action')
                                          ->join('emp',   'emp.emp_id = lead_action.action_receiver')
                                          ->join('leads', 'lead_action.action_lead_id = leads.lead_id')
                                          ->where('action_receiver', $data->emp_id)
                                          ->where('action_date',     $now)
                                          ->where('action_status',   '0')
                                          ->where('action_type',     'CALL')
                                          ->count_all_results();
                          ?></td>

                          <!-- Missed Follow Up -->
                          <td><?php
                            echo $this->db->from('lead_action')
                                          ->join('emp',   'emp.emp_id = lead_action.action_receiver')
                                          ->join('leads', 'lead_action.action_lead_id = leads.lead_id')
                                          ->where('action_receiver', $data->emp_id)
                                          ->where('action_status',   '0')
                                          ->where('action_date <',   $now)
                                          ->where('action_type',     'CALL')
                                          ->count_all_results();
                          ?></td>

                          <!-- Tomorrow Follow -->
                          <td><?php
                            echo $this->db->from('lead_action')
                                          ->join('emp',   'emp.emp_id = lead_action.action_receiver')
                                          ->join('leads', 'lead_action.action_lead_id = leads.lead_id')
                                          ->where('action_receiver', $data->emp_id)
                                          ->where('action_date',     $tom)
                                          ->where('action_status',   '0')
                                          ->where('action_type',     'CALL')
                                          ->count_all_results();
                          ?></td>

                          <!-- Future Follow Up -->
                          <td><?php
                            echo $this->db->from('lead_action')
                                          ->join('emp',   'emp.emp_id = lead_action.action_receiver')
                                          ->join('leads', 'lead_action.action_lead_id = leads.lead_id')
                                          ->where('action_receiver',  $data->emp_id)
                                          ->where('action_status',    '0')
                                          ->where('action_date >',    $now)
                                          ->where('action_type',      'CALL')
                                          ->count_all_results();
                          ?></td>

                          <!-- Demo Requested -->
                          <td><?php
                            echo $this->db->from('lead_action')
                                          ->join('emp',   'emp.emp_id = lead_action.action_receiver')
                                          ->join('leads', 'lead_action.action_lead_id = leads.lead_id')
                                          ->where('action_receiver', $data->emp_id)
                                          ->where('action_status',   '0')
                                          ->where('action_type',     'Assign For Demo')
                                          ->count_all_results();
                          ?></td>

                          <!-- Demo Completed -->
                          <td><?php
                            echo $this->db->from('lead_action')
                                          ->join('emp',   'emp.emp_id = lead_action.action_receiver')
                                          ->join('leads', 'lead_action.action_lead_id = leads.lead_id')
                                          ->where('action_receiver', $data->emp_id)
                                          ->where('action_status',   '1')
                                          ->where('action_type',     'Assign For Demo')
                                          ->count_all_results();
                          ?></td>

                          <!-- Amount Due -->
                          <td><?php
                            $due = $this->db
                                    ->select_sum('ta_gst_amount')
                                    ->select_sum('ta_cash_amount')
                                    ->from('transport')
                                    ->join('bill',             'bill.bill_trans_id = transport.trans_id',       'left')
                                    ->join('dispatch_source',  'dispatch_source.ds_id = transport.t_source',   'left')
                                    ->join('emp',              'emp.emp_id = transport.t_source',              'left')
                                    ->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
                                    ->where('t_date >=', $session->fy_start_date)
                                    ->where('t_date <=', $session->fy_end_date)
                                    ->where('t_source', $data->emp_id)
                                    ->get()->row();
                            $grandtotal = (int)$due->ta_gst_amount
                                        + round(18/100 * (int)$due->ta_gst_amount)
                                        + (int)$due->ta_cash_amount;
                            $jama    = $this->adminmodel->transport_amount_details_of_transport_sum_of_emp(
                                            $data->emp_id,
                                            $session->fy_start_date,
                                            $session->fy_end_date
                                       );
                            echo (int)$grandtotal - (int)$jama->tad_amount;
                          ?></td>

                        </tr>
                        <?php endforeach; ?>
                      </tbody>

                      <!-- ── TFOOT — column totals row ─────────────────────── -->
                      <tfoot>
                        <tr style="background-color: #f0f4ff; font-weight: 700;">
                          <th style="background-color: #f0f4ff;">TOTAL</th>
                          <!-- Columns 1-18: filled by DataTables footerCallback -->
                          <?php for ($i = 1; $i <= 19; $i++): ?>
                          <th></th>
                          <?php endfor; ?>
                        </tr>
                      </tfoot>

                    </table>
                  </div><!-- /.table-responsive -->
                </div><!-- /.card-body -->

              </div><!-- /.card -->
            </div>
          </div>

        </div><!-- /#main-wrapper -->

        <footer class="page-footer">
          <div class="pd-t-4 pd-b-0 pd-x-20">
            <div class="tx-10 tx-uppercase">
              <p class="pd-y-10 mb-0">Copyright &copy; 2026 | All rights reserved.</p>
            </div>
          </div>
        </footer>
      </div><!-- /.page-inner -->

      <a href="" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

      <!-- ── Scripts ─────────────────────────────────────────────────── -->
      <script src="<?= base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url() ?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url() ?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/pace/pace.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/countup/counterup.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/waypoints/waypoints.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/apex-chart/apexcharts.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/google-chart/google-chart.min.js"></script>
      <script src="<?= base_url() ?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
      <script src="<?= base_url() ?>assets/js/dashboard/analytics-dashboard-init.js"></script>
      <script src="<?= base_url() ?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url() ?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url() ?>assets/js/app.js"></script>
      <script src="<?= base_url() ?>assets/js/custom.js"></script>

      <!-- DataTables core (single copy — removed duplicate CDN include) -->
      <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
      <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
      <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

      <style>
        /* Ensure tfoot totals row is visible in browser print & PDF */
        @media print {
          tfoot { display: table-footer-group !important; }
          tfoot tr th { background-color: #f0f4ff !important; font-weight: 700 !important; -webkit-print-color-adjust: exact; }
        }
      </style>

      <script>
      $(document).ready(function () {

          /* ── Helper: collect totals from the live tfoot cells ─────────── */
          function getFooterRow() {
              var cells = $('#myTable tfoot tr th');
              var row   = [];
              cells.each(function () {
                  // Strip <strong> tags, keep plain number text
                  row.push($(this).text().trim());
              });
              return row;
          }

          var table = $('#myTable').DataTable({
              lengthMenu : [[50, 100, -1], [50, 100, 'All']],
              dom        : 'Bfrtip',
              scrollX       : true,
              scrollCollapse: true,
              autoWidth     : false,
              fixedColumns  : { leftColumns: 1 },
              orderCellsTop : true,
              paging        : true,

              /* ── Column totals ──────────────────────────────────────────── */
              footerCallback: function () {
                  var api = this.api();
                  for (var col = 1; col <= 19; col++) {
                      var colTotal = api
                          .column(col, { page: 'all' })
                          .data()
                          .reduce(function (acc, val) {
                              return acc + (parseFloat((val + '').replace(/[^0-9.-]/g, '')) || 0);
                          }, 0);
                      $(api.column(col).footer()).html(
                          '<strong>' + colTotal.toLocaleString('en-IN') + '</strong>'
                      );
                  }
              },

              /* ── Export buttons ─────────────────────────────────────────── */
              buttons: [
                  'copy',
                  'csv',

                  /* Excel — append totals as an extra row */
                  {
                      extend   : 'excel',
                      customize: function (xlsx) {
                          var sheet  = xlsx.xl.worksheets['sheet1.xml'];
                          var totals = getFooterRow();
                          /* Build an <row> node with one <c> per column */
                          var lastRow = $('row', sheet).length; // 0-based count after header
                          var ns      = 'xmlns="http://schemas.openxmlformats.org/spreadsheetml/sheet"';
                          var cells   = totals.map(function (val, i) {
                              var col  = String.fromCharCode(65 + i); // A, B, C …
                              var rNum = lastRow + 1;
                              var num  = parseFloat(val.replace(/,/g, '')) || 0;
                              if (i === 0) {
                                  // First cell: text "TOTAL"
                                  return '<c r="' + col + rNum + '" t="inlineStr"><is><t>TOTAL</t></is></c>';
                              }
                              return '<c r="' + col + rNum + '"><v>' + num + '</v></c>';
                          }).join('');
                          $('sheetData', sheet).append('<row ' + ns + '>' + cells + '</row>');
                      }
                  },

                  /* PDF — append totals row via pdfmake */
                  {
                      extend   : 'pdf',
                      customize: function (doc) {
                          var totals = getFooterRow();
                          var footerRow = totals.map(function (val, i) {
                              return { text: val || '0', bold: true, fillColor: '#f0f4ff', fontSize: 7 };
                          });
                          doc.content[1].table.body.push(footerRow);
                      }
                  },

                  /* Print — inject tfoot into the printed window */
                  {
                      extend   : 'print',
                      customize: function (win) {
                          var totals = getFooterRow();
                          var cells  = totals.map(function (val, i) {
                              return '<th style="background:#f0f4ff;font-weight:700;padding:6px 8px;border:1px solid #ccc;">'
                                     + (val || '0') + '</th>';
                          }).join('');
                          var tfootHtml =
                              '<tfoot>' +
                              '<tr style="background:#f0f4ff;">' + cells + '</tr>' +
                              '</tfoot>';

                          /* Append tfoot to the printed table */
                          $(win.document.body).find('table').append(tfootHtml);

                          /* Extra print styles */
                          $(win.document.head).append(
                              '<style>' +
                              'body { font-size: 11px; }' +
                              'table { border-collapse: collapse; width: 100%; }' +
                              'th, td { border: 1px solid #ccc; padding: 4px 6px; }' +
                              'thead th { background: #343a40; color: #fff; }' +
                              'tfoot th { background: #f0f4ff; font-weight: 700; }' +
                              '@page { size: landscape; margin: 10mm; }' +
                              '</style>'
                          );
                      }
                  }
              ]
          });

      });
      </script>
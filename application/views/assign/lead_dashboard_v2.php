
<div class="page-inner">
  <div id="main-wrapper">

    <div class="pageheader pd-t-25 pd-b-15">
      <div class="pd-t-5 pd-b-5">
        <h1 class="pd-0 mg-0 tx-20">Lead Performance Dashboard</h1>
      </div>
      <div class="breadcrumb pd-0 mg-0">
        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
        <span class="breadcrumb-item active">Lead Dashboard</span>
      </div>
    </div>

    <!-- ══════════════ FILTER BAR ══════════════ -->
    <div class="card mb-3" style="border-radius:var(--card-radius,14px)">
      <div class="card-body" style="padding:16px 20px">
        <form id="dashFilterForm" class="d-flex flex-wrap align-items-end gap-2">
          <div style="min-width:160px">
            <label style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px">Period</label>
            <select name="filter" id="filterSelect" class="form-control form-control-sm">
              <option value="today"      <?= $filter=='today'?'selected':'' ?>>Today</option>
              <option value="yesterday"  <?= $filter=='yesterday'?'selected':'' ?>>Yesterday</option>
              <option value="this_week"  <?= $filter=='this_week'?'selected':'' ?>>This Week</option>
              <option value="this_month" <?= $filter=='this_month'?'selected':'' ?>>This Month</option>
              <option value="last_month" <?= $filter=='last_month'?'selected':'' ?>>Last Month</option>
              <option value="custom"     <?= $filter=='custom'?'selected':'' ?>>Custom Range</option>
            </select>
          </div>
          <div id="customDateWrap" style="display:<?= $filter=='custom'?'flex':'none' ?>;gap:8px">
            <div>
              <label style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Start</label>
              <input type="date" name="sdate" id="sdateInput" class="form-control form-control-sm" value="<?= $sdate ?>">
            </div>
            <div>
              <label style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">End</label>
              <input type="date" name="edate" id="edateInput" class="form-control form-control-sm" value="<?= $edate ?>">
            </div>
          </div>
          <div style="min-width:200px">
            <label style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px">Employee</label>
            <select name="emp_id" id="empSelect" class="form-control form-control-sm">
              <option value="all" <?= $emp_id=='all'?'selected':'' ?>>All Employees (Manager View)</option>
              <?php foreach ($cre as $c): ?>
              <option value="<?= $c->emp_id ?>" <?= $emp_id==$c->emp_id?'selected':'' ?>><?= htmlspecialchars($c->emp_name) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-primary btn-sm" style="height:31px"><i class="fa fa-filter mr-1"></i>Apply</button>
          <span class="ml-auto" style="font-size:12px;color:#64748b;align-self:center"><i class="fa fa-calendar mr-1"></i><span id="rangeLabel"><?= date('d M Y',strtotime($sdate)) ?> – <?= date('d M Y',strtotime($edate)) ?></span></span>
        </form>
      </div>
    </div>

    <div id="dashboardBody">
    <?php
      // ── Trend helper ──
      function kpi_trend($cur, $prev) {
        if ($prev == 0) return $cur > 0 ? ['+100%','up'] : ['0%','flat'];
        $pct = round((($cur - $prev) / $prev) * 100, 1);
        if ($pct > 0)  return ['+'.$pct.'%', 'up'];
        if ($pct < 0)  return [$pct.'%', 'down'];
        return ['0%', 'flat'];
      }
      $arrow = ['up'=>'<i class="fa fa-arrow-up" style="color:#16A34A"></i>','down'=>'<i class="fa fa-arrow-down" style="color:#DC2626"></i>','flat'=>'<i class="fa fa-minus" style="color:#94a3b8"></i>'];
    ?>

    <!-- ══════════════ SECTION 1: KPI CARDS ══════════════ -->
    <div class="row row-xs mb-1">
      <?php
      $cards = [
        ['Leads Assigned',         $kpi['leads_assigned'],        'fa-user-plus',      '#0B63CE', 'Leads created in this period'],
        ['New Leads',              $kpi['new_leads'],             'fa-bolt',           '#0B63CE', 'Same as Leads Assigned (no employee filter excluded)'],
        ['Calls Logged',           $kpi['followups_due'],         'fa-phone',          '#F59E0B', 'Total call activity — one lead may have multiple calls'],
        ['Calls Completed',        $kpi['followups_done'],        'fa-check-circle',   '#16A34A', 'Total completed calls in this period'],
        ['Leads Followed-up',      $kpi['leads_followed_up'],     'fa-user-clock',     '#F59E0B', 'Distinct leads that received ≥1 call — comparable to Leads Assigned'],
        ['Leads Followup Done',    $kpi['leads_followup_done'],   'fa-user-check',     '#16A34A', 'Distinct leads whose follow-up is marked complete'],
        ['Demos Assigned',         $kpi['demos_assigned'],        'fa-calendar',       '#0B63CE', 'Demos scheduled in this period'],
        ['Demos Completed',        $kpi['demos_completed'],       'fa-clipboard-check','#16A34A', 'Demos marked done'],
        ['Closed Won',             $kpi['closed_won'],            'fa-trophy',         '#16A34A', 'Leads converted to sale'],
        ['Closed Lost',            $kpi['closed_lost'],           'fa-times-circle',   '#DC2626', 'Leads closed without a sale'],
      ];
      foreach ($cards as $c):
        [$val, $prev] = $c[1];
        [$pct, $dir] = kpi_trend($val, $prev);
      ?>
      <div class="col-6 col-md-3 mb-3">
        <div class="card h-100" title="<?= htmlspecialchars($c[4]) ?>" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:16px 18px">
            <div style="width:38px;height:38px;border-radius:10px;background:<?= $c[3] ?>1a;color:<?= $c[3] ?>;display:flex;align-items:center;justify-content:center;margin-bottom:10px;font-size:16px">
              <i class="fa <?= $c[2] ?>"></i>
            </div>
            <div style="font-size:24px;font-weight:800;color:#1e293b" class="kpi-val"><?= number_format($val) ?></div>
            <div style="font-size:12px;color:#64748b;margin-bottom:2px"><?= $c[0] ?></div>
            <div style="font-size:10px;color:#b0b8c4;margin-bottom:6px;line-height:1.3"><?= htmlspecialchars($c[4]) ?></div>
            <div style="font-size:11px"><?= $arrow[$dir] ?> <span style="font-weight:600;color:<?= $dir=='up'?'#16A34A':($dir=='down'?'#DC2626':'#94a3b8') ?>"><?= $pct ?></span> <span style="color:#94a3b8">vs prev period (<?= number_format($prev) ?>)</span></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

      <!-- Revenue, Conversion %, Avg Response — wider highlight cards -->
      <div class="col-6 col-md-4 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;background:linear-gradient(135deg,#0B63CE,#063e8a);color:#fff;box-shadow:0 4px 16px rgba(11,99,206,.3)">
          <div class="card-body" style="padding:18px 20px">
            <div style="font-size:11px;opacity:.75;text-transform:uppercase;letter-spacing:1px">Revenue Generated</div>
            <div style="font-size:30px;font-weight:900;margin:4px 0">₹<?= number_format($kpi['revenue'][0]) ?></div>
            <?php [$pct,$dir] = kpi_trend($kpi['revenue'][0], $kpi['revenue'][1]); ?>
            <div style="font-size:12px;opacity:.85"><?= $dir=='up'?'▲':($dir=='down'?'▼':'–') ?> <?= $pct ?> vs previous period</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:18px 20px">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:1px">Conversion Rate</div>
            <div style="font-size:30px;font-weight:900;color:#16A34A;margin:4px 0"><?= $conversion_pct ?>%</div>
            <div style="font-size:12px;color:#94a3b8"><?= $kpi['closed_won'][0] ?> won of <?= $kpi['leads_assigned'][0] ?> assigned</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:18px 20px">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:1px">Avg Lead Response Time</div>
            <div style="font-size:30px;font-weight:900;color:#F59E0B;margin:4px 0"><?= $kpi['avg_response_hrs'][0] ?> hrs</div>
            <div style="font-size:12px;color:#94a3b8">Time to first follow-up call</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Hot / Warm / Cold strip -->
    <?php if (!empty($lead_type_breakdown)): ?>
    <div class="row mb-3">
      <div class="col-12">
        <div class="card" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:14px 20px;display:flex;gap:24px;flex-wrap:wrap;align-items:center">
            <span style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase">Lead Type</span>
            <?php foreach ($lead_type_breakdown as $lt):
              $label = $lt->lead_type ?: 'Unclassified';
              $color = stripos($label,'hot')!==false ? '#DC2626' : (stripos($label,'warm')!==false ? '#F59E0B' : (stripos($label,'cold')!==false ? '#0B63CE' : '#64748b'));
            ?>
            <span style="display:flex;align-items:center;gap:6px">
              <span style="width:9px;height:9px;border-radius:50%;background:<?= $color ?>"></span>
              <span style="font-size:13px;color:#1e293b"><?= htmlspecialchars($label) ?></span>
              <span style="font-size:12px;font-weight:700;color:<?= $color ?>"><?= $lt->cnt ?></span>
            </span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════ SECTION 2: PIPELINE FUNNEL ══════════════ -->
    <div class="row mb-3">
      <div class="col-md-7 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:20px">
            <h6 style="font-weight:700;margin-bottom:16px">Lead Pipeline / Funnel</h6>
            <canvas id="funnelChart" height="220"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-5 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:20px">
            <h6 style="font-weight:700;margin-bottom:14px">Stage Breakdown</h6>
            <?php
              $funnel_total = $funnel[0]['count'] ?: 1;
              foreach ($funnel as $i => $stage):
                $pct = round(($stage['count'] / $funnel_total) * 100, 1);
                $colors = ['#0B63CE','#3b82f6','#60a5fa','#93c5fd','#16A34A','#DC2626'];
            ?>
            <div style="margin-bottom:12px">
              <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                <span style="font-weight:600;color:#1e293b"><?= $stage['stage'] ?></span>
                <span style="color:#64748b"><?= $stage['count'] ?> (<?= $pct ?>%)</span>
              </div>
              <div style="height:7px;border-radius:10px;background:#e2e8f0">
                <div style="height:100%;border-radius:10px;width:<?= $pct ?>%;background:<?= $colors[$i] ?>"></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════ SECTION 3: FOLLOW-UP MANAGEMENT ══════════════ -->
    <div class="row mb-3">
      <div class="col-12 mb-2">
        <div class="d-flex gap-2 flex-wrap">
          <span class="badge" style="background:#0B63CE1a;color:#0B63CE;font-size:12px;padding:6px 12px;border-radius:20px" title="Total call activity logged in the selected period"><i class="fa fa-phone mr-1"></i>Calls in Period: <?= $kpi['followups_due'][0] ?></span>
          <span class="badge" style="background:#16A34A1a;color:#16A34A;font-size:12px;padding:6px 12px;border-radius:20px" title="Calls marked completed in the selected period"><i class="fa fa-check mr-1"></i>Completed: <?= $kpi['followups_done'][0] ?></span>
          <span class="badge" style="background:#DC26261a;color:#DC2626;font-size:12px;padding:6px 12px;border-radius:20px" title="Pending calls whose scheduled date has already passed (as of today, regardless of filter)"><i class="fa fa-exclamation-triangle mr-1"></i>Overdue (as of today): <?= $followups_overdue ?></span>
          <span class="badge" style="background:#7c3aed1a;color:#7c3aed;font-size:12px;padding:6px 12px;border-radius:20px" title="Distinct leads that received at least one call — comparable to Leads Assigned"><i class="fa fa-users mr-1"></i>Leads Followed-up: <?= $kpi['leads_followed_up'][0] ?></span>
        </div>
      </div>
      <div class="col-12">
        <div class="card" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:18px 20px">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 style="font-weight:700;margin:0">Date-wise Follow-up Tracker</h6>
              <input type="text" id="fuSearch" class="form-control form-control-sm" placeholder="Search..." style="width:200px">
            </div>
            <div class="table-responsive">
              <table class="table table-hover mb-0" id="followupTable" style="font-size:13px">
                <thead><tr style="background:#f8fafc">
                  <th>Lead Name</th><th>Mobile</th><th>Assigned Employee</th><th>Follow-up Date</th><th>Time</th><th>Last Remark</th><th>Status</th>
                </tr></thead>
                <tbody>
                  <?php foreach ($followup_rows as $f):
                    $is_overdue = $f->action_status=='0' && strtotime($f->action_date) < strtotime(date('Y-m-d'));
                  ?>
                  <tr style="<?= $is_overdue?'background:#fff1f1':'' ?>">
                    <td style="font-weight:600"><?= htmlspecialchars($f->own_name?:'-') ?></td>
                    <td><?= htmlspecialchars($f->own_phone?:'-') ?></td>
                    <td><?= htmlspecialchars($f->emp_name?:'Unassigned') ?></td>
                    <td style="<?= $is_overdue?'color:#DC2626;font-weight:700':'' ?>"><?= date('d M Y', strtotime($f->action_date)) ?><?php if($is_overdue): ?> <span style="font-size:10px;background:#DC2626;color:#fff;padding:1px 6px;border-radius:10px">OVERDUE</span><?php endif; ?></td>
                    <td><?= $f->action_time ?: '-' ?></td>
                    <td style="color:#64748b"><?= htmlspecialchars(mb_strimwidth((string)$f->action_text, 0, 40, '...')) ?></td>
                    <td><?php if($f->action_status=='1'): ?><span class="badge" style="background:#16A34A1a;color:#16A34A">Completed</span><?php elseif($is_overdue): ?><span class="badge" style="background:#DC26261a;color:#DC2626">Overdue</span><?php else: ?><span class="badge" style="background:#F59E0B1a;color:#F59E0B">Pending</span><?php endif; ?></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (empty($followup_rows)): ?>
                  <tr><td colspan="7" class="text-center text-muted py-3">No follow-ups in this period</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════ SECTION 4: EMPLOYEE PERFORMANCE (Manager view) ══════════════ -->
    <?php if ($emp_id == 'all'): ?>
    <div class="row mb-3">
      <div class="col-12">
        <div class="card" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:18px 20px">
            <h6 style="font-weight:700;margin-bottom:14px"><i class="fa fa-ranking-star mr-2" style="color:#0B63CE"></i>Employee Scorecard &amp; Ranking</h6>
            <div class="table-responsive">
              <table class="table table-hover mb-0" style="font-size:13px">
                <thead><tr style="background:#f8fafc">
                  <th>#</th><th>Employee</th><th>Leads Assigned</th><th>Follow-ups Done</th><th>Demos Done</th><th>Closed Sales</th><th>Revenue</th><th>Conversion</th>
                </tr></thead>
                <tbody>
                  <?php $rank=1; foreach ($scorecard as $s): ?>
                  <tr>
                    <td><?php if($rank<=3): ?><i class="fa fa-trophy" style="color:<?= $rank==1?'#F59E0B':($rank==2?'#94a3b8':'#b45309') ?>"></i><?php endif; ?> <?= $rank++ ?></td>
                    <td style="font-weight:600"><?= htmlspecialchars($s->emp_name) ?></td>
                    <td><?= number_format($s->leads_assigned) ?></td>
                    <td><?= number_format($s->followups_done) ?></td>
                    <td><?= number_format($s->demos_done) ?></td>
                    <td><?= number_format($s->closed_sales) ?></td>
                    <td style="font-weight:700;color:#16A34A">₹<?= number_format($s->revenue) ?></td>
                    <td><span class="badge" style="background:#0B63CE1a;color:#0B63CE"><?= $s->conversion_rate ?>%</span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- ══════════════ SECTION 5: REVENUE / SALES ══════════════ -->
    <div class="row mb-3">
      <div class="col-md-7 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:20px">
            <h6 style="font-weight:700;margin-bottom:14px">Revenue Trend</h6>
            <canvas id="revenueTrendChart" height="100"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-5 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:20px">
            <h6 style="font-weight:700;margin-bottom:14px">Revenue by Product</h6>
            <canvas id="productRevChart" height="180"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:20px">
            <h6 style="font-weight:700;margin-bottom:14px">Revenue by City</h6>
            <div class="table-responsive">
              <table class="table table-sm mb-0" style="font-size:13px">
                <thead><tr><th>City</th><th>Revenue</th></tr></thead>
                <tbody>
                  <?php foreach (array_slice($revenue_city,0,8) as $rc): ?>
                  <tr><td><?= htmlspecialchars($rc->city_name ?: 'Unspecified') ?></td><td style="font-weight:700;color:#16A34A">₹<?= number_format($rc->revenue) ?></td></tr>
                  <?php endforeach; ?>
                  <?php if (empty($revenue_city)): ?><tr><td colspan="2" class="text-center text-muted py-2">No revenue data in this period</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-3">
        <div class="card h-100" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:20px">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 style="font-weight:700;margin:0">Lead Source Performance <span style="font-size:11px;color:#94a3b8;font-weight:400">(all sources)</span></h6>
              <span class="badge" style="background:#0B63CE1a;color:#0B63CE"><?= count($source_perf) ?> sources</span>
            </div>
            <div class="table-responsive" style="max-height:320px;overflow-y:auto">
              <table class="table table-sm mb-0" style="font-size:13px">
                <thead style="position:sticky;top:0;background:#fff;z-index:1"><tr><th>Source</th><th>Leads</th><th>Closed</th><th>Revenue</th><th>Conv%</th></tr></thead>
                <tbody>
                  <?php
                    // Sort: named sources first by revenue desc, "Not Specified" always last regardless of its numbers
                    $named = array_filter($source_perf, function($s){ return $s->ls_name !== 'Not Specified'; });
                    $unspecified = array_filter($source_perf, function($s){ return $s->ls_name === 'Not Specified'; });
                    $ordered_sources = array_merge($named, $unspecified);
                  ?>
                  <?php foreach ($ordered_sources as $sp): 
                    $is_unspecified = $sp->ls_name === 'Not Specified';
                  ?>
                  <tr style="<?= $is_unspecified ? 'opacity:.65' : '' ?>">
                    <td><?= htmlspecialchars($sp->ls_name) ?><?php if($is_unspecified): ?> <i class="fa fa-question-circle" style="color:#94a3b8" title="Leads with no source selected at creation"></i><?php endif; ?></td>
                    <td><?= number_format($sp->leads_count) ?></td>
                    <td><?= number_format($sp->sales_closed) ?></td>
                    <td style="font-weight:700;color:#16A34A">₹<?= number_format($sp->revenue) ?></td>
                    <td><span class="badge" style="background:#0B63CE1a;color:#0B63CE"><?= $sp->conversion_pct ?>%</span></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (empty($source_perf)): ?><tr><td colspan="5" class="text-center text-muted py-2">No source data in this period</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════ SECTION 6: DEMO MANAGEMENT ══════════════ -->
    <div class="row mb-3">
      <div class="col-12">
        <div class="card" style="border-radius:12px;border:none;box-shadow:0 2px 10px rgba(0,0,0,.06)">
          <div class="card-body" style="padding:18px 20px">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 style="font-weight:700;margin:0">Demo Management</h6>
              <div class="d-flex gap-2">
                <span class="badge" style="background:#0B63CE1a;color:#0B63CE;padding:6px 10px">Assigned: <?= $kpi['demos_assigned'][0] ?></span>
                <span class="badge" style="background:#16A34A1a;color:#16A34A;padding:6px 10px">Completed: <?= $kpi['demos_completed'][0] ?></span>
                <span class="badge" style="background:#F59E0B1a;color:#F59E0B;padding:6px 10px">Pending: <?= max(0,$kpi['demos_assigned'][0]-$kpi['demos_completed'][0]) ?></span>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-hover mb-0" style="font-size:13px">
                <thead><tr style="background:#f8fafc"><th>Customer</th><th>Product</th><th>Demo Date</th><th>Assigned Employee</th><th>Status</th><th>Remarks</th></tr></thead>
                <tbody>
                  <?php foreach ($demo_rows as $d): ?>
                  <tr>
                    <td style="font-weight:600"><?= htmlspecialchars($d->own_name?:'-') ?></td>
                    <td><?= htmlspecialchars($d->pro_name?:'-') ?></td>
                    <td><?= date('d M Y', strtotime($d->action_date)) ?></td>
                    <td><?= htmlspecialchars($d->emp_name?:'-') ?></td>
                    <td><?php if($d->action_status=='1'): ?><span class="badge" style="background:#16A34A1a;color:#16A34A">Completed</span><?php else: ?><span class="badge" style="background:#F59E0B1a;color:#F59E0B">Pending</span><?php endif; ?></td>
                    <td style="color:#64748b"><?= htmlspecialchars(mb_strimwidth((string)$d->action_text,0,40,'...')) ?></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (empty($demo_rows)): ?><tr><td colspan="6" class="text-center text-muted py-3">No demos in this period</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    </div><!-- /#dashboardBody -->

  </div>
</div>

<!-- Chart.js (bundled locally) -->
<script src="<?= base_url('')?>assets/plugins/chartjs/chartjs.js"></script>
<script src="<?= base_url('')?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url('')?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?= base_url('')?>assets/js/app.js"></script>

<script>
(function(){
  var FUNNEL_DATA = <?= json_encode(array_column($funnel,'count')) ?>;
  var FUNNEL_LABELS = <?= json_encode(array_column($funnel,'stage')) ?>;
  var TREND_LABELS = <?= json_encode(array_map(function($r){ return date('d M', strtotime($r->d)); }, $revenue_trend)) ?>;
  var TREND_DATA = <?= json_encode(array_map(function($r){ return round($r->amount); }, $revenue_trend)) ?>;
  var PROD_LABELS = <?= json_encode(array_slice(array_map(function($p){ return $p->pro_name?:'Unknown'; }, $revenue_product),0,6)) ?>;
  var PROD_DATA = <?= json_encode(array_slice(array_map(function($p){ return round($p->revenue); }, $revenue_product),0,6)) ?>;

  new Chart(document.getElementById('funnelChart'), {
    type: 'bar',
    data: { labels: FUNNEL_LABELS, datasets: [{ label:'Leads', data: FUNNEL_DATA, backgroundColor:['#0B63CE','#3b82f6','#60a5fa','#93c5fd','#16A34A','#DC2626'], borderRadius:6 }]},
    options: { indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true}} }
  });

  new Chart(document.getElementById('revenueTrendChart'), {
    type: 'line',
    data: { labels: TREND_LABELS, datasets: [{ label:'Revenue', data: TREND_DATA, borderColor:'#0B63CE', backgroundColor:'rgba(11,99,206,.08)', borderWidth:2, fill:true, tension:.35, pointRadius:3 }]},
    options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true, ticks:{callback:function(v){return '₹'+v.toLocaleString('en-IN');}}}} }
  });

  new Chart(document.getElementById('productRevChart'), {
    type: 'doughnut',
    data: { labels: PROD_LABELS, datasets: [{ data: PROD_DATA, backgroundColor:['#0B63CE','#16A34A','#F59E0B','#DC2626','#7c3aed','#0891b2'], borderWidth:2, borderColor:'#fff' }]},
    options: { cutout:'60%', plugins:{legend:{position:'bottom',labels:{boxWidth:10,font:{size:11}}}} }
  });

  // ── Filter form: toggle custom date range visibility ──
  document.getElementById('filterSelect').addEventListener('change', function(){
    document.getElementById('customDateWrap').style.display = (this.value === 'custom') ? 'flex' : 'none';
  });

  // ── Follow-up table client-side search ──
  var fuSearch = document.getElementById('fuSearch');
  if (fuSearch) {
    fuSearch.addEventListener('keyup', function(){
      var q = this.value.toLowerCase();
      document.querySelectorAll('#followupTable tbody tr').forEach(function(tr){
        tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
      });
    });
  }
})();
</script>

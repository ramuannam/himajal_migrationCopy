<?php
/**
 * Shared CRE leads browser (v2) — included by cre/view_leads.php and
 * cre/view_leads_uploaded_accepted.php, which set $cfg first.
 *
 * Expects from controller: $mode, $counts, $reason
 * Expects from wrapper:    $cfg = [title, subtitle, ajax, export]
 *
 * Page-wise loading: the table asks <?= '' ?>the server for 25 rows at a time
 * (cre/*_data endpoints). The 21 legacy columns are reorganised into 6
 * scannable ones + an expandable detail row per lead. The three per-row
 * modals are now three SHARED modals wired by JS.
 */
$cfg += array('mode' => isset($mode) ? $mode : 'all', 'family' => 'lead',
              'datecol' => 'Follow Up', 'select' => null);
if (!isset($counts) || !is_array($counts)) {
    $counts = array('total' => 0, 'open' => 0, 'sale' => 0, 'closed' => 0, 'demo_req' => 0);
}
if (!isset($reason) || !is_array($reason)) { $reason = array(); }
/* hj-cre-engine v4 */
?>
<div class="page-inner">
  <div id="main-wrapper">

    <div class="pageheader pd-t-25 pd-b-20">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div>
          <h1 class="pd-0 mg-0 tx-20"><?= $cfg['title'] ?></h1>
          <div style="font-size:12px;color:#7C8DA6;margin-top:3px"><?= $cfg['subtitle'] ?></div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button type="button" class="lb-btn" id="lbRefresh" title="Reload">&#8635; Refresh</button>
          <a class="lb-btn lb-btn-gold" id="lbExport" href="#">&#8681; Export CSV</a>
        </div>
      </div>
      <div class="breadcrumb pd-0 mg-0" style="margin-top:6px!important">
        <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
        <span class="breadcrumb-item active"><?= $cfg['title'] ?></span>
      </div>
    </div>

    <?php if ($flash = $this->session->flashdata('message')): ?>
    <div class="alert alert-success" style="border:none;border-radius:12px;background:#16A34A14;color:#15803D;font-weight:600">
      <?= $flash ?>
    </div>
    <?php endif; ?>

    <?php if ($cfg['select']): ?>
    <?= form_open($cfg['select']['action'], array('id' => 'selForm')) ?>
      <div class="bulkbar" id="selBar">
        <div class="bulkbar-left">
          <span class="bulkcount"><b id="selCount2">0</b> selected</span>
          <button type="button" class="bulk-chip" id="selPage2">Select page</button>
          <button type="button" class="bulk-chip" id="selAll2">Select all filtered</button>
          <button type="button" class="bulk-chip bulk-chip-ghost" id="selClear2">Clear</button>
        </div>
        <div class="bulkbar-right">
          <button type="submit" class="btn bulk-go" id="selGo" disabled>
            <i class="fa fa-check mr-1"></i> <span id="selGoTxt"><?= html_escape($cfg['select']['label']) ?></span>
          </button>
        </div>
      </div>
    </form>
    <?php endif; ?>

    <!-- ── stat chips = status filter ─────────────────────────────────── -->
    <?php
      // Pages that already exclude closed/sale (accepted-pending, not-accepted)
      // shouldn't show Sale/Closed chips — they'd always read 0 and mislead.
      $lifecycle_hidden = in_array($cfg['mode'], array('accepted_open', 'not_accepted'), true);
    ?>
    <div class="lb-chips" id="lbChips">
      <button class="lb-chip is-on" data-status="">All <b><?= $counts['total'] ?></b></button>
      <?php if (!$lifecycle_hidden): ?>
      <button class="lb-chip" data-status="open">Open <b><?= $counts['open'] ?></b></button>
      <button class="lb-chip" data-status="sale">Sale Done <b><?= $counts['sale'] ?></b></button>
      <?php endif; ?>
      <button class="lb-chip" data-status="demo_req">Demo Requested <b><?= $counts['demo_req'] ?></b></button>
      <?php if (!$lifecycle_hidden): ?>
      <button class="lb-chip" data-status="closed">Closed <b><?= $counts['closed'] ?></b></button>
      <?php endif; ?>
    </div>

    <div class="card lb-card">
      <div class="lb-toolbar">
        <div class="lb-search">
          <span>&#128269;</span>
          <input type="search" id="lbSearch" placeholder="Search name, phone, city, product&hellip;" autocomplete="off">
        </div>
        <select id="lbSort" class="lb-select" title="Sort">
          <option value="lead_id:desc">Newest first</option>
          <option value="lead_id:asc">Oldest first</option>
          <option value="own_name:asc">Name A&ndash;Z</option>
          <option value="lead_pro_name:asc">Product A&ndash;Z</option>
          <option value="lead_closed:asc">Status</option>
          <option value="lead_demo_done:asc">Demo status</option>
          <option value="last_follow_up:desc">Last follow up &darr;</option>
          <option value="last_follow_up:asc">Last follow up &uarr;</option>
          <option value="lead_date:desc">Lead date &darr;</option>
        </select>
        <select id="lbLen" class="lb-select" title="Rows per page">
          <option value="25">25 / page</option>
          <option value="50">50 / page</option>
          <option value="100">100 / page</option>
        </select>
        <span class="lb-info" id="lbInfo"></span>
      </div>

      <div class="lb-tablewrap">
        <table id="leadsTable" class="lb-table" style="width:100%">
          <thead>
            <tr>
              <?php if ($cfg['select']): ?><th class="lb-th-sel"><input type="checkbox" id="chkAll" class="lb-cb"></th><?php endif; ?>
              <th class="lb-th-exp"></th>
              <th class="lb-th-id lb-sort" data-order="lead_id" aria-sort="descending">Lead ID <span class="lb-sort-icon">↕</span></th>
              <th>Lead</th>
              <th class="lb-hide-sm lb-sort" data-order="lead_pro_name">Product <span class="lb-sort-icon">↕</span></th>
              <th class="lb-sort" data-order="lead_closed">Status <span class="lb-sort-icon">↕</span></th>
              <th class="lb-hide-sm lb-sort" data-order="lead_demo_done">Demo <span class="lb-sort-icon">↕</span></th>
              <th class="lb-hide-sm lb-sort" data-order="last_follow_up"><?= html_escape($cfg['datecol']) ?> <span class="lb-sort-icon">↕</span></th>
              <th class="lb-th-act">Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
        <div class="lb-loading" id="lbLoading"><span class="lb-spin"></span> Loading&hellip;</div>
      </div>
    </div>

  </div><!-- /#main-wrapper -->
</div><!-- /.page-inner -->

<!-- ══ shared modal: Close Lead ══ -->
<div class="modal fade" id="mClose" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document"><div class="modal-content lb-modal">
    <div class="modal-header">
      <h5 class="modal-title">Close Lead &mdash; <span class="lb-mlead"></span></h5>
      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
    </div>
    <div class="modal-body">
      <?= form_open_multipart('', array('id' => 'fClose')) ?>
        <div class="form-group">
          <label class="lb-label">Closing reason</label>
          <select class="form-control" name="close_reason" required>
            <option value="">Select Closing Reason</option>
            <?php foreach ($reason as $rea): ?>
            <option value="<?= html_escape($rea->cr_name) ?>"><?= html_escape($rea->cr_name) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <button class="btn btn-danger">Close this lead</button>
      </form>
    </div>
  </div></div>
</div>

<!-- ══ shared modal: Send To Assign ══ -->
<div class="modal fade" id="mAssign" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document"><div class="modal-content lb-modal">
    <div class="modal-header">
      <h5 class="modal-title">Send To Assign &mdash; <span class="lb-mlead"></span></h5>
      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
    </div>
    <div class="modal-body">
      <?= form_open_multipart('', array('id' => 'fAssign')) ?>
        <input type="hidden" name="lead_id" value="">
        <input type="hidden" name="action" value="Assign For Demo">
        <div class="form-row">
          <div class="form-group col-md-12">
            <label class="lb-label">Remark</label>
            <input name="message" type="text" class="form-control" required placeholder="Remark">
          </div>
          <div class="form-group col-md-6">
            <label class="lb-label">Call/Meeting Date</label>
            <input name="date" type="date" min="2014-01-01" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label class="lb-label">Call/Meeting Time</label>
            <input name="timing" type="time" class="form-control" required>
          </div>
        </div>
        <button class="btn btn-primary" style="background:#0060AA;border-color:#0060AA">Send to Assign</button>
      </form>
    </div>
  </div></div>
</div>

<!-- ══ shared modal: Self Demo ══ -->
<div class="modal fade" id="mSelf" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document"><div class="modal-content lb-modal">
    <div class="modal-header">
      <h5 class="modal-title">Self Demo &mdash; <span class="lb-mlead"></span></h5>
      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
    </div>
    <div class="modal-body">
      <?= form_open_multipart('', array('id' => 'fSelf')) ?>
        <input type="hidden" name="lead_id" value="">
        <input type="hidden" name="action" value="Assign For Demo">
        <div class="form-row">
          <div class="form-group col-md-12">
            <label class="lb-label">Remark</label>
            <input name="message" type="text" class="form-control" required placeholder="Remark">
          </div>
          <div class="form-group col-md-6">
            <label class="lb-label">Call/Meeting Date</label>
            <input name="date" type="date" min="2014-01-01" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label class="lb-label">Call/Meeting Time</label>
            <input name="timing" type="time" class="form-control" required>
          </div>
        </div>
        <button class="btn btn-primary" style="background:#0060AA;border-color:#0060AA">Save Self Demo</button>
      </form>
    </div>
  </div></div>
</div>

<?php if ($cfg['family'] === 'action'): ?>
<!-- ══ shared modal: Complete Follow-Up ══ -->
<div class="modal fade" id="mCall" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document"><div class="modal-content lb-modal">
    <div class="modal-header"><h5 class="modal-title">Complete Follow-Up &mdash; <span class="lb-mlead"></span></h5>
      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
    <div class="modal-body">
      <?= form_open_multipart('', array('id' => 'fCall')) ?>
        <div class="form-group"><label class="lb-label">Call Remark</label>
          <input name="remark" type="text" class="form-control" required placeholder="What was discussed?"></div>
        <div class="form-group"><label class="lb-label">Close lead? (optional)</label>
          <select class="form-control" name="close_reason">
            <option value="">&mdash; keep lead open &mdash;</option>
            <?php foreach ($reason as $rea): ?>
            <option value="<?= html_escape($rea->cr_name) ?>"><?= html_escape($rea->cr_name) ?></option>
            <?php endforeach ?>
          </select></div>
        <button class="btn btn-primary" style="background:#0060AA;border-color:#0060AA">Mark call complete</button>
      </form>
    </div>
  </div></div>
</div>
<!-- ══ shared modal: Complete & Convert ══ -->
<div class="modal fade" id="mCallConv" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document"><div class="modal-content lb-modal">
    <div class="modal-header"><h5 class="modal-title">Complete &amp; Convert &mdash; <span class="lb-mlead"></span></h5>
      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
    <div class="modal-body">
      <?= form_open_multipart('', array('id' => 'fCallConv')) ?>
        <div class="form-group"><label class="lb-label">Call Remark</label>
          <input name="remark" type="text" class="form-control" required></div>
        <p style="font-size:12px;color:#7C8DA6">Completes this follow-up, then opens Create Order for this lead.</p>
        <button class="btn btn-success">Complete &amp; Convert to Customer</button>
      </form>
    </div>
  </div></div>
</div>
<!-- ══ shared modal: Complete Demo (water survey) ══ -->
<div class="modal fade" id="mDemoDone" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document"><div class="modal-content lb-modal">
    <div class="modal-header"><h5 class="modal-title">Complete Demo &mdash; <span class="lb-mlead"></span></h5>
      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
    <div class="modal-body">
      <?= form_open_multipart('', array('id' => 'fDemoDone')) ?>
        <div class="form-group"><label class="lb-label">Demo Remark</label>
          <input name="remark" type="text" class="form-control" required></div>
        <div class="form-row">
          <?php
          $survey = array('tank_capacity' => 'Tank Capacity', 'time_taken_tank' => 'Time Taken (Tank)',
            'time_taken_bucket' => 'Time Taken (Bucket)', 'sump_motor' => 'Sump Motor',
            'pipe_line' => 'Pipe Line', 'tds' => 'TDS', 'iron_content' => 'Iron Content',
            'water_testing' => 'Water Testing', 'power_connection' => 'Power Connection',
            'fitting' => 'Fitting', 'dust' => 'Dust', 'color_of_water' => 'Color of Water',
            'smell' => 'Smell', 'construction' => 'Construction', 'motor' => 'Motor');
          foreach ($survey as $nm => $lb): ?>
          <div class="form-group col-md-4"><label class="lb-label"><?= $lb ?></label>
            <input name="<?= $nm ?>" type="text" class="form-control"></div>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-success">Save &amp; mark demo complete</button>
      </form>
    </div>
  </div></div>
</div>
<?php endif; ?>

</div><!-- /.page-content (opened by includes/sidebar-cre) -->
</div><!-- /.page-container -->

<style>
:root{--lbB:#0060AA;--lbG:#FECC00;--lbInk:#12233F;--lbMut:#64748b;--lbLine:#E5ECF4;
      --lbFont:Inter,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
#main-wrapper{font-family:var(--lbFont)}
.lb-btn{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 14px;border-radius:10px;
  border:1px solid rgba(0,96,170,.25);background:#fff;color:var(--lbB);font:700 12.5px var(--lbFont);
  cursor:pointer;text-decoration:none;transition:.15s}
.lb-btn:hover{background:#F2F8FF;text-decoration:none;color:var(--lbB)}
.lb-btn-gold{background:var(--lbG);border-color:var(--lbG);color:#12203A}
.lb-btn-gold:hover{background:#FFD833;color:#12203A}
.lb-chips{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 14px}
.lb-chip{border:1px solid var(--lbLine);background:#fff;color:var(--lbMut);border-radius:999px;
  padding:7px 14px;font:600 12.5px var(--lbFont);cursor:pointer;transition:.15s}
.lb-chip b{color:var(--lbInk);margin-left:4px}
.lb-chip:hover{border-color:rgba(0,96,170,.4)}
.lb-chip.is-on{background:var(--lbB);border-color:var(--lbB);color:#fff}
.lb-chip.is-on b{color:var(--lbG)}
.lb-card{border:1px solid var(--lbLine);border-radius:16px;overflow:hidden;
  box-shadow:0 6px 24px -12px rgba(13,36,69,.12)}
.lb-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 16px;
  border-bottom:1px solid var(--lbLine);background:#FBFDFF}
.lb-search{position:relative;flex:1;min-width:220px}
.lb-search span{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;opacity:.55}
.lb-search input{width:100%;height:38px;padding:0 12px 0 34px;border:1px solid var(--lbLine);border-radius:10px;
  font:500 13.5px var(--lbFont);outline:none;transition:.15s}
.lb-search input:focus{border-color:var(--lbB);box-shadow:0 0 0 3px rgba(0,96,170,.12)}
.lb-select{height:38px;border:1px solid var(--lbLine);border-radius:10px;background:#fff;
  font:600 12.5px var(--lbFont);color:var(--lbInk);padding:0 10px}
.lb-info{margin-left:auto;font:600 12px var(--lbFont);color:var(--lbMut);white-space:nowrap}
.lb-tablewrap{position:relative;overflow-x:auto;-webkit-overflow-scrolling:touch}
.lb-table{border-collapse:collapse;font-family:var(--lbFont)}
.lb-table thead th{font:700 10.5px var(--lbFont);letter-spacing:.1em;text-transform:uppercase;
  color:#7C8DA6;background:#F6FAFF;border-bottom:1px solid var(--lbLine);padding:11px 14px;text-align:left;white-space:nowrap}
.lb-table tbody td{padding:12px 14px;border-bottom:1px solid #EFF4FA;vertical-align:top;font-size:13px;color:#33475F}
.lb-table tbody tr.lb-row:hover{background:#F8FBFF}
.lb-th-exp{width:36px}.lb-th-act{width:132px}.lb-th-sel,.lb-td-sel{width:40px;text-align:center}
.lb-cb{width:18px;height:18px;cursor:pointer;accent-color:#0060AA;vertical-align:middle}
#leadsTable tbody tr.hj-selrow{background:#FFF7D6!important;box-shadow:inset 3px 0 0 #FECC00}
.lb-done{color:#15803D;border-color:#BBE3C9}.lb-done:hover{background:#E7F6EC;border-color:#15803D}
.lb-exp{width:26px;height:26px;border:1px solid var(--lbLine);border-radius:8px;background:#fff;cursor:pointer;
  font-size:11px;color:var(--lbB);transition:.15s;line-height:1}
.lb-exp:hover{border-color:var(--lbB)}
tr.lb-open .lb-exp{transform:rotate(90deg);background:var(--lbB);color:#fff;border-color:var(--lbB)}
.lb-name{font-weight:700;color:var(--lbInk)}
.lb-id{font-weight:700;color:var(--lbB);white-space:nowrap}
.lb-sub{font-size:11.5px;color:var(--lbMut);margin-top:2px}
.lb-tel{color:var(--lbB);text-decoration:none;font-weight:600}
.lb-wa{display:inline-block;margin-left:6px;color:#1FAF38;font-weight:800;text-decoration:none;font-size:15px;line-height:1}
.lb-badge{display:inline-block;padding:4px 10px;border-radius:999px;font:700 11px var(--lbFont);white-space:nowrap}
a.lb-badge{text-decoration:none}
.st-open{background:#E8F1FB;color:#0B63CE}.st-sale{background:#E7F6EC;color:#15803D}
.st-closed{background:#FBE9E9;color:#C0272D}
.dm-none{background:#FFF4D6;color:#9A6B00}.dm-req{background:#FCE7F3;color:#BE185D}
.dm-done{background:#E7F6EC;color:#15803D}.dm-cxl{background:#FBE9E9;color:#C0272D}
.lb-idchip{display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;background:#EEF4FB;
  color:#39557C;font:700 10.5px var(--lbFont)}
.lb-acts{display:flex;gap:6px;align-items:center}
.lb-act{width:30px;height:30px;border:1px solid var(--lbLine);border-radius:9px;background:#fff;cursor:pointer;
  display:inline-flex;align-items:center;justify-content:center;font-size:13px;text-decoration:none;transition:.15s}
.lb-act:hover{border-color:var(--lbB);background:#F2F8FF;text-decoration:none}
.lb-menu{position:relative}
.lb-menu-list{position:absolute;right:0;top:calc(100% + 6px);z-index:60;min-width:190px;background:#fff;
  border:1px solid var(--lbLine);border-radius:12px;box-shadow:0 14px 34px -14px rgba(13,36,69,.28);
  padding:6px;display:none}
.lb-menu.is-open .lb-menu-list{display:block}
.lb-mi{display:block;width:100%;text-align:left;border:0;background:none;padding:8px 10px;border-radius:8px;
  font:600 12.5px var(--lbFont);color:var(--lbInk);cursor:pointer;text-decoration:none}
.lb-mi:hover{background:#F2F8FF;color:var(--lbB);text-decoration:none}
.lb-mi[disabled]{color:#9AA9BC;cursor:default}.lb-mi[disabled]:hover{background:none}
.lb-mi.lb-danger{color:#C0272D}.lb-mi.lb-danger:hover{background:#FBE9E9;color:#C0272D}
.lb-detail{background:#F8FBFF!important}
.lb-detail>td{padding:14px 16px 16px 50px!important}
.lb-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:10px 22px}
.lb-grid dt{font:700 10px var(--lbFont);letter-spacing:.1em;text-transform:uppercase;color:#8CA0B8;margin:0 0 2px}
.lb-grid dd{margin:0;font-size:12.5px;color:#33475F;word-break:break-word}
.lb-loading{position:absolute;inset:0;display:none;align-items:center;justify-content:center;gap:10px;
  background:rgba(255,255,255,.72);backdrop-filter:blur(1px);font:700 13px var(--lbFont);color:var(--lbB);z-index:20}
.lb-loading.is-on{display:flex}
.lb-spin{width:18px;height:18px;border-radius:50%;border:3px solid rgba(0,96,170,.2);border-top-color:var(--lbB);
  animation:lbspin .7s linear infinite}
@keyframes lbspin{to{transform:rotate(360deg)}}
.dataTables_paginate{padding:12px 16px;text-align:right;font-family:var(--lbFont)}
.dataTables_paginate .paginate_button{display:inline-block;margin-left:4px;padding:6px 11px;border-radius:9px;
  border:1px solid var(--lbLine)!important;background:#fff!important;color:var(--lbInk)!important;
  font:600 12px var(--lbFont);cursor:pointer;text-decoration:none!important}
.dataTables_paginate .paginate_button.current{background:var(--lbB)!important;border-color:var(--lbB)!important;color:#fff!important}
.dataTables_paginate .paginate_button.disabled{opacity:.45;cursor:default}
.dataTables_info,.dataTables_length,.dataTables_filter{display:none}
.lb-sort{cursor:pointer;user-select:none;white-space:nowrap}
.lb-sort:hover{color:var(--lbB)!important}
.lb-sort-icon{display:inline-block;margin-left:3px;font-size:11px;opacity:.55}
.lb-sort.is-sort-asc .lb-sort-icon:after{content:'↑'}
.lb-sort.is-sort-desc .lb-sort-icon:after{content:'↓'}
.lb-sort.is-sort-asc .lb-sort-icon,.lb-sort.is-sort-desc .lb-sort-icon{font-size:0;opacity:1}
.lb-empty{padding:44px 16px;text-align:center;color:var(--lbMut);font:600 13.5px var(--lbFont)}
.lb-modal{border:none;border-radius:16px}
.lb-modal .modal-header{border-bottom:1px solid var(--lbLine)}
.lb-label{font:700 11px var(--lbFont);letter-spacing:.08em;text-transform:uppercase;color:#7C8DA6}
.lb-mlead{color:var(--lbB)}
@media(max-width:768px){
  .lb-hide-sm{display:none!important}
  .lb-detail>td{padding-left:16px!important}
  .lb-info{display:none}
}
</style>

<script src="<?= base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery-ui.js"></script>
<script src="<?= base_url() ?>assets/plugins/popper/popper.js"></script>
<script src="<?= base_url() ?>assets/plugins/feather-icon/feather.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
<script src="<?= base_url() ?>assets/js/jquery.slimscroll.min.js"></script>
<script src="<?= base_url() ?>assets/js/app.js"></script>
<script src="<?= base_url() ?>assets/js/custom.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script>
(function () {
  'use strict';
  var BASE   = <?= json_encode(rtrim(base_url(), '/') . '/') ?>;
  var AJAX   = BASE + <?= json_encode($cfg['ajax']) ?>;
  var EXPORT = BASE + <?= json_encode($cfg['export']) ?>;
  var MODE   = <?= json_encode($cfg['mode']) ?>;
  var FAMILY = <?= json_encode($cfg['family']) ?>;
  var SELECT = <?= json_encode((bool) $cfg['select']) ?>;

  var state = { q: '', status: '', order_by: 'lead_id', order_dir: 'desc', len: 25 };
  var TEST = window.__HJ_TEST_DATA__ || null;      // preview / automated tests

  /* ── cell renderers ─────────────────────────────────────────────── */
  function waDigits(p) {
    var d = String(p || '').replace(/\D/g, '');
    if (d.length === 10) d = '91' + d;
    return d.length >= 11 ? d : '';
  }
  function cLead(r) {
    var h = '<div class="lb-name">' + r.name + '</div>';
    if (r.phone) {
      var wa = waDigits(r.phone);
      h += '<div class="lb-sub"><a class="lb-tel" href="tel:' + r.phone + '">' + r.phone + '</a>'
         + (wa ? '<a class="lb-wa" target="_blank" rel="noopener" href="https://wa.me/' + wa + '" title="WhatsApp" aria-label="Open WhatsApp chat"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>' : '')
         + (r.phone2 ? ' &middot; ' + r.phone2 : '') + '</div>';
    }
    return h;
  }
  function cLeadId(r) {
    return '<span class="lb-id">' + r.id + '</span>';
  }
  function cProduct(r) {
    return '<div style="font-weight:600;color:var(--lbInk)">' + (r.product || '&mdash;') + '</div>'
         + (r.source ? '<div class="lb-sub">' + r.source + '</div>' : '');
  }
  function cStatus(r) {
    var f = r.f;
    if (f.closed) return '<span class="lb-badge st-closed">Closed</span>';
    if (f.sale || f.convert) {
      var chip = r.trans_id ? '<span class="lb-idchip">T-' + r.trans_id + '</span>'
               : (r.cus_id ? '<span class="lb-idchip">C-' + r.cus_id + '</span>' : '');
      return '<a class="lb-badge st-sale" href="' + BASE + 'cre/mark_sale_done/' + r.id + '">Sale Done</a>' + chip;
    }
    return '<span class="lb-badge st-open">Open</span>';
  }
  function cDemo(r) {
    var d = r.f.demo;
    if (d === '1') return '<span class="lb-badge dm-done">Complete</span>';
    if (d === '0') return r.f.assign
      ? '<span class="lb-badge dm-req">Requested</span>'
      : '<span class="lb-badge dm-none">Not Initiated</span>';
    return '<span class="lb-badge dm-cxl">Cancelled</span>';
  }
  function cFollow(r) {
    if (r.fdate !== undefined) {
      return '<div style="font-weight:700;color:var(--lbInk)">' + (r.fdate || '&mdash;') + '</div>'
           + (r.frmk ? '<div class="lb-sub">' + r.frmk + '</div>' : '')
           + '<div class="lb-sub">Lead: ' + (r.date || '&mdash;') + '</div>';
    }
    return (r.follow
      ? '<div style="font-weight:600;color:var(--lbInk)">' + r.follow + '</div>'
      : '<div style="color:#C0272D;font-weight:600">None yet</div>')
      + '<div class="lb-sub">Lead: ' + (r.date || '&mdash;') + '</div>';
  }
  /* action menu — same visibility rules as the legacy dropdown */
  function cActions(r) {
    var f = r.f, open = !f.closed && !f.sale && !f.convert;
    var items = '<a class="lb-mi" href="' + BASE + 'cre/lead_status/' + r.id + '">View Status</a>';
    if (!f.closed && ((f.convert && f.sale && !f.trans) || open))
      items += '<a class="lb-mi" href="' + BASE + 'cre/add_transport_of_lead/' + r.id + '">Convert To Customer</a>';
    if (open) {
      items += '<a class="lb-mi" href="' + BASE + 'cre/add_action/' + r.id + '">Add Follow Up</a>';
      items += '<button type="button" class="lb-mi lb-danger" data-modal="mClose" data-id="' + r.id + '" data-name="' + r.name + '">Close Lead</button>';
    }
    if (f.assign) {
      items += '<button type="button" class="lb-mi" disabled>' + (f.demo === '1' ? 'Demo Completed' : 'In Assign Panel') + '</button>';
    } else if (open) {
      items += '<button type="button" class="lb-mi" data-modal="mAssign" data-id="' + r.id + '" data-name="' + r.name + '">Send To Assign</button>';
      items += '<button type="button" class="lb-mi" data-modal="mSelf" data-id="' + r.id + '" data-name="' + r.name + '">Self Demo</button>';
    }
    items += '<a class="lb-mi" href="' + BASE + 'cre/edit_lead/' + r.id + '">Edit Lead</a>';

    var quick = open
      ? '<a class="lb-act" title="Add Follow Up" href="' + BASE + 'cre/add_action/' + r.id + '">&#9742;</a>'
      : '<a class="lb-act" title="View Status" href="' + BASE + 'cre/lead_status/' + r.id + '">&#128065;</a>';
    if (SELECT) {
      quick = '<button type="button" class="lb-act lb-done" title="Accept this lead" data-accept="' + r.id + '">&#10003;</button>' + quick;
      items = '<button type="button" class="lb-mi" data-accept="' + r.id + '">Accept Lead</button>' + items;
    }
    if (r.aid) {
      if (MODE === 'claim_pending') {
        quick = '<a class="lb-act lb-done" title="Add Claim" href="' + BASE + 'cre/add_claim_for_single_demo/' + r.aid + '">&#8377;</a>' + quick;
        items = '<a class="lb-mi" href="' + BASE + 'cre/add_claim_for_single_demo/' + r.aid + '">Add Claim for this Demo</a>' + items;
      } else if (MODE === 'demo_pending') {
        quick = '<button type="button" class="lb-act lb-done" title="Complete Demo" data-modal="mDemoDone" data-aid="' + r.aid + '" data-name="' + r.name + '">&#10003;</button>' + quick;
        items = '<button type="button" class="lb-mi" data-modal="mDemoDone" data-aid="' + r.aid + '" data-name="' + r.name + '">Complete Demo</button>' + items;
      } else if (MODE.indexOf('follow_') === 0) {
        quick = '<button type="button" class="lb-act lb-done" title="Mark call complete" data-modal="mCall" data-aid="' + r.aid + '" data-name="' + r.name + '">&#10003;</button>' + quick;
        items = '<button type="button" class="lb-mi" data-modal="mCall" data-aid="' + r.aid + '" data-name="' + r.name + '">Complete Follow-Up</button>'
              + '<button type="button" class="lb-mi" data-modal="mCallConv" data-aid="' + r.aid + '" data-name="' + r.name + '">Complete &amp; Convert</button>' + items;
      }
    }

    return '<div class="lb-acts">' + quick +
           '<div class="lb-menu"><button type="button" class="lb-act lb-more" title="More">&#8942;</button>' +
           '<div class="lb-menu-list">' + items + '</div></div></div>';
  }
  function detail(r) {
    function dd(t, v) { return '<div><dt>' + t + '</dt><dd>' + (v || '&mdash;') + '</dd></div>'; }
    return '<dl class="lb-grid">'
      + dd('Email', r.email) + dd('Address', (r.address || '') + (r.pincode ? ' &ndash; ' + r.pincode : ''))
      + dd('State', r.state) + dd('City', r.city) + dd('Town', r.town)
      + dd('Lead Source', r.source) + dd('Using Water Purifier', r.using) + dd('Old Brand', r.old_brand)
      + dd('Lead Type', r.type) + dd('Lead Date', r.date)
      + dd('Close Reason', r.close_rmk) + dd('Demo Remark', r.demo_rmk) + dd('Remark', r.remark)
      + '</dl>';
  }

  /* ── DataTable ──────────────────────────────────────────────────── */
  var cols = [];
  if (SELECT) {
    cols.push({ data: null, orderable: false, className: 'lb-td-sel',
      render: function (r) { return '<input type="checkbox" class="lb-cb lb-rowcb" value="' + r.id + '">'; } });
  }
  cols = cols.concat([
    { data: null, orderable: false, className: 'lb-td-exp',
      render: function () { return '<button type="button" class="lb-exp" title="Details">&#9656;</button>'; } },
    { data: null, className: 'lb-th-id', render: cLeadId },
    { data: null, render: cLead },
    { data: null, render: cProduct, className: 'lb-hide-sm' },
    { data: null, render: cStatus },
    { data: null, render: cDemo,   className: 'lb-hide-sm' },
    { data: null, render: cFollow, className: 'lb-hide-sm' },
    { data: null, orderable: false, render: cActions }
  ]);
  var common = {
    columns: cols, searching: false, ordering: false, lengthChange: false, info: false,
    pageLength: state.len, autoWidth: false,
    dom: 'rtp',
    createdRow: function (row) { row.className += ' lb-row'; },
    language: { emptyTable: '<div class="lb-empty">No leads found for this filter.</div>',
                zeroRecords: '<div class="lb-empty">No leads found for this filter.</div>' }
  };

  var dt;
  if (TEST) {
    /* local emulation of the server endpoint for previews / tests */
    common.data = filterTest();
    dt = $('#leadsTable').DataTable(common);
  } else {
    common.serverSide = true;
    common.processing = false;
    common.ajax = {
      url: AJAX, type: 'GET',
      data: function (d) {
        return { draw: d.draw, start: d.start, length: d.length,
                 q: state.q, status: state.status,
                 order_by: state.order_by, order_dir: state.order_dir };
      },
      error: function (xhr) {
        $('#lbLoading').removeClass('is-on');
        var cols = $('#leadsTable thead th').length || 7;
        function show(msg) {
          $('#leadsTable tbody').html('<tr><td colspan="' + cols + '" class="lb-empty">' + msg +
            ' <button type="button" class="bulk-chip" onclick="location.reload()">Retry</button></td></tr>');
        }
        $.getJSON(BASE + 'cre/leads_ping').done(function (p) {
          if (!p || !p.engine) {
            show('Backend endpoints missing — deploy the updated <b>Cre.php</b> and <b>Cre_leads_model.php</b> (views are newer than the server code).');
          } else if (p.totals && p.totals[MODE] === null) {
            var msg = (p.errors && p.errors[MODE]) ? (' <span style="opacity:.7">(' + String(p.errors[MODE]).replace(/[<>]/g,'') + ')</span>') : '';
            show('The server reached this page but its query failed — likely a missing DB column/table for “' + MODE + '”.' + msg + ' Check the SQL log, then');
          } else if (xhr && xhr.status === 404) {
            show('Endpoint for mode “' + MODE + '” not found — server code is older than these views. Redeploy <b>Cre.php</b>.');
          } else {
            show('Could not load leads (server said ' + (xhr ? xhr.status : '?') + '). Check the PHP/SQL log, then');
          }
        }).fail(function (pe) {
          if (pe && pe.status && pe.status !== 404) {
            show('The backend is deployed but <b>cre/leads_ping</b> errored (' + pe.status + ') — a DB column/table is likely missing. Check the SQL log, then');
          } else {
            show('Backend endpoints missing — deploy the updated <b>Cre.php</b> and <b>Cre_leads_model.php</b> (views are newer than the server code).');
          }
        });
      }
    };
    dt = $('#leadsTable').DataTable(common);
    dt.on('processing.dt', function (e, s, busy) { $('#lbLoading').toggleClass('is-on', !!busy); });
  }

  function filterTest() {
    var a = (TEST || []).slice();
    if (state.status) a = a.filter(function (r) {
      var f = r.f, open = !f.closed && !f.sale && !f.convert;
      if (state.status === 'open')      return open;
      if (state.status === 'sale')      return !f.closed && (f.sale || f.convert);
      if (state.status === 'closed')    return f.closed;
      if (state.status === 'demo_req')  return f.assign && f.demo === '0';
      if (state.status === 'demo_done') return f.demo === '1';
      return true;
    });
    if (state.q) {
      var q = state.q.toLowerCase();
      a = a.filter(function (r) {
        return (r.name + ' ' + r.phone + ' ' + r.city + ' ' + r.product + ' ' + r.id)
          .toLowerCase().indexOf(q) > -1;
      });
    }
    var k = state.order_by, asc = state.order_dir === 'asc' ? 1 : -1;
    a.sort(function (x, y) {
      var vx = k === 'own_name' ? x.name : (k === 'lead_date' ? x.date : x.id);
      var vy = k === 'own_name' ? y.name : (k === 'lead_date' ? y.date : y.id);
      return (vx > vy ? 1 : vx < vy ? -1 : 0) * asc;
    });
    return a;
  }
  function reload() {
    if (TEST) { dt.clear().rows.add(filterTest()).draw(); }
    else dt.ajax.reload();
  }

  /* Keep the clickable column headers in sync with the active server-side sort. */
  function paintSortHeaders() {
    $('#leadsTable thead .lb-sort').removeClass('is-sort-asc is-sort-desc').attr('aria-sort', 'none');
    $('#leadsTable thead .lb-sort[data-order="' + state.order_by + '"]')
      .addClass(state.order_dir === 'asc' ? 'is-sort-asc' : 'is-sort-desc')
      .attr('aria-sort', state.order_dir === 'asc' ? 'ascending' : 'descending');
  }

  /* ── toolbar wiring ─────────────────────────────────────────────── */
  var tmr;
  $('#lbSearch').on('input', function () {
    clearTimeout(tmr);
    var v = this.value;
    tmr = setTimeout(function () { state.q = $.trim(v); reload(); }, 350);
  });
  $('#lbSort').on('change', function () {
    var p = this.value.split(':'); state.order_by = p[0]; state.order_dir = p[1]; paintSortHeaders(); reload();
  });
  $('#leadsTable thead').on('click', '.lb-sort', function () {
    var field = this.getAttribute('data-order');
    state.order_dir = state.order_by === field && state.order_dir === 'asc' ? 'desc' : 'asc';
    state.order_by = field;
    var value = state.order_by + ':' + state.order_dir;
    if ($('#lbSort option[value="' + value + '"]').length) $('#lbSort').val(value);
    paintSortHeaders();
    reload();
  });
  $('#lbLen').on('change', function () { state.len = +this.value; dt.page.len(state.len); reload(); });
  $('#lbRefresh').on('click', function () { reload(); });
  $('#lbChips').on('click', '.lb-chip', function () {
    $('#lbChips .lb-chip').removeClass('is-on'); $(this).addClass('is-on');
    state.status = this.getAttribute('data-status') || ''; reload();
  });
  $('#lbExport').on('click', function (e) {
    this.href = EXPORT + '?q=' + encodeURIComponent(state.q) + '&status=' + encodeURIComponent(state.status)
              + '&order_by=' + state.order_by + '&order_dir=' + state.order_dir;
    if (TEST) e.preventDefault();
  });
  function updateInfo() {
    var i = dt.page.info();
    $('#lbInfo').text(i.recordsDisplay
      ? 'Showing ' + (i.start + 1) + '\u2013' + i.end + ' of ' + i.recordsDisplay
      : '');
  }
  dt.on('draw', updateInfo);
  paintSortHeaders();
  updateInfo();

  /* ── expander (child rows) ──────────────────────────────────────── */
  $('#leadsTable tbody').on('click', '.lb-exp', function () {
    var tr = $(this).closest('tr'), row = dt.row(tr);
    if (row.child.isShown()) { row.child.hide(); tr.removeClass('lb-open'); }
    else { row.child(detail(row.data()), 'lb-detail').show(); tr.addClass('lb-open'); }
  });

  /* ── kebab menu (one open at a time, closes on outside click) ───── */
  $(document).on('click', '.lb-more', function (e) {
    e.stopPropagation();
    var m = $(this).closest('.lb-menu');
    $('.lb-menu.is-open').not(m).removeClass('is-open');
    m.toggleClass('is-open');
  });
  $(document).on('click', function () { $('.lb-menu.is-open').removeClass('is-open'); });

  /* ── shared modals ──────────────────────────────────────────────── */
  var mAct = { mClose: 'cre/close_lead_data/', mAssign: 'cre/send_to_assign/', mSelf: 'cre/send_to_assign_self_demo/',
               mCall: 'cre/complete_lead_action_follow_up/', mCallConv: 'cre/complete_lead_action_follow_up_and_convert_to_cus/',
               mDemoDone: 'cre/complete_lead_action_demo/' };
  $(document).on('click', '[data-modal]', function () {
    var id  = this.getAttribute('data-id'), aid = this.getAttribute('data-aid');
    var name = this.getAttribute('data-name');
    var mid = this.getAttribute('data-modal'), $m = $('#' + mid);
    $m.find('form').attr('action', BASE + mAct[mid] + (aid || id));
    $m.find('input[name="lead_id"]').val(id || '');
    $m.find('.lb-mlead').text((id ? '#' + id + ' ' : '') + (name || ''));
    $m.modal('show');
  });

  /* ── accept-selection bar (only when SELECT) ─────────────────────── */
  if (SELECT) {
    var sset = new Set();
    function sRows(scope) {
      try { return dt.rows(scope ? { search: 'applied' } : { page: 'current' }).nodes().toArray(); }
      catch (e) { return $('#leadsTable tbody tr').toArray(); }
    }
    function sPaint(tr) {
      var cb = tr.querySelector('.lb-rowcb'); if (!cb) return;
      var on = sset.has(cb.value);
      cb.checked = on; tr.classList.toggle('hj-selrow', on);
    }
    function sUI() {
      $('#selCount2').text(sset.size);
      $('#selGo').prop('disabled', sset.size === 0);
      $('#selGoTxt').text(sset.size ? <?= json_encode($cfg['select'] ? $cfg['select']['label'] : '') ?> + ' (' + sset.size + ')'
                                    : <?= json_encode($cfg['select'] ? $cfg['select']['label'] : '') ?>);
      var page = sRows(false), on = page.filter(function (tr) {
        var cb = tr.querySelector('.lb-rowcb'); return cb && sset.has(cb.value);
      }).length;
      $('input#chkAll').prop('checked', page.length > 0 && on === page.length)
                       .prop('indeterminate', on > 0 && on < page.length);
      $('#selAll2').text('Select all filtered (' + sRows(true).length + ')');
    }
    $(document).on('change', '.lb-rowcb', function () {
      this.checked ? sset.add(this.value) : sset.delete(this.value);
      sPaint(this.closest('tr')); sUI();
    });
    $(document).on('change', 'input#chkAll', function () {
      var on = this.checked;
      sRows(false).forEach(function (tr) {
        var cb = tr.querySelector('.lb-rowcb'); if (!cb) return;
        on ? sset.add(cb.value) : sset.delete(cb.value); sPaint(tr);
      }); sUI();
    });
    $(document).on('click', '#selPage2', function () {
      sRows(false).forEach(function (tr) { var cb = tr.querySelector('.lb-rowcb'); if (cb) { sset.add(cb.value); sPaint(tr); } }); sUI();
    });
    $(document).on('click', '#selAll2', function () {
      sRows(true).forEach(function (tr) { var cb = tr.querySelector('.lb-rowcb'); if (cb) { sset.add(cb.value); sPaint(tr); } }); sUI();
    });
    $(document).on('click', '#selClear2', function () {
      sset.clear(); sRows(true).forEach(sPaint); sUI();
    });
    dt.on('draw', function () { sRows(false).forEach(sPaint); sUI(); });
    $(document).on('click', '[data-accept]', function () {
      var id = this.getAttribute('data-accept');
      if (!window.confirm('Accept lead #' + id + '?')) return;
      sset.clear(); sset.add(id);
      $('#selForm').trigger('submit');
    });
    $(document).on('submit', '#selForm', function (ev) {
      if (sset.size === 0) { ev.preventDefault(); return; }
      if (!window.confirm('Accept ' + sset.size + ' lead' + (sset.size === 1 ? '' : 's') + '?')) { ev.preventDefault(); return; }
      var f = this;
      $(f).find('input[name="items[]"]').remove();
      sset.forEach(function (id) {
        $('<input>', { type: 'hidden', name: 'items[]', value: id }).appendTo(f);
      });
      $('#selGo').prop('disabled', true);
    });
    sUI();
  }
})();
</script>
</body>
</html>

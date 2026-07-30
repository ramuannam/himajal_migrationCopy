<!-- Field Executive Claim Ledger -->
<style>
  /* Keeps long lead details from stretching a ledger row. */
  .ledger-full-text { word-break: break-word; }
  .ledger-expand-btn { padding: 0; margin-top: 4px; font-size: 11px; }
  #ledgerTable td { vertical-align: top; }
  /* Header and table sit together without an unused white spacer. */
  .ledger-results-card .card-header { padding: 10px 15px; }
  .ledger-results-card .card-body { padding: 0; }
  /* !important is needed because the dashboard theme sets a smaller card-title size. */
  .ledger-title-highlight { color: #1b5e91; font-size: 15px !important; font-weight: 700; }
  .ledger-executive-highlight { display: inline-block; margin-left: 6px; padding: 3px 9px; border-radius: 12px; background: #eaf4fb; color: #1b5e91; font-weight: 600; }
  .ledger-summary { border-top: 1px solid #dee2e6; padding: 15px; background: #fafcff; }
  .ledger-summary-total { font-size: 16px; font-weight: 700; }
  .ledger-summary-table { width: auto !important; min-width: 650px; margin-bottom: 0; background: #fff; }
  .ledger-summary-table th { width: 185px; color: #4b5f73; font-weight: 600; }
  .ledger-summary-table td:nth-child(2) { width: 295px; }
  .ledger-summary-table .ledger-summary-value { width: 145px; font-weight: 700; text-align: right; white-space: nowrap; }
  .ledger-section-heading { margin: 0; padding: 9px 15px; border-bottom: 1px solid #dee2e6; background: #f5f8fb; color: #4b5f73; font-size: 12px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; }
</style>
<div class="page-inner">
  <div id="main-wrapper">
    <?php
      $selected_executive_name = '';
      foreach ($cre as $executive) {
        if ((string) $selected_cre === (string) $executive->emp_id) {
          $selected_executive_name = $executive->emp_name;
          break;
        }
      }
    ?>
    <div class="pageheader pd-t-25 pd-b-20">
      <div class="pd-t-5 pd-b-5"><h1 class="pd-0 mg-0 tx-20">Field Executive Ledger</h1></div>
      <div class="breadcrumb pd-0 mg-0">
        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
        <span class="breadcrumb-item active">Manage Claim / Ledger</span>
      </div>
    </div>

    <div class="row"><div class="col-md-12 grid-margin stretch-card"><div class="card"><div class="card-body">
      <!-- GET filters keep the selected executive and status visible/shareable in the URL. -->
      <?= form_open('assign/field_executive_ledger', array('method' => 'get', 'class' => 'row align-items-end')) ?>
        <div class="col-md-4 mg-b-10"><label class="tx-12 tx-semibold">Active Field Executive / CRE</label>
          <select name="cre_id" class="form-control" required>
            <option value="">Select an active Field Executive / CRE</option>
            <?php foreach ($cre as $executive): ?>
              <option value="<?= $executive->emp_id ?>" <?= (string) $selected_cre === (string) $executive->emp_id ? 'selected' : '' ?>><?= html_escape($executive->emp_name) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-2 mg-b-10"><label class="tx-12 tx-semibold">Claim from</label><input type="date" name="from_date" class="form-control" value="<?= html_escape($from_date) ?>"></div>
        <div class="col-md-2 mg-b-10"><label class="tx-12 tx-semibold">Claim to</label><input type="date" name="to_date" class="form-control" value="<?= html_escape($to_date) ?>"></div>
        <div class="col-md-2 mg-b-10"><label class="tx-12 tx-semibold">Claim status</label><select name="approval_status" class="form-control"><option value="">All claims</option><option value="pending" <?= $approval_status === 'pending' ? 'selected' : '' ?>>Pending approval</option><option value="approved" <?= $approval_status === 'approved' ? 'selected' : '' ?>>Approved</option></select></div>
        <div class="col-md-2 mg-b-10"><button class="btn btn-primary">View ledger</button> <a href="<?= base_url('assign/field_executive_ledger') ?>" class="btn btn-outline-secondary mg-t-5">Reset</a></div>
      <?= form_close() ?>
      <p class="tx-12 text-muted mg-t-10 mg-b-0">Choose one executive to review their demo claims and separately recorded advances. Claim status filters claim rows only; advance rows remain visible.</p>
    </div></div></div></div>

    <div class="row"><div class="col-md-12 grid-margin stretch-card"><div class="card ledger-results-card"><div class="card-header d-flex align-items-center justify-content-between"><h4 class="card-header-title mg-b-0 ledger-title-highlight">Claim and Payment Ledger<?php if ($selected_executive_name): ?><span class="ledger-executive-highlight">— <?= html_escape($selected_executive_name) ?></span><?php endif ?></h4><?php if ($selected_cre): ?><?php $export_query = http_build_query(array('cre_id' => $selected_cre, 'from_date' => $from_date, 'to_date' => $to_date, 'approval_status' => $approval_status)); ?><a class="btn btn-primary btn-sm" href="<?= base_url('assign/export_field_executive_ledger_detailed').'?'.$export_query ?>"><i class="fa fa-file-excel-o"></i> Download Excel</a><?php endif ?></div><div class="card-body">
      <?php if ($message = $this->session->flashdata('message')): ?><div class="alert alert-success"><?= html_escape($message) ?></div><?php endif ?>
      <?php if (empty($selected_cre)): ?>
        <div class="alert alert-info m-3">Select a field executive above to view their ledger.</div>
      <?php else: ?>
        <div class="ledger-section-heading">Transaction Ledger <span class="text-muted tx-normal">— Claims and advances for the selected period</span></div>
        <div class="table-responsive"><table id="ledgerTable" class="table table-striped table-bordered tx-12" style="width:100%"><thead><tr>
          <th>Record Type</th><th>Lead ID</th><th>Demo Action ID</th><th>Customer</th><th>Address</th><th>Assign Date</th><th>Demo Complete Date</th><th>Claim Entry</th><th>Particulars</th><th>Total Amount</th><th>Approved Amount</th><th>Claim Status</th><th>Payment Mode / Account</th><th>Approval Remark</th>
        </tr></thead><tbody>
        <?php foreach ($advances as $advance): ?>
          <tr class="table-info">
            <td><span class="badge badge-info">Advance</span></td>
            <td>—</td><td>—</td>
            <td><strong><?= html_escape($selected_executive_name) ?></strong><br><small class="text-muted">Field Executive advance</small></td>
            <td>—</td><td>—</td><td>—</td>
            <td><?= date('d M Y', strtotime($advance->cfea_date)) ?></td>
            <td>Advance payment</td>
            <td>₹ <?= number_format((float) $advance->cfea_amount, 2) ?></td>
            <td>—</td><td><span class="badge badge-info">Advance</span></td><td>—</td>
            <td><?= html_escape($advance->cfea_remark) ?></td>
          </tr>
        <?php endforeach ?>
        <?php foreach ($claims as $claim): ?>
          <?php
            $customer_name = $claim->own_name ?: '—';
            $customer_address = $claim->lead_address ?: '—';
            $name_is_long = strlen($customer_name) > 20;
            $address_is_long = strlen($customer_address) > 30;
            $name_preview = function_exists('mb_strimwidth') ? mb_strimwidth($customer_name, 0, 20, '...', 'UTF-8') : substr($customer_name, 0, 17).'...';
            $address_preview = function_exists('mb_strimwidth') ? mb_strimwidth($customer_address, 0, 30, '...', 'UTF-8') : substr($customer_address, 0, 27).'...';
          ?>
          <tr>
            <td><span class="badge badge-secondary">Claim</span></td>
            <td><?= html_escape($claim->lead_id ?: '—') ?></td>
            <td><?= html_escape($claim->cre_claim_action_id ?: '—') ?></td>
            <td><strong><span id="customer-name-preview-<?= $claim->cre_claim_id ?>"><?= html_escape($name_is_long ? $name_preview : $customer_name) ?></span><?php if ($name_is_long): ?><span id="customer-name-full-<?= $claim->cre_claim_id ?>" class="ledger-full-text d-none"><?= html_escape($customer_name) ?></span><br><button type="button" class="btn btn-link ledger-expand-btn" data-preview="customer-name-preview-<?= $claim->cre_claim_id ?>" data-full="customer-name-full-<?= $claim->cre_claim_id ?>" aria-expanded="false">More</button><?php endif ?></strong><br><small class="text-muted"><?= html_escape($claim->own_phone ?: '') ?></small></td>
            <td><span id="customer-address-preview-<?= $claim->cre_claim_id ?>"><?= html_escape($address_is_long ? $address_preview : $customer_address) ?></span><?php if ($address_is_long): ?><span id="customer-address-full-<?= $claim->cre_claim_id ?>" class="ledger-full-text d-none"><?= html_escape($customer_address) ?></span><br><button type="button" class="btn btn-link ledger-expand-btn" data-preview="customer-address-preview-<?= $claim->cre_claim_id ?>" data-full="customer-address-full-<?= $claim->cre_claim_id ?>" aria-expanded="false">More</button><?php endif ?></td>
            <td><?php if ($claim->assign_date): ?><?= date('d M Y', strtotime($claim->assign_date)) ?><br><small class="text-muted"><?= $claim->assign_time ? date('h:i A', strtotime($claim->assign_date.' '.$claim->assign_time)) : '—' ?></small><?php else: ?>—<?php endif ?></td>
            <td><?php if ($claim->demo_complete_time): ?><?= date('d M Y', strtotime($claim->demo_complete_time)) ?><br><small class="text-muted"><?= date('h:i A', strtotime($claim->demo_complete_time)) ?></small><?php else: ?>—<?php endif ?></td>
            <td><?php if ($claim->cre_claim_datetime): ?><?= date('d M Y', strtotime($claim->cre_claim_datetime)) ?><br><small class="text-muted"><?= date('h:i A', strtotime($claim->cre_claim_datetime)) ?></small><?php else: ?>—<?php endif ?></td>
            <!-- Keep a claim compact; show individual expense rows only when requested. -->
            <td><?php $items = $this->adminmodel->view_cre_complaint_claim_items($claim->cre_claim_action_id); ?>
              <?php if ($items): ?>
                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="collapse" data-target="#particulars-<?= $claim->cre_claim_id ?>" aria-expanded="false">View details (<?= count($items) ?>)</button>
                <div id="particulars-<?= $claim->cre_claim_id ?>" class="collapse mg-t-10"><table class="table table-sm mg-b-0"><thead><tr><th>Particular</th><th>Amount</th><th>Remarks</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><?= html_escape($item->cci_particular) ?></td><td>₹ <?= number_format((float) $item->cci_amount, 2) ?></td><td><?= html_escape($item->cci_remark) ?></td></tr><?php endforeach ?></tbody></table></div>
              <?php else: ?>—<?php endif ?>
            </td>
            <td>₹ <?= number_format((float) $claim->cre_claim_amount, 2) ?></td>
            <td><?= $claim->cre_claim_settle_amount !== null && $claim->cre_claim_settle_amount !== '' ? '₹ '.number_format((float) $claim->cre_claim_settle_amount, 2) : 'Pending' ?></td>
            <td><?= $claim->cre_claim_assign_approve == '1' ? '<span class="badge badge-success">Approved</span>' : '<span class="badge badge-warning">Pending</span>' ?></td>
            <td><?= html_escape($claim->cre_claim_payment_acc ?: '—') ?></td>
            <td><?= html_escape($claim->cre_claim_settle_remark ?: 'Pending approval') ?></td>
          </tr>
        <?php endforeach ?>
        </tbody></table></div>
        <div class="ledger-summary">
          <h5 class="ledger-section-heading mx-n3 mt-n3 mb-3">Settlement Summary <span class="text-muted tx-normal">— Field Executive perspective</span></h5>
          <div class="table-responsive"><table class="table table-bordered table-sm ledger-summary-table">
            <tbody>
              <tr><th>Credit</th><td>Advance paid to Field Executive / CRE</td><td class="ledger-summary-value">₹ <?= number_format($ledger_summary['credit'], 2) ?></td></tr>
              <tr><th>Debit</th><td>Approved claim total spent for company work</td><td class="ledger-summary-value">₹ <?= number_format($ledger_summary['debit'], 2) ?></td></tr>
              <tr><th>Pending Claims</th><td>Pending claim amount — excluded from Debit (<?= (int) $ledger_summary['pending_count'] ?> claim<?= $ledger_summary['pending_count'] == 1 ? '' : 's' ?>)</td><td class="ledger-summary-value text-warning">₹ <?= number_format($ledger_summary['pending_amount'], 2) ?></td></tr>
              <tr class="table-light"><th>Total Unsettled (Credit − Debit)</th><td>Net settlement position</td><td class="ledger-summary-value ledger-summary-total <?= $ledger_summary['balance_type'] === 'excess' ? 'text-danger' : ($ledger_summary['balance_type'] === 'payable' ? 'text-success' : 'text-muted') ?>"><?= $ledger_summary['balance'] > 0 ? '+ ' : ($ledger_summary['balance'] < 0 ? '− ' : '') ?>₹ <?= number_format(abs($ledger_summary['balance']), 2) ?></td></tr>
              <tr><th>Settlement Result</th><td colspan="2"><strong class="tx-12"><?= html_escape($ledger_summary['result']) ?></strong></td></tr>
            </tbody>
          </table></div>
        </div>
      <?php endif ?>
    </div></div></div></div>
  </div>
  <footer class="page-footer"><div class="pd-t-4 pd-b-0 pd-x-20"><div class="tx-10 tx-uppercase"><p class="pd-y-10 mb-0">Copyright&copy; 2021 | All rights reserved.</p></div></div></footer>
</div>
<a href="" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
<script src="<?= base_url();?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url();?>assets/plugins/jquery-ui/jquery-ui.js"></script>
<script src="<?= base_url();?>assets/plugins/popper/popper.js"></script>
<script src="<?= base_url();?>assets/plugins/feather-icon/feather.min.js"></script>
<script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?= base_url();?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
<script src="<?= base_url();?>assets/js/jquery.slimscroll.min.js"></script>
<script src="<?= base_url();?>assets/js/highlight.min.js"></script>
<script src="<?= base_url();?>assets/js/app.js"></script>
<script src="<?= base_url();?>assets/js/custom.js"></script>
<script src="<?= base_url();?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url();?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
<script src="<?= base_url();?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
<script>$(function(){
  $('#ledgerTable').DataTable({ pageLength: 25, order: [[7, 'desc']], language: { searchPlaceholder: 'Search ledger...', sSearch: '' } });
  $(document).on('click', '.ledger-expand-btn', function () {
    var preview = $('#' + $(this).data('preview'));
    var full = $('#' + $(this).data('full'));
    var isExpanded = $(this).attr('aria-expanded') === 'true';
    if (!isExpanded) {
      preview.addClass('d-none');
      full.removeClass('d-none');
      $(this).text('Less').attr('aria-expanded', 'true');
    } else {
      full.addClass('d-none');
      preview.removeClass('d-none');
      $(this).text('More').attr('aria-expanded', 'false');
    }
  });
});</script>
</body></html>

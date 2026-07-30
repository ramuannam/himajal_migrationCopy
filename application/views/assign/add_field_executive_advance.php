<div class="page-inner">
  <div id="main-wrapper">
    <div class="pageheader pd-t-25 pd-b-20">
      <div class="pd-t-5 pd-b-5"><h1 class="pd-0 mg-0 tx-20">Add Field Executive Advance</h1></div>
      <div class="breadcrumb pd-0 mg-0">
        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
        <span class="breadcrumb-item active">Add Field Executive Advance</span>
      </div>
    </div>

    <div class="row"><div class="col-lg-8 col-xl-7 grid-margin stretch-card"><div class="card"><div class="card-body">
      <h4 class="card-title">Field Executive Advance</h4>
      <p class="text-muted tx-12">This creates an independent advance entry. It will appear as a separate Advance row in the selected executive's ledger.</p>
      <?php if ($message = $this->session->flashdata('message')): ?><div class="alert alert-danger"><?= html_escape($message) ?></div><?php endif ?>
      <?php if ($message = $this->session->flashdata('success_message')): ?><div class="alert alert-success"><?= html_escape($message) ?></div><?php endif ?>
      <?= form_open('assign/submit_field_executive_advance') ?>
        <div class="form-group">
          <label>Active Field Executive / CRE <span class="text-danger">*</span></label>
          <select name="cre_id" class="form-control" required>
            <option value="">Select Field Executive / CRE</option>
            <?php foreach ($cre as $executive): ?><option value="<?= $executive->emp_id ?>"><?= html_escape($executive->emp_name) ?></option><?php endforeach ?>
          </select>
        </div>
        <div class="form-group"><label>Advance Date <span class="text-danger">*</span></label><input type="date" name="advance_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
        <div class="form-group"><label>Amount <span class="text-danger">*</span></label><input type="number" name="amount" min="0.01" step="0.01" class="form-control" placeholder="Enter advance amount" required></div>
        <div class="form-group"><label>Remarks <span class="text-danger">*</span></label><textarea name="remark" class="form-control" rows="3" maxlength="500" placeholder="Enter reason or reference for this advance" required></textarea></div>
        <button type="submit" class="btn btn-primary">Submit Advance</button>
      <?= form_close() ?>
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
</body></html>

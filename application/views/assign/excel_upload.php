<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .progress { width: 100%; background: #eee; }
        .progress-bar {
            width: 0%;
            background: green;
            color: #fff;
            padding: 5px;
        }
    </style>



      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add New Lead </h1>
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

                <div class="alert alert-info" style="border-radius:10px;">
                  <strong><i class="fa fa-info-circle"></i> Required CSV / Excel Columns</strong>
                  <p style="margin:8px 0 4px;font-size:13px;">
                    First row must be a <strong>header row</strong>. Column <u>order does not matter</u> —
                    only the header names matter (not case-sensitive):
                  </p>
                  <table class="table table-sm table-bordered" style="background:#fff;font-size:12px;margin-top:6px;">
                    <thead>
                      <tr><th>Required?</th><th>Header name (any one alias)</th><th>Goes to</th></tr>
                    </thead>
                    <tbody>
                      <tr><td><span class="badge badge-danger">Required</span></td><td><code>phone</code> / <code>mobile</code> / <code>phone_number</code> / <code>contact_number</code></td><td>Mobile Number</td></tr>
                      <tr><td><span class="badge badge-secondary">Optional</span></td><td><code>name</code> / <code>full_name</code> / <code>customer_name</code></td><td>Customer Name</td></tr>
                      <tr><td><span class="badge badge-secondary">Optional</span></td><td><code>email</code> / <code>email_address</code></td><td>Email</td></tr>
                      <tr><td><span class="badge badge-secondary">Optional</span></td><td><code>date</code> / <code>lead_date</code> / <code>created_date</code></td><td>Lead Date (any format — DD-MM-YYYY, DD/MM/YYYY, YYYY-MM-DD, or Excel date)</td></tr>
                      <tr><td><span class="badge badge-secondary">Optional</span></td><td><code>campaign</code> / <code>campaign_name</code> / <code>ad_name</code> / <code>source</code></td><td>Campaign / Source Name</td></tr>
                      <tr><td><span class="badge badge-secondary">Optional</span></td><td><code>using_ro</code> / <code>ro_status</code></td><td>Using RO?</td></tr>
                    </tbody>
                  </table>
                  <p style="margin:6px 0 0;font-size:12px;color:#666;">
                    Rows with no phone number are skipped automatically. Date column accepts any common format —
                    it is auto-detected and converted. Duplicate phone/email numbers already in the system are skipped.
                  </p>
                </div>

                <input type="file" id="file" accept=".csv,.xls,.xlsx">
				<button id="upload" class="btn btn-primary" style="margin-left:10px;">Upload</button>

				<div class="progress" style="margin-top:10px;">
				    <div class="progress-bar">0%</div>
				</div>

				<div id="result" style="margin-top:14px;"></div> 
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

      <script>
$('#upload').click(function () {
    var file = $('#file')[0].files[0];
    if (!file) {
        alert('Select file');
        return;
    }

    var formData = new FormData();
    formData.append('file', file);

    $.ajax({
        url: "<?= base_url('import/upload_excel') ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        xhr: function () {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function (e) {
                if (e.lengthComputable) {
                    var percent = Math.round((e.loaded / e.total) * 100);
                    $('.progress-bar').css('width', percent + '%').text(percent + '%');
                }
            });
            return xhr;
        },
        success: function (res) {
            var data;
            try {
                data = JSON.parse(res);
            } catch (e) {
                $('#result').html('<div class="alert alert-danger">Upload failed — server returned an invalid response. Check file format.</div>');
                return;
            }
            if (data.status) {
                $('#result').html(
                    '<div class="alert alert-success" style="border-radius:10px;">' +
                    '<strong><i class="fa fa-check-circle"></i> Upload Complete</strong>' +
                    '<table class="table table-sm" style="background:#fff;margin-top:8px;margin-bottom:0;font-size:13px;">' +
                    '<tr><td>Total rows in file</td><td><strong>' + data.total_rows + '</strong></td></tr>' +
                    '<tr><td>Successfully inserted</td><td><strong style="color:green">' + data.inserted + '</strong></td></tr>' +
                    '<tr><td>Duplicates skipped (already exist)</td><td><strong style="color:#d9822b">' + data.duplicates + '</strong></td></tr>' +
                    '<tr><td>Skipped — no phone number</td><td><strong style="color:#d9534f">' + data.skipped_no_phone + '</strong></td></tr>' +
                    '</table></div>'
                );
            } else {
                $('#result').html('<div class="alert alert-danger">' + (data.msg || 'Upload failed.') + '</div>');
            }
        },
        error: function (xhr) {
            $('#result').html('<div class="alert alert-danger">Upload failed — server error. ' + xhr.status + ' ' + xhr.statusText + '</div>');
        }
    });
});
</script>
</body>

</html>

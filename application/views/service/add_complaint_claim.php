<style type="text/css">
  .table th, .table td {
    padding: 18px 13px;
  }
  .none {
    display:none;
  }
</style>
<script type="text/javascript">
                           function validDate(){
      var today = new Date().toISOString().split('T')[0];
      var nextWeekDate = new Date(new Date().getTime() + 0 * 24 * 60 * 60 * 1000).toISOString().split('T')[0]
      document.getElementsByName("date")[0].setAttribute('min', today);
      document.getElementsByName("date")[0].setAttribute('max', nextWeekDate)
  }
                          </script>
      <div class="page-inner" onload="validDate()">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add Customer Complaint Claim</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('service/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Registered Customer Complaint</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Registered Customer Complaint
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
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
                  
                  <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-6">
                            <p class="card-description">Complaint Date - <b><?php $com_date = strtotime($cus->cus_gri_date);
                                    echo date('d/M/Y', $com_date);?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Complaint Number - <b><?= $cus->cus_gri_id ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Complaint - <b><?= $cus->cus_gri_grievance ?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Name - <b><?= $cus->cus_name?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Phone - <b><?= $cus->cus_phone?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Email - <b><?= $cus->cus_email?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Address - <b><?= $cus->cus_address?> - <?= $cus->cus_pincode?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Product Code - <b><?= $cus->cus_pro_barcode?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Product Name - <b><?= $cus->pro_name ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Purchase Date - <b><?= $cus->cus_pro_purchase ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">AMC -
                            <?php
                              $now = date('Y-m-d H:i:s');
                              $amc = $this->adminmodel->view_last_amc_of_customer($cus->cus_id);
                              $checkDate = date('Y-m-d', strtotime($now. ' - 1 years'));
                            ?>
                            <?php if ($amc): ?>
                              <?php if ($amc->amc_startdate >= $checkDate): ?>
                                <label class='badge badge-success'>Active AMC</label>
                              <?php else: ?>
                                <label class='badge badge-danger'>AMC Expired</label>                              
                              <?php endif ?>
                            <?php else: ?>
                              - NO AMC DATA
                            <?php endif ?>
                            </p>

                          </div>
                          <div class="col-6">
                            <p class="card-description">Warrenty:- <b> Filter
                                <?php
                                date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                                $now = date('Y-m-d H:i:s');
                               if ($cus->cat_filter_warenty == 0) {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 1) {
                                $warranty = date("Y-m-d ", strtotime('+30 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 2) {
                                $warranty = date("Y-m-d ", strtotime('+60 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 3) {
                                $warranty = date("Y-m-d ", strtotime('+91 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 4) {
                                $warranty = date("Y-m-d ", strtotime('+121 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 5) {
                                $warranty = date("Y-m-d ", strtotime('+152 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 6) {
                                $warranty = date("Y-m-d ", strtotime('+183 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 7) {
                                $warranty = date("Y-m-d ", strtotime('+213 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 8) {
                                $warranty = date("Y-m-d ", strtotime('+244 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 9) {
                                $warranty = date("Y-m-d ", strtotime('+274 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 10) {
                                $warranty = date("Y-m-d ", strtotime('+304 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 11) {
                                $warranty = date("Y-m-d ", strtotime('+335 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 12) {
                                $warranty = date("Y-m-d ", strtotime('+365 days', strtotime($cus->cus_pro_purchase)));
                              } else {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              }

                              if ($cus->cat_electric_warenty == 0) {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 1) {
                                $warranty1 = date("Y-m-d ", strtotime('+30 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 2) {
                                $warranty1 = date("Y-m-d ", strtotime('+60 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 3) {
                                $warranty1 = date("Y-m-d ", strtotime('+91 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 4) {
                                $warranty1 = date("Y-m-d ", strtotime('+121 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 5) {
                                $warranty1 = date("Y-m-d ", strtotime('+152 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 6) {
                                $warranty1 = date("Y-m-d ", strtotime('+183 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 7) {
                                $warranty1 = date("Y-m-d ", strtotime('+213 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 8) {
                                $warranty1 = date("Y-m-d ", strtotime('+244 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 9) {
                                $warranty1 = date("Y-m-d ", strtotime('+274 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 10) {
                                $warranty1 = date("Y-m-d ", strtotime('+304 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 11) {
                                $warranty1 = date("Y-m-d ", strtotime('+335 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 12) {
                                $warranty1 = date("Y-m-d ", strtotime('+365 days', strtotime($cus->cus_pro_purchase)));
                              } else {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              }
                               ?>
                                <?php if ($warranty >= $now): ?>
                              <label class='badge badge-success'>In warranty</label>
                            <?php else: ?>
                              <label class='badge badge-danger'>No warranty</label>                              
                            <?php endif ?>
                              Electric
                            <?php if ($warranty1 >= $now): ?>
                              <label class='badge badge-success'>In warranty</label>
                            <?php else: ?>
                              <label class='badge badge-danger'>No warranty</label>                              
                            <?php endif ?>

                              </b></p>
                          </div>
                        </div>
                      </div>                      
                    </div>
                    <h4 class="card-title">Companints / Grievances</h4>
                    <hr>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group row">
                          <label class="col-12">Service Provider - <?= $cus->sp_company?></label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="col-12">Complaint - <?= $cus->cus_gri_grievance?></label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="col-12">Product Name - <?= $cus->pro_name ?></label>
                        </div>
                      </div>
                      
                    </div>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="table-responsive">
                        <table class="table ">
                          <thead>
                            <tr>
                              <th>Particular</th>
                              <th>Amount</th>
                              <th>Remark</th>
                            </tr>
                          </thead>
                          <tbody>
                          <?php foreach ($claim_items as $ci): ?>
                            <tr>
                              <td><?= $ci->ci_particular ?></td>
                              <td><?= $ci->ci_amount ?></td>
                              <td><?= $ci->ci_remark ?></td>
                            </tr>
                          <?php endforeach ?>
                            <tr>
                              <td>TOTAL</td>
                              <td><?= $claim_sum->ci_amount ?></td>
                              <td></td>
                            </tr>
                          </tbody>
                        </table>
                        </div>
                      </div>
                      
                    </div>
                    
                    
                    
                    <?php echo form_open('common/add_claim_items/'.$cus->cus_gri_id) ?>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail3">Select Particulars</label>
                          <select name="particular" class="form-control">
                            <option value="">Select Particulars</option>
                            <option value="INSTALL / SERVICE CHARGES">INSTALL / SERVICE CHARGES</option>
                            <option value="PRODUCT TRANSPORT / DELIVERY CHARGES">PRODUCT TRANSPORT / DELIVERY CHARGES</option>
                            <option value="HOTEL / ACCOMODATION CHARGES">HOTEL / ACCOMODATION CHARGES</option>
                            <option value="FOOD EXPENSES">FOOD EXPENSES</option>
                            <option value="SELF TRAVEL CHARGES">SELF TRAVEL CHARGES</option>
                            <option value="SPARE COST/ CHARGES">SPARE COST/ CHARGES</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail3">Amount</label>
                          <input name="amount" type="number" class="form-control" placeholder="Add Amount" required="required">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail3">Remarks</label>
                          <input name="remark" type="text" class="form-control" placeholder="Remark" required="required">
                        </div>
                      </div>
                      
                    </div>                    
                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                    
                    </form>
                    <br>

                    
                    <form action="<?= base_url('common/add_claim') ?>" id="myForm" method="post" accept-charset="utf-8">
                    <div class="">
                        <div class="form-group">
                          <label for="exampleInputEmail3">Enter Account / Paytm / Gpay / Upi No. to receive payment</label>
                          <input name="payment" type="text" class="form-control" placeholder="Enter Account / Paytm / Gpay / Upi No. to receive payment" required="required">
                        </div>
                    </div>
                    <?php echo form_hidden('cus_gri_id', $cus->cus_gri_id) ?>
                    <button type="submit" class="btn btn-info mr-2">Submit Claim</button>
                    
                    </form>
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
      <script>
        document.getElementById('myForm').onsubmit = function(event) {
          // Show alert before submitting
          const confirmation = confirm("Are you sure you want to submit the form. No edits can be done again?");
          
          // If user cancels, prevent form submission
          if (!confirmation) {
            event.preventDefault();
          }
        };
      </script>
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
  <script type="text/javascript">
  $(':radio').change(function (event) {
    var id = $(this).data('id');
    $('#' + id).addClass('none').siblings().removeClass('none');
});
</script>
</body>

</html>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <!--/ Page Header End -->  
            <!--================================-->
            <!-- Page Inner Start -->
            <!--================================-->
            <div class="page-inner">
               <!--================================-->
               <!-- Main Wrapper Start -->
               <!--================================-->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Claims Log Settled </h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('service/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Claims Log</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Select Service Provider
                              </h4>
                           </div>
                           <div class="card-body">
                              <?php echo form_open('account/view_claims_log') ?> 
                              <div class="row">
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <label for="exampleInputEmail3">Select Service Privder</label>
                                    <select class="form-control" name="service_provider">
                                        <option value="">Select Service Provider</option>
                                        <?php foreach ($ser_pro as $sp): ?>
                                            <option value="<?= $sp->sp_id ?>"><?= $sp->sp_company ?> | <?= $sp->sp_contact_name ?></option>    
                                        <?php endforeach ?>
                                    </select>
                                  </div>
                                </div>
                              </div>
                              <button type="submit" class="btn btn-success mr-2">Submit</button>
                              </form>                              
                           </div>
                        </div>
                     </div>
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Complaints - <b>Comp.</b> represents Complaint
                              </h4>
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
                              <div class="table-responsive">
                                <table id="myTable" class="table table-striped">
                                  <thead>
                                    <tr>
                                      <th>Comp. ID</th>
                                      <th>Service Provider</th>
                                      <th>Claim Issue Date</th>
                                      <th>Claim Amount / Advance</th>
                                      <th>Receiver Payment Account</th>
                                      <th>Particulars</th>
                                      <th>Approve Amount</th>
                                      <th>Remark</th>
                                      <th>Payment Mode</th>
                                      <th>Transaction No.</th>
                                      <th>Account Settle Date</th>
                                    </tr>
                                  </thead>
                                  <tbody >
                                    <?php if ($claims): ?>
                                    <?php foreach ($claims as $data) { ?>
                                        <tr>
                                            <?php echo form_open('common/add_claim_settlement/'.$data->claim_id) ?>
                                            <td><?= $data->claim_cus_gri_id ?> </td>
                                            <td><?= $data->sp_contact_name ?> | <?= $data->sp_company ?></td>
                                            <td><?= date('d-m-Y', strtotime($data->claim_issue_date)); ?> </td>
                                            <td><?= $data->claim_amount ?></td>
                                            <td><?= $data->claim_payment_acc ?></td>
                                            <?php if ($data->claim_cus_gri_id != '0'): ?>
                                                <td>
                                                    <?php  $claim_items= $this->adminmodel->view_complaint_claim_items($data->claim_cus_gri_id); ?>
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
                                                      </tbody>
                                                    </table>
                                                </td>
                                            <?php else: ?>
                                                <td>
                                                    Advance Given
                                                </td>
                                            <?php endif ?>
                                            <?php if ($data->claim_cus_gri_id != '0'): ?>
                                                <td><?= $data->claim_settle_amount ?></td>
                                            <?php else: ?>
                                                <td><?= $data->claim_amount ?></td>
                                            <?php endif ?>
                                            
                                            <td><?= $data->claim_settle_remark ?></td>
                                            <td><?= $data->claim_mode ?></td>
                                            <td><?= $data->claim_transaction_no ?></td>
                                            <td><?= $data->claim_date_account ?></td>
                                            </form>
                                        </tr>
                                    <?php } ?>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><b>Balance</b></td>
                                            <td>
                                                <?php if ((int)$advance_sum->claim_amount > 0): ?>
                                                    <?= $balance =  (int)$advance_sum->claim_amount - (int)$settle_sum->claim_settle_amount ?>
                                                <?php else: ?>
                                                    <?= $balance =  (int)$settle_sum->claim_settle_amount - (int)$settle_sum_by_account->claim_settle_amount ?>
                                                <?php endif ?>
                                                </td>
                                            <td>
                                                <?php if ($balance > 0): ?>
                                                      
                                                <?php else: ?>
                                                    Pending to be given
                                                <?php endif ?>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>

                                        </tr>    
                                    <?php else: ?>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    <?php endif ?>
                                    
                                  </tbody>
                                </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/ Basic Table End -->
                               
                  </div>
               </div>
               <!--/ Main Wrapper End -->
            </div>
            <!--/ Page Inner End -->
            <!--================================-->
            <!-- Page Footer Start -->	
            <!--================================-->
            <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2023 | All rights reserved.</p>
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
      <!--================================-->
      <!-- Setting Sidebar Start -->
      <!--================================-->	  
      
      <!--/ Demo Sidebar End  -->
      <!-- Footer Script -->
      <!--================================-->
      <script src="<?= base_url('')?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url('')?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url('')?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/pace/pace.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/countup/counterup.min.js"></script>      
      <script src="<?= base_url('')?>assets/plugins/waypoints/waypoints.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/irregular-data-series.js"></script>
      <script src="<?= base_url('')?>assets/plugins/google-chart/google-chart.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.pie.js"></script>
      <script src="<?= base_url('')?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
      <script src="<?= base_url('')?>assets/js/dashboard/analytics-dashboard-init.js"></script>
      <script src="<?= base_url('')?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url('')?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url('')?>assets/js/app.js"></script>
      <script src="<?= base_url('')?>assets/js/custom.js"></script>
      
      <script src="<?= base_url();?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>

      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
  <!-- End custom js for this page-->
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
    $('#myTable').DataTable( {
      "lengthMenu": [[ 50, 100, -1], [50, 100, "All"]],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        order: [[1, 'asc']]

    } );
} );
  </script>
     

      

   </body>
</html>

      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20"> View Pending Claims </h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active"> View Claim</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Lead Follow Up
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          <th>Action ID</th>
                          <th>CRE Name</th>
                          <th>Approve Amt.</th>
                          <th>Remark</th>
                          <th></th>
                          <th>Claim Amount</th>
                          <th>Particulars</th>
                          <th>Approve Amount</th>
                          <th>Receiver Payment Account </th>
                          <th>Remark</th>
                        </tr>
                      </thead>
                        <?php foreach ($claims as $data ) { ?>
                          
                             <tr>
                                <td><?= $data->cre_claim_id ?></td>
                                <td><?= $data->emp_name ?></td>
                                
                                  <?php if ($data->cre_claim_assign_approve == '0'): ?>
                                    <?php echo form_open('assign/approve_cre_claim/'.$data->cre_claim_id) ?>
                                    <td><input name="amount" type="number" class="form-control" placeholder="Add Amount" required="required"></td>
                                    <td><input name="remark" type="text" class="form-control" placeholder="Remark" required="required"></td>
                                    <td><button type="submit" class="btn btn-success mr-2">Submit</button></td>
                                    </form>
                                  <?php else: ?>
                                    <td><?= $data->cre_claim_settle_amount ?></td>
                                    <td><?= $data->cre_claim_settle_remark ?></td>
                                    <td><a href="#" class="btn btn-sm btn-warning">Approved</a></td>
                                  <?php endif ?>
                                
                                <td><?= $data->cre_claim_amount ?></td>
                                <td>
                                    <?php  $claim_items = $this->adminmodel->view_cre_complaint_claim_items($data->cre_claim_action_id); ?>
                                    <table class="table ">
                                      <thead>
                                        <tr>
                                          <th>Particular</th>
                                          <th>Amount</th>
                                          <th>Remark</th>
                                          <th>File</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                      <?php foreach ($claim_items as $ci): ?>
                                        <tr>
                                          <td><?= $ci->cci_particular ?></td>
                                          <td><?= $ci->cci_amount ?></td>
                                          <td><?= $ci->cci_remark ?></td>
                                          <td>
                                            <?php if ($ci->cci_image): ?>
                                              <?php if ( $ci->cci_image == 'uploads/default_factory.jpg'): ?>
                                                  NA
                                              <?php else: ?>
                                                <a href="<?=base_url($ci->cci_image) ?>" target="_blank"><img src="<?=base_url($ci->cci_image) ?>" style="width:150px"></a> 
                                              <?php endif ?>
                                            <?php else : ?>
                                              NA
                                            <?php endif ?>
                                          </td>
                                        </tr>
                                      <?php endforeach ?>
                                      </tbody>
                                    </table>
                                </td>
                                <td>
                                    <?php if ($data->cre_claim_settle_amount): ?>
                                        <?= $data->cre_claim_settle_amount ?>
                                    <?php else: ?>
                                        Not Settled
                                    <?php endif ?>
                                </td>
                                <td><?= $data->cre_claim_payment_acc ?></td>
                                <td>
                                    <?php if ($data->cre_claim_settle_remark): ?>
                                        <?= $data->cre_claim_settle_remark ?>
                                    <?php else: ?>
                                        No Remarks
                                    <?php endif ?>
                                </td>
                            </tr>
                          
                        <?php } ?>
                        
                      <tbody>
                        
                    </table>
                  </div>
                  
                  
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
  
</body>

</html>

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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Payments Account Wise </h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="#"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Payments Account Wise Details</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  <div class="row row-xs clearfix">
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Choose Account
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse1">
                              <?php echo form_open_multipart('admin/view_payments_account_wise_single_account') ?> 
                              <div class="row">
                                 <div class="col-sm-4 col-md-4">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Payment Account</label>
                                    <select class="form-control" name="account">
                                       <option value="">Select Payment Account</option>
                                       <?php foreach ($account as $acc ): ?>
                                          <option value="<?= $acc->taa_id ?>"><?= $acc->taa_name ?></option>   
                                       <?php endforeach ?>
                                    </select>
                                    </div>
                                 </div> 
                                 <div class="col-sm-4 col-md-4">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Start Date</label>
                                       <input name="sdate" type="date" class="form-control" placeholder="" >
                                    </div>
                                 </div> 
                                 <div class="col-sm-4 col-md-4">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">End Date</label>
                                       <input name="edate" type="date" class="form-control" placeholder="" >
                                    </div>
                                 </div> 
                                 <div class="col-sm-12 col-md-12">
                                    <br>
                                   <button type="submit" class="btn btn-success mr-2">Submit</button> 
                                 </div>
                              </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 View Payments Account Wise 
                              </h4>
                           </div>
                           <div class="card-body collapse show" style="overflow-x:scroll;">
                              <div class="table-responsive">
                              <table id="myTable" class="table table-responsive-sm">
                                 <thead>
                                    <tr>
                                      <th>Account S</th>
                                      <th>Transport ID / SP / Deal. Dis</th>
                                      <th>Add Date</th>
                                      <th>Payment Mode</th>
                                      <th>Transaction ID</th>
                                      <th>Transaction Amount</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                   <?php foreach ($payments as $data): ?>
                                    <tr>
                                       <td><?= $data->taa_name ?></td>
                                       <td><?= $data->tad_trans_id ?></td>
                                       <td>
                                          <?php if ($data->tad_date): ?>
                                             <?= $data->tad_date ?>   
                                          <?php else: ?>
                                             NA
                                          <?php endif ?>
                                       </td>
                                       <td><?= $data->tam_name ?></td>
                                       <td><?= $data->tad_transaction_id ?></td>
                                       <td><?= $data->tad_amount ?></td>
                                    </tr>   
                                   <?php endforeach ?>
                                   <?php foreach ($sp_ledger_pay as $data1): ?>
                                    <tr>
                                       <td><?= $data1->taa_name ?></td>
                                       <td><b>SP</b> - <?= $data1->sp_company ?></td>
                                       <td>
                                          <?php if ($data1->lsp_date): ?>
                                             <?= $data1->lsp_date ?>
                                          <?php else: ?>
                                             NA
                                          <?php endif ?>
                                       </td>
                                       <td><?= $data1->tam_name ?></td>
                                       <td><?= $data1->lsp_cr_to ?></td>
                                       <td><?= $data1->lsp_amount ?></td>
                                    </tr>   
                                   <?php endforeach ?>
                                   <?php foreach ($deal_ledger_pay as $data2): ?>
                                    <tr>
                                       <td><?= $data2->taa_name ?></td>
                                       <td><b>D/D/OEM</b> - <?= $data2->deal_company ?></td>
                                       <td>
                                           <?php if ($data2->led_date): ?>
                                            <?= $data2->led_date ?>
                                          <?php else: ?>
                                             NA
                                          <?php endif ?>
                                       </td>
                                       <td><?= $data2->tam_name ?></td>
                                       <td><?= $data2->led_cr_to ?></td>
                                       <td><?= $data2->led_amount ?></td>
                                    </tr>   
                                   <?php endforeach ?>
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
        ]

    } );
} );
  </script>

   </body>
</html>
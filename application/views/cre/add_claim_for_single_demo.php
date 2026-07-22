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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Add Claim</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add Claim</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Lead Details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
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
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                              <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-6">
                            <p class="card-description">Name - <b><?= $not->own_name ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Address - <b><?= $not->lead_address ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Phone - <b><?= $not->own_phone ?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Action Type - <b><?= $not->action_type ?></b></p>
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
                              <th>Attaachment</th>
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
                                  <img src="<?=base_url($ci->cci_image) ?>" style="width:150px">    
                                <?php else: ?>
                                  NA
                                <?php endif ?>
                              </td>
                            </tr>
                          <?php endforeach ?>
                            <tr>
                              <td>TOTAL</td>
                              <td><?= $claim_sum->cci_amount ?></td>
                              <td></td>
                            </tr>
                          </tbody>
                        </table>
                        </div>
                      </div>
                      
                    </div>
                    
                    
                    
                    <?php echo form_open_multipart('common/add_cre_claim_items/'.$not->action_id) ?>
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
                      <div class="col-md-4">
                        <div class="form-group">
                          <label for="exampleInputEmail3">Image</label>
                          <input type="file" id="myFile" name="filename" class="form-control" placeholder="Remark" accept=".jpg, .jpeg, .png">
                        </div>
                      </div>
                      
                    </div>                    
                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                    
                    </form>
                    <br>

                    
                    <form action="<?= base_url('common/add_claim_cre') ?>" id="myForm" method="post" accept-charset="utf-8">
                    <div class="">
                        <div class="form-group">
                          <label for="exampleInputEmail3">Enter Account / Paytm / Gpay / Upi No. to receive payment</label>
                          <input name="payment" type="text" class="form-control" placeholder="Enter Account / Paytm / Gpay / Upi No. to receive payment" required="required">
                        </div>
                    </div>
                    <?php echo form_hidden('action_id', $not->action_id) ?>
                    <?php echo form_hidden('emp_id', $not->action_receiver) ?>
                    <button type="submit" class="btn btn-info mr-2">Submit Claim</button>
                    
                    </form>

                            </div>  
                        </div>
                     </div>
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     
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
      <script src="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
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
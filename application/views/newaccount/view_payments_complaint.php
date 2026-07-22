
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">View Payments</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="#"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Payments Data</span>
                     </div>
                  </div>
                  <div class="row row-xs clearfix">
                     <div class="col-md-6 col-lg-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Search Complaint No.
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse1">
                              <?php echo form_open_multipart('newaccount/view_payments_of_complaint_single_by_id_data') ?> 
                              <div class="row">
                                 <div class="col-sm-12 col-md-12">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Complaint ID</label>
                                    <?php echo form_input(['name' => 'comp_id',  'type' => 'number' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Complaint ID" , 'value' => set_value('comp_id')  ]) ?>  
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
                     <div class="col-md-6 col-lg-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Search Between Complaint No.
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse1">
                              <?php echo form_open_multipart('newaccount/view_payments_of_complaints_in_between') ?> 
                              <div class="row">
                                 <div class="col-sm-6 col-md-6">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Start Complaint No.</label>
                                    <?php echo form_input(['name' => 'comp_id_s',  'type' => 'number' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Complaint No." , 'value' => set_value('comp_id_s')  ]) ?>  
                                    </div>
                                 </div> 
                                 <div class="col-sm-6 col-md-6">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Last Complaint No.</label>
                                    <?php echo form_input(['name' => 'comp_id_e',  'type' => 'number' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Complaint No." , 'value' => set_value('comp_id_e')  ]) ?>  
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
          <div class="row row row-xs clearfix">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Details of the data collected is mentioned below.
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  <div class="row sticky-top">
                    <div class="col-md-6">
                     <h4 class="card-title"></h4>
                      <p class="card-description">
                        
                      </p>
                    </div>
                    <div class="col-md-6">
                      
                    </div>
                  </div>
                  <?php if ( $error = $this->session->flashdata('message')): ?>
                    <div class="alert alert-success text-center">
                      <?= $error ?>
                    </div>
                  <?php endif; ?>
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead class="">
                        <tr>
                          <th>Complaint ID</th>
                          <th>Date</th>
                          <th>View Payments</th>
                          <th>Status</th>
                          <th>SP Name</th>
                          <th>Customer Name</th>
                          <th>Total</th>
                          <th>Discount</th>
                          <th>Net Amount</th>
                          <th>Jama</th>
                          <th>Balance</th>
                          <th>Payment Entry</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($complaints as $data ) { ?>
                        <tr>
                          <?php $payments = $this->adminmodel->view_payments_complaint_wise($data->cus_gri_id);  ?>
                          <td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
                          <td><?= date("d-m-Y ", strtotime($data->cus_gri_date)) ?></td>
                          <td>
                            <table>
                                 <thead>
                                  <tr>
                                    <th>Date</th>
                                    <th>Account</th>
                                    <th>Mode</th>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                  </tr>
                                </thead>
                                <?php foreach ($payments as $pay): ?>
                                  <tr>
                                    <td><?= date('d-m-Y', strtotime($pay->cgad_date)) ?></td>
                                    <td><?= $pay->taa_name ?></td>
                                    <td><?= $pay->tam_name ?></td>
                                    <td><?= $pay->cgad_transaction_id ?></td>
                                    <td><?= $pay->cgad_amount ?></td>
                                  </tr>
                                <?php endforeach ?>
                              </table>  
                            
                          </td>
                          <td>
                            <?php if ($data->cus_gri_cancel == '0'): ?>
                              <label class="badge badge-danger">Cancelled </label>
                            <?php else: ?>
                              <?php if ($data->cus_gri_status == 0) { ?> 
                                <?php if ($data->cus_gri_service_pro == NULL): ?>
                                  <label class="badge badge-success">To Assign Panel </label>
                                <?php else: ?>
                                  <?php if ($data->cus_gri_status_service == '1'): ?>
                                      <a href="#" class="badge badge-info">Check & Close</a>
                                  <?php else: ?>
                                     <a href="#" class="badge badge-primary">Assigned Panel</a>
                                  <?php endif ?>
                                <?php endif ?>
                             <?php } else { ?>
                                <label class="badge badge-warning">Closed</label>
                             <?php } ?>
                            <?php endif ?>
                             
                          </td>
                          <td><?= $data->sp_company ?></td>
                          <td><?= $data->cus_name ?></td>

                          <td><?= $data->cus_gri_amount ?></td>
                          <td><?= $data->cus_gri_coupon ?> <?php if ($data->coupon_discount): ?> | <?= $data->coupon_discount ?> % <?php endif ?> </td>
                          <td><?= (int)$net = (int)$data->cus_gri_amount - (int)$data->coupon_discount/100 * (int)$data->cus_gri_amount ?></td>
                          <td>
                            <?php $jama = $this->adminmodel->complaint_amount_details_of_complaint_sum($data->cus_gri_id)  ?> 
                            <?= (int)$jama->cgad_amount ?>
                          </td>
                          <td><?= (int)$net - (int)$jama->cgad_amount ?></td>
                          <td>
                            <div class="btn-group dropdown">
                                <button type="button" class="btn btn-success dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Payment Entry
                                </button>
                                <div class="dropdown-menu">
                                  <a class="dropdown-item tx-13"   data-toggle="modal" data-target="#exampleModal<?= $data->cus_gri_id ?>">
                                      Add Payments</a>
                                </div>
                            </div>
                          </td>

                        <div class="modal fade" id="exampleModal<?= $data->cus_gri_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add Amount</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body">
                                 <p class="card-description">
                                    </p>
                                    <div class="row">
                                      <div class="col-md-12">
                                          <?php echo form_open_multipart('newaccount/add_complaint_amount_details/'.$data->cus_gri_id) ?>
                                          <div class="form-group row">
                                            <div class="col-sm-6"> 
                                            <label for="exampleInputPassword4">Date</label>
                                            <?php echo form_input(['name' => 'date' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Inward ID" , 'value' => set_value('date')  ]) ?> 
                                            </div>
                                            <div class="col-sm-6"> 
                                              <label for="exampleInputPassword4">Account No.</label>
                                                <select name="account" class="form-control" required="">
                                                   <option value="">Select Account No.</option>
                                                   <?php foreach ($account as $acc): ?>
                                                     <option value="<?= $acc->taa_id ?>"><?= $acc->taa_name ?></option>
                                                   <?php endforeach ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-6"> 
                                              <label for="exampleInputPassword4">Payment Mode</label>
                                                <select name="mode" class="form-control" required="">
                                                   <option value="">Select Payment Mode</option>
                                                   <?php foreach ($modes as $mode): ?>
                                                     <option value="<?= $mode->tam_id ?>"><?= $mode->tam_name ?></option>
                                                   <?php endforeach ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-6"> 
                                              <label for="exampleInputPassword4">Transaction ID</label>
                                              <?php echo form_input(['name' => 'transaction' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Transaction ID" , 'value' => set_value('transaction')  ]) ?> 
                                            </div>
                                            <div class="col-sm-6"> 
                                              <label for="exampleInputPassword4">Amount</label>
                                              <?php echo form_input(['name' => 'amount' , 'type' => 'number' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Amount" , 'value' => set_value('amount')  ]) ?> 
                                            </div>
                                            <div class="col-sm-12"> 
                                              <br>
                                              <button type="submit" class="btn btn-danger">Submit</button>
                                            </div>
                                            
                                             
                                          </div>
                                          </form>
                                      </div>
                                    </div>
                                    
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                        </div>


                        </tr>
                        <?php } ?>
                      </tbody>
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
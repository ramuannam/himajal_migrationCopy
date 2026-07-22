<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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
                                 Search Transport ID
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse1">
                              <?php echo form_open_multipart('newaccount/view_payments_of_transport_single') ?> 
                              <div class="row">
                                 <div class="col-sm-12 col-md-12">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Transport ID</label>
                                    <?php echo form_input(['name' => 'trans_id',  'type' => 'number' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Transport ID" , 'value' => set_value('trans_id')  ]) ?>  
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
                                 Search Between Transport ID
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse1">
                              <?php echo form_open_multipart('newaccount/view_payments_of_transport_in_between') ?> 
                              <div class="row">
                                 <div class="col-sm-6 col-md-6">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Start Transport ID</label>
                                    <?php echo form_input(['name' => 'trans_id_s',  'type' => 'number' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Transport ID" , 'value' => set_value('trans_id_s')  ]) ?>  
                                    </div>
                                 </div> 
                                 <div class="col-sm-6 col-md-6">
                                    <div class="btn-demo">
                                    <label for="exampleInputName1">Last Transport ID</label>
                                    <?php echo form_input(['name' => 'trans_id_e',  'type' => 'number' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Transport ID" , 'value' => set_value('trans_id_e')  ]) ?>  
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
                          <th>Transport ID</th>
                          <th>Date</th>
                          <th>View Payments</th>
                          <th>Status</th>
                          <th>Source</th>
                          <th>Customer/Deal./Dis./OEM</th>
                          <th style="width: 100px;">Address</th>
                          <th>Total</th>
                          <th>Bank</th>
                          <th>Cash</th>
                          <th>Grand Total (Bank + Cash)</th>
                          <th>Jama</th>
                          <th>Balance</th>
                          <th>Payment Entry</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($transport as $data ) { ?>
                        <tr>
                          <?php $bank = (int)$data->ta_gst_amount  ?>
                          <?php $gst = 18/100 * (int)$data->ta_gst_amount  ?> 
                          <?php $cash = (int)$data->ta_cash_amount  ?>
                          <?php $payments = $this->adminmodel->view_payments_transport_wise($data->trans_id);  ?>
                          <td><a href="<?= base_url('newaccount/view_transport_single/'.$data->trans_id) ?>" target="_blank"><?= $data->trans_id ?></a>  </td>
                          <td><?= date('d-m-Y', strtotime($data->t_date)) ?></td>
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
                                    <td><?= date('d-m-Y', strtotime($pay->tad_date)) ?></td>
                                    <td><?= $pay->taa_name ?></td>
                                    <td><?= $pay->tam_name ?></td>
                                    <td><?= $pay->tad_transaction_id ?></td>
                                    <td><?= $pay->tad_amount ?></td>
                                  </tr>
                                <?php endforeach ?>
                              </table>  
                            
                          </td>
                          <td>
                             <?php if ($data->t_picklist == '0' && $data->t_cancel != '1'): ?>
                                      <a href ="#" class="btn btn-pink btn-block mg-b-10"> Picklist</a>
                                   <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '0'  && $data->t_cancel != '1'): ?>
                                       <a href ="#" class="btn btn-success btn-block mg-b-10">Active List</h4> 
                                   <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '1' && $data->t_dc_print == '0'  && $data->t_cancel != '1'): ?>
                                       <a href ="#" class="btn btn-warning btn-block mg-b-10">DC Print</h4>
                                   <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '1' && $data->t_dc_print == '1' && $data->t_cancel != '1'): ?>
                                       <a href ="#" class="btn btn-primary btn-block mg-b-10">Dispatched</h4>
                                   <?php elseif ($data->t_cancel == '1'): ?>
                                       <a href ="#" class="btn btn-danger btn-block mg-b-10">CANCELLED QUOTE</h4>
                                   <?php else: ?>
                                       <a href ="#" class="btn btn-info btn-block mg-b-10">NA</h4>
                             <?php endif ?>
                          </td>
                          <td><?= $data->emp_name ?></td>
                          
                              <?php 
                                if ($data->t_consignee == '0' && $data->t_dis =="0" ) {  ?>
                                  <td><b>SP - </b> <?= $data->sp_company ?></td>
                                  <td><?= wordwrap($data->sp_address,20,"<br>\n"); ?></td>
                                        
                                <?php } elseif ($data->t_consignee == '0' && $data->t_sp =="0") { ?>
                                  <td>
                                    <?php if ($data->deal_type == '1'): ?>
                                      <b>DISTRIBUTOR - </b>
                                    <?php elseif ($data->deal_type == '2'): ?>
                                      <b>DEALER - </b>
                                    <?php else: ?>
                                       <b>OEM- </b>
                                    <?php endif ?>
                                    <?= $data->deal_company ?></td>
                                    <?php if ($data->deal_address): ?>
                                      <td><?= wordwrap($data->deal_address,15,"<br>\n"); ?></td>  
                                    <?php else: ?>
                                      <td></td>
                                    <?php endif ?>
                                <?php } else { ?> 
                                  <td><b>CUS</b> -<?= $data->t_consignee ?></td>
                                  <td><?= wordwrap($data->t_address,15,"<br>\n");  ?></td>
                              <?php } ?>
                          <td><?= $total = $bank + $cash ?></td>
                          <td><?= $gst + $bank ?></td>
                          <td><?= $cash ?></td>
                          <td><?= $grandtotal = $gst + $cash + $bank ?></td>
                          <td>
                            <?php $jama = $this->adminmodel->transport_amount_details_of_transport_sum($data->trans_id)  ?> 
                            <?= $jama->tad_amount ?>
                          </td>
                          <td><?= (int)$grandtotal - (int)$jama->tad_amount ?></td>
                          <td>
                            <div class="btn-group dropdown">
                                <button type="button" class="btn btn-success dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Payment Entry
                                </button>
                                <div class="dropdown-menu">
                                  <a class="dropdown-item tx-13"   data-toggle="modal" data-target="#exampleModal<?= $data->trans_id ?>">
                                      Add Payments</a>
                                  
                                </div>
                            </div>
                          </td>

                        <div class="modal fade" id="exampleModal<?= $data->trans_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                          <?php echo form_open_multipart('newaccount/add_transport_amount_details/'.$data->trans_id) ?>
                                          <div class="form-group row">
                                            <div class="col-sm-6"> 
                                            <label for="exampleInputPassword4">Date</label>
                                            <?php echo form_input([
                                                'name' => 'date',
                                                'id' => 'date',
                                                'class' => 'form-control',
                                                'required' => '',
                                                'placeholder' => 'Select Date',
                                                'value' => set_value('date')
                                            ]); ?>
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
  <script>
document.addEventListener("DOMContentLoaded", function () {
    flatpickr("#date", {
        dateFormat: "Y-m-d",
        allowInput: false,
        minDate: new Date().fp_incr(-7), // 7 days before today
        maxDate: "today"                 // today
    });
});
</script>
</body>

</html>
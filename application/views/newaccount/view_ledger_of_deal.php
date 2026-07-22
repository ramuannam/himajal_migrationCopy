<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank');
       popupWin.document.open();
       popupWin.document.write('<html><head><style>.table td {padding:0} .col-form-label { font-size: 13px !important} </style><link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css"/>      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/font-awesome/css/font-awesome.min.css"/>  <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/flag-icon/flag-icon.min.css"/>       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/simple-line-icons/css/simple-line-icons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/ionicons/css/ionicons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/toastr/toastr.min.css"> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/apex-chart/apexcharts.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/app.min.css"/> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/style.min.css"/><style> body, p {color: #000; !important } .table td, .table th { padding: 0.25rem; }</style><style type="text/css"> #myTable_filter {      display: none;     }     #myTable_length     {      display: none;     }     #myTable_info     {      display: none;     }     #myTable_paginate     {      display: none;     }   </style> </head><body onload="window.print()">' + divToPrint.innerHTML + '</html>');         popupWin.document.close(); }
   </script>
   <style type="text/css">
     #myTable_filter 
     {
      display: none;
     }
     #myTable_length
     {
      display: none;
     }
     #myTable_info
     {
      display: none;
     }
     #myTable_paginate
     {
      display: none;
     }
   </style>
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">View Ledger</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('account/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Ledger</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-header-title">
                    Add details
                  </h4>
                  <div class="card-header-btn">
                    <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                    <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                    <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                    <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                  </div>
                </div>
                <div class="card-body">
                  <h4 class="card-title"></h4>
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
                  
                  <?php echo form_open('newaccount/view_ledger_of_deal') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Select Dealer / Dis / OEM</label>
                        <select class="form-control"  name="dealer">
                          <option value="">Select Dealer / Dis / OEM</option>
                          <?php foreach ($dealer as $data): ?>
                            <option value="<?= $data->deal_id ?>"><?= $data->deal_company ?></option>  
                          <?php endforeach ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Start Date</label>
                        <?php echo form_input(['name' => 'sdate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => set_value('date')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="exampleInputEmail3">End Date</label>
                        <?php echo form_input(['name' => 'edate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => set_value('date')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form> 
                </div>
              </div>
            </div>
          </div>
          <?php if ($single_data || $transport): ?>
          <div class="row pt-3">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-header-title">
                    View details
                  </h4>
                  <div class="">
                    <input type="button" class="btn btn-primary btn-xs" value="PRINT" onclick="PrintDiv();" />
                  </div>
                </div>
                <div class="card-body" id="divToPrint">
                  <div class="row">
                    <div class="col-12 text-center">
                    <h5>DIVYANK INDUSTRIES PRIVATE LIMITED</h5>
                    <p> II Floor,Plot No 31/G, Sri Venkateswara Co-Op<br>
                      Industrial Estate Ida Jeedimetla<br>
                      Hyderabad -500055<br>
                      gst no.36AAHCD1019N1ZL<br>
                      Contact: 98661 39900<br>
                      Email:Sales@himajal.Com<br>
                      WWW.Himajal.Com<br>
                    </p>
                    <h5 class="mb-0"><?= $deal->deal_company ?></h5>
                    <p class="mb-0">Ledger Account</p>
                    <p><?= date("d-M-Y", strtotime($sdate));  ?> to <?= date("d-M-Y", strtotime($edate)); ?></p>
                    <span><a class="btn btn-primary dropdown-item tx-13 text-light"   data-toggle="modal" data-target="#exampleModal">
                                      Add Payments</a><br></span>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>Date</th>
                          <th>Particulars</th>
                          <th>Vch Type</th>
                          <th>Vch No.</th>
                          <th>Total</th>
                          <th>Bank</th>
                          <th>Cash</th>
                          <th>Total</th>
                          <th>Return</th>
                          <th>Status</th>
                          <th>Mode | Account</th>
                          <th class="text-right">Credit</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>0 / <?= $sdate  ?> Cr</td>
                          <td>OPENING BALANCE</td>
                          <td></td>
                          <td></td>
                          <td><?= 18/100 * (int)$open_balance->ta_gst_amount + $open_balance->ta_gst_amount + $open_balance->ta_cash_amount ?></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td class="text-right"></td>
                        </tr>
                        <?php foreach ($transport as $trans): ?>
                          <tr>
                              <td><?= $trans->t_date  ?> Cr</td>                  
                              <td><b>SALES</b></td>
                              <td>Sales</td>
                              <td><?= $trans->trans_id ?></td>
                              <td><?= (int)$trans->ta_gst_amount + (int)$trans->ta_cash_amount ?></td>
                              <td><?= (int)$trans->ta_gst_amount ?></td>
                              <td><?= (int)$trans->ta_cash_amount ?></td>
                              <td>
                                <?php $gst = 18/100 * (int)$trans->ta_gst_amount  ?> 
                                <?= $gst + (int)$trans->ta_gst_amount + (int)$trans->ta_cash_amount ?>
                              </td>
                              <?php $d = $this->db->select_sum('rd_amount')
                                                    ->from('return_data')
                                                    ->where('rd_trans_id', $trans->trans_id)
                                                    ->get();
                                    $return =  $d->row();
                              ?>
                              <td><?= $return->rd_amount ?></td>
                              <td>
                                <?php if ($trans->t_pack_start == '0') { ?>
                                  <span  class=" me-3">Packaging Not Started</span>
                                <?php  } elseif ($trans->t_pack_start == '1' && $trans->t_pack_end == '0') { ?>
                                  <span  class=" me-3">Packaging Under Process</span>
                                <?php } else { ?>
                                  <span  class=" me-3">Packaging Complete</span>
                                <?php } ?>
                                -- <b>
                                  <?php if ($trans->t_picklist == '1' && $trans->t_active_picklist == '1' && $trans->t_dc_print == '1' && $trans->t_cancel != '1'): ?>
                                      Dispatched
                                   <?php elseif ($trans->t_cancel == '1'): ?>
                                      Cancelled Order
                                   <?php else: ?>
                                      Under Process
                                   <?php endif ?>
                                </b>
                              </td>
                              <td></td>
                              <td class="text-right"></td>                  
                          </tr>
                        <?php endforeach ?>
                        <?php foreach ($single_data as $data): ?>
                          <tr>
                              <td><?= $data->led_date   ?> Dr</td>                  
                              <td><?= $data->led_cr_to ?></td>
                              <td>Receipt</td>
                              <td><?= $data->leg_id ?></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td>
                                <?= $data->tam_name ?> | <?= $data->taa_name ?>
                              </td>
                              <td class="text-right"><?= $data->led_amount ?></td>
                          </tr>
                        <?php endforeach ?>
                        <tr>
                          <td>Dr</td>
                          <td>CLOSING BALANCE</td>
                          <td></td>
                          <td></td>
                          <td><?=  18/100 * (int)$open_balance->ta_gst_amount + $open_balance->ta_gst_amount + $open_balance->ta_cash_amount + 18/100 * (int)$balance_sum->ta_gst_amount + $balance_sum->ta_gst_amount + $balance_sum->ta_cash_amount ?></td>
                          <td>
                            <!-- <?php if ($d): ?>
                               <?= $return->rd_amount ?>    
                            <?php endif ?> -->
                          </td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td class="text-right"><?= $ledger_cr_sum->led_amount ?></td>
                        </tr>
                      </tbody>
                    </table>
                  </div> 

                  <!-- <div class="row">
                    <div class="col-12 text-right">
                      <p class="mr-2"><?= $balance_sum->ta_gst_amount + $balance_sum->ta_cash_amount - $ledger_cr_sum->led_amount - $return->rd_amount  ?></p>
                      <hr>
                    </div>
                  </div> -->

                </div>
              </div>
            </div>
          </div>
          <?php endif ?>

          <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                          <?php echo form_open('common/add_ledger_cr') ?> 
                                            <div class="row">
                                              <div class="col-md-6">
                                                <div class="form-group">
                                                  <label for="exampleInputName1">Select Dealer / Dis / OEM</label>
                                                  <select class="form-control"  name="dealer">
                                                    <option value="">Select Dealer / Dis / OEM</option>
                                                    <?php foreach ($dealer as $data): ?>
                                                      <option value="<?= $data->deal_id ?>"><?= $data->deal_company ?></option>  
                                                    <?php endforeach ?>
                                                  </select>
                                                </div>
                                              </div>
                                              <div class="col-md-6">
                                                <div class="form-group">
                                                  <label for="exampleInputEmail3">Select Date</label>
                                                  <?php echo form_input(['name' => 'date' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => set_value('date')  ]) ?>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="row">
                                              <div class="col-md-6">
                                                <div class="form-group">
                                                  <label for="exampleInputName1">Amount</label>
                                                  <?php echo form_input(['name' => 'amount' , 'type' => 'number' , 'class' => 'form-control' ,'placeholder' => "Amount in ruppees" , 'value' => set_value('amount')  ]) ?>
                                                </div>
                                              </div>
                                              <div class="col-md-6">
                                                <div class="form-group">
                                                  <label for="exampleInputName1">Transaction</label>
                                                  <?php echo form_input(['name' => 'mode' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Ex" , 'value' => set_value('spare_dis_price')  ]) ?>
                                                </div>
                                              </div>
                                              
                                            </div>
                                            <div class="row">
                                              <div class="col-md-6">
                                                <div class="form-group">
                                                  <label for="exampleInputName1">Account</label>
                                                  <select name="account" class="form-control" required="">
                                                                             <option value="">Select Account No.</option>
                                                                             <?php foreach ($account as $acc): ?>
                                                                               <option value="<?= $acc->taa_id ?>"><?= $acc->taa_name ?></option>
                                                                             <?php endforeach ?>
                                                                          </select>
                                                </div>
                                              </div>
                                              <div class="col-md-6">
                                                <div class="form-group">
                                                  <label for="exampleInputName1">Mode</label>
                                                  <select name="pay_mode" class="form-control" required="">
                                                                             <option value="">Select Payment Mode</option>
                                                                             <?php foreach ($modes as $mode): ?>
                                                                               <option value="<?= $mode->tam_id ?>"><?= $mode->tam_name ?></option>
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
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
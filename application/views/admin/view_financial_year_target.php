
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Sale Target Individually For Financial Year</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('admin/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Sale Target Individually For Financial Year</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Sale Target Individually For Financial Year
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
                            <div class="card-body">
                              <h4 class="card-title"></h4>
                                                
                              <div class="table-responsive">
                                <table id="myTable" class="table table-striped">
                                  <thead>
                                    <tr>
                                      <th>Month</th>
                                      <th>Name</th>
                                      <th>Target</th>
                                      <th>Dispatched</th>
                                      <th>Pending</th>
                                      <th>Payment Received</th>
                                      <th>Payment Pending</th>
                                      <th>Return</th>
                                      <th>Profit</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php $session = $this->adminmodel->view_financial_year();  ?>
                                    <?php
                                       // Define the start and end dates as strings (YYYY-MM-DD format)
                                       $start_date =  $session->fy_start_date;
                                       $end_date = $session->fy_end_date;

                                       // Convert the start and end dates to DateTime objects
                                       $start_date_obj = new DateTime($start_date);
                                       $end_date_obj = new DateTime($end_date);

                                       // Create a DateInterval of 1 month
                                       $interval = new DateInterval('P1M');

                                       // Initialize a DatePeriod to iterate through the months
                                       $period = new DatePeriod($start_date_obj, $interval, $end_date_obj);
                                    ?>
                                    <?php foreach ($period as $date) { ?>
                                    <?php foreach ($target as $data ) { ?>
                                    
                                    <tr>
                                      
                                           <td><?= $date->format('F Y') ?></td> 
                                           <td><?= $data->emp_name ?></td>         
                                           <td><?= $data->tar_ruppees ?></td>
                                           <td>
                                             <?php
                                                $d = $this->db->select_sum('ta_gst_amount')
                                                         ->select_sum('ta_cash_amount')
                                                         ->from('transport')
                                                         ->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left' )
                                                         ->join('emp', 'emp.emp_id = transport.t_source', 'left')
                                                         ->order_by('trans_id', 'DESC')
                                                         ->where('t_date >=', $date->format('Y-m-d'))
                                                         ->where('t_date <=', $date->format('Y-m-t'))
                                                         ->where('t_source', $data->emp_id)
                                                         ->where('t_dc_print', '1')
                                                         ->get();
                                                $acheived = $d->row();
                                             ?>
                                             <!-- <?php print_r( $date->format('Y-m-t'));  ?> -->
                                              <?= $acheived->ta_cash_amount + round(18/100 * (int)$acheived->ta_gst_amount)  + $acheived->ta_gst_amount ?>
                                           </td>
                                           <td>
                                             <?php
                                                $d1 = $this->db->select_sum('ta_gst_amount')
                                                         ->select_sum('ta_cash_amount')
                                                         ->from('transport')
                                                         ->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left' )
                                                         ->where('t_date >=', $date->format('Y-m-d'))
                                                         ->where('t_date <=', $date->format('Y-m-t'))
                                                         ->where('t_source', $data->emp_id)
                                                         ->where('t_dc_print', '0')
                                                         ->get();
                                                $acheived1 = $d1->row();
                                             ?>
                                            <?= $acheived1->ta_cash_amount + round(18/100 * (int)$acheived1->ta_gst_amount) + $acheived1->ta_gst_amount ?>
                                           </td>
                                           <td>
                                             <?php 
                                              $a = $this->db->select_sum('tad_amount')
                                                      ->from('transport_amount_details')
                                                      ->join('transport', 'transport.trans_id = transport_amount_details.tad_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('t_date >=', $date->format('Y-m-d'))
                                                      ->where('t_date <=', $date->format('Y-m-t'))
                                                      ->where('t_source', $data->emp_id)
                                                      ->get();
                                             $amt = $a->row(); ?>
                                             <?= $amt->tad_amount ?>
                                           </td>
                                           <td><?= $acheived->ta_cash_amount + round(18/100 * (int)$acheived->ta_gst_amount) + $acheived->ta_gst_amount - $amt->tad_amount  ?></td>
                                           <td>
                                              <?php
                                                $r = $this->db->select_sum('rd_amount')
                                                         ->from('return_data')
                                                         ->join('transport', 'transport.trans_id = return_data.rd_trans_id', 'left' )
                                                         ->join('emp', 'emp.emp_id = transport.t_source', 'left')
                                                         ->where('t_date >=', $date->format('Y-m-d'))
                                                         ->where('t_date <=', $date->format('Y-m-t'))
                                                         ->where('t_source', $data->emp_id)
                                                         ->get();
                                                $return = $r->row();
                                             ?>
                                             <?= $return->rd_amount ?>
                                           </td>
                                           <td></td>
                                    </tr>
                                    <?php } ?> 
                                    <?php } ?>
                                    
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
       "order": [[2, "asc"]],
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


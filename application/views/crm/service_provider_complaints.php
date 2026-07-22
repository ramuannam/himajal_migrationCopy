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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Complaints</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Complaints</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                    <div class="col-lg-12 col-xl-12 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Search Complaint
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#audienceMetrics" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           

                           <div class="collapse show" id="">
                              <div class="card-body pd-t-0 pd-b-20">
                                <?php echo form_open_multipart('crm/view_complaint_between_dates_of_service_provider') ?> 
                                <div class="row row-xs clearfix">
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">Select Service Provider</label>
                                       <select name="service_pro"  id="service_pro" class="form-control form-control-lg"  required="">
                                        <option value="0">Select Service Provider</option>
                                        <?php foreach ($service_provider as $data): ?>
                                          <option value="<?= $data->sp_id?>"><?= ucfirst($data->sp_company)?></option>
                                        <?php endforeach ?>
                                       </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">Start Date</label>
                                       <?php echo form_input(['name' => 'sdate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('sdate')  ]) ?>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">End Date</label>
                                       <?php echo form_input(['name' => 'edate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('edate')  ]) ?>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <button type="submit" class="btn btn-success mr-2">Search</button>
                                    </div>
                                 </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Complaints - <b>Comp.</b> represents Complaint
                              </h4>
                           </div>
               <div class="card-body">
                  <h4 class="card-title">All Customer Details</h4>
                  <p class="card-description">
                    
                  </p>
                  <hr>
                  <!-- <?= form_open('crm/search_customer_by_barcode') ?>
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Start Date</label>
                        <?php echo form_input(['name' => 'sdate' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Phone Number" , 'value' => set_value('query')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="exampleInputEmail3">End Date</label>
                        <?php echo form_input(['name' => 'query' , 'type' => 'date' , 'class' => 'form-control' ,'placeholder' => "Customer Barcode" , 'value' => set_value('query')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-2">
                      <div class="form-group">
                        <button type="submit" class="btn btn-success btn-sm">Submit</button>
                      </div>
                    </div> 
                  </div>
                  </form> -->

                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>Comp ID</th>
                          <th>Date</th>
                          <th>Warranty Status</th>
                          <th>Complaint Status</th>
                          <th>Mode Of Payment</th>
                          <th>Service Charge</th>
                          <th>Complaint</th>
                          <th>Rating</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($complaints as $data): ?>
                           <tr>
                              <td><?= $data->cus_gri_id ?></td>
                              <td><?= $data->cus_gri_date ?></td>
                              <td>
                                  <?php 
                                  $now = date('Y-m-d');
                                  $newDate = date('Y-m-d', strtotime('-1 year', strtotime($now)));

                                  if ($data->cus_pro_purchase >= $newDate) { ?> 
                                    <label class="badge badge-primary">Warrenty</label>
                                  <?php } else { ?>
                                    <label class="badge badge-danger">No Warrenty</label>
                                  <?php } ?>
                              </td>
                              <td>
                                 <?php if ($data->cus_gri_cancel == '0'): ?>
                                    <label class="badge badge-danger">Cancelled</label>
                                 <?php else: ?>
                                    <?php if ($data->cus_gri_status == '1'): ?>
                                       <label class="badge badge-primary">Closed</label>
                                    <?php else: ?>
                                       <label class="badge badge-warning">Open</label>
                                    <?php endif ?>
                                 <?php endif ?>
                              </td>
                              <td>
                                 <?php if ($data->cus_gri_payment_mode == '1'): ?>
                                    <option value="1">Cash</option>                            
                                 <?php elseif($data->cus_gri_payment_mode == '2'): ?>
                                    <option value="2">UPI Phone Pay</option>
                                 <?php elseif($data->cus_gri_payment_mode == '3'): ?>
                                    <option value="2">UPI PayTm</option>  
                                 <?php elseif($data->cus_gri_payment_mode == '4'): ?>
                                    <option value="2">UPI Google Pay</option>
                                 <?php elseif($data->cus_gri_payment_mode == '5'): ?>
                                    <option value="3">DUE</option>
                                 <?php else: ?>
                                    <option value="0">No Data</option>
                                 <?php endif ?>
                              </td>
                              <td><?= $data->cus_gri_amount ?></td>
                              <td><?= $data->cus_gri_grievance ?></td>
                              <td><?= $data->cus_gri_rating ?> / 5 </td>
                           </tr>   
                        <?php endforeach ?>
                      </tbody>
                    </table>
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
        order: [[0, 'desc']]

    } );
} );
  </script>
   </body>
</html>
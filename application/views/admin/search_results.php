<style type="text/css">
  .form-control {
    border: 1px solid red;
  }
</style>
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Customer Complaints</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="#"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Customer Complaints</span>
                     </div>
                  </div>
          
          <div class="row">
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
                                <?php echo form_open_multipart('admin/search_complaint') ?> 
                                <div class="row row-xs clearfix">
                                    <div class="col-lg-8 col-md-8 col-sm-8 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <?php echo form_input(['name' => 'query' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Enter Details Here" , 'value' => set_value('query')  ]) ?>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 pd-y-15 d-flex align-items-center justify-content-center">
                                       <button type="submit" class="btn btn-success mr-2">Search</button>
                                    </div>
                                 </div>
                                 </form>
                              </div>
                           </div>
                           <div class="collapse show" id="">
                              <div class="card-body pd-t-0 pd-b-20">
                                <?php echo form_open_multipart('admin/complaint_between_dates') ?> 
                                <div class="row row-xs clearfix">
                                    <div class="col-lg-4 col-md-4 col-sm-4 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">Start Date</label>
                                       <?php echo form_input(['name' => 'sdate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('sdate')  ]) ?>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">End Date</label>
                                       <?php echo form_input(['name' => 'edate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('edate')  ]) ?>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 pd-y-15 d-flex align-items-center justify-content-center">
                                       <button type="submit" class="btn btn-success mr-2">Search</button>
                                    </div>
                                 </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Filter By Barcode & Phone Number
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
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>Comp. ID</th>
                          <th>Print</th>
                          <th>Action</th>
                          <th>Edit</th>
                          <th>Action</th>
                          <!-- <th>Customer Feedback</th> -->
                          <th>Customer Rating</th>
                          <th>Customer Name</th>
                          <th>Purchase Date</th>
                          <th>Filter Warranty</th>
                          <th>Electric Warranty</th>
                          <th>Contact No.</th>
                          <th>Location</th>
                          <th>Opened</th>
                          <th>Comp.</th>
                          <th>Comp. Status</th>
                          
                          <th>Service Provider Company</th>
                          <th>Service Provider Name</th>
                          <th>Service Provider Phone</th>
                          <th>Comp. Reply</th>
                          
                          <th>Comp. Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($complaints as $data ) { ?>
                        <tr>
                          <?php date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                              $now = date('Y-m-d H:i:s');
                              /*$unix = mysql_to_unix($data->cus_gri_date);*/
                              $diff = date_diff(date_create($now), date_create($data->cus_gri_date));
                              /*$diff = timespan($data->cus_gri_date, $now, '3');  */
                              $greentime = date("Y-m-d H:i:s", strtotime('+48 hours', strtotime($data->cus_gri_date)));
                              $yellowtime = date("Y-m-d H:i:s", strtotime('+96 hours', strtotime($data->cus_gri_date)));
                                
                              if ($data->cat_filter_warenty == 0) {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 1) {
                                $warranty = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 2) {
                                $warranty = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 3) {
                                $warranty = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 4) {
                                $warranty = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 5) {
                                $warranty = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 6) {
                                $warranty = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 7) {
                                $warranty = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 8) {
                                $warranty = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 9) {
                                $warranty = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 10) {
                                $warranty = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 11) {
                                $warranty = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 12) {
                                $warranty = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }

                              if ($data->cat_electric_warenty == 0) {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 1) {
                                $warranty1 = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 2) {
                                $warranty1 = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 3) {
                                $warranty1 = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 4) {
                                $warranty1 = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 5) {
                                $warranty1 = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 6) {
                                $warranty1 = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 7) {
                                $warranty1 = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 8) {
                                $warranty1 = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 9) {
                                $warranty1 = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 10) {
                                $warranty1 = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 11) {
                                $warranty1 = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 12) {
                                $warranty1 = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }
                              

                              //$warranty = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              //$warranty1 = date("Y-m-d ", strtotime('+356 days', strtotime($data->cus_pro_purchase)))
                          ?>
                          <td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?> </td>
                          <td><a href="<?= base_url('crm/print_complaint_single/'.$data->cus_gri_id)?>" class="btn btn-xs btn-info">Print</a></td>
                          <td>
                            <?php if ($data->cus_gri_status == '0' && $data->cus_gri_status_service == '1') { ?>
                              <a href="<?= base_url('crm/update_complaint_status/'.$data->cus_gri_id )?>" class="btn btn-primary btn-sm">Check & Close</a>
                            <?php } elseif($data->cus_gri_status == '0' && $data->cus_gri_status_service == '0') { ?>
                              <a href="#" class="btn btn-primary btn-sm">No Action Yet</a>
                            <?php } elseif($data->cus_gri_status == '1' && $data->cus_gri_status_service == '1') { ?>
                              <a href="#" class="btn btn-primary btn-sm">Closed</a>
                            <?php } ?>
                             
                          </td>
                          <td><a href="<?= base_url('crm/edit_complaint/'.$data->cus_gri_id)?>" class="btn btn-xs btn-warning">Edit</a></td>
                          <td>
      <?php if ($data->cus_gri_cancel == 1) { ?>
        <a href="<?= base_url("admin/delete_customer_complaint_single/$data->cus_gri_id") ?>" class="btn btn-sm btn-danger">Delete</a>
      <?php } else { ?>
        <a href="#" class="btn btn-sm btn-warning">Deleted</a>
      <?php } ?>
      
    </td>
                          <!-- <td><?= $data->cus_gri_feedback ?></td> -->
                          <td><?= $data->cus_gri_rating ?> / 5</td>
                          <td><?= $data->cus_name ?> </td>
                          <td><?= $data->cus_pro_purchase ?>  </td>
                          <td>
                            <?php if ($warranty >= $now): ?>
                              <label class='badge badge-success'>In warranty</label>
                            <?php else: ?>
                              <label class='badge badge-danger'>No warranty</label>                              
                            <?php endif ?>
                            
                          </td>
                          <td>
                            <?php if ($warranty1 >= $now): ?>
                              <label class='badge badge-success'>In warranty</label>
                            <?php else: ?>
                              <label class='badge badge-danger'>No warranty</label>                              
                            <?php endif ?>
                            
                          </td>
                          <td><?= $data->cus_phone ?></td>
                          <td><?= $data->cus_address ?></td>
                          <td>

                              <?php if ($now > $yellowtime ){ ?>
                                <span class="text-danger"><?= $diff->format("%R%a days"); ?></span>
                              <?php } else { ?>
                                <?php if ($now > $greentime && $now < $yellowtime): ?>
                                  <span class="text-warning"><?= $diff->format("%R%a days"); ?></span>
                                <?php else: ?>
                                  <span class="text-success"><?= $diff->format("%R%a days"); ?></span>
                                <?php endif ?>
                              <?php } ?>
                              
                          </td>
                          <td><?= $data->cus_gri_grievance ?> </td>
                          <td>
                            <?php if($data->cus_gri_status == 0) { ?>
                              <a href="<?= base_url('crm/print_complaint_single/'.$data->cus_gri_id)?>" target="_blank"><label class='badge badge-danger'>Open</label></a>
                            <?php } else { ?>
                              <a href="<?= base_url('crm/print_complaint_single/'.$data->cus_gri_id)?>" target="_blank"><label class='badge badge-success'>Closed</label></a>
                            <?php } ?>
                          </td>
                          <td><?= $data->sp_company ?></td>
                          <td><?= $data->sp_contact_name ?></td>
                          <td><?= $data->sp_phone ?></td>
                          <td><?= $data->cus_gri_reply ?></td>
                          
                          <td><?= $data->cus_gri_date ?></td>
                          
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
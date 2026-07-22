
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Complaint Between Dates</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Complaint Between Dates</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                List of all complaint between dates.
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
                  <p class="card-description">
                    
                  </p>
                  <div class="collapse show" id="">
                              <div class="card-body pd-t-0 pd-b-20">
                                <?php echo form_open_multipart('crm/view_complaints_btw_dates_data') ?> 
                                <div class="row row-xs clearfix">
                                    <div class="col-lg-4 col-md-4 col-sm-4 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">Start Date</label>
                                       <?php echo form_input(['name' => 'sdate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('sdate')  ]) ?>
                                    </div>
                                    <div class="col-lg-4 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">End Date</label>
                                       <?php echo form_input(['name' => 'edate', 'required' => '' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "" , 'value' => set_value('edate')  ]) ?>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 pd-y-15 d-flex align-items-center justify-content-center">
                                       <label for="exampleInputEmail3">Select Date</label>
                                       <select class="form-control" required="" name="datetype">
                                         <option value="">Select Date</option>
                                         <option value="1">Opening Date</option>
                                         <option value="2">Closing Date</option>
                                       </select>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 pd-y-15 d-flex align-items-center justify-content-center">
                                       <button type="submit" class="btn btn-success mr-2">Search</button>
                                    </div>
                                 </div>
                                 </form>
                              </div>
                  </div>
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>Comp. ID</th>
                          <th>Receipt No.</th>
                          <th>AMC</th>
                          <th>Customer Name</th>
                          <th>Phone No.</th>
                          <th>Address</th>
                          <th>Purchase Date</th>

                          <th>Complaint Date</th>
                          <th>Product Name</th>
                          <th>Product Barcode</th>

                          <th>Complaint</th>
                          <th>Reply</th>
                          <th>Coupon Code</th>
                          <th>Service Amount</th>
                           <th>Amount After Discount</th>
                          
                          

                          <th>Spare Installed Name</th>
                          <th>Spare Installed Barcode</th>


                          <th>Service Provider</th>
                          <th>Warrenty</th>
                          <th>Amount</th>

                          <th>CRM Feed Back</th>

                          <th>Time In</th>
                          <th>Time Out</th>
                          <th>Raw Water TDS Before</th>
                          <th>Raw Water TDS After</th>
                          <th>Pure Water TDS Before</th>
                          <th>Pure Water TDS After</th>
                          <th>pH Before</th>
                          <th>pH After</th>
                          <th>ORP Before</th>
                          <th>ORP After</th>
                          <th>Feedback</th>
                          <th>Rating</th>

                         <!--  <th>Contact No.</th>
                          <th>Location</th>
                          
                          <th>Comp.</th>
                          <th>Comp. Reply</th>
                          <th>Comp. Date</th> -->
                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php if($complaints) { ?>
                          <?php foreach ($complaints as $data ): ?>
                            <?php
                                date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                                $now = date('Y-m-d H:i:s');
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
                               ?>
                            <tr>
                              <td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
                              <td><?= $data->cus_gri_receipt ?></td>
                              <td>
                                <?php 
                                  $amc = $this->adminmodel->view_last_amc_of_customer($data->cus_id);
                                  $now = date('Y-m-d');
                                  $checkDate = date('Y-m-d', strtotime($now. ' - 1 years'));?>
                                <?php if ($amc): ?>
                                  <?php  if ($amc->amc_startdate >= $checkDate): ?>
                                    <span class="text-success">Active</span>  
                                  <?php else: ?>
                                    <span class="text-danger">Inactive</span>
                                  <?php endif ?> 
                                <?php else: ?>
                                  <span class="text-danger">No AMC Data</span>
                                <?php endif ?>  
                                 
                              </td>
                              <td><?= $data->cus_name ?></td>
                              <td><?= $data->cus_phone ?></td>
                              <td><?= $data->cus_address ?></td>
                              <td><?= date("d-m-Y ", strtotime($data->cus_pro_purchase)) ?></td>
                              <td><?= date("d-m-Y ", strtotime($data->cus_gri_date)) ?></td>
                              <td><?= $data->pro_name ?></td>
                              <td><?= $data->cus_pro_barcode?></td>
                              <td><?= $data->cus_gri_grievance ?></td>
                              <td><?= $data->cus_gri_reply ?></td>
                              <td><?= $data->cus_gri_coupon ?></td>
                              <td><?= $data->cus_gri_amount ?></td>
                              <td>
                                <?php if ($data->cus_gri_coupon == null): ?>
                                  <?= $data->cus_gri_amount ?>
                                <?php else: ?>
                                  <?= $data->cus_gri_amount_updated ?>
                                <?php endif ?>
                              </td>

                              

                              <td>
                                <?php $rp_spare_old = $this->adminmodel->get_replaced_spare_of_complaint($data->cus_gri_id) ?>
                                <?php $rp_spare = $this->adminmodel->get_replaced_spare_of_product ($data->cus_id); ?>
                                <?php foreach ($rp_spare as $rp_spare): ?>
                                  <!-- <?= $rp_spare->rs_comp_id ?> |  -->Date <?= date('d-m-Y', strtotime($rp_spare->rs_datetime))  ?> |<?= $rp_spare->spare_name ?> <br> 
                                <?php endforeach ?>
                              </td>
                              <td>
                                <?php $rp_spare_old = $this->adminmodel->get_replaced_spare_of_complaint($data->cus_gri_id) ?>
                                <?php $rp_spare = $this->adminmodel->get_replaced_spare_of_product ($data->cus_id); ?>
                                <?php foreach ($rp_spare as $rp_spare): ?>
                                  <?= $rp_spare->rs_new_barcode ?> <br> 
                                <?php endforeach ?>
                              </td>

                              <td><?= $data->sp_contact_name?></td>



                              <td>
                                <p class="card-description">Warrenty:- <b> Filter
                                <?php if ($warranty >= $now): ?>
                                  <label class='card-description'>- In warranty</label>
                                <?php else: ?>
                                  <label class='card-description'> - No warranty</label>                              
                                <?php endif ?>
                                  Electric
                                <?php if ($warranty1 >= $now): ?>
                                  <label class='card-description'> - In warranty</label>
                                <?php else: ?>
                                  <label class='card-description'> - No warranty</label>                              
                                <?php endif ?>
                              </td>
                              <td>
                                <?php if ($data->cus_gri_coupon == null): ?>
                                  <?= $data->cus_gri_amount ?>
                                <?php else: ?>
                                  <?= $data->cus_gri_amount_updated ?>
                                <?php endif ?>
                              </td>
                              <td><?= $data->cus_gri_crm_feedback ?></td>

                              <td><?= $data->cus_gri_time_in ?></td>
                              <td><?= $data->cus_gri_time_out ?></td>
                              
                              <td><?= $data->raw_tds_before ?></td>
                              <td><?= $data->raw_tds_after ?></td>
                              <td><?= $data->pure_tds_before ?></td>
                              <td><?= $data->pure_tds_after ?></td>
                              <td><?= $data->ph_before ?></td>
                              <td><?= $data->ph_after ?></td>
                              <td><?= $data->orp_before ?></td>
                              <td><?= $data->orp_after ?></td>
                              <td>
                                <?php if($data->cus_gri_status == 0) { ?>
                                  NA
                                <?php } else { ?> 
                                  <img src="<?= $data->cus_gri_feedback ?>" style="height: 100px;">
                                <?php }  ?>
                              </td>
                              <td><?= $data->cus_gri_rating ?> / 5</td>

                            </tr> 
                          <?php endforeach ?>                        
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
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    } );
} );
  </script>
</body>

</html>
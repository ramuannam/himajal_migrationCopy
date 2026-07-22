<style type="text/css">
  .table th, .table td {
    padding: 18px 13px;
  }
  .none {
    display:none;
  }
  #myDiv {
            display: none; /* Initially hidden */
        }
</style>

      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Customer Complaint</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('service/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Registered Customer Complaint</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Registered Customer Complaint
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
                              <?php if ( $error = $this->session->flashdata('error')): ?>
                                 <div class="alert alert-danger text-center">
                                   <?= $error ?>
                                 </div>
                              <?php endif; ?>
                  
                  <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-6">
                            <p class="card-description">Complaint Date - <b><?php $com_date = strtotime($cus->cus_gri_date);
                                    echo date('d/M/Y', $com_date);?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Complaint Number - <b><?= $cus->cus_gri_id ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Complaint - <b><?= $cus->cus_gri_grievance ?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Name - <b><?= $cus->cus_name?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Phone - <b><?= $cus->cus_phone?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Email - <b><?= $cus->cus_email?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Address - <b><?= $cus->cus_address?> - <?= $cus->cus_pincode?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Product Code - <b><?= $cus->cus_pro_barcode?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Product Name - <b><?= $cus->pro_name ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Purchase Date - <b><?= $cus->cus_pro_purchase ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">AMC
                            <?php
                              $now = date('Y-m-d H:i:s');
                              $amc = $this->adminmodel->view_last_amc_of_customer($cus->cus_id);
                              $checkDate = date('Y-m-d', strtotime($now. ' - 1 years'));
                            ?>
                            <?php if ($amc): ?>
                              <?php if ($amc->amc_startdate >= $checkDate): ?>
                                <label class='badge badge-success'>Active AMC</label>
                              <?php else: ?>
                                <label class='badge badge-danger'>AMC Expired</label>                              
                              <?php endif ?>
                            <?php else: ?>
                              - NO AMC DATA
                            <?php endif ?>
                            </p>

                          </div>
                          <div class="col-6">
                             <p class="card-description">Warrenty:- <b> Filter
                            <?php
                                date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                                $now = date('Y-m-d H:i:s');
                               if ($cus->cat_filter_warenty == 0) {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 1) {
                                $warranty = date("Y-m-d ", strtotime('+30 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 2) {
                                $warranty = date("Y-m-d ", strtotime('+60 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 3) {
                                $warranty = date("Y-m-d ", strtotime('+91 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 4) {
                                $warranty = date("Y-m-d ", strtotime('+121 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 5) {
                                $warranty = date("Y-m-d ", strtotime('+152 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 6) {
                                $warranty = date("Y-m-d ", strtotime('+183 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 7) {
                                $warranty = date("Y-m-d ", strtotime('+213 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 8) {
                                $warranty = date("Y-m-d ", strtotime('+244 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 9) {
                                $warranty = date("Y-m-d ", strtotime('+274 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 10) {
                                $warranty = date("Y-m-d ", strtotime('+304 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 11) {
                                $warranty = date("Y-m-d ", strtotime('+335 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_filter_warenty == 12) {
                                $warranty = date("Y-m-d ", strtotime('+365 days', strtotime($cus->cus_pro_purchase)));
                              } else {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              }

                              if ($cus->cat_electric_warenty == 0) {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 1) {
                                $warranty1 = date("Y-m-d ", strtotime('+30 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 2) {
                                $warranty1 = date("Y-m-d ", strtotime('+60 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 3) {
                                $warranty1 = date("Y-m-d ", strtotime('+91 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 4) {
                                $warranty1 = date("Y-m-d ", strtotime('+121 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 5) {
                                $warranty1 = date("Y-m-d ", strtotime('+152 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 6) {
                                $warranty1 = date("Y-m-d ", strtotime('+183 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 7) {
                                $warranty1 = date("Y-m-d ", strtotime('+213 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 8) {
                                $warranty1 = date("Y-m-d ", strtotime('+244 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 9) {
                                $warranty1 = date("Y-m-d ", strtotime('+274 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 10) {
                                $warranty1 = date("Y-m-d ", strtotime('+304 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 11) {
                                $warranty1 = date("Y-m-d ", strtotime('+335 days', strtotime($cus->cus_pro_purchase)));
                              } elseif ($cus->cat_electric_warenty == 12) {
                                $warranty1 = date("Y-m-d ", strtotime('+365 days', strtotime($cus->cus_pro_purchase)));
                              } else {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($cus->cus_pro_purchase)));
                              }
                               ?>
                               <?php if ($warranty >= $now): ?>
                              <label class='badge badge-success'>In warranty</label>
                            <?php else: ?>
                              <label class='badge badge-danger'>No warranty</label>                              
                            <?php endif ?>
                              Electric
                            <?php if ($warranty1 >= $now): ?>
                              <label class='badge badge-success'>In warranty</label>
                            <?php else: ?>
                              <label class='badge badge-danger'>No warranty</label>                              
                            <?php endif ?>

                              </b></p>
                          </div>
                        </div>
                      </div>                      
                    </div>
                    <h4 class="card-title">Companints / Grievances</h4>
                    <hr>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group row">
                          <label class="col-12">Service Provider - <?= $cus->sp_company?></label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="col-12">Complaint - <?= $cus->cus_gri_grievance?></label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="col-12">Product Name - <?= $cus->pro_name ?></label>
                        </div>
                      </div>
                      
                    </div>
                   
                    <div class="row">
                      <?php echo form_open('common/add_complaint_reply_step_2') ?>
                      <div class="col-md-12"> 
                          <label class="form-check-label">
                              <input type="radio" name="toggle" value="show" onclick="toggleDiv()"> Click if there is a Spare Change
                            <i class="input-helper"></i>
                              <input type="radio" name="toggle" value="hide" onclick="toggleDiv()"> Click if there is a No Spare Change
                            <i class="input-helper"></i>
                          </label>
                          




                          <div class="none" id="myDiv">
                          <a href="<?= base_url("service/scantest/0/$cus->cus_gri_id") ?>" class="btn btn-sm btn-indigo me-3">Add Spare Scan</a>
                          
                          </div> 

                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-4">
                        <p>Remark</p>
                         
                        <?php echo form_hidden('cus_gri_id', $cus->cus_gri_id) ?>
                        <?php echo form_hidden('cus_phone', $cus->cus_phone) ?>
                        <?php echo form_textarea(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('remark', $cus->cus_gri_reply)  ]) ?>
                       </div>
                    </div>


                    <div class="row pt-4">
                      <div class="col-md-3 col-6">
                        <p><b>RAW WATER TDS</b></p>
                        <?php echo form_input(['name' => 'raw_tds_before' , 'type' => 'number' , 'class' => 'form-control', 'disabled' =>'' , 'required' => '' ,'placeholder' => "RAW WATER TDS BEFORE" , 'value' => set_value('raw_tds_before', $cus->raw_tds_before)  ]) ?>
                        <?php echo form_input(['name' => 'raw_tds_after' , 'type' => 'number' , 'class' => 'form-control mt-2', 'disabled' =>'' , 'required' => '' ,'placeholder' => "RAW WATER TDS AFTER" , 'value' => set_value('raw_tds_after', $cus->raw_tds_after)  ]) ?>
                      </div>
                      <div class="col-md-3 col-6">
                        <p><b>PURE WATER TDS</b></p>
                        <?php echo form_input(['name' => 'pure_tds_before' , 'type' => 'number' , 'class' => 'form-control', 'disabled' =>'' , 'required' => '' ,'placeholder' => "PURE WATER TDS BEFORE" , 'value' => set_value('pure_tds_before', $cus->pure_tds_before)  ]) ?>
                        <?php echo form_input(['name' => 'pure_tds_after' , 'type' => 'number' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "PURE WATER TDS AFTER" , 'value' => set_value('pure_tds_after', $cus->pure_tds_after)  ]) ?>
                      </div>
                      <div class="col-md-3 col-6">
                        <p><b>pH</b></p>
                        <?php echo form_input(['name' => 'ph_before' , 'type' => 'number' , 'class' => 'form-control', 'disabled' =>'' , 'required' => '' ,'placeholder' => "pH BEFORE" , 'value' => set_value('ph_before', $cus->ph_before)  ]) ?>
                        <?php echo form_input(['name' => 'ph_after' , 'type' => 'number' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "pH AFTER" , 'value' => set_value('ph_after', $cus->ph_after)  ]) ?>
                      </div>
                      <div class="col-md-3 col-6">
                        <p><b>ORP</b></p>
                        <?php echo form_input(['name' => 'orp_before' , 'type' => 'text' , 'class' => 'form-control', 'disabled' =>'' , 'required' => '' ,'placeholder' => "ORP BEFORE" , 'value' => set_value('orp_before', $cus->orp_before)  ]) ?>
                        <?php echo form_input(['name' => 'orp_after' , 'type' => 'text' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "ORP AFTER" , 'value' => set_value('orp_after', $cus->orp_after)  ]) ?>
                      </div>
                    </div>
                    <hr>

                    <div class="row">
                      <div class="col-6">
                        <p>Mode of Payment</p>
                        <select class="form-control" name="pay_mode" required="">
                          <?php if ($cus->cus_gri_payment_mode == '1'): ?>
                            <option value="1">Cash</option>                            
                          <?php elseif($cus->cus_gri_payment_mode == '2'): ?>
                            <option value="2">UPI Phone Pay</option>
                          <?php elseif($cus->cus_gri_payment_mode == '3'): ?>
                            <option value="3">UPI PayTm</option>  
                          <?php elseif($cus->cus_gri_payment_mode == '4'): ?>
                            <option value="4">UPI Google Pay</option>
                          <?php elseif($cus->cus_gri_payment_mode == '5'): ?>
                            <option value="5">DUE</option>
                          <?php elseif($cus->cus_gri_payment_mode == '6'): ?>
                            <option value="6">CC/Link</option>
                          <?php else: ?>
                            <option value="">Select Mode Of Payment</option>
                            <option value="1">Cash</option>
                            <option value="2">UPI Phone Pay</option>
                            <option value="3">UPI PayTm</option>
                            <option value="4">UPI Google Pay</option>
                            <option value="5">DUE</option>
                            <option value="6">CC / Link</option>
                          <?php endif ?>
                        </select>
                      </div>
                      <div class="col-6">
                        <p>Amount</p>
                          <?php if ($warranty1 >= $now || $warranty >= $now ): ?>
                              <?php echo form_input(['name' => '' , 'type' => 'number', 'disabled' => '' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "Amount" , 'value' => set_value('cus_gri_amount', '0')  ]) ?>
                            <?php else: ?>
                              <?php if ($amc): ?>
                                <?php if ($amc->amc_startdate >= $checkDate): ?>
                                  
                                  <?php echo form_input(['name' => '' , 'type' => 'number', 'disabled' => '' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "Amount" , 'value' => set_value('cus_gri_amount', '0')  ]) ?>
                                <?php else: ?>

                                  <?php echo form_input(['name' => '' , 'type' => 'number', 'disabled' => '' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "Amount" , 'value' => set_value('cus_gri_amount', $cus->cat_service_charge)  ]) ?> 
                                                                  
                                <?php endif ?>
                              <?php else: ?>
                                
                                <?php echo form_input(['name' => '' , 'type' => 'number', 'disabled' => '' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "Amount" , 'value' => set_value('cus_gri_amount', $cus->cat_service_charge)  ]) ?> 

                              <?php endif ?>                           
                          <?php endif ?>
                          
                      </div>
                    </div>
                    <hr>
                    <p>Previous Spare Replacement Details</p>
                     <div class="row">
                      <div class="col-md-12">                       
                          <div class="table-responsive">
                          <table id="" class="table">
                            <thead>
                              <tr>
                                <th>Spare Name</th>
                                <!-- <th>Last Barcode</th> -->
                                <th>Current Barcode</th>
                                <th>Date Time</th>
                                <th>Price</th>
                                <th>Remove Spare</th>
                              </tr>
                            </thead>
                            <?php foreach ($replaced as $data): ?>
                            <tr>
                              <td>
                                <?php if ($data->rs_is_pro == '1'): ?>
                                  <?php $pro = $this->adminmodel->view_product_by_barcode($data->rs_new_barcode);  ?>
                                    <?= $pro->pro_name ?>
                                <?php else: ?>
                                  <?= $data->spare_name?>    
                                <?php endif ?>
                              </td>
                              <!-- <td><?= $data->rs_old_barcode?></td> -->
                              <td><?= $data->rs_new_barcode?></td>
                              <td><?php $date = strtotime($data->rs_datetime);
                                    echo date('d/M/Y', $date); ?></td>
                              <td>
                                <?php if ($data->rs_is_pro == '1'): ?>
                                  <?= $data->rs_price ?> 
                                <?php else: ?>
                                  <?= $data->rs_price ?>    
                                <?php endif ?>
                              </td>
                              <td>
                                <a href="<?= base_url("service/remove_replaced_spare/".$data->rs_id) ?>" class="btn btn-primary btn-sm">Remove</a>
                              </td>
                            </tr>
                            <?php endforeach ?>
                          </table>
                          </div>                        
                      </div>
                    </div> 
                    <div class="row">
                      <div class="col-6">
                        <?php $rs_amount_sum = $this->adminmodel->view_replaced_spare_amount_sum($cus->cus_gri_id) ?>
                        <?php if ($warranty1 >= $now || $warranty >= $now ): ?>
                            <?php  $s_charge = '0'; ?>
                        <?php else: ?>
                              <?php if ($amc): ?>
                                <?php if ($amc->amc_startdate >= $checkDate): ?>
                                  <?php  $s_charge = '0'; ?>
                                <?php else: ?>
                                  <?php  $s_charge = $cus->cat_service_charge; ?>
                                                               
                                <?php endif ?>
                              <?php else: ?>
                                
                                <?php  $s_charge = $cus->cat_service_charge; ?>
                              
                              <?php endif ?>                           
                        <?php endif ?>
                        <p>Total Bill Amount - <?= $total_amt =  (int)$rs_amount_sum->rs_price + (int)$s_charge ?></p>
                        <?php if ($cus->cus_gri_coupon): ?>
                          <?php $co = $this->adminmodel->view_coupon_single($cus->cus_gri_coupon);  ?>
                          <p>Coupon Name - <?= $cus->cus_gri_coupon?> <!--  <a href="<?= base_url('common/remove_coupon_gri/'.$cus->cus_gri_coupon) ?>" class="btn btn-danger btn-sm">Remove Coupon</a> --></p>
                          <p>Discount - <?= $co->coupon_discount?>%</p>
                          <p>Final Amount - 
                            <?php if ($cus->cus_gri_coupon): ?>
                              <?= $cus->cus_gri_amount_updated ?>
                            <?php else: ?>
                              <?= $cus->cus_gri_amount?>
                            <?php endif ?>
                          </p>
                        <?php endif ?>
                      </div>
                        <?= form_hidden('cus_gri_amount', $total_amt) ?>
                    </div>
                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                    <?php if ($cus->cus_gri_amount != null ): ?>
                      <a href="<?= base_url('service/customer_feedback/'.$cus->cus_gri_id) ?>" class="btn btn-success mr-2">Customer Feedback</a>
                    <?php else: ?>
                      
                    <?php endif ?>
                    </form>

                    <?php if ($cus->cus_gri_coupon): ?>
                      
                    <?php else: ?>
                    <?php echo form_open('common/add_coupon_gri') ?>
                      <div class="row">
                        
                          <div class="col-md-6">
                              <?= form_hidden('cus_gri_id_counpon', $cus->cus_gri_id ) ?>
                              <?= form_hidden('cus_gri_amount_updated', $total_amt ) ?>
                              <?php echo form_input(['name' => 'coupon' , 'type' => 'coupon' , 'class' => 'form-control mt-2' , 'required' => '' ,'placeholder' => "Discount Coupon Code" , 'value' => set_value('coupon')  ]) ?>
                          </div>
                          <div class="col-6">
                            <button type="submit" class="btn btn-success mr-2">Add Coupon Discount</button>
                          </div>
                        
                      </div>
                      </form>
                    <?php endif ?>
                    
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
  <script type="text/javascript">
  $(':radio').change(function (event) {
    var id = $(this).data('id');
    $('#' + id).addClass('none').siblings().removeClass('none');
});
</script>

<script>
        function toggleDiv() {
            var showRadio = document.querySelector('input[name="toggle"][value="show"]');
            var myDiv = document.getElementById('myDiv');

            if (showRadio.checked) {
                myDiv.style.display = 'block';
            } else {
                myDiv.style.display = 'none';
            }
        }
    </script>

</body>

</html>
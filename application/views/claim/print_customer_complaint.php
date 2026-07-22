<!DOCTYPE html>
<html>
<head>
  <title></title>
  <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/bootstrap/css/bootstrap.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/font-awesome/css/font-awesome.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/flag-icon/flag-icon.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/simple-line-icons/css/simple-line-icons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/ionicons/css/ionicons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/toastr/toastr.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.css">
      
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/app.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/style.min.css"/>
  <script type="text/javascript">     
    window.print();
 </script>
 <style type="text/css">
    body {
        margin: 0;
        padding: 0;
        color: #000000;
    }

    .table td
    {
      padding: 0;
    }

    .card-description
    {
      font-size: 15px;
    }
    .card-title
    {
      font-size:20px;
      text-align:center;
    }
    * {
        box-sizing: border-box;
        -moz-box-sizing: border-box;
    }
    .page {
        width: 100cm;
        min-height: 29.7cm;
        padding: 2cm;
        margin: 1cm auto;
        border: 1px #D3D3D3 solid;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }
    .subpage {
        padding: 1cm;
        border: 5px red solid;
        height: 256mm;
        outline: 2cm #FFEAEA solid;
    }
    .grid-margin
    {
      margin-bottom:0px;
    }
    .table th, .table td
    {
      padding: 3px 10px;
    }
    .card-description {
      margin-bottom: 0.6rem;
    }
    @page {
        size: a4;
        margin: 0.5in;
    }
    @media print {
        .page {
            margin: 0;
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            page-break-after: always;
        }
        p
        {
          font-size: 7px;
        }
    }
}
 </style>
</head>
<bodoy>

<div class="book clearfix">
      <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <!-- <h4 class="card-title">Complaint Details</h4> -->
                  <?php if ( $error = $this->session->flashdata('message')): ?>
                    <div class="alert alert-success text-center">
                      <?= $error ?>
                    </div>
                  <?php endif; ?>
                  <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-2 offset-md-2 card-title">
                            <p class="card-description"><img src="http://himajal.com/img/logo.png" style="height:100px"></p>
                          </div> 
                          <div class="col-4 card-title mt-3">
                            <p class="card-description"><b><?= $admin->ad_company ?></b></p>
                            <p><?= strip_tags($admin->ad_address) ?><br>
                            Contact No. - <?= $admin->ad_phone ?> | GST - <b><?= $admin->ad_gst?></b></p>
                            <p class="card-description"></p>
                          </div>                          
                        </div>
                  </div>  
                  <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-6">
                            <p class="card-description">Complaint Date - <b><?php $com_date = strtotime($cus->cus_gri_date);
                                    echo date('d/M/Y', $com_date);?></b></p>
                            <p class="card-description">Complaint - <b><?= $cus->cus_gri_grievance ?></b></p>
                            <p class="card-description">Customer Name - <b><?= $cus->cus_name?></b></p>
                            <p class="card-description">Customer Phone - <b><?= $cus->cus_phone?></b></p>
                            <p class="card-description">Customer Address - <b><?= $cus->cus_address?> - <?= $cus->cus_pincode?></b></p>
                            <p class="card-description">Product Code - <b><?= $cus->cus_pro_barcode?></b></p>
                            <p class="card-description">Product Name - <b><?= $cus->cus_pro_name ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Complaint Number - <b><?= $cus->cus_gri_id ?></b></p>
                              <p class="card-description">Service Provider - <b><?= $cus->sp_company?> ( <?= $cus->sp_contact_name?> )</b></p>
                              <p class="card-description">Service Provider Phone - <b><?= $cus->sp_phone?></b></p>
                              <p class="card-description">Purchase Date - <b><?= $cus->cus_pro_purchase ?></b></p>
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
                            
                            AMC

                            <?php
                              $amc = $this->adminmodel->view_last_amc_of_customer($cus->cus_id);
                              $checkDate = date('Y-m-d', strtotime($now. ' - 1 years'));
                            ?>
                            <?php if ($amc): ?>
                              <?php if ($amc->amc_startdate >= $checkDate): ?>
                                <label class='badge badge-danger' style="font-size:18px; color: black; font-weight: bold;">Active AMC</label>
                              <?php else: ?>
                                <label class='badge badge-danger'>AMC Expired</label>                              
                              <?php endif ?>
                            <?php else: ?>
                                <label class='badge badge-danger'>NO AMC DATA</label>
                            <?php endif ?>
                            </b></p>


                            <table style="width:100%" class="table table-bordered">
                              <tr>
                                <td>Time In</td>
                                <td><span style=""><?= $cus->cus_gri_time_in ?></span></td>
                                
                              </tr>
                              <tr>
                                <td>Time Out</td>
                                <td><span style=""><?= $cus->cus_gri_time_out ?></span></td>
                              </tr>
                            </table>
                          </div>
                        </div>
                        <div class="form-group row">
                          <div class="col-12">
                              <p class="card-description">Warrenty:- <b>RO Filter Part - 6 months, RO Electric Part - 1 year, Sanitizer Machine - 6 month </b></p>
                          </div>
                          <div class="col-md-6">
                            <div class="row">
                              
                              <div class="col-12">
                                <h4>Service Details</h4>
                                <p class="card-description">Spare Parts Changed</p>

                                <?php foreach ($replaced as $data): ?>
                                  <?php if ($data->spare_name): ?>
                                    <p class="card-description">Spare - <?= $data->spare_name?> <br> Barcode - <?= $data->rs_new_barcode?> <br> Change Date - <?php $date = strtotime($data->rs_datetime); echo date('d/M/Y', $date); ?></p>  
                                  <?php else: ?>
                                    <?php $pro = $this->adminmodel->view_product_by_barcode($data->rs_new_barcode)  ?>
                                    <p class="card-description">Product - <?= $pro->pro_name?> <br> Barcode - <?= $data->rs_new_barcode?> <br> Change Date - <?php $date = strtotime($data->rs_datetime); echo date('d/M/Y', $date); ?></p>
                                  <?php endif ?>
                                  
                                <?php endforeach ?>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            

                          </div>
                        </div>
                        <div class="row">
                          
                          
                          <div class="col-12">
                            <table class="table table-bordered">
                              <thead>
                                <th></th>
                                <th>RAW WATER TDS</th>
                                <th>PURE WATER TDS</th>
                                <th>pH</th>
                                <th>ORP</th>
                              </thead>
                              <tbody>
                                <tr>
                                  <td>BEFORE</td>
                                  <td><?= $cus->raw_tds_before ?></td>
                                  <td><?= $cus->pure_tds_before ?></td>
                                  <td><?= $cus->ph_before ?></td>
                                  <td><?= $cus->orp_before ?></td>
                                </tr>
                                 <tr>
                                  <td>AFTER</td>
                                  <td><?= $cus->raw_tds_after ?></td>
                                  <td><?= $cus->pure_tds_after ?></td>
                                  <td><?= $cus->ph_after ?></td>
                                  <td><?= $cus->orp_after ?></td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                          
                          
                          <div class="col-12">
                            <table style="width:100%">
                              <tr>
                                <td width=20%><p class="card-description">Service Remark</p></td>
                                <td><?= $cus->cus_gri_reply ?></td>
                                <!-- <td width=20%><p class="card-description">CRM Feed Back</p></td>
                                <td><?= $cus->cus_gri_crm_feedback ?></td> -->
                              </tr>
                            </table>
                          </div>
                          <div class="col-5 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Customer Rating</p></td>
                                <td>
                                  <?php if ($cus->cus_gri_rating == '1'): ?>
                                    <span class="btn btn-danger active btn-block mg-b-10" >1 / 5</span>
                                  <?php elseif($cus->cus_gri_rating == '2'): ?>
                                    <span class="btn btn-danger btn-block mg-b-10" >2</span>
                                  <?php elseif($cus->cus_gri_rating == '3'): ?>
                                    <span class="btn btn-warning btn-block mg-b-10">3</span>
                                  <?php elseif($cus->cus_gri_rating == '4'): ?>
                                    <span class="btn btn-success btn-block mg-b-10" >4</span>
                                  <?php elseif($cus->cus_gri_rating == '5'): ?>
                                    <span class="btn btn-success active btn-block mg-b-10">5</span>
                                  <?php else: ?>
                                    NA
                                  <?php endif ?>
                                </td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-7 pt-3">
                            <table class="table table-bordered">
                              <tr>
                                <td><p class="card-description">Mode of Payment</p></td>
                                <td><?php if ($cus->cus_gri_payment_mode == '1'): ?>
                            <option value="1">Cash</option>                            
                          <?php elseif($cus->cus_gri_payment_mode == '2'): ?>
                            <option value="2">UPI Phone Pay</option>
                          <?php elseif($cus->cus_gri_payment_mode == '3'): ?>
                            <option value="2">UPI PayTm</option>  
                          <?php elseif($cus->cus_gri_payment_mode == '4'): ?>
                            <option value="2">UPI Google Pay</option>
                          <?php elseif($cus->cus_gri_payment_mode == '5'): ?>
                            <option value="3">DUE</option>
                          <?php else: ?>NA<?php endif ?>
                                  
                                </td>
                                <td>Rs. <?= $cus->cus_gri_amount ?></td>
                                <?php if ($cus->cus_gri_coupon): ?>
                                 <td>Coupon <?= $cus->cus_gri_coupon ?></td> 
                                <?php endif ?>
                                
                              </tr>
                            </table>
                          </div>
                          <div class="col-6 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Customer Sign</p></td>
                                <td><img src="<?= $cus->cus_gri_feedback ?>" style="height:100px" /> </td>
                              </tr>
                              <tr>
                                <td><p class="card-description">Receipt Number</p></td>
                                <td><?= $cus->cus_gri_receipt ?></td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-6 pt-3">
                            <!-- <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Technician Sign</p></td>
                                <td>---------------------------------</td>
                              </tr>
                              <tr>
                                <td><p class="card-description">Date</p></td>
                                <td><?= $cus->cus_gri_close_date ?></td>
                              </tr>
                            </table> -->
                            <table style="width:100%">
                              <tr>
                                <td ><p class="card-description">CRM Feed Back</p></td>
                                <td><?= $cus->cus_gri_crm_feedback ?></td>
                              </tr>
                            </table>

                            
                          </div>
                          
                            



                      </div>                      
                    </div>                      
                  </div>
            </div>
          </div>                            
      <!-- <h4 class="text-center">Complaint Details</h4>  
                     
      <div class="col-md-6" style="margin-top:20px">
        Technician  Sign :- __________________________________
      </div>
      <div class="col-md-6" style="margin-top:20px">
        Date :- __________________________________
      </div>    -->                             
</div>
</div>
</div>
<!-- <div class="book clearfix">
      <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Customer Copy</h4>
                  <?php if ( $error = $this->session->flashdata('message')): ?>
                    <div class="alert alert-success text-center">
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
                              <p class="card-description">Service Provider - <b><?= $cus->sp_company?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Name - <b><?= $cus->cus_name?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Service Provider Phone - <b><?= $cus->sp_phone?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Phone - <b><?= $cus->cus_phone?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Person Name  - <b><?= $cus->sp_contact_name?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Email - <b><?= $cus->cus_email?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Person Phone - <b><?= $cus->sp_phone2?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Address - <b><?= $cus->cus_address?> - <?= $cus->cus_pincode?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Provider Address - <b><?= $cus->sp_address?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Product Code - <b><?= $cus->cus_pro_barcode?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Provider Pincode - <b><?= $cus->sp_pincode ?></b></p>
                          </div>
                          <div class="col-4">
                              <p class="card-description">Product Name - <b><?= $cus->pro_name ?></b></p>
                          </div>
                          <div class="col-6">
                            
                          </div>
                          <div class="col-12 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Spare Part Changed</p></td>
                                <td>---------------------------------------------------------------------------------------------</td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-12">
                            
                            <h4 class="card-title">Service / Details</h4>
                          </div>
                          <div class="col-6">
                            <table style="width:100%" class="table table-bordered">
                              <tr>
                                <td><p class="card-description">Time In</p></td>
                                <td></td>
                              </tr>
                              <tr>
                                <td><p class="card-description">Time Out</p></td>
                                <td></td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-6">
                            <table style="width:100%" class="table table-bordered" >
                              <tr>
                                <td><p class="card-description">PH</p></td>
                                <td></td>
                                <td><p class="card-description">Raw Water TDS</p></td>
                                <td></td>
                                
                              </tr>
                              <tr>
                                <td><p class="card-description">ORP</p></td>
                                <td></td>
                                <td><p class="card-description">Pure Water TDS</p></td>
                                <td></td>
                              </tr>
                            </table>
                          </div>
                          
                          <div class="col-6 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Customer Feed Back</p></td>
                                <td><i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i></td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-6 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Technician Sign</p></td>
                                <td>---------------------------------</td>
                              </tr>
                              <tr>
                                <td><p class="card-description">Date</p></td>
                                <td>---------------------------------</td>
                              </tr>
                            </table>
                          </div>
                          
                      </div>                      
                    </div>                      
                  </div>
            </div>
          </div>                            
      <h4 class="text-center">Complaint Details</h4>  
                     
      <div class="col-md-6" style="margin-top:20px">
        Technician  Sign :- __________________________________
      </div>
      <div class="col-md-6" style="margin-top:20px">
        Date :- __________________________________
      </div>                                
</div>
</div>
</div> -->





</body>
</html>

</body>

</html>
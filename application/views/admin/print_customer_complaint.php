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
                          <div class="col-6">
                              <p class="card-description">Product Name - <b><?= $cus->pro_name ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Purchase Date - <b><?= $cus->cus_pro_purchase ?></b></p>
                          </div>
                          <div class="col-6">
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
                              
                              <p class="card-description"><b>AMC -
                            <?php
                              $now = date('Y-m-d H:i:s');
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
                            <?php endif ?></b>
                            </p>

                          
                          </div>
                          <div class="col-12">
                              <p class="card-description">Warrenty:- <b>RO Filter Part - 6 months, RO Electric Part - 1 year, Sanitizer Machine - 6 month </b></p>
                          </div>
                          <div class="col-4 pt-3">
                            <table class="table table-bordered" style="width:100%">
                              <tr>
                                <td>3Df01</td>
                                <td>sediment filter 2.5ft 10in</td>
                                <td>450</td>
                              </tr>
                              <tr>
                                <td>3Df02</td>
                                <td>Activetid crabon filter 2.5in x 10in</td>
                                <td>490</td>
                              </tr>
                              <tr>
                                <td>3Df03</td>
                                <td>Anto-oxidant alkapur</td>
                                <td>1990</td>
                              </tr>
                              <tr>
                                <td>3Df04</td>
                                <td>Himajal concealed membrane 100 gpd</td>
                                <td>2400</td>
                              </tr>
                              <tr>
                                <td>3Df05</td>
                                <td>Himajal concealed membrane 90 gpd</td>
                                <td>2100</td>
                              </tr>
                              <tr>
                                <td>3Df06</td>
                                <td>Himajal Uf 4in membrane</td>
                                <td>499</td>
                              </tr>
                              <tr>
                                <td>  3DH01</td>
                                <td>  membrane Housing 100 gpd</td>
                                <td>  349</td>
                              </tr>
                              <tr>
                                <td>3DE01</td>
                                <td>Himajal booster pump 100 gpd</td>
                                <td>2100</td>
                              </tr>
                              <tr>
                                <td>3DE02</td>
                                <td>Solenoid valve 24v Dc 1/4</td>
                                <td>449</td>
                              </tr>
                              <tr>
                                <td>  3DE03</td>
                                <td>SMPS power supply 2.5amp 24volt</td>
                                <td>950</td>
                              </tr>
                              <tr>
                                <td>  3DF07</td>
                                <td>  Anti-scalant filter</td>
                                <td>  349</td>
                              </tr>
                              <tr>
                                <td>3DH03</td>
                                <td>  UV Barrl Aluminium 2inx8in</td>
                                <td>  999</td>
                              </tr>
                              <tr>
                                <td>3DE04</td>
                                <td>Float valve with switch</td>
                                <td>  249</td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-4 pt-3">
                            <table class="table table-bordered" style="width:100%">
                              <tr>
                                <td>  3DE09</td>
                                <td>  Led</td>
                                <td>  649</td>
                              </tr>
                              <tr>
                                <td>  3DH02</td>
                                <td>filter Housing 2.5in x 10in</td>
                                <td>  449</td>
                              </tr>
                              <tr>
                                <td>  3DE011</td>
                                <td>UV Balast 11w Dc</td>
                                <td>  349</td>
                              </tr>
                              <tr>
                                <td>3DN01</td>
                                <td>Flow Restrictor 450</td>
                                <td>  249</td>
                              </tr>
                              <tr>
                                <td>3DE12</td>
                                <td>UV lamp 11 w( 8in)</td>
                                <td>  349</td>
                              </tr>
                              <tr>
                                <td>3DE07</td>
                                <td>Harness Wire</td>
                                <td>  349</td>
                              </tr>
                              <tr>
                                <td>3DN09</td>
                                <td>  Fimail Tap</td>
                                <td>199</td>
                              </tr>
                              <tr>
                                <td>  3Df30</td>
                                <td>pp spun Filter 2.5in x 10in</td>
                                <td>450</td>
                              </tr>
                              <tr>
                                <td>HJ120</td>
                                <td>Extra care 10in(2.5x10in)</td>
                                <td>  999</td>
                              </tr>
                              <tr>
                                <td>  HJ121</td>
                                <td>  Extra care 20in(2.5inx20in)</td>
                                <td>  1599</td>
                              </tr>
                              <tr>
                                <td>HJ122</td>
                                <td> Extra care 20in(4inx20in)Jumbo</td>
                                <td>2999</td>
                              </tr>
                              <tr>
                                <td>3DE05</td>
                                <td>  Low pressure Switch(0.3kg)</td>
                                <td>  249</td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-4 pt-3">
                            <table class="table table-bordered" style="width: 100%">
                              <tr>
                                <td>3DCE08</td>
                                <td>UDF</td>
                                <td>650</td>
                                
                              </tr>
                              <tr> 

                                <td>3DF08</td>
                                <td>CTO</td>
                                <td>650/-</td>
                              </tr>
                              <tr>
                                <td>3DF30</td>
                                <td>SPUN 8 inch</td>
                                <td>450/-</td>
                              </tr>
                              <tr>
                                <td>2DE17</td>
                                <td>SENSOR</td>
                                <td>1500/-</td>
                              </tr>
                              <tr>
                                <td>3DE55</td>
                                <td>SANITIZER SENSOR ADAPTOR</td>
                                <td>890/-</td>
                              </tr> 
                              <tr>
                                <td>3DN19</td>
                                <td>NOZZLE</td> 
                                <td>250/-</td> 
                              </tr>
                            </table>
                          </div>
                          <div class="col-12">
                            <h4 class="card-title">Service / Details</h4>
                          </div>
                          <div class="col-12 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td width="20%"><p class="card-description">Spare Part Changed</p></td>
                                <td>-----------------------------------------------------------------------------</td>
                              </tr>
                            </table>
                          </div>
                          
                          <div class="col-6">
                            <table style="width:100%" class="table table-bordered">
                              <tr>
                                <td><p class="card-description">Time In</p></td>
                                <td><span style="color: #eeeeee;"></span></td>
                                
                              </tr>
                              <tr>
                                <td><p class="card-description">Time Out</p></td>
                                <td><span style="color: #eeeeee;"></span></td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-6">
                            <table style="width:100%" class="table table-bordered" >
                              <tr>
                                <td><p class="card-description">PH</p></td>
                                <td><span style="color: #eeeeee;">Be.</span></td>
                                <td><span style="color: #eeeeee;">Af.</span></td>
                                <td><p class="card-description">Raw Water TDS</p></td>
                                <td><span style="color: #eeeeee;">Be.</span></td>
                                <td><span style="color: #eeeeee;">Af.</span></td>
                                
                              </tr>
                              <tr>
                                <td><p class="card-description">ORP</p></td>
                                <td><span style="color: #eeeeee;">Be.</span></td>
                                <td><span style="color: #eeeeee;">Af.</span></td>
                                <td><p class="card-description">Pure Water TDS</p></td>
                                <td><span style="color: #eeeeee;">Be.</span></td>
                                <td><span style="color: #eeeeee;">Af.</span></td>
                              </tr>
                            </table>
                          </div>
                          
                          <div class="col-12 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td width=20%><p class="card-description">Customer Care Feedback</p></td>
                                <td>-----------------------------------------------------------------------------</td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-12 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td width=20%><p class="card-description">Customer Feed Back</p></td>
                                <td>-----------------------------------------------------------------------------</td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-12 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td width=20%><p class="card-description">Service Feedback</p></td>
                                <td>-----------------------------------------------------------------------------</td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-12 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td width=20%><p class="card-description">Service Price Charged</p></td>
                                <td>Rs. 400/- </td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-7 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Mode of Payment</p></td>
                                <td><i class="mdi mdi-checkbox-blank-outline icon-sm"></i> Cash <i class="mdi mdi-checkbox-blank-outline icon-sm"></i>  Cheque  <i class="mdi mdi-checkbox-blank-outline icon-sm"></i> Other ___________</td>
                              </tr>
                            </table>
                          </div>
                          
                          <div class="col-5 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Customer Rating</p></td>
                                <td><i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i> <i class="mdi mdi-star icon-sm"></i></td>
                              </tr>
                            </table>
                          </div>
                          <div class="col-6 pt-3">
                            <table style="width:100%">
                              <tr>
                                <td><p class="card-description">Customer Sign</p></td>
                                <td>---------------------------------</td>
                              </tr>
                              <tr>
                                <td><p class="card-description">Receipt Number</p></td>
                                <td><?= $cus->cus_gri_crm_feedback ?></td>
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
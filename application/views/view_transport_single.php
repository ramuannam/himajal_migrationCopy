<!DOCTYPE html>
<html lang="zxx">
   <head>
      <!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="keyword" content="">
      <meta name="author"  content=""/>
      <!-- Page Title -->
      <title>Himajal</title>
      <!-- Main CSS -->			
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/bootstrap/css/bootstrap.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/font-awesome/css/font-awesome.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/flag-icon/flag-icon.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/simple-line-icons/css/simple-line-icons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/ionicons/css/ionicons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/toastr/toastr.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.css">
      
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/app.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/style.min.css"/>
      <!-- Favicon -->	
      <link rel="icon" href="<?= base_url('')?>assets/images/favicon.ico" type="image/x-icon">
      <script type="text/javascript">    
function changetextbox() {  
if (document.getElementById("bill_to").value === "1")  
{      
  document.getElementById("dist").disabled = '';
  document.getElementById("service").disabled = 'true';
  document.getElementById("consignee").disabled = 'true';
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true'; 
  document.getElementById("state").disabled = 'true';  
} else if (document.getElementById("bill_to").value === "2") {  
  document.getElementById("dist").disabled = 'true';
  document.getElementById("service").disabled = '';
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; 
} else if (document.getElementById("bill_to").value === "3") {  
  document.getElementById("dist").disabled = 'true';
  document.getElementById("service").disabled = 'true';
  document.getElementById("consignee").disabled = ''; 
  document.getElementById("mobile").disabled = '';
  document.getElementById("address").disabled = '';
  document.getElementById("pincode").disabled = '';
  document.getElementById("state").disabled = ''; 
} else {
  document.getElementById("dist").disabled = 'true';
  document.getElementById("service").disabled = 'true';
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; 
}  
} 
</script>
   <script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank');
       popupWin.document.open();
       popupWin.document.write('<html><head><style>.table td {padding:0} .col-form-label { font-size: 13px !important} </style><link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css"/>      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/font-awesome/css/font-awesome.min.css"/>  <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/flag-icon/flag-icon.min.css"/>       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/simple-line-icons/css/simple-line-icons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/ionicons/css/ionicons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/toastr/toastr.min.css"> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/apex-chart/apexcharts.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/app.min.css"/> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/style.min.css"/><style> body, p {color: #000; !important } .table td, .table th { padding: 0.25rem; }</style> </head><body onload="window.print()">' + divToPrint.innerHTML + '</html>');         popupWin.document.close(); }
   </script>
   </head>
   <body>
      <!--================================-->
      <!-- Page Container Start -->
      <!--================================-->
      <div class="page-container">
         <!--================================-->
         <!-- Page Sidebar Start -->
         <!--================================-->
         <?php include('includes/sidebar-dispatch.php') ?>
         <!--/ Page Sidebar End -->
         <!--================================-->
         <!-- Page Content Start -->
         <!--================================-->
         <div class="page-content">
            <!--================================-->
            <!-- Page Header Start -->
            <!--================================-->
            <?php include('includes/header-dispatch.php') ?>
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Order</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Order</span>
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
                                 View Order
                              </h4>
                              <div class="">
                                <input type="button" class="btn btn-primary btn-xs" value="PRINT" onclick="PrintDiv();" />
                              </div>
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
                              <?php if ( $error = $this->session->flashdata('error')): ?>
                                 <div class="alert alert-danger text-center">
                                   <?= $error ?>
                                 </div>
                              <?php endif; ?>
                           <?php echo form_open_multipart('common/complete_transport/'.$transport->trans_id) ?> 
                           <div class="card-body" id="divToPrint">
                                 <div class="p-3">
                                   <?php if ($transport->t_picklist == '0' && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (Picklist)</h4>
                                   <?php elseif ($transport->t_picklist == '1' && $transport->t_active_picklist == '0'  && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (Active List) </h4> <a href="<?= base_url('dispatch/complete_packaging_without_scan/'.$transport->trans_id) ?>" class="btn-sm btn btn-warning"> Complete packeging without scan </a> 
                                   <?php elseif ($transport->t_picklist == '1' && $transport->t_active_picklist == '1' && $transport->t_dc_print == '0'  && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (DC Print)</h4>
                                   <?php elseif ($transport->t_picklist == '1' && $transport->t_active_picklist == '1' && $transport->t_dc_print == '1' && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (Dispatched)</h4>
                                   <?php elseif ($transport->t_cancel == '1'): ?>
                                      <h4 class="card-title">CANCELLED QUOTE</h4>
                                   <?php else: ?>
                                      <h4 class="card-title">QUOTATION</h4>
                                   <?php endif ?>
                                   <div class="row border-bottom border-left border-right vertical-align-center ">
                                     <div class="col-6 border">
                                            <?php 
                                                date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                                                $year = date('y');
                                                $month = date('m');
                                                if ($month == '01' || $month == '02' || $month == '03') {
                                                  $quater = '4';
                                                } elseif ($month == '04' || $month == '05' || $month == '06') {
                                                  $quater = '1';
                                                } elseif ($month == '07' || $month == '08' || $month == '09') {
                                                  $quater = '2';
                                                } elseif ($month == '10' || $month == '11' || $month == '12') {
                                                  $quater = '3';
                                                }
                                            ?>
                                            Customer Details<br>
                                            <?php if ($transport->t_consignee == '0' && $transport->t_dis =="0" ){ ?> <!-- Service Provider -->
                                              <b><?= $transport->sp_company?></b><br>
                                              Address - <?= $transport->sp_address ?><br>
                                              Pincode - <?=  $transport->sp_pincode ?><br>
                                              Mobile - <?= $transport->sp_phone ?><br>
                                              GST - <?= $transport->sp_gst ?>
                                                
                                            <?php } elseif ($transport->t_consignee == '0' && $transport->t_sp =="0") { ?>  <!-- Distributor -->
                                              <b><?= $transport->deal_company?></b><br>
                                              Address - <?= $transport->deal_address?><br>
                                              Mobile - <?= $transport->deal_phone?><br>
                                              Pincode - <?=  $transport->deal_pincode?><br>
                                              GST - <?= $transport->deal_gst ?>

                                            <?php } else { ?> <!-- Service Provider -->
                                              <b><?= $transport->t_consignee?></b><br>
                                              Address - <?= $transport->t_address?><br>
                                              State - <?= $transport->state_name?><br>
                                              Pincode - <?=  $transport->t_pincode?><br>
                                              Mobile - <?= $transport->t_consignee_mobile?><br>
                                            <?php } ?>
                                            Punch Date - <b><?= date('d-m-Y', strtotime($transport->t_datetime)) ?></b><br>
                                            <?php if ($transport->t_actual_dispatch_date != '0000-00-00') { ?>
                                              Dispatch Date - <b><?= date('d-m-Y', strtotime($transport->t_actual_dispatch_date)) ?></b>
                                            <?php }  ?>
                                            <br><br>
                                            <?php if ($transport->t_picklist == '1' && $transport->t_active_picklist == '1' && $transport->t_dc_print == '0'  && $transport->t_cancel != '1'): ?>
                                              Gate Pass - GP<?= $year?><?= $quater ?><?= $transport->trans_id ?>
                                            <?php elseif ($transport->t_picklist == '1' && $transport->t_active_picklist == '1' && $transport->t_dc_print == '1' && $transport->t_cancel != '1'): ?>
                                              Gate Pass - GP<?= $year?><?= $quater ?><?= $transport->trans_id ?>
                                            <?php else: ?>

                                            <?php endif ?>
                                            
                                          
                                     </div>
                                     <div class="col-6 border">
                                       <div class="row border-bottom">
                                         <div style="width: 50%; float: left;" class="px-2">
                                           Quotation Number<br>
                                           <?php 
                                            date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                                            $year = date('y');
                                            $month = date('m');
                                            
                                            if ($month == '01' || $month == '02' || $month == '03') {
                                              $quater = '4';
                                            } elseif ($month == '04' || $month == '05' || $month == '06') {
                                              $quater = '1';
                                            } elseif ($month == '07' || $month == '08' || $month == '09') {
                                              $quater = '2';
                                            } elseif ($month == '10' || $month == '11' || $month == '12') {
                                                $quater = '3';
                                           }
                                           ?>
                                           <b>PI<?= $year?><?= $quater ?><?= $transport->trans_id ?></b>
                                         </div>
                                         <div style="width: 50%; float: left;" class="border-left px-2">
                                           Expected Delivery Date<br>
                                           <b><?= date("d-m-Y", strtotime($transport->t_date)) ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top">
                                         <div style="width: 50%; float: left;" class="px-2">
                                           Delivery Note<br>
                                           <b><?= $transport->t_del_note ?></b>
                                         </div>
                                         <div style="width: 50%; float: left;" class="border-left px-2">
                                           Term of Payment<br>
                                           <b><?= $transport->t_payment_term ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top border-bottom">
                                         <div style="width: 50%; float: left;" class="px-2">
                                           Number of Cartons<br>
                                           <b><?php if ($transport->t_pack_end == '1'): ?>
                                             <b><?= $transport->t_cartons ?></b>
                                           <?php else: ?>
                                            NA
                                           <?php endif ?></b>
                                         </div>
                                         <div style="width: 50%; float: left;" class="border-left px-2">
                                           Remarks<br>
                                           <b><?= $transport->t_remark ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top  border-left">
                                         <div style="width: 50%; float: left;" class="px-2">
                                           Transporter<br>
                                           <b><?php if ($transport->t_transporter): ?>
                                             <b><?= $transport->trpo_name ?></b>
                                           <?php else: ?>
                                            NA
                                           <?php endif ?></b>
                                         </div>
                                         <div style="width: 50%; float: left;" class="border-left px-2">
                                           Transport Charges<br>
                                           <b>Rs. <?= $transport->t_trans_charge ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top  border-left">
                                         <div style="width: 50%; float: left;" class="px-2">
                                           Delivery Agent<br>
                                           <b><?php if ($transport->t_delivery_agent): ?>
                                             <b><?= $transport->tda_name ?></b>
                                           <?php else: ?>
                                            NA
                                           <?php endif ?></b>
                                         </div>
                                         <div style="width: 50%; float: left;" class="border-left px-2">
                                           Delivery Charges<br>
                                           <b>Rs. <?= $transport->t_delivery_charge ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top  border-left">
                                         <div style="width: 50%; float: left;" class="px-2">
                                           Source<br>
                                           <b><?= $transport->emp_name ?></b>
                                         </div>
                                         <div style="width: 50%; float: left;" class="border-left px-2">
                                           
                                         </div>
                                       </div>
                                     </div>
                                   </div>

                                   
                                   
                                   
                                   <div class="row border-top">
                                     <div class="col-md-12">
                                       <div class="row">
                                         <div class="col-12">
                                           <p><b>Item Details</b></p>
                                         </div>
                                         <div class="col-12 border" style="overflow-x:scroll;">
                                           
                                           <table id="" class="table table-striped" >
                                             <thead>
                                               <tr>
                                                 <th>Item Name</th>
                                                 <th>Item Price</th>
                                                 <th>Quantity</th>
                                                 <!-- <th>Value</th> -->
                                                 <th>Action</th>
                                               </tr>
                                             </thead>
                                             <tbody>
                                              <?php foreach ($trans_pro as $tp): ?>
                                                <tr>
                                                 <td><?= $tp->pro_name ?> <?= $tp->pro_code ?><br>
                                                   <?php $items = $this->adminmodel->get_bill_items_of_transport($transport->trans_id, $tp->pro_id);  ?>
                                                   <?php foreach ($items as $items): ?>
                                                      <b>Item Barcode - <?= $items->bar_barcode  ?> <!-- <a href="<?= base_url('packer/remove_barcode_scan_product/'.$items->bar_id) ?>">X</a> --></b>
                                                      <br>  
                                                   <?php endforeach ?>
                                                 </td>
                                                 <td><?= $tp->tp_price ?></td>
                                                 <td><?= $tp->tp_quan ?></td>
                                                 <td><?=  (int)$tp->tp_price * (int)$tp->tp_quan ?> </td>
                                                </tr>
                                              <?php endforeach ?>
                                              <?php foreach ($trans_spare as $ts): ?>
                                                <tr>
                                                 <td><?= $ts->spare_name ?> <?= $ts->spare_code ?><br>
                                                   <?php $items = $this->adminmodel->get_bill_items_spare_of_transport($transport->trans_id, $ts->spare_id);  ?>
                                                   <?php foreach ($items as $items): ?>
                                                      <b>Item Barcode - <?= $items->bs_barcode  ?> <!-- <a href="<?= base_url('packer/remove_barcode_scan_spare/'.$items->bs_id) ?>">X</a> --></b>
                                                      <br>  
                                                   <?php endforeach ?>
                                                 </td>
                                                 <td><?= $ts->ts_price ?></td>
                                                 <td><?= $ts->ts_quan ?></td>
                                                 <td><?= (int)$ts->ts_price * (int)$ts->ts_quan ?> </td>
                                                </tr>
                                              <?php endforeach ?>
                                               
                                             </tbody>
                                             <tfoot>
                                                 <tr>
                                                     <th colspan="3" style="text-align:right"><label class="col-sm-4 col-form-label">Total:</label></th>
                                                     <th>Rs. <?= $total =  $trans_pro_sum->tp_value +  $trans_spare_sum->ts_value ?></th>
                                                 </tr>
                                             </tfoot> 
                                           </table>                       
                                         </div>
                                     </div>
                                     </div>
                                   </div>  
                                   
                                   

                                    <div class="row border-bottom border-left border-right vertical-align-center ">
                                      <div class="col-6 border-right">
                                        Total 
                                      </div>
                                      <div class="col-6">
                                        <b>Rs. <?= $total ?></b>
                                      </div>
                                      <div class="col-6 border-right">
                                        Bank
                                      </div>
                                      <div class="col-6">
                                        <?php if ($ta): ?>
                                          <?php $gst = 18/100 * (int)$ta->ta_gst_amount  ?> 
                                          <b>Rs. <?= $gst + (int)$ta->ta_gst_amount?></b>
                                        <?php endif ?>
                                      </div>
                                      <div class="col-6 border-right">
                                        Cash
                                      </div>
                                      <div class="col-6">
                                        <?php if ($ta): ?>
                                          <b>Rs. <?= $ta->ta_cash_amount ?></b>
                                        <?php endif ?>
                                        
                                      </div>
                                    </div>
                                    <p>If all the records are correct and upto the mark then click on final submit. <b>Once the final click button is click no edits will be allowed</b></p>
                                     </form>   
                                   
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
      
      <script>  
      $(document).ready(function(){  
            var i=1;  
            $('#add').click(function(){  
                 i++;  
               $('#dynamic_field').append('<tr id="row'+i+'"> <td><select class="form-control" name="product[]" > <option value="">Select Product</option><?php foreach ($product as $pro): ?> <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?><?= $pro->pro_code ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="text" name="price_pro[]" class="form-control" placeholder="Price" style="width:100px"></td> <td><input type="text" name="quantity_pro[]" class="form-control" placeholder="Total" style="width:60px"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
            });  
            $(document).on('click', '.btn_remove', function(){  
                 var button_id = $(this).attr("id");   
                 $('#row'+button_id+'').remove();  
            });  
            $('#submit').click(function(){            
                 $.ajax({  
                      url:"name.php",  
                      method:"POST",  
                      data:$('#add_name').serialize(),  
                      success:function(data)  
                      {  
                           alert(data);  
                           $('#add_name')[0].reset();  
                      }  
                 });  
            });  
      });  
      </script>

      <script>  
      $(document).ready(function(){  
            var i=1;  
             $('#add1').click(function(){  
                 i++;  
               $('#dynamic_field1').append('<tr id="row1'+i+'"> <td><select class="form-control" name="spare[]" > <option value="">Select Spare</option><?php foreach ($spares as $spare): ?> <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?> <?= $spare->spare_code ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="text" name="price_spare[]" class="form-control" placeholder="Total" style="width:100px"></td> <td><input type="text" name="quantity_spare[]" class="form-control" placeholder="Total" style="width:60px"></td> <td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
            });   
            $(document).on('click', '.btn_remove', function(){  
                 var button_id = $(this).attr("id");   
                 $('#row1'+button_id+'').remove();  
            });  
            $('#submit').click(function(){            
                 $.ajax({  
                      url:"name.php",  
                      method:"POST",  
                      data:$('#add_name').serialize(),  
                      success:function(data)  
                      {  
                           alert(data);  
                           $('#add_name')[0].reset();  
                      }  
                 });  
            });  
      });  
      </script>

   </body>
</html>


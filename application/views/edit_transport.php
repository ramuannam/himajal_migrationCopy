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
  $(function(){
    var dtToday = new Date();
    
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
    
    var maxDate = year + '-' + month + '-' + day;

    // or instead:
    // var maxDate = dtToday.toISOString().substr(0, 10);

    $('#txtDate').attr('min', maxDate);
  });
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Edit Order</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Edit Order</span>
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
                                 Edit Order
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
                              <?php if ( $error = $this->session->flashdata('error')): ?>
                                 <div class="alert alert-danger text-center">
                                   <?= $error ?>
                                 </div>
                              <?php endif; ?>
                           <?php echo form_open_multipart('common/update_transport/'.$transport->trans_id) ?> 
                           <div class="card-body" id="divToPrint">
                                 <div class="p-3">
                                 <h4 class="card-title">QUOTATION</h4>
                                   <div class="row border">
                                     <!-- <div class="col-md-6">
                                       <div class="row">
                                         <div class="col-md-4">
                                           <img src="http://himajal.com/img/logo.png" class="img-fluid mt-4 pl-4 pr-2"  />
                                         </div>
                                         <div class="col-md-8 border-left border-right">
                                           <h5><b><?= $admin->ad_text ?></b></h5>
                                           <p class="m-0"><?= $admin->ad_company ?></p>
                                           <p class="m-0 "><?= $admin->ad_address ?></p>
                                           <p class="m-0 ">Contact No. - <?= $admin->ad_phone ?></p>
                                           <p class="m-0 ">GSTIN/UIN - <?= $admin->ad_gst ?></p>
                                           <p class="m-0 ">Email - sales@cilitec.com</p>
                                         </div>
                                       </div>
                                     </div> -->
                                     <div class="col-md-6">
                                       <div class="row">
                                          <div class="col-12 border-right border-bottom">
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
                                              Mobile - <?= $transport->t_consignee_mobile?>
                                            <?php } ?>
                                          </div>
                                          <div class="col-12 border-right">
                                            Buyer (Bill to)<br>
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
                                              Mobile - <?= $transport->t_consignee_mobile?>
                                            <?php } ?>
                                          </div>
                                          <div class="col-md-4">
                                            
                                          </div>
                                          <div class="col-md-8 border-left border-right">
                                            
                                          </div>
                                        </div>
                                     </div>
                                     <div class="col-md-6">
                                       <div class="row">
                                         <div class="col-md-6">
                                           Invoice Number<br>
                                           <b></b>
                                         </div>
                                         <div class="col-md-6 border-left">
                                           Expected Delivery Dated<br>
                                           <b><?php echo form_input(['name' => 'date' , 'type' => 'date', 'id' => 'txtDate' , 'class' => 'form-control' ,'placeholder' => "" , 'value' => set_value('date', $transport->t_date)  ]) ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top">
                                         <div class="col-md-6">
                                           Delivery Note<br>
                                           <b>NA</b>
                                         </div>
                                         <div class="col-md-6 border-left">
                                           Term of Payment<br>
                                           <?php echo form_input(['name' => 'pay_term' , 'type' => 'text' , 'class' => 'form-control', 'required' => '' ,'placeholder' => "Payment Term" , 'value' => set_value('pay_term', $transport->t_payment_term)  ]) ?>
                                         </div>
                                       </div>
                                       <div class="row border-top border-bottom">
                                         <div class="col-md-6">
                                           Reference Number & Date<br>
                                           <b>NA</b>
                                         </div>
                                         <div class="col-md-6 border-left">
                                           Other References<br>
                                           <b>NA</b>
                                         </div>
                                       </div>
                                       <div class="row border-top border-bottom">
                                         <div class="col-md-6">
                                           Number of Cartons<br>
                                           <b>NA</b>
                                         </div>
                                         <div class="col-md-6 border-left">
                                           Remarks<br>
                                           <b><?= $transport->t_remark ?></b>
                                         </div>
                                       </div>
                                     </div>
                                   </div>

                                   <div class="row border">
                                     
                                     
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
                                                 
                                                 <th>Action</th>
                                               </tr>
                                             </thead>
                                             <tbody>
                                              <?php foreach ($trans_pro as $tp): ?>
                                                <tr>
                                                 <td><?= $tp->pro_name ?></td>
                                                 <td><?= $tp->tp_price ?></td>
                                                 <td><?= $tp->tp_quan ?></td>
                                                 <td><a href="<?= base_url('common/delete_transport_product_item/'.$tp->tp_id) ?>" class="btn btn-sm btn-label-danger me-3"> Delete </a></td>
                                                </tr>
                                              <?php endforeach ?>
                                              <?php foreach ($trans_spare as $ts): ?>
                                                <tr>
                                                 <td><?= $ts->spare_name ?></td>
                                                 <td><?= $ts->ts_price ?></td>
                                                 <td><?= $ts->ts_quan ?></td>
                                                 <td><a href="<?= base_url('common/delete_transport_spare_item/'.$ts->ts_id) ?>" class="btn btn-sm btn-label-danger me-3"> Delete </a></td>
                                                </tr>
                                              <?php endforeach ?>
                                               
                                             </tbody>
                                             <tbody id="dynamic_field">
                                                <tr>
                                                   <td colspan="3">TO ADD MORE PRODUCTS CLICK ON Add + </td>
                                                   
                                                   <td><button type="button" name="add" id="add" class="btn btn-sm btn-primary me-3">Add +</button></td>
                                                </tr>
                                             </tbody>
                                             <tbody id="dynamic_field1">
                                                <tr>
                                                   <td colspan="3">TO ADD MORE SPARES CLICK ON Add + </td>
                                                   <td><button type="button" name="add1" id="add1" class="btn btn-sm btn-primary me-3">Add +</button></td>
                                                </tr>
                                             </tbody>
                                             <tfoot>
                                                 <tr>
                                                     <th colspan="3" style="text-align:right"><label class="col-sm-4 col-form-label">Total:</label></th>
                                                     <th>Rs.<?= $total =  $trans_pro_sum->tp_value +  $trans_spare_sum->ts_value ?></th>
                                                     <th></th>
                                                 </tr>
                                             </tfoot>
                                           </table>                       
                                         </div>
                                     </div>
                                     </div>
                                   </div>  
                                   
                                   

                                   <!-- <div class="row">
                                     <div class="col-12">
                                       <div class="row border-bottom border-left border-right ">
                                         <div class="col-12">
                                           Amount Chargable (In words)<br>
                                           <b><?= $this->numbertowords->convert_number($total); ?></b>
                                         </div>
                                       </div>
                                     </div>
                                   </div> -->
                                   <div class="row border-bottom border-left border-right vertical-align-center ">
                                      <div class="col-6 border-right">
                                        Total Before 
                                      </div>
                                      <div class="col-6">
                                        <?php echo form_hidden('total', $total); ?>
                                        Rs. <?= $total ?>
                                      </div>
                                      <div class="col-6 border-right">
                                        GST(18%) Bill Amount
                                      </div>
                                      <div class="col-6">
                                        <?php echo form_input(['name' => 'gst_bill', 'type' => 'number' , 'class' => 'form-control' ,'placeholder' => "GST Bill Amount", 'value' => set_value('gst_bill', $ta->ta_gst_amount)  ]) ?>
                                      </div>
                                      <div class="col-6 border-right">
                                        Cash
                                      </div>
                                      <div class="col-6">
                                        <?php echo form_input(['name' => 'cash', 'type' => 'number' , 'class' => 'form-control' ,'placeholder' => "Cash" , 'value' => set_value('cash', $ta->ta_cash_amount)  ]) ?>
                                      </div>
                                   </div>

                                   <!-- <div class="row pt-4">
                                     <div class="col-md-12">
                                       <div class="row border ">
                                         <div class="col-md-6 bord">
                                           Company PAN - <b> AAJCC8137G</b><br>
                                           Declaration<br>
                                           We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.<br>
                                           Payment Terms<br>
                                           If not satisfied by the supplied material all disputes should be solved within 15 days.
                                         </div>
                                         <div class="col-6">
                                           Company Bank Details<br>
                                           Bank Name : <b>HDFC Bank</b><br>
                                           Account Number : <b>50200059032741 </b><br>
                                           Branch and IFSC Code : <b>HDFC0000081</b><br>
                                           Branch Address : <b>HIMAYAT NAGAR</b>
                                         </div>
                                       </div>
                                     </div>
                                   </div> -->
                                   <div class="row pt-4">
                                     <div class="col-md-12">
                                       <div class="row ">
                                         <div class="col-md-6 bord">
                                          <button type="submit" class="btn btn-primary mr-2">Submit </button>
                                         </div>
                                       </div>
                                     </div>
                                   </div>
                                   
                                    </form> 
                                    <p class="pt-5">If all the records are correct and upto the mark then click on final submit. <b>Once the final click button is click no edits will be allowed</b></p>
                                    <p class="pt-1">Final Submit Button will only appear when. Total of Cash & GST Match.</b></p>
                                    <?php if ((int)$ta->ta_gst_amount + (int)$ta->ta_cash_amount == (int)$total): ?>
                                      <?php echo form_open_multipart('common/complete_transport/'.$transport->trans_id) ?> 
                                       <div class="row">
                                         <div class="col-md-12">
                                           <div class="form-group">
                                             <label for="exampleInputEmail3">Add Delivery Note</label>
                                             <input name="del_note" type="text" class="form-control" placeholder="Add Delivery Note" required="required">
                                           </div>
                                         </div>
                                       </div>
                                       <button type="submit" class="btn btn-success mr-2">Final Submit</button>
                                     </form> 
                                    <?php else: ?>
                                      
                                    <?php endif ?>
                                        
                                   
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
               $('#dynamic_field').append('<tr id="row'+i+'"> <td><select class="form-control" name="product[]" > <option value="">Select Product</option><?php foreach ($product as $pro): ?> <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="text" name="price_pro[]" class="form-control" placeholder="Price" style="width:100px"></td> <td><input type="text" name="quantity_pro[]" class="form-control" placeholder="Total" style="width:60px"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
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
               $('#dynamic_field1').append('<tr id="row1'+i+'"> <td><select class="form-control" name="spare[]" > <option value="">Select Spare</option><?php foreach ($spares as $spare): ?> <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="text" name="price_spare[]" class="form-control" placeholder="Total" style="width:100px"></td> <td><input type="text" name="quantity_spare[]" class="form-control" placeholder="Total" style="width:60px"></td> <td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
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


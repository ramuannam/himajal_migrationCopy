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
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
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
    var dtNext15Days = new Date(dtToday);
    dtNext15Days.setDate(dtNext15Days.getDate() + 15); // Get the date 15 days from now

    var monthMin = dtToday.getMonth() + 1;
    var dayMin = dtToday.getDate();
    var yearMin = dtToday.getFullYear();
    if(monthMin < 10)
        monthMin = '0' + monthMin.toString();
    if(dayMin < 10)
        dayMin = '0' + dayMin.toString();

    var monthMax = dtNext15Days.getMonth() + 1;
    var dayMax = dtNext15Days.getDate();
    var yearMax = dtNext15Days.getFullYear();
    if(monthMax < 10)
        monthMax = '0' + monthMax.toString();
    if(dayMax < 10)
        dayMax = '0' + dayMax.toString();

    var minDate = yearMin + '-' + monthMin + '-' + dayMin;
    var maxDate = yearMax + '-' + monthMax + '-' + dayMax;

    $('#txtDate').attr('min', minDate); // Set min date to today
    $('#txtDate').attr('max', maxDate); // Set max date to 15 days from now
});
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
<link rel="stylesheet" href="<?= base_url()?>assets/select/docsupport/prism.css">
<link rel="stylesheet" href="<?= base_url()?>assets/select/chosen.css">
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Add Order</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add Order</span>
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
                                 Add Order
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
                           <?php echo form_open_multipart('common/add_transport') ?> 
                           <div class="card-body" id="divToPrint">
                                 <div class="p-3">
                                 <h4 class="card-title"></h4>
                                   <div class="row border">
                                     <div class="col-md-6">
                                       <div class="row align-items-center">
                                         <div class="col-md-4">
                                           <img src="http://himajal.com/img/logo.png" class="img-fluid mt-4 pl-4 pr-2"  />
                                         </div>
                                         <div class="col-md-8  ">
                                           <h5><b><?= $admin->ad_text ?></b></h5>
                                          </div>
                                       </div>
                                     </div>
                                     <div class="col-md-6 border-left">
                                       <div class="row">
                                         <div class="col-md-6">
                                           Invoice Number<br>
                                           <b></b>
                                         </div>
                                         <div class="col-md-6 border-left">
                                           Expected Delivery Date<br>
                                           <b><input type="date" class="form-control" name="date" required="" id="txtDate"></b>
                                         </div>
                                       </div>
                                       <div class="row border-top">
                                         <div class="col-md-6">
                                           Delivery Note<br>
                                           <b>NA</b>
                                         </div>
                                         <div class="col-md-6 border-left">
                                           Term of Payment<br>
                                           <b><?php echo form_input(['name' => 'pay_term' , 'type' => 'text' , 'class' => 'form-control', 'required' => '' ,'placeholder' => "Payment Term" , 'value' => set_value('pay_term')  ]) ?></b>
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
                                           <b>NA</b>
                                         </div>
                                       </div>
                                     </div>
                                   </div>

                                   <div class="row border">
                                     <div class="col-md-6">
                                       <div class="row">
                                         <div class="col-12 border-right ">
                                           Consignee (Ship to)<br>
                                           <select class="form-control" onchange="changetextbox();" name="bill_to" id="bill_to" required="">
                                             <option value="">Bill To</option>
                                             <option value="1">Distributor</option>
                                             <option value="2">Service Provider</option>
                                             <option value="3">Customer</option>
                                           </select>
                                           <select class="chosen-select form-control" name="dist" id="dist" tabindex="2">
                                             <option value="">Select Distributor</option>
                                             <?php foreach ($dealer as $data): ?>
                                               <option value="<?= $data->deal_id?>"><?= $data->deal_company?></option>  
                                             <?php endforeach ?>
                                           </select>
                                           <select class="chosen-select form-control" name="service" id="service"  tabindex="4">
                                             <option value="">Select Service Provider</option>
                                             <?php foreach ($service as $data): ?>
                                               <option value="<?= $data->sp_id?>"><?= $data->sp_company?></option>  
                                             <?php endforeach ?>
                                           </select> 
                                         </div>
                                         
                                       </div>
                                     </div>
                                     <div class="col-md-6">
                                       <div class="row">
                                         <div class="col-12 border-right border-left ">
                                           Consignee (Ship to)<br>
                                           <?php echo form_input(['name' => 'consignee', 'id' => 'consignee' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Consignee Name", 'disabled' => '' , 'value' => set_value('consignee')  ]) ?>
                                           <?php echo form_input(['name' => 'mobile', 'id' => 'mobile' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Consignee Mobile", 'disabled' => '' , 'value' => set_value('mobile') ]) ?>
                                           <?php echo form_input(['name' => 'address', 'id' => 'address' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Consignee Address", 'disabled' => '' , 'value' => set_value('address')  ]) ?>
                                           <select class="form-control" name="state" id="state" disabled="">
                                             <option value="">Select State</option>
                                             <?php foreach ($state as $data): ?>
                                               <option value="<?= $data->state_id ?>"><?= ucfirst($data->state_name) ?></option>  
                                             <?php endforeach ?>
                                           </select> 
                                           <?php echo form_input(['name' => 'pincode', 'id' => 'pincode' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Consignee Pincode", 'disabled' => '' , 'value' => set_value('pincode')  ]) ?>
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
                                                 <th>Edit</th>
                                               </tr>
                                             </thead>
                                             <tbody id="dynamic_field">
                                                <tr>
                                                   <td>
                                                      <!-- <select class="form-control" name="product[]" style="min-width:150px">
                                                         <option value="">Select Product</option>
                                                         <?php foreach ($product as $pro): ?>
                                                           <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?> ---- <b><?= $pro->pro_code ?></b></option>  
                                                         <?php endforeach ?>
                                                       </select>  -->
                                                   </td>
                                                   <td><!-- <input type="text" name="price_pro[]" class="form-control" placeholder="Price" style="width:100px"> --></td>
                                                   <td><!-- <input type="text" name="quantity_pro[]" class="form-control" placeholder="Quantity" style="width:60px"> --></td>
                                                   
                                                   <td><button type="button" name="add" id="add" class="btn btn-sm btn-primary me-3">Add Product +</button></td>
                                                </tr>
                                             </tbody>
                                             <tbody id="dynamic_field1">
                                                <tr>
                                                   <td>
                                                      <!-- <select class="form-control" name="spare[]" style="min-width:150px">
                                                         <option value="">Select Spare</option>
                                                         <?php foreach ($spares as $spare): ?>
                                                           <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?> ---- <?= $spare->spare_code ?></option>  
                                                         <?php endforeach ?>
                                                       </select>  -->
                                                   </td>
                                                   <td><!-- <input type="text" name="price_spare[]" class="form-control" placeholder="Price" style="width:100px"> --></td>
                                                   <td><!-- <input type="text" name="quantity_spare[]" class="form-control" placeholder="Quantity" style="width:60px"> --></td>
                                                   <td><button type="button" name="add1" id="add1" class="btn btn-sm btn-primary me-3">Add Spare +</button></td>
                                                </tr>
                                             </tbody>
                                             <!-- <tfoot>
                                                 <tr>
                                                     <th colspan="3" style="text-align:right"><label class="col-sm-4 col-form-label">Total:</label></th>
                                                     <th>Rs.<input type="text" name="total" class="form-control" placeholder="Total" style="float: :right;"></th>
                                                     <th></th>
                                                 </tr>
                                             </tfoot> -->
                                           </table>                       
                                         </div>
                                     </div>
                                     </div>
                                   </div>  

                                    <p>If all the records are correct and upto the mark then click on final submit. <b>Once the final click button is click no edits will be allowed</b></p>
                                      
                                       <div class="row">
                                         <div class="col-md-12">
                                           <div class="form-group">
                                             <label for="exampleInputEmail3">Add Remark</label>
                                             <input name="remark" type="text" class="form-control" placeholder="Add Remark Name" required="required">
                                           </div>
                                         </div>
                                       </div>
                                       <button type="submit" class="btn btn-success mr-2">Final Submit</button>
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
               $('#dynamic_field').append('<tr id="row'+i+'"> <td><select class="form-control" name="product[]" required=""> <option value="">Select Product</option><?php foreach ($product as $pro): ?> <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?> | <?= $pro->pro_code ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="number" min="1" name="price_pro[]" class="form-control" placeholder="Price" style="width:100px" required=""></td> <td><input type="number" min="1" name="quantity_pro[]" class="form-control" placeholder="Total" style="width:60px" required=""></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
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
               $('#dynamic_field1').append('<tr id="row1'+i+'"> <td><select class="form-control" name="spare[]" required=""> <option value="">Select Spare</option><?php foreach ($spares as $spare): ?> <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?> | <?= $spare->spare_code ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="number" min="1" name="price_spare[]" class="form-control" placeholder="Total" style="width:100px" required=""></td> <td><input type="number" min="1" name="quantity_spare[]" class="form-control" placeholder="Total" style="width:60px" required=""></td> <td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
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
      <script src="<?= base_url()?>assets/select/chosen.jquery.js" type="text/javascript"></script>
      <script src="<?= base_url()?>assets/select/docsupport/prism.js" type="text/javascript" charset="utf-8"></script>
      <script src="<?= base_url()?>assets/select/docsupport/init.js" type="text/javascript" charset="utf-8"></script>
   </body>
</html>


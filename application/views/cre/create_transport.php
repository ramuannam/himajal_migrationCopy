<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
<link rel="stylesheet" href="<?= base_url()?>assets/select/docsupport/prism.css">
<link rel="stylesheet" href="<?= base_url()?>assets/select/chosen.css">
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
<script type="text/javascript">    
function changetextbox() {  
if (document.getElementById("bill_to").value === "1")  
{      
  document.getElementById("dist").disabled = '';
  /*document.getElementById("service").disabled = 'true';*/
  document.getElementById("consignee").disabled = 'true';
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true'; 
  document.getElementById("state").disabled = 'true';  
/*} else if (document.getElementById("bill_to").value === "2") {  
  document.getElementById("dist").disabled = 'true';
  document.getElementById("service").disabled = '';
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; */
} else if (document.getElementById("bill_to").value === "3") {  
  document.getElementById("dist").disabled = 'true';
  /*document.getElementById("service").disabled = 'true';*/
  document.getElementById("consignee").disabled = ''; 
  document.getElementById("mobile").disabled = '';
  document.getElementById("address").disabled = '';
  document.getElementById("pincode").disabled = '';
  document.getElementById("state").disabled = ''; 
} else {
  document.getElementById("dist").disabled = 'true';
  /*document.getElementById("service").disabled = 'true';*/
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; 
}  
} 
</script>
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
                        <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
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
                           <?php echo form_open_multipart('cre/add_transport_data') ?> 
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
                                             <option value="1">Lead</option>
                                             <!-- <option value="3">Customer</option> -->
                                           </select>
                                           <select class="form-control" name="lead" id="dist" tabindex="2" required="">
                                             
                                             <?php if ($single_lead): ?>
                                               <option value="<?= $single_lead->lead_id?>"><?= $single_lead->lead_id ?> | <?= $single_lead->own_name ?> | <?= $single_lead->own_phone ?> </option> 
                                             <?php else: ?>
                                               <option value="">Select Lead</option>
                                               <?php foreach ($lead as $lead): ?>
                                               <option value="<?= $lead->lead_id?>"><?= $lead->lead_id ?> | <?= $lead->own_name ?> | <?= $lead->own_phone ?> </option>  
                                                <?php endforeach ?>
                                             <?php endif ?>
                                             
                                           </select>
                                           
                                         </div>
                                         
                                      </div> 
                                      
                                       
                                     </div>
                                     <div class="col-md-6">
                                      
                                      <div class="row">
                                         <div class="col-12 border-right ">
                                          <?php if ($single_lead): ?>
                                            <a href="<?= base_url('cre/edit_lead/'.$single_lead->lead_id) ?>" class="btn btn-sm btn-primary">Edit</a>
                                          <?php endif ?>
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
                                                                                                      
                                                   <td colspan="4"><button type="button" name="add" id="add" class="btn btn-sm btn-primary me-3">Add Product +</button></td>
                                                </tr>
                                             </tbody>
                                             <tbody id="dynamic_field1">
                                                <tr>
                                                   
                                                   <td colspan="4"><button type="button" name="add1" id="add1" class="btn btn-sm btn-primary me-3">Add Spare +</button></td>
                                                </tr>
                                             </tbody>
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
                                       <button type="submit" class="btn btn-success mr-2">Submit</button>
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
               $('#dynamic_field').append('<tr id="row'+i+'"> <td><select class="form-control" name="product[]" required =""> <option value="">Select Product</option><?php foreach ($product as $pro): ?> <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?> | <?= $pro->pro_code ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="number" min="1" name="price_pro[]" class="form-control" placeholder="Price" required ="" style="width:100px"></td> <td><input required ="" type="number" name="quantity_pro[]" class="form-control" placeholder="Total" style="width:60px" min="1"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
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
               $('#dynamic_field1').append('<tr id="row1'+i+'"> <td><select class="form-control" name="spare[]" required =""> <option value="">Select Spare</option><?php foreach ($spares as $spare): ?> <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?> | <?= $spare->spare_code ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="number" min="1" name="price_spare[]" class="form-control" required ="" placeholder="Total" style="width:100px"></td> <td><input type="number" min="1" name="quantity_spare[]" class="form-control" required ="" placeholder="Total" style="width:60px"></td> <td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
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
  <script>
  $(document).ready(function(){
      $('#userDropdown').change(function(){
          var user_id = $(this).val();

          if(user_id != '') {
              $.ajax({
                  url: '<?= base_url("cre/get_lead_details") ?>',
                  type: 'POST',
                  data: {lead_id: lead_id},
                  dataType: 'json',
                  success: function(response){
                      $('#email').val(response.email);
                      $('#phone').val(response.phone);
                  }
              });
          } else {
              $('#email').val('');
              $('#phone').val('');
          }
      });
  });
  </script>
   </body>
</html>


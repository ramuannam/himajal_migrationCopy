
<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank');
       popupWin.document.open();
       popupWin.document.write('<html><head><style>.table td {padding:0} .col-form-label { font-size: 13px !important} </style><link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css"/>      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/font-awesome/css/font-awesome.min.css"/>  <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/flag-icon/flag-icon.min.css"/>       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/simple-line-icons/css/simple-line-icons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/ionicons/css/ionicons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/toastr/toastr.min.css"> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/apex-chart/apexcharts.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/app.min.css"/> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/style.min.css"/><style> body, p {color: #000; !important } .table td, .table th { padding: 0.25rem; }</style> </head><body onload="window.print()">' + divToPrint.innerHTML + '</html>');         popupWin.document.close(); }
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Order</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('sales/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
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
                                <input type="button" class="btn btn-primary btn-xs" value="PRINT" onclick="printDiv('contentToPrint')" />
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
                           <div class="card-body" class="printable-content" id="contentToPrint">
                                 <div class="p-3">
                                 <h4 class="card-title">Quotation</h4>
                                 <p><b><?php if ($transport->t_consignee == '0' && $transport->t_dis =="0" ){ ?> <!-- Service Provider -->
                                      For Service Provider                                                
                                    <?php } elseif ($transport->t_consignee == '0' && $transport->t_sp =="0") { ?>  <!-- Distributor -->
                                      For Distributor
                                    <?php } else { ?> <!-- Service Provider -->
                                      For Customer
                                    <?php } ?></b></p>
                                   <div class="row border-bottom border-left border-right vertical-align-center ">
                                      <div class="col-6 border">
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
                                            <p>Date - <b><?= date('d-m-Y', strtotime($transport->t_datetime)) ?></b></p>
                                      </div>
                                      <div class="col-6">
                                        <div class="row border-top">
                                         <div style="width: 50%; float: left;" class="px-2">
                                           Quotation Number<br>
                                           <b></b>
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
                                           <b><?= $transport->t_cartons ?></b>
                                         </div>
                                         <div style="width: 50%; float: left;" class="border-left px-2">
                                           Remarks<br>
                                           <b><?= $transport->t_remark ?></b>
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

                                   
                                   
                                   
                                   <div class="row border-top vertical-align-center">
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
                                                 <td><?= $tp->pro_name ?><?= $tp->pro_code ?></td>
                                                 <td><?= $tp->tp_price ?></td>
                                                 <td><?= $tp->tp_quan ?></td>
                                                 <td><?=  $tp->tp_price * $tp->tp_quan ?> </td>
                                                </tr>
                                              <?php endforeach ?>
                                              <?php foreach ($trans_spare as $ts): ?>
                                                <tr>
                                                 <td><?= $ts->spare_name ?> <?= $ts->spare_code ?>    </td>
                                                 <td><?= $ts->ts_price ?></td>
                                                 <td><?= $ts->ts_quan ?></td>
                                                 <td><?=  $ts->ts_price * $ts->ts_quan ?> </td>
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
                                          <b>Rs. <?= (int)$ta->ta_cash_amount ?></b>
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
               $('#dynamic_field').append('<tr id="row'+i+'"> <td><select class="form-control" name="product[]" > <option value="">Select Product</option><?php foreach ($product as $pro): ?> <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?> <?= $pro->pro_code ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="text" name="price_pro[]" class="form-control" placeholder="Price" style="width:100px"></td> <td><input type="text" name="quantity_pro[]" class="form-control" placeholder="Total" style="width:60px"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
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
      <script>
    function printDiv(divId) {
        // Create a new window or iframe
        var printWindow = window.open('', '_blank');
        
        // Get the content of the div
        var contentToPrint = document.getElementById(divId).outerHTML;

        // Get the stylesheets and add them to the new window or iframe
        var stylesheets = document.styleSheets;
        for (var i = 0; i < stylesheets.length; i++) {
            var stylesheet = stylesheets[i].href;
            if (stylesheet) {
                printWindow.document.write('<style>.table td {padding:0} .col-form-label { font-size: 13px !important} </style><link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css"/>      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/font-awesome/css/font-awesome.min.css"/>  <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/flag-icon/flag-icon.min.css"/>       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/simple-line-icons/css/simple-line-icons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/ionicons/css/ionicons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/toastr/toastr.min.css"> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/apex-chart/apexcharts.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/app.min.css"/> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/style.min.css"/>');
            }
        }

        // Write the content to the new window or iframe
        printWindow.document.write(contentToPrint);

        // Close the document after writing content
        printWindow.document.close();

        // Wait for the content to be loaded before printing
        printWindow.onload = function() {
            printWindow.print();
            printWindow.onafterprint = function() {
                printWindow.close();
            };
        };
    }
</script>

   </body>
</html>


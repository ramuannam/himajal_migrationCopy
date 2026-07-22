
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View DC</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('admin/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View DC</span>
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
                           <?php echo form_open_multipart('common/complete_transport/'.$transport->trans_id) ?> 
                           <div class="card-body" id="divToPrint">
                                 <div class="p-3 border">
                                 <h4 class="card-title text-center"><b>OUT WARD GATE PASS</b></h4>
                                   <div class="row ">
                                     <div class="col-md-6">
                                       <div class="row">
                                         <div class="col-md-6 ">
                                           <p>Date </p>
                                         </div>
                                         <div class="col-md-6 ">
                                           <p><?= date("d-m-Y", strtotime($transport->t_date)) ?></p>
                                         </div>
                                       </div>
                                     </div>
                                     <div class="col-md-6">
                                       <div class="row ">
                                          <div class="col-6">
                                            <p>Gate Pass Number</p>
                                          </div>
                                          <div class="col-6">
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
                                                } elseif ($month == '10' || $month == '12' || $month == '12') {
                                                  $quater = '3';
                                                }
                                            ?>
                                                                                   
                                            <td>GP<?= $year?><?= $quater ?><?= $transport->trans_id ?></td>
                                          </div>
                                           
                                       </div>
                                     </div>
                                   </div>

                                   <div class="row ">
                                     <div class="col-md-12">
                                       <div class="row">
                                          <div class="col-3 ">
                                            Party Name
                                          </div>
                                          <div class="col-6">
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
                                        </div>
                                        <div class="row">
                                          <div class="col-3 ">
                                            DC Number
                                          </div>
                                          <div class="col-6">
                                            <b><?= $transport->trans_id?></b>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-3 ">
                                            Boxes
                                          </div>
                                          <div class="col-6">
                                            <b><?= $transport->t_cartons?></b>
                                          </div>
                                        </div>
                                     </div>
                                   </div>
                                   <div class="row pt-5">
                                     <div class="col-md-12">
                                       <div class="row">
                                          <div class="col-6 ">
                                            Gate In-charge
                                          </div>
                                          <div class="col-6 ">
                                            Dispatch In-charge
                                          </div>
                                        </div>
                                          
                                     </div>
                                   </div>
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


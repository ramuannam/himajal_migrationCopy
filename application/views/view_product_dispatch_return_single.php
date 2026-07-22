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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Manage Order Return</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="#">Tables</a>
                        <span class="breadcrumb-item active">Order Return</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->

                  <div class="row row-xs clearfix">
                     <div class="col-lg-12 col-xl-12 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Audience Metrics
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#audienceMetrics" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" style="overflow-x:scroll;">
                              <?php echo form_open_multipart('dispatch/view_product_return_single') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Trans Id</label>
                        <input name="trans_id" type="text" class="form-control" placeholder="Name" required="">
                      </div>
                    </div>
                  </div>
                    
                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form>
                           </div>
                           
                        </div>
                     </div>
                  </div>


                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">

                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Order Return
                              </h4>
                           </div>
                           <div class="card-body collapse show" style="overflow-x:scroll;">
                              <table class="table table-responsive-sm">
                                 <thead>
                                    <tr>
                                      <th>ID</th>
                                      <!-- <th>LR Number</th> -->
                                      <th>Action</th>
                                      <th>Source</th>
                                      <th>Delivery Date</th>
                                      <th>From</th>
                                      <th>To</th>
                                      <th>Consignor</th>
                                      <th>Consignee</th>
                                      <th>Mobile</th>
                                      <th>Address</th>
                                      <th>State</th>
                                      <th>Pincode</th>
                                      <th>Transport Charge</th>
                                      <th>Himali Charge</th>
                                      <th>Labour Charge</th>
                                      <th>Transport Number</th>
                                      <th>Transporter Name</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                        <?php  $i = 1; ?>
                        <?php foreach ($transport as $data ) { ?>
                        <tr>
                         
                          <td>
                             <?= $data->trans_id ?>
                             
                          </td>
                          <td><?php if ($data->t_return == '1'): ?>
                              <a href="" class="btn btn-xs btn-danger">Returned</a>
                            <?php else: ?>
                              <a href="<?= base_url('dispatch/return_dispatch/'.$data->trans_id) ?>" class="btn btn-xs btn-info" data-toggle="modal" data-target="#exampleModal<?= $data->trans_id ?>">Return</a>
                            <?php endif ?>
                            
                          </td>
                          <td><?= $data->ds_name ?></td>
                          <td><?= $data->t_date ?></td>
                          <td><?= $data->t_from ?></td>
                          <td><?= $data->t_to ?></td>
                          <td><?= $data->t_consignor ?></td>
                          <?php if ($data->t_consignee == '0' && $data->t_dis =="0" ){ ?>  <!-- Service Provider -->
                            <td><b>SP - </b><?= $data->sp_company ?></td>
                            <td><?= $data->sp_phone ?></td>
                            <td><?= $data->sp_address ?></td>
                            <td></td>
                            <td><?= $data->sp_pincode ?></td>
                          <?php } elseif ($data->t_consignee == '0' && $data->t_sp =="0") { ?>  <!-- Distributor -->
                            <td><b>DIS - </b><?= $data->deal_company ?></td>
                            <td><?= $data->deal_phone ?></td>
                            <td><?= $data->deal_address ?></td>
                            <td></td>
                            <td><?= $data->deal_pincode ?></td>
                          <?php } else { ?> <!-- Service Provider -->
                            <td><?= $data->t_consignee ?></td>
                            <td><?= $data->t_consignee_mobile ?></td>
                            <td><?= $data->t_address ?></td>
                            <td><?= $data->state_name ?></td>
                            <td><?= $data->t_pincode ?></td>  
                          <?php } ?>
                          
                          <td><?= $data->t_trans_charge ?></td>
                          <td><?= $data->t_himali_charge ?></td>
                          <td><?= $data->t_labour ?></td>
                          <td><?= $data->t_truckno ?></td>
                          <td><?= $data->t_drivername ?></td>
                          
                        </tr>
                        <div class="modal fade" id="exampleModal<?= $data->trans_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Return items</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body">
                                
                                <?php 
                                  $bill_items = $this->adminmodel->view_single_bill_items($data->trans_id);
                                  $bill_items_spare = $this->adminmodel->view_single_bill_items_spare($data->trans_id);
                                  
                                ?>
                                    <p class="card-description">
                                    </p>
                                    <div class="row">
                                      <div class="col-md-12">
                                        
                                        <?php foreach ($bill_items as $data1): ?>
                                          <?php echo form_open_multipart('dispatch/return_dispatch_product/'.$data->trans_id.'/'.$data1->bar_id) ?>
                                          <div class="form-group row">
                                            <div class="col-sm-3"> 
                                            <?php echo form_input(['name' => 'inward' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Inward ID" , 'value' => set_value('inward')  ]) ?> 
                                            </div>
                                            <div class="col-sm-3"> 
                                                <select name="use" class="form-control" required="">
                                                   <option value="">Select Status</option>
                                                   <option value="NEW">NEW</option>
                                                   <option value="USED">USED</option>
                                                </select>
                                            </div>
                                            <label class="col-sm-4 col-form-label"><?= $data1->pro_name ?> - ( <?= $data1->bar_barcode ?> )</label>
                                            <label class="col-sm-2 col-form-label">
                                                <button class="btn btn-custom-primary">X</button>
                                             </label>
                                          </div>
                                          </form>
                                        <?php endforeach ?>

                                        <?php foreach ($bill_items_spare as $data2): ?>
                                          <?php echo form_open_multipart('dispatch/return_dispatch_spare/'.$data->trans_id.'/'.$data2->bs_id) ?>
                                          <div class="form-group row">
                                            <div class="col-sm-3"> 
                                            <?php echo form_input(['name' => 'inward' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Inward ID" , 'value' => set_value('inward')  ]) ?> 
                                            </div>
                                            <div class="col-sm-3"> 
                                                <select name="use" class="form-control" required="">
                                                   <option value="">Select Status</option>
                                                   <option value="NEW">NEW</option>
                                                   <option value="USED">USED</option>
                                                </select>
                                            </div>
                                            <label class="col-sm-4 col-form-label"><?= $data2->spare_name ?> - ( <?= $data2->bs_barcode ?> )</label>
                                            <label class="col-sm-2 col-form-label">
                                             <button class="btn btn-custom-primary">X</button>
                                            </label>
                                          </div>
                                          </form>
                                        <?php endforeach ?>
                                      </div>
                                    </div>
                                    
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php } ?>
                      </tbody>
                              </table>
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
      
      
     

      <script type="text/javascript">

          var load_flag = 0;
          loadMore(load_flag);
          function loadMore(start) {
              jQuery.ajax({
                  url:"<?php echo base_url(); ?>dispatch/view_product_return",
                  data:'start='+start,
                  type:'post',
                  success : function (result) {
                      jQuery('#block').append(result);
                       load_flag+=40;
                  }
              });   
          }

          

          jQuery(document).ready(function(){

              jQuery(window).scroll(function(){
                  if(jQuery(window).scrollTop() >= jQuery(document).height() - jQuery(window).height())
                  {
                      loadMore(load_flag);

                  }
              });
          });
      </script>

   </body>
</html>
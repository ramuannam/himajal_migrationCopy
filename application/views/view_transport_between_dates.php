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
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/app.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/style.min.css"/>
      <!-- Favicon -->  
      <link rel="icon" href="<?= base_url('')?>assets/images/favicon.ico" type="image/x-icon">
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Orders</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('packer/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Orders</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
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
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Select Dates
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
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                              
                                <?php echo form_open_multipart('dispatch/view_transport_between_dates_data') ?> 

                                <p class="card-description">
                                  
                                </p>

                                <div class="row">
                                  <div class="col-md-4">
                                    <div class="form-group row">
                                      <label class="col-sm-3 col-form-label">Start Date</label>
                                      <div class="col-sm-9">
                                        <?php echo form_input(['name' => 'sdate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "sdate" , 'value' => set_value('sdate')  ]) ?>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group row">
                                      <label class="col-sm-3 col-form-label">End Date</label>
                                      <div class="col-sm-9">
                                        <?php echo form_input(['name' => 'edate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "edate" , 'value' => set_value('edate')  ]) ?>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group row">
                                      <div class="col-sm-9">
                                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>                                
                              </form>
                            </div>  
                        </div>
                     </div>
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 My Orders
                              </h4>
                           </div>
                           <div class="card-body collapse show" style="overflow-x:scroll;">
                              <table id="myTable" class="table table-responsive-sm">
                                 <thead>
                                    <tr>
                                      <th>ID</th>
                                      <th>Order Date</th>
                                      <th>Expected Delivery Date</th>
                                      <th>Dispatch Date</th>
                                      <th>Status</th>
                                      <th>Consignee</th>
                                      <th>Mobile</th>
                                      <th>Product (Product Name - Price - Quan.)</th>
                                      <th>Spare (Spare Name - Price - Quan.)</th>
                                      <th>Bank Amount Without GST</th>
                                      <th>Cash Amount</th>
                                      <th>Total</th>
                                      <th>Remark</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php if ($transport): ?>
                                       <?php foreach ($transport as $data): ?>

                                          <?php $trans_pro = $this->adminmodel->view_transport_product($data->trans_id);
                                                $trans_spare = $this->adminmodel->view_transport_spare($data->trans_id);  ?>

                                                <?php if ($trans_pro) { ?>
                                                   <?php foreach ($trans_pro as $tp): ?>
                                                      

                                                         <?php if ($data->t_pack_start == '0'): ?>
                                                            <tr style="color: red;">
                                                         <?php elseif($data->t_pack_start == '1' && $data->t_pack_end == '0' && $data->t_dc_print = '0'): ?>
                                                            <tr style="color:orange;">
                                                         <?php else: ?>
                                                            <tr style="color:green">
                                                         <?php endif ?>
                                                            <td><?= $data->trans_id ?></td>
                                                            
                                                            <td><?= date("d-m-Y", strtotime($data->t_datetime)) ?></td>
                                                            <td><?= date("d-m-Y", strtotime($data->t_date)) ?></td>
                                                            <td><?= date("d-m-Y", strtotime($data->t_actual_dispatch_date)) ?></td>
                                                            <td>
                                                              <?php if ($data->t_picklist == '0' && $data->t_cancel != '1'): ?>
                                                                 Picklist
                                                              <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '0'  && $data->t_cancel != '1'): ?>
                                                                 Active List
                                                              <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '1' && $data->t_dc_print == '0'  && $data->t_cancel != '1'): ?>
                                                                 DC Print
                                                              <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '1' && $data->t_dc_print == '1' && $data->t_cancel != '1'): ?>
                                                                 Dispatched
                                                              <?php elseif ($data->t_cancel == '1'): ?>
                                                                 CANCELLED
                                                              <?php else: ?>
                                                                 Pending
                                                              <?php endif ?>

                                                            </td>
                                                            <?php if ($data->t_consignee == '0' && $data->t_dis =="0" ) : ?>
                                                               <td><b>SP - </b><?= $data->sp_company ?></td>
                                                                 <td><?= $data->sp_phone ?></td>
                                                            <?php elseif($data->t_consignee == '0' && $data->t_sp =="0"): ?>
                                                               <td><b>DIS - </b><?= $data->deal_company ?></td>
                                                                 <td><?= $data->deal_phone ?></td>
                                                             <?php else: ?>
                                                               <td><?= $data->t_consignee ?></td>
                                                                 <td><?= $data->t_consignee_mobile ?></td>
                                                                 
                                                            <?php endif ?>
                                                            <td>                                                               
                                                               <p><?= $tp->pro_name ?> - <?= $tp->tp_price ?> - <?= $tp->tp_quan ?></p>
                                                            </td>
                                                            <td>
                                                               
                                                            </td>
                                                            <td><?= $data->ta_gst_amount ?></td>
                                                            <td><?= $data->ta_cash_amount ?></td>
                                                            <td><?= (int)$data->ta_gst_amount + (int)$data->ta_cash_amount ?></td>
                                                            <td></td>
                                                         </tr>



                                                   <?php endforeach ?> 
                                                <?php } else { ?>
                                                                                                     

                                                <?php } ?> 


                                                <?php if ($trans_spare) { ?>
                                                   <?php foreach ($trans_spare as $ts): ?>
                                                      

                                                         <?php if ($data->t_pack_start == '0'): ?>
                                                            <tr style="color: red;">
                                                         <?php elseif($data->t_pack_start == '1' && $data->t_pack_end == '0' && $data->t_dc_print = '0'): ?>
                                                            <tr style="color:orange;">
                                                         <?php else: ?>
                                                            <tr style="color:green">
                                                         <?php endif ?>
                                                            <td><?= $data->trans_id ?></td>
                                                            
                                                            <td><?= date("d-m-Y", strtotime($data->t_datetime)) ?></td>
                                                            <td><?= date("d-m-Y", strtotime($data->t_date)) ?></td>
                                                            <td><?= date("d-m-Y", strtotime($data->t_actual_dispatch_date)) ?></td>
                                                            <td>
                                                              <?php if ($data->t_picklist == '0' && $data->t_cancel != '1'): ?>
                                                                 Picklist
                                                              <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '0'  && $data->t_cancel != '1'): ?>
                                                                 Active List
                                                              <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '1' && $data->t_dc_print == '0'  && $data->t_cancel != '1'): ?>
                                                                 DC Print
                                                              <?php elseif ($data->t_picklist == '1' && $data->t_active_picklist == '1' && $data->t_dc_print == '1' && $data->t_cancel != '1'): ?>
                                                                 Dispatched
                                                              <?php elseif ($data->t_cancel == '1'): ?>
                                                                 CANCELLED
                                                              <?php else: ?>
                                                                 Pending
                                                              <?php endif ?>

                                                            </td>
                                                            <?php if ($data->t_consignee == '0' && $data->t_dis =="0" ) : ?>
                                                               <td><b>SP - </b><?= $data->sp_company ?></td>
                                                                 <td><?= $data->sp_phone ?></td>
                                                            <?php elseif($data->t_consignee == '0' && $data->t_sp =="0"): ?>
                                                               <td><b>DIS - </b><?= $data->deal_company ?></td>
                                                                 <td><?= $data->deal_phone ?></td>
                                                             <?php else: ?>
                                                               <td><?= $data->t_consignee ?></td>
                                                                 <td><?= $data->t_consignee_mobile ?></td>
                                                            <?php endif ?>
                                                            <td>   
                                                               
                                                            </td>
                                                            <td>
                                                               <p><?= $ts->spare_name ?> - <?= $ts->ts_price ?> - <?= $ts->ts_quan ?></p>
                                                            </td>
                                                            <td><?= $data->ta_gst_amount ?></td>
                                                            <td><?= $data->ta_cash_amount ?></td>
                                                            <td><?= (int)$data->ta_gst_amount + (int)$data->ta_cash_amount ?></td>
                                                            <td></td>
                                                         </tr>



                                                   <?php endforeach ?> 
                                                <?php } else { ?>                                             

                                                <?php } ?> 

                                       <?php endforeach ?>
                                    <?php else: ?>
                                       
                                    <?php endif ?>
                                   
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
      <script src="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
      <!-- End custom js for this page-->
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
    $('#myTable').DataTable( {
      "lengthMenu": [[ 50, 100, -1], [50, 100, "All"]],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]

    } );
} );
  </script>
   </body>
</html>
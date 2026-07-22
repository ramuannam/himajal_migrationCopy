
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Spare Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Spare Details</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Product Details with spares used and quantity
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  <h4 class="card-title">Spare Stock Is Low</h4>
                  
                  <p class="card-description">
                    </p>
                  <hr>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <?= form_hidden('pro_id' , $pro_single->pro_id) ?>
                        <label for="exampleInputName1">Product Code</label>
                        <br>
                        <label for="exampleInputEmail3"><b><?= $pro_single->pro_code ?></b></label>
                        <!-- <?php echo form_input(['name' => 'pro_code' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Code" , 'value' => set_value('pro_code' , $pro_single->pro_code)  ]) ?> -->
                        <p><?php echo form_error('spare_code') ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Name</label>
                        <br>
                        <label for="exampleInputEmail3"><b><?= $pro_single->pro_name ?></b></label>
                       <!--  <?php echo form_input(['name' => 'pro_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Part Name" , 'value' => set_value('pro_name', $pro_single->pro_name)  ]) ?> -->
                      </div>
                    </div>
                  </div>
                 
                  <hr>
                  <div class="row">
                    <div class="table-responsive">
                    <table id="myTable" class="table">
                      <thead>
                      <tr>
                        <th>Spare Name - <?= $pro_single->pro_name ?></th>
                        <th>Quant.</th>
                        <th>Product Peices</th>
                        <th>Stock Required</th>
                        <th>Good Stock Present</th>
                      </tr>
                      </thead>
                      <tbody>
                      <?php foreach ($pro_spares as $spare) { ?>
                      <tr>
                        <td><label class="form-check-label">
                              <?= $spare->spare_name ?>-----<?= $spare->spare_code ?>
                            </label></td>
                        <td><?= $spare->ps_quantity ?></td>
                        <td><?= $quantity?></td>
                        <td><?php $req = $quantity *  $spare->ps_quantity; 
                            echo $req;?></td>
                        <td>
                          <?php if ($req > $spare->sb_good): ?>
                            <span class="text-danger"><?= $spare->sb_good?></span>
                          <?php else: ?>
                            <span class="text-success"><?= $spare->sb_good?></span>  
                          <?php endif ?>
                          
                        </td>
                      </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                    </div>
                     <!--  <?php foreach ($pro_spares as $spare) { ?>
                      <div class="col-md-3 col-6">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="spare[]" checked="" value="<?= $spare->spare_id ?>" class="form-check-input"> <?= $spare->spare_name ?>
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-group pl-0">                          
                            <label class="form-group">
                             Quan. - <?= $spare->ps_quantity ?>
                            </label>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-group pl-0">                          
                            <label class="form-group">
                             Barcode. - <?= $spare->ps_code ?>
                            </label>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-check-flat">                          
                            <a href="<?= base_url('common/delete_single_spare_from_product/'.$spare->ps_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
                          
                        </div>
                      </div>
                      <?php } ?> -->
                  </div>
                  </form> 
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
      

      <script src="<?= base_url();?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>

      
      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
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
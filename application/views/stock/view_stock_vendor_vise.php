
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Stock Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Stock Details</span>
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
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Vendor
                              </h4>
                           </div>
                           <div class="card-body">
                              <h4 class="card-title"></h4>
                              
                              <p class="card-description">
                                </p>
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
                                <?php echo form_open('stock/view_stock_vendor_wise') ?> 
                                <div class="row">
                                  <div class="col-md-12">
                                    <div class="form-group row">
                                      
                                      <div class="col-sm-4">
                                        <label class="col-form-label">Vendor Details</label>
                                        <select class="form-control" name="vendor" required="">
                                          <option value="">Select Vendor</option>
                                          <?php foreach ($vendor as $vendor): ?>
                                            <option value="<?= $vendor->vendor_id ?>"><?= $vendor->vendor_company ?></option>
                                          <?php endforeach ?>
                                        </select>
                                      </div>
                                      <div class="col-sm-4">
                                        <label class="col-form-label">Start Date</label>
                                        <?php echo form_input(['name' => 'sdate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Start Date" , 'value' => set_value('sdate')  ]) ?>
                                        
                                      </div>
                                      <div class="col-sm-4">
                                        <label class="col-form-label">End Date</label>
                                        <?php echo form_input(['name' => 'edate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "End Date" , 'value' => set_value('edate')  ]) ?>
                                        
                                      </div>
                                    </div>
                                  </div>
                                </div>
                               
                                
                                <button type="submit" class="btn btn-success mr-2">Submit</button>

                              </form>
                              <br><br>
                              <h4>Vendor Stock </h4>
                              <h6>Stock Details  </h6>
                              
                             
                              <div class="table-responsive">
                                <table id="myTable" class="table table-striped">
                                  <thead>
                                    <tr>
                                      <th>Add Id</th>
                                      <th>Vendor Name</th>
                                      <th>Date</th>
                                      <th>LR Number</th>
                                      <th>Invoice No</th>
                                      <th>Transporter</th>
                                      <th>Spare Code</th>
                                      <th>Spare Name</th>
                                      <th>Total Invert</th>
                                      <th>Good Pro</th>
                                      <th>Damage</th>
                                      <th>Return</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php if ($ven_stock == '0'): ?>
                                        
                                    <?php else: ?>
                                    
                                    <?php foreach ($ven_stock as $data) { ?> 
                        <?php 
                                  $checked = $data->st_add_good + $data->st_add_damage; 
                                  $unchecked = $data->st_add_quantity - $checked ;
                        ?>
                        <tr>
                          
                          
                            <?php if ($data->st_add_date): ?>
                                
                            <?php else: ?>
                                <a href="<?= base_url() ?>" class="btn btn-xs btn-primary" data-toggle="modal" data-target="#exampleModal">Add Date</a>
                                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Update Date</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <div class="modal-body">
                                        <?php echo form_open('stock/update_stock_add_date/'.$data->st_add_id) ?> 
                                            <div class="row">
                                              <div class="col-md-12">
                                                <div class="form-group row">
                                                  <label class="col-sm-3 col-form-label">Select Date</label>
                                                  <div class="col-sm-9">
                                                    <?php echo form_input(['name' => 'st_add_date' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add Date" , 'value' => set_value('st_add_date')  ]) ?>                                                    
                                                  </div>
                                                </div>
                                              </div>
                                            </div>                                            
                                            <button type="submit" class="btn btn-success mr-2">Submit</button>
                                        </form>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            <?php endif ?>
                          
                          <td><?= $data->st_add_id ?></td>
                          <td><?= $data->vendor_company ?></td>                     
                          <td><?= $data->st_add_date ?></td>
                          <td><?= $data->st_add_lr ?></td>
                          <td><?= $data->st_add_invoice ?></td>
                          <td><?= $data->st_add_transporter ?></td>
                          <td><?= $data->spare_code ?></td>
                          <td><?= $data->spare_name ?></td>
                          <td><?= $data->st_add_quantity ?></td>
                          <td><?= $data->st_add_good ?></td>
                          <td><span class="text-danger"><?= $data->st_add_damage ?></span></td>
                          



                          <td><?= $unchecked ?>
                          </td>


                        </tr>
                        <?php } ?>
                                    
                                    <?php endif ?>
                                    
                                  </tbody>
                                </table>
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
        ],
        order: [[0, 'desc']]

    } );
} );
  </script>

   </body>
</html>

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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">All AMC Plan</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('admin/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">All AMC Plan</span>
                     </div>
                  </div>



                  <?php echo form_open('common/add_amc_plan') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">AMC Plan</label>
                        <input name="amc" type="text" class="form-control" placeholder="AMC Plan" required="required">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Electric Warrenty</label>
                        <input name="electric" type="number" class="form-control" placeholder="Electric Warrenty" required="required">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Filter Warrenty</label>
                        <input name="filter" type="number" class="form-control" placeholder="Filter Warrenty" required="required">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">AMC Description</label>
                        <input name="desc" type="text" class="form-control" placeholder="AMC Description" required="required">
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form> 
                  <br>

                  <!--/ Breadcrumb End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                AMC Details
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


                            <div class="card-body">
                              <h4 class="card-title"></h4>
                                                
                              <div class="table-responsive">
                                <table id="myTable" class="table table-striped">
                                  <thead>
                                    <tr>
                                      <th>ID</th>
                                      <th>AMC Name</th>
                                      <th>Electric Warrenty</th>
                                      <th>Filter Warrenty</th>
                                      <th>AMC Description</th>
                                      <th>Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php foreach ($ap as $data) { ?>
                                    <tr>
                                          <td><?= $data->ap_id ?></td> 
                                          <td><?= $data->ap_name ?></td>
                                          <td><?= $data->ap_electric ?> Months</td>
                                          <td><?= $data->ap_filter ?> Months</td>
                                          <td><?= $data->ap_des ?></td>       
                                           <td>
                                             <button type="button" data-toggle="modal" data-target="#exampleModal<?= $data->ap_id ?>" class="btn btn-sm btn-primary">Edit</button> 
                                             <a  class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_amc_plan/'.$data->ap_id)?>">
                                               Delete
                                             </a>
                                           </td>
                                           <div class="modal fade" id="exampleModal<?= $data->ap_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                              <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <?php echo form_open_multipart('common/update_amc_plan/'.$data->ap_id) ?> 
                                                      <div class="row">
                                                        <div class="col-md-12">
                                                          <div class="form-group">
                                                            <label for="exampleInputPassword4">Update AMC Name</label>
                                                            <?php echo form_input(['name' => 'amc' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "AMC Name" , 'value' => set_value('amc', $data->ap_name)  ]) ?>
                                                          </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                          <div class="form-group">
                                                            <label for="exampleInputPassword4">Update Electric Warrenty</label>
                                                            <?php echo form_input(['name' => 'electric' , 'type' => 'number' , 'class' => 'form-control'  ,'placeholder' => "AMC Electric Warrenty" , 'value' => set_value('electric', $data->ap_electric)  ]) ?>
                                                          </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                          <div class="form-group">
                                                            <label for="exampleInputPassword4">Update Filter Warrenty</label>
                                                            <?php echo form_input(['name' => 'filter' , 'type' => 'number' , 'class' => 'form-control'  ,'placeholder' => "AMC Filter Warrenty" , 'value' => set_value('filter', $data->ap_filter)  ]) ?>
                                                          </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                          <div class="form-group">
                                                            <label for="exampleInputPassword4">Update AMC Description</label>
                                                            <?php echo form_input(['name' => 'desc' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "AMC Description" , 'value' => set_value('desc', $data->ap_des)  ]) ?>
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
                                    </tr>
                                     
                                    <?php } ?>
                                    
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
          "order": [[2, "asc"]],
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


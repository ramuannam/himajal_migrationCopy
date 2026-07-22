
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Leads Dashboard</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Leads</span>
                     </div>
                  </div>
          
          <div class="row pt-3">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Leads By Demo
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  <?php echo form_open_multipart('claim/time_in_out_service_provider') ?> 
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="exampleInputName1">Select Service Provider</label>
                        <select class="form-control" name="service_provider" required="">
                          <option value="">Select Service Provider</option>
                          <?php foreach ($ser_pro as $ser_pro): ?>
                            <option value="<?= $ser_pro->sp_id ?>"><?= $ser_pro->sp_company ?></option>
                          <?php endforeach ?>
                        </select>  
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                       <label for="exampleInputName1">Start Date</label>
                        <?php echo form_input(['name' => 'sdate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => set_value('sdate')  ]) ?>  
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                       <label for="exampleInputName1">End Date</label>
                        <?php echo form_input(['name' => 'edate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => set_value('edate')  ]) ?> 
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                       <button type="submit" class="btn btn-success mr-2">Submit</button>
                      </div>
                    </div>
                  </div>
                  </form>
                  
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          <th>S. No.</th>
                          <th>Date</th>
                          <th>Time IN</th>
                          <th>Time OUT</th>  
                          <th>Total Complaints Done</th>
                          <th>Total Service Revenue Generated</th>                                                                       
                        </tr>
                      </thead>
                      <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($period as $date ) { ?>
                        <tr>
                          
                          <td> 
                          <?= $i++ ?>                             
                          </td>
                          
                          <td>
                            <?= $date->format('d-m-Y') ?> (<?= $date->format('l') ?>)
                          </td>
                          
                          <td>
                            <?php $first_comp_time = $this->adminmodel->view_first_compaint_of_day_by_service_provider($sp_id, $date->format('Y-m-d')) ?>
                            <?php if ($first_comp_time): ?>
                              <?=  date("H:i:s", strtotime($first_comp_time->cus_gri_time_in))?> (Comp- <?= $first_comp_time->cus_gri_id ?>) 
                            <?php else: ?>
                              
                            <?php endif ?>
                            
                          </td>

                          <td>
                            <?php $last_comp_time = $this->adminmodel->view_last_compaint_of_day_by_service_provider($sp_id, $date->format('Y-m-d')) ?>
                            <?php if ($last_comp_time): ?>
                              <?=  date("H:i:s", strtotime($last_comp_time->cus_gri_time_in))?> (Comp- <?= $last_comp_time->cus_gri_id ?>) 
                            <?php else: ?>
                              
                            <?php endif ?>
                          </td>

                          <td>
                            <?php $total_com = $this->adminmodel->view_total_compaint_of_day_by_service_provider($sp_id, $date->format('Y-m-d')) ?>
                            <?php if ($total_com): ?>
                              <?= $total_com  ?> 
                            <?php else: ?>
                              
                            <?php endif ?>
                          </td>

                          <td>
                            <?php $total_amount = $this->adminmodel->view_compaint_amount_of_day_by_service_provider($sp_id, $date->format('Y-m-d')) ?>
                            <?php if ($total_amount): ?>
                              <?= $total_amount->cus_gri_amount_updated  ?> 
                            <?php else: ?>
                              
                            <?php endif ?>

                          </td>
                                               
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>


                


                
              </div>
            </div>
            
          </div>

          
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
         <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2021 | All rights reserved.</p>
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
      <!-- Setting Sidebar Start -->
      <!--================================-->   
      
      <!--/ Setting Sidebar End  -->      
      <!--================================-->
      <!-- Demo Sidebar Start -->
      <!--================================-->   
      
      <!--/ Demo Sidebar End  -->
      <!--================================-->
      <!-- Footer Script -->
      <!--================================-->
      <script src="<?= base_url();?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url();?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url();?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/chartjs/chartjs.js"></script> 
      <script src="<?= base_url();?>assets/plugins/countup/counterup.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/waypoints/waypoints.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/apex-chart/apexcharts.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/apex-chart/apex-sample.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>    
      <script src="<?= base_url();?>assets/js/dashboard/helpdesk-dashboard-init.js"></script>      
      <script src="<?= base_url();?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url();?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url();?>assets/js/app.js"></script>
      <script src="<?= base_url();?>assets/js/custom.js"></script>

      <script src="<?= base_url();?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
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
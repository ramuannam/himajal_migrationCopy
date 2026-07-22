
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">View AMC</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">AMC</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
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
                <div class="card-body">
                  
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>AMC Id</th>
                          <th>Customer Name</th>
                          <th>Address</th>
                          <th>Phone</th>
                          <th>AMC Date</th>
                          <th>AMC Status</th>
                          <th>AMC Value</th>
                          <th>Machine Details</th>
                          <th>Action</th>                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($amc as $data ) { ?>
                        <tr>
                         
                          <td><?= $data->amc_id ?> </td>
                          <td><?= $data->cus_name ?> </td>
                          <td><?= $data->cus_address ?> </td>
                          <td><?= $data->cus_phone ?></td>
                          <td><?= $data->amc_startdate ?></td>
                          <td>
                            <?php 
                              $now = date('Y-m-d');
                              $checkDate = date('Y-m-d', strtotime($now. ' - 1 years'));
                              if ($data->amc_startdate >= $checkDate): ?>
                              <span class="text-success">Active</span>  
                            <?php else: ?>
                              <span class="text-danger">Inactive</span>
                            <?php endif ?>
                          </td>
                          <td>
                            <?= $data->amc_plan ?>
                            <!-- <?php if ($data->amc_plan == '1'): ?>
                              <b>Rs. 999</b>
                            <?php else: ?>
                              <b>Rs. 4999</b>
                            <?php endif ?> -->
                            
                          </td>
                          <td>
                            <p><b><?= $data->amc_machine ?></b></p>
                            <?php $items = $this->adminmodel->view_amc_items_of_machine($data->amc_id); ?>
                            <p><?php foreach ($items as $i): ?>
                              <?= $i->ait_name ?> ,
                            <?php endforeach ?></p>
                          </td>
                          <td>
                            <a href="" class="btn-info btn btn-sm" data-toggle="modal" data-target="#m_modal_1<?= $data->amc_id?>">View</a> <!-- | <a href="" class="btn-primary btn btn-sm" data-toggle="modal" data-target="#m_modal_<?= $data->amc_id?>">Edit</a> --><!--  | <a href="" class="btn-danger btn btn-sm">Delete</a> -->
                          </td>
                          <div class="modal" id="m_modal_<?= $data->amc_id?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalLabel_1">VIew Membership Type</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <?php echo form_open_multipart('common/update_amc') ?> 
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <input type="hidden" name="amc_id" value="<?= $data->amc_id ?>">
                                          <label for="exampleInputPassword4">Select Customer</label>
                                          <select class="form-control" required="" name="customer" disabled="">
                                            <option value=""><?= $data->cus_name?></option>
                                            <option value="">Select Customer</option>
                                            <?php foreach ($customer as $data): ?>
                                              <option value="<?= $data->cus_id ?>"><?= $data->cus_name ?></option>  
                                            <?php endforeach ?>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputName1">AMC Start Date</label>
                                          <input name="amc_date" type="date" class="form-control" placeholder="AMC Date" value="<?= $data->amc_startdate ?>">
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputName1">AMC Value</label>
                                          <select class="form-control" required="" name="plan">
                                            <option value="<?= $data->amc_plan ?>"><?= $data->amc_plan ?></option>
                                            <option value="">Change AMC Plan</option>
                                            <?php foreach ($ap as $aps): ?>
                                              <option value="<?= $aps->ap_name ?>"><?= $aps->ap_name ?></option>  
                                            <?php endforeach ?>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputEmail3">Machine Name </label>
                                          <?php echo form_input(['name' => 'machine' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Machine Details" , 'value' => set_value('machine', $data->amc_machine)  ]) ?>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputEmail3">Machine Details 
                                          <?php foreach ($amc_items as $data1): ?>
                                          <div class="form-check form-check-flat">
                                              <label class="form-check-label">
                                                <input type="checkbox" name="amc_item[]" value="<?= $data1->ait_id?>" class="form-check-input"> <?= $data1->ait_name ?>
                                              <i class="input-helper"></i></label>
                                          </div>  
                                          <?php endforeach ?>
                                          
                                          
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputEmail3">Machine Details</label> 
                                          
                                          <div class="form-check form-check-flat">
                                              <?php $items1 = $this->adminmodel->view_amc_items_of_machine($data->amc_id); ?>
                                              <?php foreach ($items1 as $i): ?>
                                              <p>  <?= $i->ait_name ?> <a href="<?= base_url('common/delete_amc_item/'.$i->ai_id) ?>" class="btn btn-danger btn-xs">X</a></p>
                                              <?php endforeach ?>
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






                          <div class="modal" id="m_modal_1<?= $data->amc_id?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalLabel_1">View Membership Amount</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <div class="row">
                                    
                                      <?php $records = $this->adminmodel->view_amc_records($data->amc_id); ?>
                                      <?php foreach ($records as $r): ?>
                                        <div class="col-3">
                                          <?php if ($r->ar_amc_plan == '1'): ?>
                                            <b>Rs. 999</b>
                                          <?php else: ?>
                                            <b>Rs. 4999</b>
                                          <?php endif ?>
                                        </div>
                                        <div class="col-3">
                                          
                                        </div>
                                        <div class="col-3">
                                        </div>
                                      <?php endforeach ?>
                                    
                                  </div>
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

      <script type="text/javascript">
         // Hoverable DataTable  
          $('#myTable').DataTable({
            language: {
              searchPlaceholder: 'Search...',
              sSearch: ''
            },
            dom: 'Bfrtip',
           buttons: [
               'copy', 'csv', 'excel', 'print'
           ]

           });
      </script>
      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
</body>

</html>
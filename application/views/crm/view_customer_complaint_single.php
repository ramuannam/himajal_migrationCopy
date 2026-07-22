<style type="text/css">
  .table th, .table td {
    padding: 18px 13px;
  }
  .none {
    display:none;
  }
</style>

      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Customer Complaint</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Registered Customer Complaint</span>
                     </div>
                  </div>
          
          <div class="row">
            
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                  <div class="card-header">
                    <h4 class="card-header-title">
                      Registered Customer Complaint
                    </h4>
                    <div class="card-header-btn">
                      <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                      <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                      <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                      <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                  </div>
                </div>
                <div class="card-body">
                  
                  
                  <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-6">
                            <p class="card-description">Complaint Date - <b><?php $com_date = strtotime($cus->cus_gri_date);
                                    echo date('d/M/Y', $com_date);?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Complaint Number - <b><?= $cus->cus_gri_id ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Complaint - <b><?= $cus->cus_gri_grievance ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Service Provider - <b><?= $cus->sp_company?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Name - <b><?= $cus->cus_name?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Service Provider Phone - <b><?= $cus->sp_phone?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Phone - <b><?= $cus->cus_phone?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Person Name  - <b><?= $cus->sp_contact_name?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Email - <b><?= $cus->cus_email?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Person Phone - <b><?= $cus->sp_phone2?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Customer Address - <b><?= $cus->cus_address?> - <?= $cus->cus_pincode?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Provider Address - <b><?= $cus->sp_address?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Product Code - <b><?= $cus->cus_pro_barcode?></b></p>
                          </div>
                          <div class="col-6">
                            <p class="card-description">Service Provider Pincode - <b><?= $cus->sp_pincode ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">Product Name - <b><?= $cus->pro_name ?></b></p>
                          </div>
                          <div class="col-6">
                              <p class="card-description">AMC -
                            <?php
                              $now = date('Y-m-d H:i:s');
                              $amc = $this->adminmodel->view_last_amc_of_customer($cus->cus_id);
                              $checkDate = date('Y-m-d', strtotime($now. ' - 1 years'));
                            ?>
                            <?php if ($amc): ?>
                              <?php if ($amc->amc_startdate >= $checkDate): ?>
                                <label class='badge badge-success'>Active AMC</label>
                              <?php else: ?>
                                <label class='badge badge-danger'>AMC Expired</label>                              
                              <?php endif ?>
                            <?php else: ?>
                              - NO AMC DATA
                            <?php endif ?>
                            </p>

                          </div>
                        </div>
                      </div>                      
                    </div>
                    <h4 class="card-title">Companints / Grievances</h4>
                    <hr>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group row">
                          <label class="col-12">Service Provider - <?= $cus->sp_company?></label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="col-12">Complaint - <?= $cus->cus_gri_grievance?></label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="col-12">Product Name - <?= $cus->pro_name ?></label>
                        </div>
                      </div>
                      
                    </div>
                   
                    <div class="row">
                      <div class="col-md-9"> 
                          <label class="form-check-label">
                              <input type="radio" name='thing' value='valuable' data-id="bank"> Click if there is a Spare Change
                            <i class="input-helper"></i>
                          </label>
                          <div id="bank" class="none"></div>




                          <div class="table-responsive none" id="school">
                          <table class="table table-bordered">
                            <thead>
                              <tr>
                                <th>Spare Name</th>
                                <th>Current Barcode</th>
                                <th>Last Barcode</th>
                                <th>Change Date</th>
                                <th>New Spare Barcode</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <?php foreach ($spares as $data): ?>
                            <tr>
                              <td><?= $data->spare_name?></td>
                              <td><?= $data->bs_barcode?></td>
                              <td><?= $data->rs_old_barcode?></td>
                              <td><?php $date = strtotime($data->rs_datetime);
                                    echo date('d/M/Y', $date); ?></td>
                              <td>
                                <?php echo form_open('common/update_complaint_spare') ?> 
                                  <?php echo form_hidden('cus_gri_id', $cus->cus_gri_id) ?>
                                  <?php echo form_hidden('cus_id', $cus->cus_id) ?>
                                  <?php echo form_hidden('spare_id', $data->spare_id) ?>
                                  <?= form_hidden('old_barcode', $data->bs_barcode) ?>
                                  <?= form_hidden('bs_id', $data->bs_id) ?>
                                  <?php echo form_input(['name' => 'new_barcode' , 'type' => 'text' , 'required' => '',  'class' => 'form-control' , 'placeholder' => "New barcode of spare" , 'value' => set_value('newbarcode')  ]) ?>
                              </td>
                              <td><button type="submit" class="btn btn-info btn-xs">Update</button></td>
                                </form>
                            </tr>
                            <?php endforeach ?>
                          </table>
                          </div>                        
                      </div>
                      <div class="col-md-3">
                        <p>Full Report</p>
                    <?php echo form_open('common/add_complaint_reply') ?>
                        <?php echo form_hidden('cus_gri_id', $cus->cus_gri_id) ?>
                        <?php echo form_hidden('cus_phone', $cus->cus_phone) ?>
                        <?php echo form_textarea(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('remark')  ]) ?>
                        <p>Technician Name</p>
                        <select name="technician" class="form-control">
                          <option value="">Select Technician</option>
                          <?php foreach ($technician as $data): ?>
                            <option value="<?= $data->tech_id?>"><?= $data->tech_name ?></option>  
                          <?php endforeach ?>
                        </select>
                        <p>Close Date</p>
                        <input type="date" name="close_date" value="" class="form-control" placeholder="Close Date"  />
                      </div>
                    </div>
                    <hr>
                    <p>Customer Feedback</p>
                    <?php echo form_textarea(['name' => 'feedback' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Customer Feedback" , 'value' => set_value('feedback')  ]) ?>
                    <hr>
                    <p>Previous Spare Replacement Details</p>
                    <div class="row">
                      <div class="col-md-12">                       
                          <div class="table-responsive">
                          <table id="myTable" class="table">
                            <thead>
                              <tr>
                                <th>Spare Name</th>
                                <th>Current Barcode</th>
                                <th>Last Barcode</th>
                                <th>Date Time</th>
                              </tr>
                            </thead>
                            <?php foreach ($replaced as $data): ?>
                            <tr>
                              <td><?= $data->spare_name?></td>
                              <td><?= $data->rs_old_barcode?></td>
                              <td><?= $data->rs_new_barcode?></td>
                              <td><?php $date = strtotime($data->rs_datetime);
                                    echo date('d/M/Y', $date); ?></td>
                            </tr>
                            <?php endforeach ?>
                          </table>
                          </div>                        
                      </div>
                    </div>
                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                    </form>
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
  <script type="text/javascript">
  $(':radio').change(function (event) {
    var id = $(this).data('id');
    $('#' + id).addClass('none').siblings().removeClass('none');
});
</script>
</body>

</html>
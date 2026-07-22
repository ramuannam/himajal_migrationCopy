

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Complaints</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('service/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Complaints</span>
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
                                 Complaints - <b>Comp.</b> represents Complaint
                              </h4>
                           </div>
               <div class="card-body">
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
                  <div class="table-responsive">
                    <table id="myTable" class="table ">
                      <thead>
                        <tr>
                          
                          <th>Comp. ID</th>
                          <th>Print</th>
                          <th style="width: 100px;">Reply & Close</th>
                          <!-- <th>Edit</th> -->
                          <th>Postpone</th>
                          <th>Postpone Details</th>
                          <th>Customer Name</th>
                          <th>Purchase Date</th>
                          <th>Sales Remark</th>
                          <!-- <th>Filter Warranty</th>
                          <th>Electric Warranty</th> 
                          <th>AMC</th>-->
                          <th>Contact No.</th>
                          <!-- <th>Location</th> -->
                          <!-- <th>Opened</th> -->
                          <th>Comp.</th>
                        </tr>
                      </thead>
                      <tbody id="">
                        <?php foreach ($transport as $data) { ?>
   
                           <tr>
                              <td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
                              <td><a href="<?= base_url("service/print_complaint_single/".$data->cus_gri_id)?>"class="btn btn-sm btn-info">Print</a></td>
                              <td>
                                 <?php if ($data->cus_gri_status_service == 0) { ?> 
                                    <a href="<?= base_url("service/view_customer_complaint_single/".$data->cus_gri_id) ?>" class="btn btn-primary btn-sm">Take Action</a></td>
                                 <?php } else { ?>
                                    <label class="badge badge-success">Closed</label>
                                 <?php } ?>
                              </td>
                              <td>
                                 <?php if ($data->cus_gri_postpone == 0) { ?> 
                                    <a href="" data-toggle="modal" data-target="#exampleModal<?= $data->cus_gri_id  ?>" class="btn btn-danger btn-sm">Postpone</a>
                                 <?php } else { ?>
                                    <a href="" data-toggle="modal" data-target="#exampleModal<?= $data->cus_gri_id  ?>" class="btn btn-sm btn-warning">Postponed Again</a>
                                 <?php } ?>
                              </td>
                              <td>
                                  <?php if ($data->cus_gri_postpone == 1) : ?>
                                      <?php $postpone_data = $this->adminmodel->view_complaint_postpone_of_complaint($data->cus_gri_id);  ?>
                                      <?php foreach ($postpone_data as $pd): ?>
                                        <p><p>Postpone By - <?= $pd->sp_contact_name ?> <?= $pd->emp_name ?> | Reason - <?= $pd->cp_reason ?> | New Date - <?= $pd->cp_date ?> | Postponed On - <?= $pd->cp_datetime ?> </p>  
                                      <?php endforeach ?>
                                  <?php else: ?>
                                      
                                  <?php endif ?>
                              </td>
                              <td>
                                  <?= $data->cus_name ?> <br><?= $data->cus_pro_barcode ?>
                              </td>
                              <td>
                                 <?= $data->cus_pro_purchase ?>
                              </td>
                              <?php $customer_transport = $this->adminmodel->view_transport_customer($data->cus_id)  ?>
                              <td>
                                 <?php if ($customer_transport): ?>
                                    <?= $customer_transport->cus_sales_remark ?>
                                 <?php endif ?>
                                    
                              </td>
                              
                              <td><?= $data->cus_phone ?></td>
                              <td><?= $data->cus_gri_grievance ?></td>
                                          <div class="modal fade" id="exampleModal<?= $data->cus_gri_id  ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                  <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                      <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Add Reason</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                          <span aria-hidden="true">&times;</span>
                                                        </button>
                                                      </div>
                                                      <div class="modal-body">
                                                            <div class="row">
                                                              <div class="col-md-12">
                                                                  <?php echo form_open_multipart('common/add_complaint_postpone_reason/'.$data->cus_gri_id ) ?>
                                                                      
                                                                      <div class="form-group row">
                                                                        <label class="col-sm-12 col-form-label">Postpone New Date</label>
                                                                        <div class="col-sm-12">
                                                                          <?php echo form_input(['name' => 'date' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Postpone Date" , 'value' => set_value('date')  ]) ?>
                                                                        </div>
                                                                      </div>
                                                                      
                                                                      <div class="form-group row">
                                                                        <label class="col-sm-12 col-form-label">Postpone Reason</label>
                                                                        <div class="col-sm-12">
                                                                          <?php echo form_input(['name' => 'reason' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Postpone Reason" , 'value' => set_value('reason')  ]) ?>
                                                                        </div>
                                                                      </div>
                                                                  
                                                                  <div class="form-group row">
                                                                    <div class="col-sm-9"> 
                                                                    <button class="btn btn-danger">Submit</button>
                                                                    </div>
                                                                  </div>
                                                                  </form>
                                                              </div>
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
      "lengthMenu": [[ 50, 100, -1], [50, 100, "All"]],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        order: [[0, 'desc']]

    } );
} );
  </script> 
      
     

      <script type="text/javascript">
        var offset = 0;
        var limit = 10;
        var loading = false;

        function loadItems() {
            if (loading) return;
            loading = true;
            $.ajax({
                url: "<?php echo base_url('service/view_customer_complaints_data'); ?>/" + offset + "/" + limit,
                method: "GET",
                dataType: "html",
                success: function (data) {
                    if (data.trim() != "") {
                        $("#itemsContainer").append(data);
                        offset += limit;
                        loading = false;
                    }
                }
            });
        }

        $(document).ready(function () {
            loadItems();

            $(window).scroll(function () {
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
                    loadItems();
                }
            });
        });
    </script>

   </body>
</html>
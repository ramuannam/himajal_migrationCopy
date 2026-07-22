<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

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
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Complaints</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <!--================================-->
                  <!-- Basic Buttons Start -->
                  <!--================================-->
                  
                     <!-- / Basic Buttons End -->
                  <div class="row row-xs clearfix">
                    <div class="col-lg-12 col-xl-12 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Search Complaint
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#audienceMetrics" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="collapse show" id="">
                              <div class="card-body pd-t-0 pd-b-20">
                                <?php echo form_open_multipart('crm/search_complaint') ?> 
                                <div class="row row-xs clearfix">
                                    <div class="col-lg-8 col-md-8 col-sm-8 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <?php echo form_input(['name' => 'query' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Enter Details Here" , 'value' => set_value('query')  ]) ?>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 pd-y-15 d-flex align-items-center justify-content-center">
                                       <button type="submit" class="btn btn-success mr-2">Search</button>
                                    </div>
                                 </div>
                                 </form>
                              </div>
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
                                 Complaints - <b>Comp.</b> represents Complaint
                              </h4>
                           </div>
               <div class="card-body">
                  <?php if ( $error = $this->session->flashdata('message')): ?>
                    <div class="alert alert-success text-center">
                      <?= $error ?>
                    </div>
                  <?php endif; ?>
                  <div class="table-responsive">
                    <table id="myTable" class="table ">
                      <thead>
                        <tr>
                          <th>Open From (Days)</th>
                          <th>Comp. ID</th>
                          <th>Service Provider</th>
                          <th>Location</th>
                          <th>Comp. Date</th>
                          <th>Source</th>
                          <th>Customer Name</th>
                          <th>Product Name</th>
                          <th>Edit</th>
                          <th>Postpone</th>
                          <th>Comp.</th>
                          <th>Contact No.</th>
                          <th>Postpone Details</th>
                          <th>Changed SP</th>
                          <th>Remark</th>
                          <!--  -->
                          
                          
                          
                          <!-- <th>Print</th>
                          <th style="width: 100px;">Reply & Close</th> -->
                          
                          
                         
                          
                          
                          
                          
                          <!-- <th>Product Name</th>
                          <th>Barcode</th>  -->
                          <!-- <th>Punch Date</th>  -->                         
                          
                          <!-- <th>Warranty / AMC</th> -->
                          
                        </tr>
                      </thead>
                      <!-- <tbody id="itemsContainer">
                        
                      </tbody> -->
                      <tbody>
                         <?php foreach ($cus_gri as $data ): ?>
   <tr>
      <td>
         <?php
            $now = date('Y-m-d');
            $timestamp1 = strtotime($now);
            $timestamp2 = strtotime($data->cus_gri_date);
            $differenceInSeconds = abs($timestamp1 - $timestamp2);

            // Convert seconds to days
            $days = floor($differenceInSeconds / (60 * 60 * 24));

         ?>
         <?= $days; ?>
      </td>
      <td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
      <td><?= $data->sp_contact_name ?></td>
      <td><?= $data->cus_address ?></td>
      <td><?= date("d-m-Y ", strtotime($data->cus_gri_date)) ?></td> 
      <td><?= $data->emp_name ?></td>
      <td><?= $data->cus_name ?></td>
      <td><?= $data->pro_name ?></td>
      <td><a href="<?= base_url("crm/edit_complaint/".$data->cus_gri_id) ?>" class="btn btn-sm btn-warning">Edit</a></td>
      <td>
         <?php if ($data->cus_gri_postpone == 0) { ?> 
            <a href="" data-toggle="modal" data-target="#exampleModal<?= $data->cus_gri_id  ?>" class="btn btn-danger btn-sm">Postpone</a>
         <?php } else { ?>
            <a href="" data-toggle="modal" data-target="#exampleModal<?= $data->cus_gri_id  ?>" class="btn btn-sm btn-warning">Postponed Again</a>
         <?php } ?>
      </td>
      <td><?= $data->cus_gri_grievance ?></td>
      <td><?= $data->cus_phone ?></td>
      <td>
         <?php if ($data->cus_gri_postpone == 1) : ?>
         <?php $postpone_data = $this->adminmodel->view_complaint_postpone_of_complaint($data->cus_gri_id);  ?>
         <?php foreach ($postpone_data as $pd): ?>
            <p>Postpone By - <?= $pd->sp_contact_name ?> <?= $pd->emp_name ?>  | Reason - <?= $pd->cp_reason ?> | New Date - <?= $pd->cp_date ?> | Postponed On - <?= $pd->cp_datetime ?> </p>  
         <?php endforeach ?>
         <?php else: ?>
         <?php endif ?>
      </td>
      <td>
       <?php $ch_sp = $this->adminmodel->view_complaint_service_provider($data->cus_gri_id); ?>
       <?php foreach ($ch_sp as $ch_sp): ?>
         <!-- <?php $sp = $this->adminmodel->view_single_service_pro($ch_sp->csp_sp_id); ?> -->
         <?= $ch_sp->sp_contact_name ?> <br>  
       <?php endforeach ?>
      </td>
      <td> <?= $data->cus_sales_remark ?> </td>
      
      

      <!-- <td><a href="<?= base_url("crm/print_complaint_single/".$data->cus_gri_id) ?>" class="btn btn-sm btn-info">Print</a></td>
      <td>
         <?php if ($data->cus_gri_status == 0) { ?> 
            <a href="#" class="btn btn-primary btn-sm">No Action Yet</a>
         <?php } else { ?>
            <label class="badge badge-success">Closed</label>
         <?php } ?>
      </td> -->
      




                           
                              



      
    
    
    
   <!--  <td><?= $data->pro_name ?></td>
    <td><?= $data->bar_barcode ?></td> -->
    <!-- <td><?= date('d-m-Y', strtotime($data->cus_gri_date ))?></td> -->
    
    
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
                                                                          <?php echo form_input(['name' => 'date' , 'id' => 'dateInput',  'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Postpone Date" , 'value' => set_value('date')  ]) ?>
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
<?php endforeach ?>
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
  <script>
        // Function to get the date of 3 days ago
        function getThreeDaysAgo() {
            const today = new Date();
            today.setDate(today.getDate() - 8);
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, '0');
            const day = today.getDate().toString().padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Set the 'min' attribute of the date input to three days ago
        document.getElementById('txtDate').min = getThreeDaysAgo();

        // Set the 'max' attribute of the date input to today
        document.getElementById('txtDate').max = new Date().toISOString().split('T')[0];
    </script>
     

      <!-- <script type="text/javascript">
        var offset = 0;
        var limit = 7;
        var loading = false;

        function loadItems() {
            if (loading) return;
            loading = true;
            $.ajax({
                url: "<?php echo base_url('crm2/view_customer_complaints_data'); ?>/" + offset + "/" + limit,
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
    </script> -->

   </body>
</html>
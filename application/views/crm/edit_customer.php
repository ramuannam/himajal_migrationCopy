
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Edit Customer Data</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add New Customer Data</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Enter the details of the data collected in the below mentioned form.
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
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
                  <h4 class="card-title"></h4>
                  <?php echo form_open_multipart('common/update_customer_convert') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <?= form_hidden('cus_id', $cus->cus_id ) ?>
                        <label for="exampleInputPassword4">Phone</label>
                        <?php echo form_input(['name' => 'own_phone' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Phone Number" , 'value' => set_value('own_phone', $cus->cus_phone)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Purchase Date</label>
                        <?php echo form_input(['name' => 'purchase_date' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Purchase Date" , 'value' => set_value('purchase_date', $cus->cus_pro_purchase)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Complaint Date</label>
                        <input name="complaint_date" type="date" class="form-control" placeholder="Complaint Date" required="" >
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Name</label>
                        <?php echo form_input(['name' => 'own_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Name" , 'value' => set_value('own_name', $cus->cus_name)  ]) ?>
                        
                      </div>
                    </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Product Bar Code</label>
                        <?php echo form_input(['name' => 'barcode' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Barcode" , 'value' => set_value('barcode', $cus->cus_pro_barcode)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Sales Remark</label>
                        <br>
                        <label for="exampleInputCity1"><b><?= $cus->cus_sales_remark ?></b></label>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <?php $customer_transport = $this->adminmodel->view_transport_customer($cus->cus_id)  ?>
                      <?php $trans_pro = $this->adminmodel->view_transport_product($customer_transport->trans_id);
                            $trans_spare = $this->adminmodel->view_transport_spare($customer_transport->trans_id); 
                      ?>
                      <div class="row border-top">
                                     <div class="col-md-12">
                                       <div class="row">
                                         <div class="col-12">
                                           <p><b>Item Details</b></p>
                                         </div>
                                         <div class="col-12 border" style="overflow-x:scroll;">
                                           
                                           <table id="" class="table table-striped" >
                                             <thead>
                                               <tr>
                                                 <th>Item Name</th>
                                                 <th>Item Price</th>
                                                 <th>Quantity</th>
                                                 <!-- <th>Value</th> -->
                                                 <th>Action</th>
                                               </tr>
                                             </thead>
                                             <tbody>
                                              <?php foreach ($trans_pro as $tp): ?>
                                                <tr>
                                                 <td><?= $tp->pro_name ?> <?= $tp->pro_code ?><br>
                                                   <?php $items = $this->adminmodel->get_bill_items_of_transport($customer_transport->trans_id, $tp->pro_id);  ?>
                                                   <?php foreach ($items as $items): ?>
                                                      <b>Item Barcode - <?= $items->bar_barcode  ?> <a href="<?= base_url('common/update_customer_barcode/'.$items->bar_barcode.'/'.$cus->cus_id) ?>" class="btn-sm btn-success">Use This As Customer Product</a></b>
                                                      <br>  
                                                   <?php endforeach ?>
                                                 </td>
                                                 <td><?= $tp->tp_price ?></td>
                                                 <td><?= $tp->tp_quan ?></td>
                                                 <td><?=  (int)$tp->tp_price * (int)$tp->tp_quan ?> </td>
                                                </tr>
                                              <?php endforeach ?>
                                              <?php foreach ($trans_spare as $ts): ?>
                                                <tr>
                                                 <td><?= $ts->spare_name ?> <?= $ts->spare_code ?><br>
                                                   <?php $items = $this->adminmodel->get_bill_items_spare_of_transport($customer_transport->trans_id, $ts->spare_id);  ?>
                                                   <?php foreach ($items as $items): ?>
                                                      <b>Item Barcode - <?= $items->bs_barcode  ?> <!-- <a href="<?= base_url('packer/remove_barcode_scan_spare/'.$items->bs_id) ?>">X</a> --></b>
                                                      <br>  
                                                   <?php endforeach ?>
                                                 </td>
                                                 <td><?= $ts->ts_price ?></td>
                                                 <td><?= $ts->ts_quan ?></td>
                                                 <td><?= (int)$ts->ts_price * (int)$ts->ts_quan ?> </td>
                                                </tr>
                                              <?php endforeach ?>
                                               
                                             </tbody>
                                             
                                           </table>                       
                                         </div>
                                     </div>
                                     </div>
                                   </div> 
                    </div>
                    
                  </div>

                  <!-- <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Date Of Birth</label>
                        <?php echo form_input(['name' => 'dob' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "Date of birth" , 'value' => set_value('dob', $cus->cus_dob)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Anniversary</label>
                        <?php echo form_input(['name' => 'ani' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "Anniversary" , 'value' => set_value('ani', $cus->cus_ani)  ]) ?>
                      </div>
                    </div>
                  </div> -->
                  <hr>
                  <div class="row">
                    <div class="col-2">
                      <p class="card-description">
                        <b>Address Details</b>
                      </p>
                    </div>
                    <!-- <div class="col-md-10">
                      <span class="card-description" style="font-size: 12px">
                        * If any detail not found click to add.
                      </span>
                      <a href="<?= base_url('crm/add_zone') ?><?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-success">
                          <i class="mdi mdi-plus"></i> Add Zone
                      </a>
                      <a href="<?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-primary">
                          <i class="mdi mdi-plus"></i> Add District
                      </a>
                      <a href="<?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-warning">
                          <i class="mdi mdi-plus"></i> Add Town
                      </a>
                      <a href="<?= base_url('crm/add_zone') ?>" class="btn btn-xs btn-rounded btn-info">
                          <i class="mdi mdi-plus"></i> Add State
                      </a>
                    </div> -->
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address</label>
                        <?php echo form_input(['name' => 'lead_address' , 'type' => 'text' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Full Address" , 'value' => set_value('lead_address', $cus->cus_address)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode</label>
                         <?php echo form_input(['name' => 'pincode' , 'type' => 'text' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode', $cus->cus_pincode)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="col-9" for="exampleInputCity1">Zone</label>
                        
                        <select name="zone" class="form-control form-control-lg">
                          <?php if ($cus->cus_zone == '0'){ ?>
                            <option value="0">Select a Zone</option>
                            <?php 
                              foreach($zone as $zone)
                              { 
                                echo '<option value="'.$zone->zone_id.'">'.$zone->zone_name.'</option>';
                              }
                            ?>
                          <?php } else { ?>
                            <option value="<?= $cus->zone_id ?>"><?= $cus->zone_name?></option>
                            <option value="0">---Change Zone---</option>
                            <?php 
                              foreach($zone as $zone)
                              { 
                                echo '<option value="'.$zone->zone_id.'">'.$zone->zone_name.'</option>';
                              }
                            ?>
                          <?php } ?>  
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">State</label>
                        <select name="state" id="state" class="form-control form-control-lg"  >
                          <?php if ($cus->cus_state == '0'){ ?>
                            <option value="0">Select State</option>
                            <?php 
                              foreach($state as $state)
                              { 
                                echo '<option value="'.$state->state_id.'">'.$state->state_name.'</option>';
                              }
                            ?>
                          <?php } else { ?>
                          <option value="<?= $cus->state_id ?>"><?= $cus->state_name?></option>
                          <option value="0">---Change State---</option>
                            <?php 
                              foreach($state as $state)
                              { 
                                echo '<option value="'.$state->state_id.'">'.$state->state_name.'</option>';
                              }
                            ?>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">City / District</label>
                        <select name="city"  id="city" class="form-control form-control-lg">
                          <option value="0">Select City</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Town</label>
                        <select name="town" id="town" class="form-control form-control-lg"  >
                          <option value="0">Select Town</option>
                        </select>
                      </div>
                    </div>
                    
                  </div>
                  <hr>
                  <p class="card-description">
                      <b>Service Details</b>
                    </p>
                  
                  <div class="row">
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Service Provider Name</label>
                        <select name="service_pro"  id="service_pro" class="form-control form-control-lg"  required="">
                          <option value="0">Select Service Provider</option>
                          <?php foreach ($service_provider as $data): ?>
                            <option value="<?= $data->sp_id?>"><?= ucfirst($data->sp_company)?></option>
                          <?php endforeach ?>
                        </select>
                      </div>
                    </div> -->
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Technician Name</label>
                         <?php echo form_input(['name' => 'technician' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "" , 'value' => set_value('technician')  ]) ?>
                      </div>
                    </div> -->
                  </div>
                  <!-- <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Distributor Name</label>
                        <select name="dealer"  id="dealer" class="form-control form-control-lg"  >
                          <option value="">Select Distributor</option>
                          <?php foreach ($distri as $data): ?>
                            <option value="<?= $data->deal_id?>"><?= ucfirst($data->deal_company)?></option>
                          <?php endforeach ?>
                        </select>                      
                      </div>
                    </div>
                  </div> -->
                  <div class="row pl-3">
                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Installation</label>
                         <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="installation" value="Installation" class="form-check-input" required=""> Installation
                            <i class="input-helper"></i></label>
                          </div>
                      </div>
                    </div> -->
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Complaint</label>
                        <div class="form-group">
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="1" value="Installation" required> Installation
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="1" value="Electrical"> Electrical Problem
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="2" value="Leakage"> Leakage Issue
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="3" value="Filter Problem"> Filter Problem
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="4" value="Machine Stop"> Machine Stop
                            <i class="input-helper"></i></label>
                          </div>
                          <div class="form-radio">
                            <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="comp" id="5" value="other"> Others
                            <i class="input-helper"></i></label>
                          </div>
                        </div>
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
      
<script>
  $(document).ready(function(){
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      url:"<?php echo base_url(); ?>crm/fetch_city_ajax",
      method:"POST",
      data:{state_id:state_id},
      success:function(data)
      {
       $('#city').html(data);
      }
     });
    }
    else
    {
     $('#city').html('<option value="">Select City</option>');
    }
   });
   x
  });
</script>
<script>
  $(document).ready(function(){
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      url:"<?php echo base_url(); ?>crm/fetch_town_ajax",
      method:"POST",
      data:{state_id:state_id},
      success:function(data)
      {
       $('#town').html(data);
      }
     });
    }
    else
    {
     $('#town').html('<option value="">Select Town</option>');
    }
   });
   x
  });
</script>

<script>
  $(document).ready(function(){
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      url:"<?php echo base_url(); ?>crm/fetch_sp_ajax",
      method:"POST",
      data:{state_id:state_id},
      success:function(data)
      {
       $('#service_pro').html(data);
      }
     });
    }
    else
    {
     $('#service_pro').html('<option value="">Select Service Provider1</option>');
    }
   });
   x
  });
</script>


</body>

</html>
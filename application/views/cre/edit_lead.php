
      <!-- partial -->
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add New Lead   </h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add New Lead</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Enter Lead Details <a href="<?= base_url('cre/add_transport_of_lead/'.$lead->lead_id)?>" type="submit" class="btn btn-primary mr-2">Convert To Customer</a>
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  <p class="card-description">
                    <b>Personal Info</b>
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
                  <?php echo form_open_multipart('common/update_lead/'.$lead->lead_id) ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Name</label>
                        <?php echo form_input(['name' => 'own_name' , 'type' => 'text' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Name" , 'value' => set_value('own_name', $lead->own_name)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Email address</label>
                        <?php echo form_input(['name' => 'own_email' , 'type' => 'email' , 'class' => 'form-control' ,'placeholder' => "Email" , 'value' => set_value('own_email', $lead->own_email)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Phone</label>
                        <?php echo form_input(['name' => 'own_phone', 'disabled' => '' , 'type' => 'tel', 'pattern' => '[1-9]{1}[0-9]{9}' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Phone Number" , 'value' => set_value('own_phone', $lead->own_phone)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Secondary Phone</label>
                        <?php echo form_input(['name' => 'own_phone2' , 'type' => 'tel', 'pattern' => '[1-9]{1}[0-9]{9}', 'class' => 'form-control' ,'placeholder' => "Phone Number", 'required' => '' , 'value' => set_value('own_phone2', $lead->own_phone2)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address</label>
                        <?php echo form_input(['name' => 'lead_address' , 'type' => 'text' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Full Address" , 'value' => set_value('lead_address', $lead->lead_address)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode</label>
                        <?php echo form_input(['name' => 'pincode' , 'type' => 'text', 'pattern' => '[1-9]{1}[0-9]{5}' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode', $lead->lead_pincode)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">State</label>
                        <select name="state" id="state" class="form-control form-control-lg" required="" >
                          <option value="<?= $lead->state_id ?>"><?= $lead->state_name ?></option>
                          <option value="">Change State</option>
                            <?php 
                              foreach($state as $state)
                              { 
                                echo '<option value="'.$state->state_id.'">'.$state->state_name.'</option>';
                              }
                            ?>
                        </select>
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">City / District</label>
                        <select name="city"  id="city" class="form-control form-control-lg"  >
                          <option value="<?= $lead->city_id ?>"><?= $lead->city_name ?></option>
                          <option value="0">Select City</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Town</label>
                        <select name="town" id="town" class="form-control form-control-lg"  >
                          <option value="<?= $lead->town_id ?>"><?= $lead->town_name ?></option>
                          <option value="0">Select Town</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Lead Date</label>
                        <?php echo form_input(['name' => 'lead_date' , 'type' => 'date' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Date" , 'value' => set_value('lead_address', $lead->lead_date)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Enqiured For Product</label>
                        <select name="product" class="form-control form-control-lg" required="">
                          <option value="<?= $lead->lead_pro_name ?>"><?= $lead->lead_pro_name ?></option>
                          <option value="">Select Product </option>
                          <option value="Water Purifier">Water Purifier</option>
                          <option value="Water/ELE Conditioner">Water/ELE Conditioner</option>
                          <option value="Softner">Softner</option>
                          <option value="Spares">Spares</option>
                          <!-- <?php foreach ($product as $product ): ?>
                            <option value="<?= $product->pro_name ?>"><?= $product->pro_name ?></option>  
                          <?php endforeach ?> -->
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Using Water Purifier?</label>
                        <select name="usingro" class="form-control " id="exampleFormControlSelect1" required="">
                          <option value="<?= $lead->lead_using_ro ?>"><?= $lead->lead_using_ro ?> </option>
                          <option value="">Select One </option>
                          <option value="Yes">Yes</option>
                          <option value="No">No</option>
                          <option value="May Be">May Be</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Old Brand</label>
                        <?php echo form_input(['name' => 'old_brand' , 'type' => 'text', 'class' => 'form-control' ,'placeholder' => "Old Brand" , 'value' => set_value('old_brand', $lead->lead_old_brand)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Lead Source</label>
                        <select required="required" name="source" class="form-control ">
                          <option value="<?= $lead->lead_source?>"><?= $lead->lead_source?> </option>
                          <option value="">Select Source </option>
                          <?php foreach ($source as $data ): ?>
                            <option value="<?= $data->ls_name?>"><?= $data->ls_name?></option>  
                          <?php endforeach ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Lead Status</label>
                        <select required="required" name="status" id="optionSelect" class="form-control " onchange="toggleInput()" required="" >
                          <option value="<?= $lead->lead_type ?>"><?= $lead->lead_type ?></option> 
                          <option value="">Select Status </option>
                          <option value="Hot">Hot</option> 
                          <option value="Warm">Warm</option> 
                          <option value="Cold">Cold</option> 
                          <option value="Closed">Closed</option> 
                          <option value="SaleDone">Sale Done</option>  
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6" id="inputBox" style="display: none;">
                      <div class="form-group">
                        <label for="exampleInputCity1">Choose Reason </label>
                        <select name="close_reason" class="form-control">
                          <?php foreach ($reason as $data ) { ?>
                          <option value="<?= $data->cr_name ?>"><?= $data->cr_name ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>

                    
                    

                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Follow Up Date</label>
                        <input name="followUp" type="date" class="form-control" placeholder="Follow Up Date" required="">
                      </div>
                    </div> -->
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputCity1">Remark</label>
                        <?php echo form_input(['name' => 'remark' , 'type' => 'text', 'required' => '', 'class' => 'form-control' ,'placeholder' => "Remark" , 'value' => set_value('remark', $lead->lead_remark)  ]) ?>
                      </div>
                    </div>
                    <!-- <div class="col-md-12">
                      <div class="form-group">
                        <label><a href="" class="text-success" data-toggle="modal" data-target="#exampleModal">Add Lead Source</a></label> 
                        <label><a href="" class="text-info" data-toggle="modal" data-target="#exampleModal1">View Lead Source</a></label>
                      </div>
                    </div> -->

                  </div>
                    
                    <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Lead Source</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <?php echo form_open('common/add_lead_source') ?> 

                    <p class="card-description">
                     Add Lead Source
                    </p>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Lead Source</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'lead_source' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Lead Source" , 'value' => set_value('lead_source')  ]) ?>
                            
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

        <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Lead Sources</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                    <p class="card-description">
                     Manage Lead Source
                    </p>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-6 col-form-label">Lead Source</label>
                          <label class="col-sm-6 col-form-label">Action</label>
                        </div>
                        <?php foreach ($source as $data): ?>
                          <div class="form-group row">
                            <label class="col-sm-6 col-form-label"><?= $data->ls_name?></label>
                            <label class="col-sm-6 col-form-label"><a href="<?= base_url('common/delete_lead_source/'.$data->ls_id) ?>" class="btn-xs btn-danger p-2">X</a></label>
                          </div>
                        <?php endforeach ?>

                      </div>
                    </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
<script>
                      function toggleInput() {
                        var selectValue = document.getElementById("optionSelect").value;
                        var inputBox = document.getElementById("inputBox");

                        if (selectValue === "Closed") {
                          inputBox.style.display = "block";
                        } else {
                          inputBox.style.display = "none";
                        }
                      }
                    </script>
</body>

</html>
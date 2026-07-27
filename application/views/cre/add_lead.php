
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
                                Enter Lead Details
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
                  <?php echo form_open_multipart('common/add_lead') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Name</label>
                        <input name="own_name" type="text" class="form-control" placeholder="Name" required="" >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Email address</label>
                        <input name="own_email" type="email" class="form-control" placeholder="Email" >
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Phone</label>
                        <input name="own_phone" type="tel"  class="form-control" placeholder="Phone Number" required="" pattern="[1-9]{1}[0-9]{9}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Secondary Phone</label>
                        <input name="own_phone2" type="tel"  class="form-control" placeholder="Phone Number" pattern="[1-9]{1}[0-9]{9}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Address</label>
                        <input name="lead_address" type="text" class="form-control" placeholder="Full Address" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Pincode</label>
                         <?php echo form_input(['name' => 'pincode' , 'type' => 'text', 'pattern' => '[1-9]{1}[0-9]{5}' , 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Pincode" , 'value' => set_value('pincode')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">State</label>
                        <select required="" name="state" id="state" class="form-control form-control-lg"  >
                          <option value="">Select State</option>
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
                        <select name="city"  id="city" class="form-control form-control-lg"  required="">
                          <option value="">Select City</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Town</label>
                        <select name="town" id="town" class="form-control form-control-lg"  >
                          <option value="">Select Town</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Enqiured For Product</label>
                        <select name="product" class="form-control form-control-lg" required="">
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
                          <option value="0">Select One </option>
                          <option value="Yes">Yes</option>
                          <option value="No">No</option>
                          <option value="May Be">May Be</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Old Brand</label>
                        <input name="old_brand" type="text" class="form-control" placeholder="Old Brand" >
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputCity1">Lead Source</label>
                        <select required="required" name="source" class="form-control ">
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
                        <label for="exampleInputCity1">Close Reason</label>
                        <select name="close_reason" class="form-control">
                          <?php foreach ($reason as $data ) { ?>
                          <option value="<?= $data->cr_name ?>"><?= $data->cr_name ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6" id="inputDiv" style="display: none;">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Action Type</label>
                          <div class="col-sm-9">
                            <select name="action" class="form-control">
                              <option value="Call">Call</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <?= form_hidden('receiver', $emp->emp_id) ?>
                      </div>
                      <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Remark</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'message' , 'type' => 'text' , 'id' => 'message', 'class' => 'form-control' ,'placeholder' => "Remark" , 'value' => set_value('message')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Call/Meeting Date</label>
                          <div class="col-sm-9">
                            <input id="dateField" name="date" type="date" min="2014-01-01" class="form-control" />
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Call/Meeting Timings</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'timing' , 'type' => 'time' , 'class' => 'form-control' ,'placeholder' => "Meeting Time" , 'value' => set_value('timing')  ]) ?>
                          </div>
                        </div>
                      </div>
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
                        <input name="remark" type="text" class="form-control" placeholder="Remark" required="">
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
                            <?php echo form_input(['name' => 'lead_source' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Lead Source" , 'value' => set_value('lead_source')  ]) ?>
                            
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
   // Load only the cities/districts belonging to the state selected in this CRE form.
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      // Use the CRE endpoint. The previous CRM endpoint prevented this dropdown from loading.
      url:"<?php echo base_url(); ?>cre/fetch_city_ajax",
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
   });
</script>
<script>
  $(document).ready(function(){
   // Refresh the town list whenever the selected state changes.
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      // Use the CRE endpoint so this request uses the correct panel controller.
      url:"<?php echo base_url(); ?>cre/fetch_town_ajax",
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
   });
</script>

<script>
  $(document).ready(function(){
   // Refresh service providers for the selected state when this optional field is present.
   $('#state').change(function(){
    var state_id = $('#state').val();
    if(state_id != '')
    {
     $.ajax({
      // Use the CRE endpoint instead of the unrelated CRM controller.
      url:"<?php echo base_url(); ?>cre/fetch_sp_ajax",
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

                    <script>
                      function toggleInput() {
                        var selectValue = document.getElementById("optionSelect").value;
                        var inputDiv = document.getElementById("inputDiv");
                        var inputBox = document.getElementById("inputBox");

                        if (selectValue === "Hot" || selectValue === "Warm" || selectValue === "Cold" || selectValue === "Cold") {
                          inputDiv.style.display = "block";
                          inputBox.style.display = "none";
                        } 
                        else if (selectValue === "Closed") 
                        {
                          inputDiv.style.display = "none";
                          inputBox.style.display = "block";
                        }
                        else if (selectValue === "SaleDone")
                        {
                          inputDiv.style.display = "none";
                          inputBox.style.display = "none";
                        }
                        else
                        {
                          inputDiv.style.display = "none";
                          inputBox.style.display = "none";
                        }
                      }
                    </script>

                    <script type="text/javascript">
                      document.getElementById("optionSelect").addEventListener("change", function () {
    const inputs = document.querySelectorAll("#inputDiv input");

    if (this.value === "Hot") {
        inputs.forEach(input => input.setAttribute("required", "required"));
    }
    else if (this.value === "Warm") {
        inputs.forEach(input => input.setAttribute("required", "required"));
    }
    else if (this.value === "Cold") {
        inputs.forEach(input => input.setAttribute("required", "required"));
    }
     else {
        inputs.forEach(input => input.removeAttribute("required"));
    }

});
                    </script>


</body>

</html>

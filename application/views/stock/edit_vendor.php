
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Edit Vendor Detail</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="#"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Vendor Detail</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Edit Vendor Detail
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
                  <h4 class="card-title">Edit Vendor Details</h4>
                    <?php echo form_open('common/update_vendor') ?> 
                    <?php echo form_hidden('vendor_id' , $vendor->vendor_id) ?>
                    <p class="card-description">
                      Vendor Details
                    </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Company Name</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'company_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Company Name " , 'value' => set_value('company_name', $vendor->vendor_company)  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Contact Person Name</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'contact_name' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Contact Person Name" , 'value' => set_value('contact_name', $vendor->vendor_contact_name)  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'phone' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Phone Number" , 'value' => set_value('phone', $vendor->vendor_phone )  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">GST Number</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'gst' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "GST Number" , 'value' => set_value('gst', $vendor->vendor_gst)  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Mode Of Payment</label>
                          <div class="col-sm-9">
                            <select class="form-control" name="mode_of_payment">
                              <option value="<?= $vendor->vendor_mop ?>"><?= $vendor->vendor_mop ?></option>
                              <option value="0">-------- Change Category ------------</option>
                              <option value="Cash">Cash</option>
                              <option value="Cheque">Cheque</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Term Of Payment</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'term_of_payemnt' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Term Of Payment" , 'value' => set_value('term_of_payemnt', $vendor->vendor_payment_term)  ]) ?>                            
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Email ID</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'email' , 'type' => 'email' , 'class' => 'form-control' ,'placeholder' => "Email ID" , 'value' => set_value('email', $vendor->vendor_email)  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-2 col-form-label">Address</label>
                          <div class="col-sm-10">
                            <?php echo form_input(['name' => 'address' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Address" , 'value' => set_value('address', $vendor->vendor_address)  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Remark</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Remarks" , 'value' => set_value('remark' ,  $vendor->vendor_remark)  ]) ?>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                    <hr>
                    <p class="card-description">
                      <b>Select Vendor Supplies</b>
                    </p>
                    <table class="table">
                      <tr>
                        <td>Spare Name</td>
                        <td>Price in Rupees</td>
                        <td>Action</td>
                      </tr>
                      <?php foreach ($spare_present as $data): ?>
                      <tr>
                        <td><b><?= $data->spare_code ?></b> (<?= ucfirst($data->spare_name) ?>)</td>
                        <td><?= $data->vs_price_unit ?></td>
                        <td><a href="<?= base_url('common/delete_single_vendor_supply_item/'.$data->vs_id) ?>" class="btn btn-danger btn-sm">Delete</a></td>
                      </tr>  
                      <?php endforeach ?>
                      
                    </table>
                    <hr>
                    <p class="card-description">
                      <b>Select Vendor Supplies</b>
                    </p>
                    <div class="row">
                      <div class="col-md-12" id="dynamic_field">
                        <div class="form-group row">
                          <!-- <label class="col-sm-3 col-form-label">Select Spare</label> -->
                          <!-- <div class="col-sm-4" >
                            <select class="form-control" name="spare[]" required="">
                              <option value="">Select Spare</option>
                              <?php foreach ($spares as $data): ?>
                                  <option value="<?= $data->spare_id ?>"><?= $data->spare_name ?></option>
                              <?php endforeach ?>
                            </select>
                          </div>
                          <div class="col-sm-3">
                            <?php echo form_input(['name' => 'price[]' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Enter the price per unit" , 'value' => set_value('price')  ]) ?>
                          </div> -->
                          <div class="col-sm-2 ">
                            <button type="button" name="add" id="add" class="btn btn-success btn-sm">+ Add Supply </button>
                          </div>
                        </div>
                      </div> 
                    </div>
                    <button type="submit" class="btn btn-success mr-2">Update</button>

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
  <!-- End custom js for this page-->
  <script>  
 $(document).ready(function(){  
      var i=1;  
      $('#add').click(function(){  
           i++;  
           $('#dynamic_field').append('<div class="form-group row" id="row'+i+'"> <label class="col-sm-3 col-form-label">Spare Details</label> <div class="col-sm-4" > <select class="form-control" name="spare[]" required="">  <option value="">Select Spare</option>   <?php foreach ($spares as $data): ?>     <option value="<?= $data->spare_id ?>"><?= ucfirst($data->spare_name) ?></option>    <?php endforeach ?></select>      </div>  <div class="col-sm-3">   <input type="text" name = "price[]" class="form-control" placeholder = "Enter the price per unit" required="required"  />  </div> <div class="col-sm-2">           <button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button>    </div> </div> ');  
      });  
      $(document).on('click', '.btn_remove', function(){  
           var button_id = $(this).attr("id");   
           $('#row'+button_id+'').remove();  
      });  
      $('#submit').click(function(){            
           $.ajax({  
                url:"name.php",  
                method:"POST",  
                data:$('#add_name').serialize(),  
                success:function(data)  
                {  
                     alert(data);  
                     $('#add_name')[0].reset();  
                }  
           });  
      });  
 });  
 </script>
</body>

</html>